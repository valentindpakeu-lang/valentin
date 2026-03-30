<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est connecté ET est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header('Location: login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Récupérer les données
$tab = $_GET['tab'] ?? 'dashboard';

// Traitement des formulaires
$action = $_POST['action'] ?? '';

// Ajouter service
if ($action == 'add_service') {
    $stmt = $pdo->prepare("INSERT INTO services (name, description, price, category, icon, popular) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['description'], $_POST['price'], $_POST['category'], $_POST['icon'], isset($_POST['popular']) ? 1 : 0]);
    setFlash('success', 'Service ajouté');
    header('Location: index.php?tab=services');
    exit;
}

// Modifier service
if ($action == 'edit_service') {
    $stmt = $pdo->prepare("UPDATE services SET name=?, description=?, price=?, category=?, icon=?, popular=?, active=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['description'], $_POST['price'], $_POST['category'], $_POST['icon'], isset($_POST['popular']) ? 1 : 0, isset($_POST['active']) ? 1 : 0, $_POST['id']]);
    setFlash('success', 'Service modifié');
    header('Location: index.php?tab=services');
    exit;
}

// Supprimer service
if ($action == 'delete_service') {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    setFlash('success', 'Service supprimé');
    header('Location: index.php?tab=services');
    exit;
}

// Modifier paramètre
if ($action == 'save_settings') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $k = substr($key, 8);
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$k, $value, $value]);
        }
    }
    setFlash('success', 'Paramètres enregistrés');
    header('Location: index.php?tab=settings');
    exit;
}

// Marquer transaction comme complétée
if ($action == 'complete_transaction') {
    $stmt = $pdo->prepare("UPDATE transactions SET status = 'completed' WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    setFlash('success', 'Transaction validée');
    header('Location: index.php?tab=transactions');
    exit;
}

// Supprimer une transaction
if ($action == 'delete_transaction') {
    $id = intval($_POST['id'] ?? 0);
    
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT id FROM transactions WHERE id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Transaction supprimée avec succès');
        } else {
            setFlash('error', 'Transaction introuvable');
        }
    } else {
        setFlash('error', 'ID de transaction invalide');
    }
    header('Location: index.php?tab=transactions');
    exit;
}

// Récupérer les données pour l'affichage
$services = $pdo->query("SELECT * FROM services ORDER BY category, price")->fetchAll();
$transactions = $pdo->query("SELECT * FROM transactions ORDER BY created_at DESC")->fetchAll();
$users = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC")->fetchAll();

$settings = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Stats
$totalVentes = array_sum(array_column($transactions, 'total'));
$totalTransactions = count($transactions);
$totalClients = count($users);
$today = date('Y-m-d');
$todayVentes = 0;
foreach ($transactions as $t) {
    if (date('Y-m-d', strtotime($t['created_at'])) == $today) {
        $todayVentes += $t['total'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Point Airtel Tchad</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        /* ========== IMAGE DE FOND ========== */
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('../assets/images/airtel.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            position: relative;
            min-height: 100vh;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: -1;
        }
        
        .admin-header { 
            background: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(10px);
            color: white; 
            padding: 1rem 0; 
            position: fixed; 
            top: 0; 
            width: 100%; 
            z-index: 100; 
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .admin-header .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 0 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            flex-wrap: wrap;
            gap: 1rem;
        }
        .admin-header h1 { font-size: 1.2rem; }
        .admin-header a { color: white; text-decoration: none; }
        
        /* Actions admin */
        .admin-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .btn-balance {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: 0.3s;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-balance:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        .admin-container { 
            max-width: 1200px; 
            margin: 90px auto 0; 
            padding: 20px; 
        }
        
        .tabs { 
            display: flex; 
            gap: 0.5rem; 
            margin-bottom: 2rem; 
            flex-wrap: wrap; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            padding: 0.5rem; 
            border-radius: 50px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .tab { 
            padding: 0.75rem 1.5rem; 
            text-decoration: none; 
            color: #333; 
            border-radius: 50px; 
            transition: 0.3s; 
        }
        .tab.active, .tab:hover { background: #e60012; color: white; }
        
        .card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            border-radius: 15px; 
            margin-bottom: 2rem; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            overflow: hidden; 
        }
        .card-header { 
            padding: 1rem 1.5rem; 
            border-bottom: 1px solid #eee; 
            background: rgba(248, 249, 250, 0.9);
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        .card-body { padding: 1.5rem; }
        
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 1rem; 
            margin-bottom: 2rem; 
        }
        .stat-card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            padding: 1.5rem; 
            border-radius: 15px; 
            text-align: center; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .stat-card i { font-size: 2rem; color: #e60012; }
        .stat-card .value { font-size: 1.8rem; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: rgba(248, 249, 250, 0.9); }
        
        .btn-primary, .btn-secondary, .btn-danger { 
            padding: 0.5rem 1rem; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-flex; 
            align-items: center; 
            gap: 5px; 
            font-size: 0.8rem;
        }
        .btn-primary { background: #e60012; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; 
            padding: 0.75rem; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            background: rgba(255,255,255,0.9);
        }
        
        .badge { display: inline-block; padding: 0.25rem 0.5rem; border-radius: 50px; font-size: 0.7rem; }
        .badge-completed { background: #28a745; color: white; }
        .badge-pending { background: #ffc107; color: #333; }
        .badge-airtel_money { background: #17a2b8; color: white; }
        .badge-cash { background: #6c757d; color: white; }
        .status-completed { color: #28a745; }
        .status-pending { color: #ffc107; }
        .action-buttons { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        
        @media (max-width: 768px) { 
            .tabs { border-radius: 10px; } 
            .tab { padding: 0.5rem 1rem; } 
            table { display: block; overflow-x: auto; } 
            .admin-header .container { flex-direction: column; text-align: center; }
            .admin-actions { justify-content: center; }
            .action-buttons { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <div>
                <h1><i class="fas fa-crown"></i> Administration - Point Airtel</h1>
                <small>Connecté en tant que : <?= htmlspecialchars($_SESSION['user_name']) ?></small>
            </div>
            <div class="admin-actions">
                <a href="check_balance.php" class="btn-balance">
                    <i class="fas fa-eye"></i> Voir mon solde
                </a>
                <a href="../index.php"><i class="fas fa-home"></i> Voir le site</a>
            </div>
        </div>
    </div>

    <div class="admin-container">
        <div class="tabs">
            <a href="?tab=dashboard" class="tab <?= $tab == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="?tab=transactions" class="tab <?= $tab == 'transactions' ? 'active' : '' ?>"><i class="fas fa-list"></i> Transactions</a>
            <a href="?tab=services" class="tab <?= $tab == 'services' ? 'active' : '' ?>"><i class="fas fa-box"></i> Services</a>
            <a href="?tab=clients" class="tab <?= $tab == 'clients' ? 'active' : '' ?>"><i class="fas fa-users"></i> Clients</a>
            <a href="?tab=settings" class="tab <?= $tab == 'settings' ? 'active' : '' ?>"><i class="fas fa-cog"></i> Paramètres</a>
        </div>

        <!-- Dashboard -->
        <?php if ($tab == 'dashboard'): ?>
        <div class="stats-grid">
            <div class="stat-card"><i class="fas fa-users"></i><div class="value"><?= number_format($totalClients) ?></div><div>Clients</div></div>
            <div class="stat-card"><i class="fas fa-exchange-alt"></i><div class="value"><?= number_format($totalTransactions) ?></div><div>Transactions</div></div>
            <div class="stat-card"><i class="fas fa-money-bill-wave"></i><div class="value"><?= formatPrice($totalVentes) ?></div><div>CA total</div></div>
            <div class="stat-card"><i class="fas fa-calendar-day"></i><div class="value"><?= formatPrice($todayVentes) ?></div><div>Aujourd'hui</div></div>
        </div>
        
        <div class="card">
            <div class="card-header"><h3>Dernières transactions</h3><a href="?tab=transactions" class="btn-secondary">Voir tout</a></div>
            <div class="card-body">
                <div class="table-responsive">
                      <table width="100%" border="0" cellpadding="8" style="border-collapse:collapse;">
                        <thead style="background:#f5f5f5;">
                              <tr><th>Date</th><th>Client</th><th>Montant</th><th>Méthode</th><th>Code</th><th>Statut</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($transactions, 0, 10) as $t): ?>
                              <tr>
                                <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                                <td><?= htmlspecialchars($t['name']) ?></td>
                                <td><strong><?= formatPrice($t['total']) ?></strong></td>
                                <td><span class="badge badge-<?= $t['method'] ?>"><?= $t['method'] == 'airtel_money' ? 'Airtel Money' : 'Espèces' ?></span></td>
                                <td><code><?= $t['recharge_code'] ?></code></td>
                                <td class="status-<?= $t['status'] ?>"><?= $t['status'] == 'completed' ? '✅ Complété' : '⏳ En attente' ?></td>
                              </tr>
                            <?php endforeach; ?>
                        </tbody>
                      </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Transactions -->
        <?php if ($tab == 'transactions'): ?>
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Toutes les transactions</h3>
                <button onclick="exportTransactions()" class="btn-secondary">
                    <i class="fas fa-download"></i> Exporter CSV
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="admin-table" id="transactions-table" width="100%" border="0" cellpadding="8" style="border-collapse:collapse;">
                        <thead style="background:#f5f5f5;">
                              <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Téléphone</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Code</th>
                                <th>Statut</th>
                                <th>Actions</th>
                              </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $t): ?>
                              <tr>
                                <td>#<?= $t['id'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                                <td><?= htmlspecialchars($t['name']) ?></td>
                                <td><?= htmlspecialchars($t['phone']) ?></td>
                                <td><strong><?= formatPrice($t['total']) ?></strong></td>
                                <td>
                                    <span style="background:<?= $t['method'] == 'airtel_money' ? '#17a2b8' : '#6c757d' ?>; color:white; padding:3px 8px; border-radius:15px; font-size:11px;">
                                        <?= $t['method'] == 'airtel_money' ? '📱 Airtel Money' : '💰 Espèces' ?>
                                    </span>
                                </td>
                                <td><code><?= $t['recharge_code'] ?></code></td>
                                <td style="color:<?= $t['status'] == 'completed' ? '#28a745' : '#ffc107' ?>; font-weight:bold;">
                                    <?= $t['status'] == 'completed' ? '✅ Complété' : '⏳ En attente' ?>
                                </td>
                                <td style="white-space: nowrap;">
                                    <!-- Bouton SUPPRIMER -->
                                    <form method="POST" style="display:inline-block; margin:0 2px;" onsubmit="return confirm('⚠️ Supprimer définitivement la transaction #<?= $t['id'] ?> ? Cette action est irréversible !')">
                                        <input type="hidden" name="action" value="delete_transaction">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <button type="submit" style="background:#dc3545; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                    
                                    <!-- Bouton VALIDER (si en attente) -->
                                    <?php if ($t['status'] == 'pending'): ?>
                                    <form method="POST" style="display:inline-block; margin:0 2px;" onsubmit="return confirm('Valider cette transaction ?')">
                                        <input type="hidden" name="action" value="complete_transaction">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <button type="submit" style="background:#28a745; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">
                                            <i class="fas fa-check"></i> Valider
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    
                                    <!-- Bouton VOIR DÉTAILS -->
                                    <button onclick="viewTransaction(<?= htmlspecialchars(json_encode($t)) ?>)" style="background:#17a2b8; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">
                                        <i class="fas fa-eye"></i> Voir
                                    </button>
                                </td>
                              </tr>
                            <?php endforeach; ?>
                            <?php if (empty($transactions)): ?>
                              <tr>
                                <td colspan="9" style="text-align: center; padding: 20px;">Aucune transaction trouvée</td>
                              </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
        function exportTransactions() {
            let csv = [];
            let rows = document.querySelectorAll('#transactions-table tr');
            
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll('th, td');
                for (let j = 0; j < cols.length - 1; j++) {
                    row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
                }
                csv.push(row.join(','));
            }
            
            let blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
            let link = document.createElement('a');
            let url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'transactions_' + new Date().toISOString().split('T')[0] + '.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function viewTransaction(transaction) {
            let items = '';
            if (transaction.items) {
                try {
                    let itemsList = JSON.parse(transaction.items);
                    itemsList.forEach(item => {
                        items += `<div style="display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px solid #eee;"><span>${item.name}</span><span>${item.quantity} x ${item.price} FCFA</span></div>`;
                    });
                } catch(e) {}
            }
            
            let modalHtml = `
                <div id="transactionModal" style="display:flex; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; justify-content:center; align-items:center;">
                    <div style="background:white; border-radius:15px; max-width:500px; width:90%; padding:1.5rem; max-height:80vh; overflow-y:auto;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:1rem;">
                            <h3>Détails de la transaction #${transaction.id}</h3>
                            <button onclick="document.getElementById('transactionModal').remove()" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button>
                        </div>
                        <div style="padding:5px 0;"><strong>Date:</strong> ${new Date(transaction.created_at).toLocaleString()}</div>
                        <div style="padding:5px 0;"><strong>Client:</strong> ${transaction.name}</div>
                        <div style="padding:5px 0;"><strong>Téléphone:</strong> ${transaction.phone}</div>
                        <div style="padding:5px 0;"><strong>Montant:</strong> ${formatPrice(transaction.total)}</div>
                        <div style="padding:5px 0;"><strong>Méthode:</strong> ${transaction.method == 'airtel_money' ? 'Airtel Money' : 'Espèces'}</div>
                        <div style="padding:5px 0;"><strong>Code:</strong> <code>${transaction.recharge_code}</code></div>
                        <div style="padding:5px 0;"><strong>Statut:</strong> ${transaction.status == 'completed' ? '✅ Complété' : '⏳ En attente'}</div>
                        ${items ? `<div style="margin-top:10px;"><strong>Articles:</strong></div><div style="background:#f8f9fa; padding:10px; border-radius:8px; margin-top:5px;">${items}</div>` : ''}
                        <button onclick="document.getElementById('transactionModal').remove()" style="background:#e60012; color:white; border:none; padding:10px 20px; border-radius:5px; margin-top:15px; cursor:pointer;">Fermer</button>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }

        function formatPrice(price) {
            return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
        }
        </script>
        <?php endif; ?>
        
        <!-- Services -->
        <?php if ($tab == 'services'): ?>
        <div class="card">
            <div class="card-header"><h3>Ajouter un service</h3></div>
            <div class="card-body">
                <form method="POST" class="form-grid">
                    <input type="hidden" name="action" value="add_service">
                    <div class="form-group"><label>Nom</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>Prix (FCFA)</label><input type="number" name="price" required></div>
                    <div class="form-group"><label>Catégorie</label><select name="category"><option value="recharge">Recharge</option><option value="internet">Internet</option><option value="forfait">Forfait</option></select></div>
                    <div class="form-group"><label>Icône</label><select name="icon"><option value="fa-mobile-alt">📱 Mobile</option><option value="fa-wifi">🌐 Internet</option><option value="fa-calendar-alt">📆 Forfait</option></select></div>
                    <div class="form-group full-width"><label>Description</label><textarea name="description" rows="2"></textarea></div>
                    <div class="form-group"><label><input type="checkbox" name="popular"> Populaire</label></div>
                    <div><button class="btn-primary">Ajouter</button></div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Liste des services</h3></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table width="100%" border="0" cellpadding="8" style="border-collapse:collapse;">
                        <thead style="background:#f5f5f5;">
                              <tr><th>Nom</th><th>Prix</th><th>Catégorie</th><th>Populaire</th><th>Actif</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $s): ?>
                              <tr>
                                <td><i class="fas <?= $s['icon'] ?>"></i> <?= htmlspecialchars($s['name']) ?></td>
                                <td><?= formatPrice($s['price']) ?></td>
                                <td><?= $s['category'] ?></td>
                                <td><?= $s['popular'] ? '⭐' : '-' ?></td>
                                <td><?= $s['active'] ? '✅' : '❌' ?></td>
                                <td class="action-buttons">
                                    <button class="btn-secondary" onclick="editService(<?= htmlspecialchars(json_encode($s)) ?>)">Modifier</button>
                                    <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer ?')">
                                        <input type="hidden" name="action" value="delete_service">
                                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                        <button class="btn-danger">Supprimer</button>
                                    </form>
                                </td>
                              </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Clients -->
        <?php if ($tab == 'clients'): ?>
        <div class="card">
            <div class="card-header"><h3>Liste des clients</h3></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table width="100%" border="0" cellpadding="8" style="border-collapse:collapse;">
                        <thead style="background:#f5f5f5;">
                              <tr><th>ID</th><th>Nom</th><th>Téléphone</th><th>Email</th><th>Inscrit le</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                              <tr>
                                <td>#<?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['name']) ?></td>
                                <td><?= htmlspecialchars($u['phone']) ?></td>
                                <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                              </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Paramètres -->
        <?php if ($tab == 'settings'): ?>
        <div class="card">
            <div class="card-header"><h3>Informations générales</h3></div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="save_settings">
                    <div class="form-grid">
                        <div class="form-group"><label>Nom du site</label><input type="text" name="setting_site_name" value="<?= htmlspecialchars($settings['site_name'] ?? 'Point Airtel Tchad') ?>"></div>
                        <div class="form-group"><label>Téléphone</label><input type="text" name="setting_site_phone" value="<?= htmlspecialchars($settings['site_phone'] ?? '+235 60 34 95 94') ?>"></div>
                        <div class="form-group"><label>WhatsApp</label><input type="text" name="setting_site_whatsapp" value="<?= htmlspecialchars($settings['site_whatsapp'] ?? '+235 60 34 95 94') ?>"></div>
                        <div class="form-group"><label>Email</label><input type="email" name="setting_site_email" value="<?= htmlspecialchars($settings['site_email'] ?? 'contact@airteltchad.com') ?>"></div>
                        <div class="form-group"><label>Adresse</label><input type="text" name="setting_site_address" value="<?= htmlspecialchars($settings['site_address'] ?? "N'Djamena, Tchad") ?>"></div>
                    </div>
                    <button class="btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function editService(service) {
            const newName = prompt("Nouveau nom :", service.name);
            if (newName) {
                const newPrice = prompt("Nouveau prix :", service.price);
                if (newPrice) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.innerHTML = `
                        <input type="hidden" name="action" value="edit_service">
                        <input type="hidden" name="id" value="${service.id}">
                        <input type="hidden" name="name" value="${newName}">
                        <input type="hidden" name="price" value="${newPrice}">
                        <input type="hidden" name="category" value="${service.category}">
                        <input type="hidden" name="icon" value="${service.icon}">
                        <input type="hidden" name="description" value="${service.description}">
                        <input type="checkbox" name="popular" ${service.popular ? 'checked' : ''}>
                        <input type="checkbox" name="active" ${service.active ? 'checked' : ''}>
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        }
    </script>
</body>
</html>