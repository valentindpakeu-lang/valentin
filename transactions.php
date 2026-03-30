<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$page_title = 'Gestion des transactions';

// Filtres
$status = $_GET['status'] ?? '';
$method = $_GET['method'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

global $pdo;
$query = "SELECT * FROM transactions WHERE 1=1";
$params = [];

if ($status && $status != 'all') {
    $query .= " AND status = ?";
    $params[] = $status;
}
if ($method && $method != 'all') {
    $query .= " AND method = ?";
    $params[] = $method;
}
if ($date_from) {
    $query .= " AND DATE(created_at) >= ?";
    $params[] = $date_from;
}
if ($date_to) {
    $query .= " AND DATE(created_at) <= ?";
    $params[] = $date_to;
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// Statistiques
$total_amount = array_sum(array_column($transactions, 'total'));
$total_count = count($transactions);

ob_start();
?>

<div class="admin-header">
    <div class="container">
        <h1><i class="fas fa-list-alt"></i> Gestion des transactions</h1>
        <p>Consultez et gérez toutes les transactions</p>
    </div>
</div>

<div class="admin-container">
    <div class="admin-nav">
        <a href="index.php" class="admin-nav-item">
            <i class="fas fa-chart-line"></i> Tableau de bord
        </a>
        <a href="transactions.php" class="admin-nav-item active">
            <i class="fas fa-list-alt"></i> Transactions
        </a>
        <a href="services.php" class="admin-nav-item">
            <i class="fas fa-box"></i> Services
        </a>
        <a href="clients.php" class="admin-nav-item">
            <i class="fas fa-users"></i> Clients
        </a>
        <a href="parametres.php" class="admin-nav-item">
            <i class="fas fa-cog"></i> Paramètres
        </a>
    </div>
    
    <div class="stats-row">
        <div class="stat-mini">
            <span class="stat-mini-label">Total transactions</span>
            <span class="stat-mini-value"><?php echo $total_count; ?></span>
        </div>
        <div class="stat-mini">
            <span class="stat-mini-label">Montant total</span>
            <span class="stat-mini-value"><?php echo formatPrice($total_amount); ?></span>
        </div>
        <div class="stat-mini">
            <span class="stat-mini-label">Airtel Money</span>
            <span class="stat-mini-value">
                <?php
                $airtelCount = array_filter($transactions, fn($t) => $t['method'] == 'airtel_money');
                echo count($airtelCount);
                ?>
            </span>
        </div>
        <div class="stat-mini">
            <span class="stat-mini-label">Espèces</span>
            <span class="stat-mini-value">
                <?php
                $cashCount = array_filter($transactions, fn($t) => $t['method'] == 'cash');
                echo count($cashCount);
                ?>
            </span>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-filter"></i> Filtres</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="filter-form">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Statut</label>
                        <select name="status">
                            <option value="all">Tous</option>
                            <option value="completed" <?php echo $status == 'completed' ? 'selected' : ''; ?>>Complétés</option>
                            <option value="pending" <?php echo $status == 'pending' ? 'selected' : ''; ?>>En attente</option>
                            <option value="failed" <?php echo $status == 'failed' ? 'selected' : ''; ?>>Échoués</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Méthode</label>
                        <select name="method">
                            <option value="all">Toutes</option>
                            <option value="airtel_money" <?php echo $method == 'airtel_money' ? 'selected' : ''; ?>>Airtel Money</option>
                            <option value="cash" <?php echo $method == 'cash' ? 'selected' : ''; ?>>Espèces</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Date début</label>
                        <input type="date" name="date_from" value="<?php echo $date_from; ?>">
                    </div>
                    <div class="filter-group">
                        <label>Date fin</label>
                        <input type="date" name="date_to" value="<?php echo $date_to; ?>">
                    </div>
                    <div class="filter-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn-primary">Filtrer</button>
                        <a href="transactions.php" class="btn-secondary">Réinitialiser</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-list"></i> Liste des transactions</h3>
            <button onclick="exportToCSV()" class="btn-secondary">
                <i class="fas fa-download"></i> Exporter CSV
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="admin-table" id="transactions-table">
                    <thead>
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
                        <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?php echo $transaction['id']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($transaction['created_at'])); ?></td>
                            <td><?php echo e($transaction['name']); ?></td>
                            <td><?php echo e($transaction['phone']); ?></td>
                            <td><strong><?php echo formatPrice($transaction['total']); ?></strong></td>
                            <td>
                                <span class="badge badge-<?php echo $transaction['method']; ?>">
                                    <?php echo $transaction['method'] == 'airtel_money' ? '📱 Airtel Money' : '💰 Espèces'; ?>
                                </span>
                            </td>
                            <td><code><?php echo $transaction['recharge_code']; ?></code></td>
                            <td>
                                <span class="status-badge status-<?php echo $transaction['status']; ?>">
                                    <?php echo $transaction['status'] == 'completed' ? '✅ Complété' : ($transaction['status'] == 'pending' ? '⏳ En attente' : '❌ Échoué'); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn-view" onclick="viewDetails(<?php echo htmlspecialchars(json_encode($transaction)); ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if ($transaction['status'] == 'pending'): ?>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Marquer cette transaction comme complétée ?')">
                                    <input type="hidden" name="action" value="complete">
                                    <input type="hidden" name="id" value="<?php echo $transaction['id']; ?>">
                                    <button type="submit" class="btn-success">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Aucune transaction trouvée</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal détails -->
<div id="detailsModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Détails de la transaction</h3>
            <button class="modal-close" onclick="closeDetailsModal()">&times;</button>
        </div>
        <div class="modal-body" id="details-content">
        </div>
    </div>
</div>

<style>
.stats-row {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}
.stat-mini {
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 10px;
    flex: 1;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.stat-mini-label {
    display: block;
    color: #6c757d;
    font-size: 0.9rem;
}
.stat-mini-value {
    display: block;
    font-size: 1.5rem;
    font-weight: bold;
    color: #1a1a2e;
}
.filter-form {
    padding: 0;
}
.filter-row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    align-items: flex-end;
}
.filter-group {
    flex: 1;
    min-width: 150px;
}
.filter-group label {
    display: block;
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
    color: #6c757d;
}
.filter-group select,
.filter-group input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 5px;
}
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.btn-view {
    background: #17a2b8;
    color: white;
    border: none;
    padding: 0.25rem 0.5rem;
    border-radius: 5px;
    cursor: pointer;
}
.btn-success {
    background: #28a745;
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
.detail-items {
    background: #f8f9fa;
    padding: 0.75rem;
    border-radius: 8px;
    margin-top: 0.5rem;
}
</style>

<script>
function viewDetails(transaction) {
    let itemsHtml = '';
    if (transaction.items) {
        const items = JSON.parse(transaction.items);
        items.forEach(item => {
            itemsHtml += `<div class="detail-row"><span>${item.name}</span><span>${item.quantity} x ${item.price} FCFA</span></div>`;
        });
    }
    
    const content = `
        <div class="detail-row"><strong>ID:</strong> <span>#${transaction.id}</span></div>
        <div class="detail-row"><strong>Date:</strong> <span>${new Date(transaction.created_at).toLocaleString()}</span></div>
        <div class="detail-row"><strong>Client:</strong> <span>${transaction.name}</span></div>
        <div class="detail-row"><strong>Téléphone:</strong> <span>${transaction.phone}</span></div>
        <div class="detail-row"><strong>Montant:</strong> <span>${formatPrice(transaction.total)}</span></div>
        <div class="detail-row"><strong>Méthode:</strong> <span>${transaction.method == 'airtel_money' ? 'Airtel Money' : 'Espèces'}</span></div>
        <div class="detail-row"><strong>Code:</strong> <span><code>${transaction.recharge_code}</code></span></div>
        <div class="detail-row"><strong>Statut:</strong> <span>${transaction.status == 'completed' ? '✅ Complété' : (transaction.status == 'pending' ? '⏳ En attente' : '❌ Échoué')}</span></div>
        <div class="detail-row"><strong>Articles:</strong></div>
        <div class="detail-items">${itemsHtml || '<p>Aucun détail</p>'}</div>
    `;
    
    document.getElementById('details-content').innerHTML = content;
    document.getElementById('detailsModal').style.display = 'flex';
}

function closeDetailsModal() {
    document.getElementById('detailsModal').style.display = 'none';
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
}

function exportToCSV() {
    const table = document.getElementById('transactions-table');
    const rows = table.querySelectorAll('tr');
    let csv = [];
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('th, td');
        const rowData = Array.from(cells).map(cell => {
            let text = cell.innerText.trim();
            // Nettoyer les caractères spéciaux
            text = text.replace(/[📱💰✅⏳❌]/g, '');
            return '"' + text.replace(/"/g, '""') + '"';
        }).join(',');
        csv.push(rowData);
    });
    
    const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'transactions_' + new Date().toISOString().split('T')[0] + '.csv');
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