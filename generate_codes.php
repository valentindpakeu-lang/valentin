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
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-mobile-alt"></i>
                <h2>Connexion / Inscription</h2>
                <p>Entrez vos informations pour accéder à votre compte</p>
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
                    <i class="fas fa-sign-in-alt"></i> Se connecter / S'inscrire
                </button>
            </form>
        </div>
        <?php else: ?>
        <!-- Info utilisateur -->
        <div class="user-info">
            <div>
                <h2>Bonjour, <?= e($_SESSION['user_name']) ?> !</h2>
                <p><i class="fas fa-phone"></i> <?= e($_SESSION['user_phone']) ?></p>
            </div>
            <div class="wallet-card">
                <i class="fas fa-wallet"></i>
                <div>
                    <span class="wallet-label">Mon solde</span>
                    <span class="wallet-amount"><?= formatPrice($walletBalance) ?></span>
                </div>
            </div>
            <a href="?logout=1" class="btn-logout">Déconnexion</a>
        </div>

        <!-- ========== FORMULAIRE POUR ENVOYER DU CRÉDIT ========== -->
        <div class="send-credit-card">
            <h3><i class="fas fa-paper-plane"></i> Envoyer du crédit à un ami</h3>
            <p>Saisissez le numéro et le montant que vous souhaitez envoyer</p>
            <form id="sendCreditForm" class="send-credit-form">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Numéro du destinataire</label>
                    <input type="tel" id="receiver_phone" placeholder="Ex: 66123456" required>
                    <small>Numéro Airtel à 8 ou 9 chiffres</small>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-money-bill-wave"></i> Montant à envoyer (FCFA)</label>
                    <input type="number" id="send_amount" placeholder="Ex: 500, 1000, 2500, 5000..." required min="50" step="50">
                    <small>Saisissez le montant exact que vous voulez envoyer (minimum 50 FCFA)</small>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Préparer le transfert
                </button>
            </form>
            <div id="transferResult" style="display:none; margin-top: 1rem;"></div>
        </div>

        <!-- ========== FORMULAIRE POUR GÉNÉRER UN CODE DE RECHARGE ========== -->
        <div class="generate-code-card">
            <h3><i class="fas fa-qrcode"></i> Générer un code de recharge USSD</h3>
            <p>Saisissez le montant que vous souhaitez recharger</p>
            <form id="generateCodeForm" class="generate-code-form">
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Montant à recharger (FCFA)</label>
                    <input type="number" id="recharge_amount" placeholder="Ex: 500, 1000, 2500, 5000..." required min="50" step="50">
                    <small>Saisissez le montant exact que vous voulez recharger</small>
                </div>
                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" id="use_wallet"> Utiliser mon portefeuille (<?= formatPrice($walletBalance) ?>)
                    </label>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-qrcode"></i> Générer le code USSD
                </button>
            </form>
            <div id="codeResult" style="display:none; margin-top: 1rem;"></div>
        </div>

        <!-- Recharge avec code existant -->
        <div class="recharge-card">
            <h3><i class="fas fa-gift"></i> Recharger mon compte avec un code</h3>
            <form method="POST" class="recharge-form">
                <input type="text" name="code" placeholder="Entrez votre code de recharge" required>
                <button type="submit" name="recharge_code" class="btn-primary">Recharger</button>
            </form>
        </div>

        <!-- Historique -->
        <div class="transactions">
            <h3><i class="fas fa-history"></i> Historique des transactions</h3>
            <?php if (empty($transactions)): ?>
            <p class="empty">Aucune transaction pour le moment</p>
            <?php else: ?>
            <?php foreach ($transactions as $t): ?>
            <div class="transaction">
                <div class="transaction-header">
                    <strong><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></strong>
                    <span class="code"><?= $t['recharge_code'] ?? '-' ?></span>
                </div>
                <p><strong><?= formatPrice($t['total']) ?></strong> - <?= $t['method'] == 'airtel_money' ? 'Airtel Money' : 'Espèces' ?></p>
                <?php if ($t['method'] == 'airtel_money' && $t['status'] == 'completed'): ?>
                <div class="recharge-info">Code: <?= $t['recharge_code'] ?> - *126*<?= $t['recharge_code'] ?>#</div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Styles existants + nouveaux */
.page-header {
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    color: white;
    padding: 40px 0 30px;
    margin-top: 70px;
    text-align: center;
}
.page-header h1 { font-size: 1.5rem; margin: 0; }
.page-header .subtitle { font-size: 0.85rem; margin: 5px 0 0; opacity: 0.8; }

.client-container { padding: 1.5rem 0; }

.login-card {
    max-width: 400px;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
.login-header { text-align: center; margin-bottom: 1rem; }
.login-header i { font-size: 2rem; color: #e60012; background: rgba(230,0,18,0.1); padding: 10px; border-radius: 50%; margin-bottom: 0.5rem; }
.login-header h2 { color: #1a1a2e; font-size: 1.3rem; margin: 0; }

.user-info {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    border-radius: 15px;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.user-info h2 { font-size: 1.1rem; margin: 0; }
.user-info p { font-size: 0.75rem; margin: 0; }
.wallet-card {
    background: linear-gradient(135deg, #e60012, #ff6b00);
    padding: 0.5rem 1rem;
    border-radius: 40px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: white;
}
.btn-logout {
    background: #dc3545;
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 40px;
    text-decoration: none;
    font-size: 0.75rem;
}

.send-credit-card, .generate-code-card, .recharge-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    border-radius: 15px;
    padding: 1rem;
    margin-bottom: 1rem;
}
.send-credit-card h3, .generate-code-card h3, .recharge-card h3 {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    color: #1a1a2e;
}
.send-credit-card p, .generate-code-card p {
    font-size: 0.7rem;
    color: #6c757d;
    margin-bottom: 0.8rem;
}
.send-credit-form, .generate-code-form, .recharge-form {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}
.send-credit-form .form-group, .generate-code-form .form-group {
    flex: 1;
    min-width: 150px;
}
.send-credit-form input, .generate-code-form input, .recharge-form input {
    width: 100%;
    padding: 0.6rem 0.8rem;
    border: 1.5px solid #e0e0e0;
    border-radius: 12px;
    font-size: 0.85rem;
}
.send-credit-form input:focus, .generate-code-form input:focus {
    outline: none;
    border-color: #e60012;
}
.checkbox-group {
    display: flex;
    align-items: center;
}
.checkbox-group label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    cursor: pointer;
}
.btn-primary {
    background: #e60012;
    color: white;
    border: none;
    padding: 0.6rem 1rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.8rem;
    cursor: pointer;
}
.btn-primary:hover {
    background: #b0000e;
    transform: translateY(-2px);
}

.transactions {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    border-radius: 15px;
    padding: 1rem;
}
.transactions h3 {
    font-size: 0.9rem;
    margin-bottom: 0.8rem;
    padding-bottom: 0.3rem;
    border-bottom: 1px solid #eee;
}
.transaction {
    border-bottom: 1px solid #eee;
    padding: 0.5rem;
    font-size: 0.8rem;
}
.transaction:last-child { border: none; }
.transaction-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.2rem;
}
.code {
    font-family: monospace;
    background: #f0f0f0;
    padding: 0.15rem 0.5rem;
    border-radius: 12px;
    font-size: 0.7rem;
}
.recharge-info {
    background: #e8f5e9;
    padding: 0.3rem;
    border-radius: 8px;
    margin-top: 0.3rem;
    font-size: 0.7rem;
}
.empty { text-align: center; padding: 1rem; font-size: 0.8rem; color: #6c757d; }

@media (max-width: 768px) {
    .send-credit-form, .generate-code-form, .recharge-form {
        flex-direction: column;
    }
    .user-info { flex-direction: column; text-align: center; }
}
</style>

<script>
$(document).ready(function() {
    // ========== ENVOYER DU CRÉDIT ==========
    $('#sendCreditForm').on('submit', function(e) {
        e.preventDefault();
        
        const receiver = $('#receiver_phone').val();
        const amount = $('#send_amount').val();
        
        if (!receiver || !amount) {
            showNotification('Veuillez remplir tous les champs', 'error');
            return;
        }
        
        if (amount < 50) {
            showNotification('Le montant minimum est de 50 FCFA', 'error');
            return;
        }
        
        if (!/^[0-9]{8,9}$/.test(receiver)) {
            showNotification('Numéro invalide (8 ou 9 chiffres)', 'error');
            return;
        }
        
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
                            <i class="fas fa-check-circle" style="color:#28a745"></i>
                            <strong>Transfert préparé !</strong>
                            <p>Montant: ${formatPrice(data.amount)}</p>
                            <p>Destinataire: ${data.receiver_phone}</p>
                            <div class="ussd-code">${data.ussd_code}</div>
                            <p>Composez sur votre téléphone :</p>
                            <div class="instruction">
                                <code><strong>*126*${data.ussd_code}#</strong></code>
                            </div>
                            <p>OU directement :</p>
                            <div class="instruction">
                                <code><strong>*123*${data.receiver_phone}*${data.amount}#</strong></code>
                            </div>
                            <button onclick="copyToClipboard('${data.ussd_code}')" class="btn-copy">Copier le code</button>
                        </div>
                    `).show();
                    $('#send_amount').val('');
                    $('#receiver_phone').val('');
                } else {
                    showNotification(r.message, 'error');
                }
            },
            error: function() {
                showNotification('Erreur de connexion', 'error');
            }
        });
    });
    
    // ========== GÉNÉRER UN CODE DE RECHARGE ==========
    $('#generateCodeForm').on('submit', function(e) {
        e.preventDefault();
        
        const amount = $('#recharge_amount').val();
        const useWallet = $('#use_wallet').is(':checked') ? 1 : 0;
        
        if (!amount) {
            showNotification('Veuillez saisir un montant', 'error');
            return;
        }
        
        if (amount < 50) {
            showNotification('Le montant minimum est de 50 FCFA', 'error');
            return;
        }
        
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
                            <i class="fas fa-check-circle" style="color:#28a745"></i>
                            <strong>Code de recharge généré !</strong>
                            <p>Montant: ${formatPrice(data.amount)}</p>
                            <div class="ussd-code">${data.ussd_code}</div>
                            <p>Composez sur votre téléphone :</p>
                            <div class="instruction">
                                <code><strong>*126*${data.ussd_code}#</strong></code>
                            </div>
                            <button onclick="copyToClipboard('${data.ussd_code}')" class="btn-copy">Copier le code</button>
                        </div>
                    `).show();
                    $('#recharge_amount').val('');
                    $('#use_wallet').prop('checked', false);
                    if (useWallet) setTimeout(() => location.reload(), 2000);
                } else {
                    showNotification(r.message, 'error');
                }
            },
            error: function() {
                showNotification('Erreur de connexion', 'error');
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
    setTimeout(() => notif.fadeOut(300, function() { $(this).remove(); }), 4000);
}
</script>

<?php
$content = ob_get_clean();
require_once 'includes/header.php';
echo $content;
require_once 'includes/footer.php';
?>