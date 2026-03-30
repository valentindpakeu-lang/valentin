<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$page_title = 'Paramètres';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'save') {
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'setting_') === 0) {
                $settingKey = substr($key, 8);
                updateSetting($settingKey, $value);
            }
        }
        setFlash('success', 'Paramètres enregistrés avec succès');
        redirect('admin/parametres.php');
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'test_sms') {
        $phone = $_POST['test_phone'] ?? '';
        $message = "Test de notification de votre point Airtel Tchad. Si vous recevez ce message, votre système SMS fonctionne correctement.";
        if (sendSMS($phone, $message)) {
            setFlash('success', 'SMS de test envoyé avec succès');
        } else {
            setFlash('error', 'Erreur lors de l\'envoi du SMS');
        }
        redirect('admin/parametres.php');
    }
}

$settings = getAllSettings();
?>

<div class="admin-header">
    <div class="container">
        <h1><i class="fas fa-cog"></i> Paramètres</h1>
        <p>Configurez votre point de vente</p>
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
        <a href="clients.php" class="admin-nav-item">
            <i class="fas fa-users"></i> Clients
        </a>
        <a href="parametres.php" class="admin-nav-item active">
            <i class="fas fa-cog"></i> Paramètres
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-store"></i> Informations générales</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nom du site</label>
                        <input type="text" name="setting_site_name" value="<?php echo e($settings['site_name'] ?? 'Point Airtel Tchad'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="setting_site_phone" value="<?php echo e($settings['site_phone'] ?? '+235 XX XX XX XX'); ?>">
                    </div>
                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" name="setting_site_whatsapp" value="<?php echo e($settings['site_whatsapp'] ?? '+235 XX XX XX XX'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="setting_site_email" value="<?php echo e($settings['site_email'] ?? 'contact@airteltchad.com'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="setting_site_address" value="<?php echo e($settings['site_address'] ?? "N'Djamena, Tchad"); ?>">
                    </div>
                    <div class="form-group full-width">
                        <label>Horaires</label>
                        <textarea name="setting_site_hours" rows="3"><?php echo e($settings['site_hours'] ?? "Lundi - Vendredi: 8h - 20h\nSamedi: 9h - 18h\nDimanche: 10h - 14h"); ?></textarea>
                    </div>
                </div>
                <button type="submit" class="btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-mobile-alt"></i> Airtel Money</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Activer Airtel Money</label>
                        <select name="setting_airtel_money_active">
                            <option value="1" <?php echo ($settings['airtel_money_active'] ?? '1') == '1' ? 'selected' : ''; ?>>Activé</option>
                            <option value="0" <?php echo ($settings['airtel_money_active'] ?? '1') == '0' ? 'selected' : ''; ?>>Désactivé</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>API Key (si disponible)</label>
                        <input type="text" name="setting_airtel_api_key" value="<?php echo e($settings['airtel_api_key'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>API Secret</label>
                        <input type="password" name="setting_airtel_api_secret" value="<?php echo e($settings['airtel_api_secret'] ?? ''); ?>">
                    </div>
                </div>
                <button type="submit" class="btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-envelope"></i> Notifications</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <div class="form-group">
                    <label>Envoyer un SMS après chaque transaction</label>
                    <select name="setting_sms_notification">
                        <option value="1" <?php echo ($settings['sms_notification'] ?? '1') == '1' ? 'selected' : ''; ?>>Oui</option>
                        <option value="0" <?php echo ($settings['sms_notification'] ?? '1') == '0' ? 'selected' : ''; ?>>Non</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Envoyer un email de confirmation</label>
                    <select name="setting_email_notification">
                        <option value="1" <?php echo ($settings['email_notification'] ?? '1') == '1' ? 'selected' : ''; ?>>Oui</option>
                        <option value="0" <?php echo ($settings['email_notification'] ?? '1') == '0' ? 'selected' : ''; ?>>Non</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-tools"></i> Maintenance</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <div class="form-group">
                    <label>Mode maintenance</label>
                    <select name="setting_maintenance_mode">
                        <option value="0" <?php echo ($settings['maintenance_mode'] ?? '0') == '0' ? 'selected' : ''; ?>>Site actif</option>
                        <option value="1" <?php echo ($settings['maintenance_mode'] ?? '0') == '1' ? 'selected' : ''; ?>>Site en maintenance</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-chart-line"></i> Export des données</h3>
        </div>
        <div class="card-body">
            <div class="button-group">
                <button onclick="exportData('transactions')" class="btn-secondary">
                    <i class="fas fa-download"></i> Exporter les transactions
                </button>
                <button onclick="exportData('clients')" class="btn-secondary">
                    <i class="fas fa-download"></i> Exporter les clients
                </button>
                <button onclick="exportData('services')" class="btn-secondary">
                    <i class="fas fa-download"></i> Exporter les services
                </button>
                <button onclick="exportAllData()" class="btn-primary">
                    <i class="fas fa-database"></i> Exporter toutes les données
                </button>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-envelope"></i> Test de notification</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="test_sms">
                <div class="form-group">
                    <label>Numéro de test</label>
                    <input type="tel" name="test_phone" placeholder="Ex: 66123456" required>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Envoyer un SMS de test
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.button-group {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}
</style>

<script>
function exportData(type) {
    window.location.href = `export.php?type=${type}`;
}

function exportAllData() {
    if (confirm('Exporter toutes les données ? Cela inclut les transactions, clients et services.')) {
        window.location.href = 'export.php?type=all';
    }
}
</script>

<?php
$content = ob_get_clean();
require_once 'includes/admin-header.php';
echo $content;
require_once 'includes/admin-footer.php';
?>