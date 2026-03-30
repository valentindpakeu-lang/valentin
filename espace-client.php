<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Mon Compte';

// Connexion
if (isset($_POST['login'])) {
    $phone = $_POST['phone'];
    $name = $_POST['name'];
    if (loginWithPhone($phone, $name)) {
        if (!isset($_SESSION['user_phone']) || empty($_SESSION['user_phone'])) {
            $_SESSION['user_phone'] = $phone;
        }
        setFlash('success', 'Bienvenue ' . $name . ' !');
        redirect('espace-client.php');
    } else {
        setFlash('error', 'Erreur de connexion');
        redirect('espace-client.php');
    }
}

// Déconnexion
if (isset($_GET['logout'])) {
    logoutUser();
}

// Recharger avec un code
if (isset($_POST['recharge_code'])) {
    $code = strtoupper(trim($_POST['code']));
    if (empty($code)) {
        setFlash('error', 'Veuillez entrer un code de recharge');
        redirect('espace-client.php');
    }
    try {
        $stmt = $pdo->prepare("SELECT * FROM recharge_codes WHERE code = ? AND is_used = 0");
        $stmt->execute([$code]);
        $recharge = $stmt->fetch();
        if ($recharge) {
            $stmt = $pdo->prepare("UPDATE recharge_codes SET is_used = 1, used_by = ?, used_at = NOW() WHERE id = ?");
            $stmt->execute([$_SESSION['user_id'], $recharge['id']]);
            $stmt = $pdo->prepare("UPDATE users SET wallet_balance = COALESCE(wallet_balance, 0) + ? WHERE id = ?");
            $stmt->execute([$recharge['amount'], $_SESSION['user_id']]);
            setFlash('success', 'Recharge de ' . formatPrice($recharge['amount']) . ' effectuée !');
        } else {
            setFlash('error', 'Code invalide ou déjà utilisé');
        }
    } catch (PDOException $e) {
        setFlash('error', 'Erreur système');
    }
    redirect('espace-client.php');
}

if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $userData = $stmt->fetch();
    $walletBalance = $userData['wallet_balance'] ?? 0;
    $transactions = getUserTransactions($_SESSION['user_id']);
}

ob_start();
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-user-circle"></i> Mon Espace Client</h1>
        <p class="subtitle">Gérez vos achats et votre portefeuille</p>
    </div>
</div>

<div class="client-container">
    <div class="container">
        <?php if (!isLoggedIn()): ?>
        <!-- Formulaire de connexion - Hauteur réduite + border-radius augmenté -->
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h2>Connexion</h2>
                <p>Accédez à votre compte</p>
            </div>
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Téléphone Airtel</label>
                    <input type="tel" name="phone" placeholder="66123456" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nom complet</label>
                    <input type="text" name="name" placeholder="Votre nom" required>
                </div>
                <button type="submit" name="login" class="btn-login">
                    <span>Se connecter</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>
        <?php else: ?>
        <!-- Info utilisateur compact -->
        <div class="user-info">
            <div class="user-greeting">
                <div class="avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div>
                    <h2><?= e($_SESSION['user_name']) ?></h2>
                    <p><i class="fas fa-phone"></i> <?= e($_SESSION['user_phone']) ?></p>
                </div>
            </div>
            <div class="wallet-card">
                <i class="fas fa-wallet"></i>
                <div>
                    <span class="wallet-label">Solde</span>
                    <span class="wallet-amount"><?= formatPrice($walletBalance) ?></span>
                </div>
            </div>
            <a href="?logout=1" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>

        <!-- Carte Envoyer crédit - Compact -->
        <div class="feature-card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-paper-plane"></i></div>
                <div>
                    <h3>Envoyer du crédit</h3>
                </div>
            </div>
            <form id="sendCreditForm" class="feature-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="tel" id="receiver_phone" placeholder="Numéro destinataire" required>
                    </div>
                    <div class="form-group">
                        <input type="number" id="send_amount" placeholder="Montant (FCFA)" required min="50" step="1">
                    </div>
                    <div class="form-group form-button">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-paper-plane"></i> Envoyer
                        </button>
                    </div>
                </div>
            </form>
            <div id="transferResult" style="display:none;"></div>
        </div>

        <!-- Carte Générer code USSD - Compact -->
        <div class="feature-card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-qrcode"></i></div>
                <div>
                    <h3>Code USSD</h3>
                </div>
            </div>
            <form id="generateCodeForm" class="feature-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="number" id="recharge_amount" placeholder="Montant (FCFA)" required min="50" step="1">
                    </div>
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" id="use_wallet"> 
                            <span>Portefeuille</span>
                        </label>
                    </div>
                    <div class="form-group form-button">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-qrcode"></i> Générer
                        </button>
                    </div>
                </div>
            </form>
            <div id="codeResult" style="display:none;"></div>
        </div>

        <!-- Carte Recharge - Compact -->
        <div class="feature-card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-gift"></i></div>
                <div>
                    <h3>Recharger</h3>
                </div>
            </div>
            <form method="POST" class="feature-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="code" placeholder="Code de recharge" required>
                    </div>
                    <div class="form-group form-button">
                        <button type="submit" name="recharge_code" class="btn-primary">
                            <i class="fas fa-redo-alt"></i> Recharger
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Historique compact -->
        <div class="history-card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-history"></i></div>
                <div>
                    <h3>Historique</h3>
                </div>
            </div>
            <div class="history-list">
                <?php if (empty($transactions)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucune transaction</p>
                </div>
                <?php else: ?>
                <?php foreach (array_slice($transactions, 0, 5) as $t): ?>
                <div class="history-item">
                    <div class="history-icon <?= $t['method'] == 'airtel_money' ? 'airtel' : 'cash' ?>">
                        <i class="fas <?= $t['method'] == 'airtel_money' ? 'fa-mobile-alt' : 'fa-money-bill-wave' ?>"></i>
                    </div>
                    <div class="history-details">
                        <div class="history-header">
                            <span class="history-date"><?= date('d/m/Y', strtotime($t['created_at'])) ?></span>
                            <span class="history-amount"><?= formatPrice($t['total']) ?></span>
                        </div>
                        <div class="history-info">
                            <span class="status-<?= $t['status'] ?>"><?= $t['status'] == 'completed' ? '✅' : '⏳' ?></span>
                            <span><?= $t['method'] == 'airtel_money' ? 'Airtel' : 'Espèces' ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* ========== IMAGE DE FOND ========== */
body {
    background-image: url('<?= SITE_URL ?>assets/images/airtel.png');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    position: relative;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(22, 68, 112, 0.66);
    z-index: -1;
}

/* ========== HEADER ========== */
.page-header {
    background: rgba(51, 44, 119, 0.4);
    backdrop-filter: blur(5px);
    color: white;
    padding: 30px 0 20px;
    margin-top: 70px;
    text-align: center;
}

.page-header h1 { font-size: 1.3rem; margin: 0; }
.page-header .subtitle { font-size: 0.75rem; margin: 5px 0 0; opacity: 0.8; }

.client-container { padding: 1rem 0; }

/* ========== FORMULAIRE CONNEXION ========== */
.login-card {
    max-width: 380px;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border-radius: 40px;
    padding: 1.2rem 1.5rem;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    border: 1px solid rgba(255,255,255,0.3);
}

.login-header {
    text-align: center;
    margin-bottom: 1rem;
}

.login-icon {
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #e60012, #ff6b00);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.8rem;
    box-shadow: 0 5px 12px rgba(230,0,18,0.3);
}

.login-icon i {
    font-size: 1.6rem;
    color: white;
}

.login-header h2 {
    color: #1a1a2e;
    font-size: 1.3rem;
    margin-bottom: 0.2rem;
    font-weight: 600;
}

.login-header p {
    color: #6c757d;
    font-size: 0.7rem;
}

.login-form .form-group {
    margin-bottom: 0.8rem;
}

.login-form .form-group label {
    display: block;
    margin-bottom: 0.3rem;
    font-weight: 500;
    color: #333;
    font-size: 0.7rem;
}

.login-form .form-group input {
    width: 100%;
    padding: 0.7rem 0.8rem;
    border: 1.5px solid #e9ecef;
    border-radius: 30px;
    font-size: 0.85rem;
    transition: all 0.3s;
    background: white;
}

.login-form .form-group input:focus {
    outline: none;
    border-color: #e60012;
    box-shadow: 0 0 0 2px rgba(230,0,18,0.1);
}

.btn-login {
    width: 100%;
    padding: 0.7rem;
    background: linear-gradient(135deg, #e60012, #b0000e);
    color: white;
    border: none;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 0.5rem;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(230,0,18,0.3);
}

/* ========== USER INFO ========== */
.user-info {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 0.8rem 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    flex-wrap: wrap;
    gap: 0.5rem;
    border: 1px solid rgba(255,255,255,0.2);
}

.user-greeting {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #e60012, #ff6b00);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar i {
    font-size: 1.3rem;
    color: white;
}

.user-greeting h2 {
    font-size: 0.9rem;
    margin: 0;
    color: #1a1a2e;
}

.user-greeting p {
    font-size: 0.65rem;
    margin: 0;
    color: #6c757d;
}

.wallet-card {
    background: linear-gradient(135deg, #e60012, #ff6b00);
    padding: 0.4rem 1rem;
    border-radius: 25px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: white;
}

.wallet-card i {
    font-size: 0.9rem;
}

.wallet-label {
    font-size: 0.6rem;
    opacity: 0.9;
}

.wallet-amount {
    font-size: 0.85rem;
    font-weight: bold;
}

.btn-logout {
    background: rgba(220, 53, 69, 0.9);
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 25px;
    text-decoration: none;
    font-size: 0.7rem;
    transition: all 0.3s;
}

.btn-logout:hover {
    background: #dc3545;
}

/* ========== FEATURE CARDS ========== */
.feature-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border-radius: 25px;
    padding: 0.8rem 1rem;
    margin-bottom: 0.8rem;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s;
}

.feature-card:hover {
    transform: translateY(-1px);
}

.card-header {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 0.6rem;
}

.card-icon {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #e60012, #ff6b00);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-icon i {
    font-size: 0.9rem;
    color: white;
}

.card-header h3 {
    font-size: 0.85rem;
    margin: 0;
    color: #1a1a2e;
    font-weight: 600;
}

.feature-form .form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
}

.feature-form .form-group {
    flex: 1;
    min-width: 120px;
    margin-bottom: 0;
}

.feature-form .form-group input {
    width: 100%;
    padding: 0.55rem 0.8rem;
    border: 1.5px solid #e9ecef;
    border-radius: 30px;
    font-size: 0.75rem;
    transition: all 0.3s;
}

.feature-form .form-group input:focus {
    outline: none;
    border-color: #e60012;
    box-shadow: 0 0 0 2px rgba(230,0,18,0.1);
}

.form-button {
    flex: 0 0 auto;
}

.checkbox-group {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
}

.checkbox-group label {
    display: flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    font-size: 0.7rem;
    color: #333;
}

.checkbox-group input {
    width: 14px;
    height: 14px;
    margin: 0;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #e60012, #b0000e);
    color: white;
    border: none;
    padding: 0.55rem 1rem;
    border-radius: 30px;
    font-weight: 600;
    font-size: 0.7rem;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(230,0,18,0.3);
}

/* ========== HISTORIQUE ========== */
.history-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border-radius: 25px;
    padding: 0.8rem 1rem;
    margin-top: 0.8rem;
    border: 1px solid rgba(255,255,255,0.2);
}

.history-list {
    margin-top: 0.5rem;
}

.empty-state {
    text-align: center;
    padding: 1rem;
    color: #6c757d;
}

.empty-state i {
    font-size: 1.5rem;
    margin-bottom: 0.3rem;
    opacity: 0.5;
}

.empty-state p {
    font-size: 0.7rem;
    margin: 0;
}

.history-item {
    display: flex;
    gap: 0.6rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.history-item:last-child {
    border-bottom: none;
}

.history-icon {
    width: 32px;
    height: 32px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.history-icon.airtel {
    background: linear-gradient(135deg, #e60012, #ff6b00);
}

.history-icon.cash {
    background: #6c757d;
}

.history-icon i {
    font-size: 0.8rem;
    color: white;
}

.history-details {
    flex: 1;
}

.history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.2rem;
}

.history-date {
    font-size: 0.6rem;
    color: #6c757d;
}

.history-amount {
    font-weight: bold;
    font-size: 0.75rem;
    color: #1a1a2e;
}

.history-info {
    display: flex;
    gap: 0.5rem;
    font-size: 0.6rem;
}

.status-completed {
    color: #28a745;
}

.status-pending {
    color: #ffc107;
}

/* ========== RÉSULTATS ========== */
.result-box {
    background: #e8f5e9;
    padding: 0.6rem;
    border-radius: 20px;
    margin-top: 0.6rem;
    border-left: 3px solid #28a745;
}

.result-box .ussd-code {
    font-family: monospace;
    font-size: 1rem;
    font-weight: bold;
    background: white;
    padding: 0.3rem;
    border-radius: 12px;
    text-align: center;
    margin: 0.3rem 0;
}

.btn-copy-code {
    background: #28a745;
    color: white;
    border: none;
    padding: 0.3rem 0.6rem;
    border-radius: 20px;
    font-size: 0.65rem;
    cursor: pointer;
    margin-top: 0.3rem;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .login-card {
        margin: 0 15px;
        padding: 1rem;
    }
    
    .feature-form .form-row {
        flex-direction: column;
    }
    
    .form-button {
        width: 100%;
    }
    
    .form-button button {
        width: 100%;
        justify-content: center;
    }
    
    .checkbox-group {
        justify-content: center;
        padding: 0.3rem 0;
    }
    
    .user-info {
        flex-direction: column;
        text-align: center;
        border-radius: 25px;
    }
    
    .user-greeting {
        flex-direction: column;
    }
}
</style>

<script>
$(document).ready(function() {
    // Envoyer du crédit
    $('#sendCreditForm').on('submit', function(e) {
        e.preventDefault();
        
        const receiver = $('#receiver_phone').val();
        const amount = $('#send_amount').val();
        
        if (!receiver || !amount) {
            showNotification('Veuillez remplir tous les champs', 'error');
            return;
        }
        
        if (amount < 50) {
            showNotification('Montant minimum: 50 FCFA', 'error');
            return;
        }
        
        if (!/^[0-9]{8,9}$/.test(receiver)) {
            showNotification('Numéro invalide (8-9 chiffres)', 'error');
            return;
        }
        
        const btn = $(this).find('button');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: '<?= SITE_URL ?>api/ussd.php',
            method: 'POST',
            data: { action: 'send_credit', receiver_phone: receiver, amount: amount },
            dataType: 'json',
            success: function(r) {
                if (r.success) {
                    const data = r.data;
                    $('#transferResult').html(`
                        <div class="result-box">
                            <i class="fas fa-check-circle"></i>
                            <div class="ussd-code">${data.ussd_code}</div>
                            <code style="display:block; text-align:center;">*126*${data.ussd_code}#</code>
                            <button onclick="copyToClipboard('*126*${data.ussd_code}#')" class="btn-copy-code">Copier</button>
                        </div>
                    `).show();
                    $('#send_amount').val('');
                    $('#receiver_phone').val('');
                } else {
                    showNotification(r.message, 'error');
                }
                btn.prop('disabled', false).html(originalText);
            },
            error: function() {
                showNotification('Erreur de connexion', 'error');
                btn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Générer un code USSD
    $('#generateCodeForm').on('submit', function(e) {
        e.preventDefault();
        
        const amount = $('#recharge_amount').val();
        const useWallet = $('#use_wallet').is(':checked') ? 1 : 0;
        
        if (!amount) {
            showNotification('Veuillez saisir un montant', 'error');
            return;
        }
        
        if (amount < 50) {
            showNotification('Montant minimum: 50 FCFA', 'error');
            return;
        }
        
        const btn = $(this).find('button');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: '<?= SITE_URL ?>api/ussd.php',
            method: 'POST',
            data: { action: 'generate_recharge_code', amount: amount, use_wallet: useWallet },
            dataType: 'json',
            success: function(r) {
                if (r.success) {
                    const data = r.data;
                    $('#codeResult').html(`
                        <div class="result-box">
                            <i class="fas fa-check-circle"></i>
                            <div class="ussd-code">${data.ussd_code}</div>
                            <code style="display:block; text-align:center;">*126*${data.ussd_code}#</code>
                            <button onclick="copyToClipboard('*126*${data.ussd_code}#')" class="btn-copy-code">Copier</button>
                        </div>
                    `).show();
                    $('#recharge_amount').val('');
                    $('#use_wallet').prop('checked', false);
                    if (useWallet) setTimeout(() => location.reload(), 2000);
                } else {
                    showNotification(r.message, 'error');
                }
                btn.prop('disabled', false).html(originalText);
            },
            error: function() {
                showNotification('Erreur de connexion', 'error');
                btn.prop('disabled', false).html(originalText);
            }
        });
    });
});

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Code copié !', 'success');
    });
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
}

function showNotification(message, type) {
    const notif = $('<div>').addClass(`notification ${type}`).html(`
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        <span>${message}</span>
    `);
    $('body').append(notif);
    setTimeout(() => notif.fadeOut(300, function() { $(this).remove(); }), 3000);
}
</script>

<?php
$content = ob_get_clean();
require_once 'includes/header.php';
echo $content;
require_once 'includes/footer.php';
?>