<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$page_title = 'Gestion des services';

// Ajouter un service
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $category = $_POST['category'] ?? 'recharge';
        $icon = $_POST['icon'] ?? 'fa-mobile-alt';
        $popular = isset($_POST['popular']) ? 1 : 0;
        
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO services (name, description, price, category, icon, popular) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $category, $icon, $popular]);
        setFlash('success', 'Service ajouté avec succès');
        redirect('admin/services.php');
    }
    
    if ($_POST['action'] === 'edit') {
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $category = $_POST['category'] ?? 'recharge';
        $icon = $_POST['icon'] ?? 'fa-mobile-alt';
        $popular = isset($_POST['popular']) ? 1 : 0;
        $active = isset($_POST['active']) ? 1 : 0;
        
        global $pdo;
        $stmt = $pdo->prepare("UPDATE services SET name=?, description=?, price=?, category=?, icon=?, popular=?, active=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $category, $icon, $popular, $active, $id]);
        setFlash('success', 'Service modifié avec succès');
        redirect('admin/services.php');
    }
    
    if ($_POST['action'] === 'delete') {
        $id = $_POST['id'] ?? 0;
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM services WHERE id=?");
        $stmt->execute([$id]);
        setFlash('success', 'Service supprimé avec succès');
        redirect('admin/services.php');
    }
}

$services = getAllServices();

ob_start();
?>

<div class="admin-header">
    <div class="container">
        <h1><i class="fas fa-box"></i> Gestion des services</h1>
        <p>Ajoutez, modifiez ou supprimez les services Airtel</p>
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
        <a href="services.php" class="admin-nav-item active">
            <i class="fas fa-box"></i> Services
        </a>
        <a href="clients.php" class="admin-nav-item">
            <i class="fas fa-users"></i> Clients
        </a>
        <a href="parametres.php" class="admin-nav-item">
            <i class="fas fa-cog"></i> Paramètres
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-plus-circle"></i> Ajouter un service</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nom du service *</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Prix (FCFA) *</label>
                        <input type="number" name="price" step="100" required>
                    </div>
                    <div class="form-group">
                        <label>Catégorie</label>
                        <select name="category">
                            <option value="recharge">Recharge</option>
                            <option value="internet">Internet</option>
                            <option value="forfait">Forfait</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Icône</label>
                        <select name="icon">
                            <option value="fa-mobile-alt">📱 Mobile</option>
                            <option value="fa-wifi">🌐 Internet</option>
                            <option value="fa-users">👥 Social</option>
                            <option value="fa-calendar-week">📅 Semaine</option>
                            <option value="fa-calendar-alt">📆 Mois</option>
                            <option value="fa-heart">❤️ Famille</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label>Description</label>
                        <textarea name="description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="popular"> Service populaire
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn-primary">Ajouter le service</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-list"></i> Liste des services</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Catégorie</th>
                            <th>Populaire</th>
                            <th>Actif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service): ?>
                        <tr>
                            <td><?php echo $service['id']; ?></td>
                            <td>
                                <i class="fas <?php echo $service['icon']; ?>"></i>
                                <?php echo e($service['name']); ?>
                            </td>
                            <td><?php echo formatPrice($service['price']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $service['category']; ?>">
                                    <?php echo $service['category'] == 'recharge' ? 'Recharge' : ($service['category'] == 'internet' ? 'Internet' : 'Forfait'); ?>
                                </span>
                            </td>
                            <td><?php echo $service['popular'] ? '⭐ Oui' : 'Non'; ?></td>
                            <td><?php echo $service['active'] ? '✅ Actif' : '❌ Inactif'; ?></td>
                            <td>
                                <button class="btn-edit" onclick="editService(<?php echo htmlspecialchars(json_encode($service)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer ce service ?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                                    <button type="submit" class="btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'édition -->
<div id="editModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Modifier le service</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="" id="editForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nom du service *</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Prix (FCFA) *</label>
                    <input type="number" name="price" id="edit_price" step="100" required>
                </div>
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="category" id="edit_category">
                        <option value="recharge">Recharge</option>
                        <option value="internet">Internet</option>
                        <option value="forfait">Forfait</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Icône</label>
                    <select name="icon" id="edit_icon">
                        <option value="fa-mobile-alt">📱 Mobile</option>
                        <option value="fa-wifi">🌐 Internet</option>
                        <option value="fa-users">👥 Social</option>
                        <option value="fa-calendar-week">📅 Semaine</option>
                        <option value="fa-calendar-alt">📆 Mois</option>
                        <option value="fa-heart">❤️ Famille</option>
                    </select>
                </div>
                <div class="form-group full-width">
                    <label>Description</label>
                    <textarea name="description" id="edit_description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="popular" id="edit_popular"> Service populaire
                    </label>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="active" id="edit_active"> Actif
                    </label>
                </div>
            </div>
            <button type="submit" class="btn-primary">Enregistrer les modifications</button>
        </form>
    </div>
</div>

<style>
.card {
    background: white;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}
.card-header {
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-bottom: 1px solid #eee;
}
.card-header h3 {
    margin: 0;
}
.card-body {
    padding: 1.5rem;
}
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}
.form-group.full-width {
    grid-column: 1 / -1;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-family: inherit;
}
.btn-edit, .btn-delete {
    padding: 0.25rem 0.5rem;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin: 0 0.25rem;
}
.btn-edit {
    background: #ffc107;
    color: #333;
}
.btn-delete {
    background: #dc3545;
    color: white;
}
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}
.modal-content {
    background: white;
    border-radius: 15px;
    max-width: 600px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #eee;
}
.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
}
.badge-recharge { background: #e3f2fd; color: #1976d2; }
.badge-internet { background: #e8f5e9; color: #2e7d32; }
.badge-forfait { background: #fce4ec; color: #c2185b; }
</style>

<script>
function editService(service) {
    document.getElementById('edit_id').value = service.id;
    document.getElementById('edit_name').value = service.name;
    document.getElementById('edit_price').value = service.price;
    document.getElementById('edit_category').value = service.category;
    document.getElementById('edit_icon').value = service.icon;
    document.getElementById('edit_description').value = service.description;
    document.getElementById('edit_popular').checked = service.popular == 1;
    document.getElementById('edit_active').checked = service.active == 1;
    document.getElementById('editModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>

<?php
$content = ob_get_clean();
require_once 'includes/admin-header.php';
echo $content;
require_once 'includes/admin-footer.php';
?>