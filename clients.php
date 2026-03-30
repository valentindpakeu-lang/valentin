<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$page_title = 'Gestion des clients';

global $pdo;

// Récupérer tous les clients
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");
$clients = $stmt->fetchAll();

// Récupérer les statistiques par client
$clientStats = [];
foreach ($clients as $client) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total_transactions, SUM(total) as total_spent FROM transactions WHERE user_id = ? OR phone = ? AND status = 'completed'");
    $stmt->execute([$client['id'], $client['phone']]);
    $stats = $stmt->fetch();
    $clientStats[$client['id']] = $stats;
}

ob_start();
?>

<div class="admin-header">
    <div class="container">
        <h1><i class="fas fa-users"></i> Gestion des clients</h1>
        <p>Consultez la liste de tous vos clients</p>
    </div>
</div>

<div class="admin-container">
    <div class="admin-nav">
        <a href="index.php" class="admin-nav-item">
            <i class="fas fa-chart-line"></i> Tableau de bord
        </a>
        <a href="transactions.php" class="admin-nav-item">
            <i class="fas fa-list-alt"></i> Transactions
        </a>
        <a href="services.php" class="admin-nav-item">
            <i class="fas fa-box"></i> Services
        </a>
        <a href="clients.php" class="admin-nav-item active">
            <i class="fas fa-users"></i> Clients
        </a>
        <a href="parametres.php" class="admin-nav-item">
            <i class="fas fa-cog"></i> Paramètres
        </a>
    </div>
    
    <div class="stats-row">
        <div class="stat-mini">
            <span class="stat-mini-label">Total clients</span>
            <span class="stat-mini-value"><?php echo count($clients); ?></span>
        </div>
        <div class="stat-mini">
            <span class="stat-mini-label">Avec email</span>
            <span class="stat-mini-value">
                <?php echo count(array_filter($clients, fn($c) => !empty($c['email']))); ?>
            </span>
        </div>
        <div class="stat-mini">
            <span class="stat-mini-label">Clients actifs</span>
            <span class="stat-mini-value">
                <?php
                $activeClients = array_filter($clients, function($c) use ($clientStats) {
                    return ($clientStats[$c['id']]['total_transactions'] ?? 0) > 0;
                });
                echo count($activeClients);
                ?>
            </span>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-list"></i> Liste des clients</h3>
            <button onclick="exportToCSV()" class="btn-secondary">
                <i class="fas fa-download"></i> Exporter CSV
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="admin-table" id="clients-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Téléphone</th>
                            <th>Email</th>
                            <th>Date inscription</th>
                            <th>Transactions</th>
                            <th>Total dépensé</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                        <?php $stats = $clientStats[$client['id']] ?? ['total_transactions' => 0, 'total_spent' => 0]; ?>
                        <tr>
                            <td><?php echo $client['id']; ?></td>
                            <td><?php echo e($client['name']); ?></td>
                            <td><?php echo e($client['phone']); ?></td>
                            <td><?php echo e($client['email'] ?: '-'); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($client['created_at'])); ?></td>
                            <td><?php echo $stats['total_transactions']; ?></td>
                            <td><?php echo formatPrice($stats['total_spent']); ?></td>
                            <td>
                                <button class="btn-view" onclick="viewClient(<?php echo htmlspecialchars(json_encode($client)); ?>, <?php echo htmlspecialchars(json_encode($stats)); ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn-contact" onclick="contactClient('<?php echo e($client['phone']); ?>', '<?php echo e($client['name']); ?>')">
                                    <i class="fas fa-envelope"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($clients)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">Aucun client</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal détails client -->
<div id="clientModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Détails du client</h3>
            <button class="modal-close" onclick="closeClientModal()">&times;</button>
        </div>
        <div class="modal-body" id="client-details">
        </div>
    </div>
</div>

<!-- Modal contact -->
<div id="contactModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Contacter le client</h3>
            <button class="modal-close" onclick="closeContactModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="contactForm" method="POST" action="">
                <div class="form-group">
                    <label>Numéro WhatsApp</label>
                    <input type="text" id="contact_phone" readonly style="background:#f0f0f0;">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea id="contact_message" rows="4" placeholder="Votre message..." required></textarea>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fab fa-whatsapp"></i> Envoyer via WhatsApp
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.btn-contact {
    background: #25d366;
    color: white;
    border: none;
    padding: 0.25rem 0.5rem;
    border-radius: 5px;
    cursor: pointer;
}
.modal-body {
    padding: 1.5rem;
}
.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #eee;
}
</style>

<script>
function viewClient(client, stats) {
    const content = `
        <div class="detail-row"><strong>ID:</strong> <span>#${client.id}</span></div>
        <div class="detail-row"><strong>Nom:</strong> <span>${client.name}</span></div>
        <div class="detail-row"><strong>Téléphone:</strong> <span>${client.phone}</span></div>
        <div class="detail-row"><strong>Email:</strong> <span>${client.email || '-'}</span></div>
        <div class="detail-row"><strong>Date inscription:</strong> <span>${new Date(client.created_at).toLocaleDateString()}</span></div>
        <div class="detail-row"><strong>Total transactions:</strong> <span>${stats.total_transactions}</span></div>
        <div class="detail-row"><strong>Total dépensé:</strong> <span>${formatPrice(stats.total_spent)}</span></div>
    `;
    document.getElementById('client-details').innerHTML = content;
    document.getElementById('clientModal').style.display = 'flex';
}

function closeClientModal() {
    document.getElementById('clientModal').style.display = 'none';
}

function contactClient(phone, name) {
    document.getElementById('contact_phone').value = phone;
    document.getElementById('contact_message').value = `Bonjour ${name}, nous avons une offre spéciale pour vous !`;
    document.getElementById('contactModal').style.display = 'flex';
}

function closeContactModal() {
    document.getElementById('contactModal').style.display = 'none';
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
}

document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const phone = document.getElementById('contact_phone').value;
    const message = encodeURIComponent(document.getElementById('contact_message').value);
    const whatsappUrl = `https://wa.me/${phone}?text=${message}`;
    window.open(whatsappUrl, '_blank');
    closeContactModal();
});

function exportToCSV() {
    const table = document.getElementById('clients-table');
    const rows = table.querySelectorAll('tr');
    let csv = [];
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('th, td');
        const rowData = Array.from(cells).map(cell => {
            let text = cell.innerText.trim();
            return '"' + text.replace(/"/g, '""') + '"';
        }).join(',');
        csv.push(rowData);
    });
    
    const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'clients_' + new Date().toISOString().split('T')[0] + '.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<?php
$content = ob_get_clean();
require_once 'includes/admin-header.php';
echo $content;
require_once 'includes/admin-footer.php';
?>