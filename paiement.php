<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Paiement';

// Récupérer le panier depuis la session
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    setFlash('error', 'Votre panier est vide');
    redirect('produits.php');
}

$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

ob_start();
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-credit-card"></i> Paiement sécurisé</h1>
        <p>Choisissez votre méthode de paiement</p>
    </div>
</div>

<div class="payment-container">
    <div class="container">
        <div class="payment-wrapper">
            <div class="payment-methods">
                <h3>Méthode de paiement</h3>
                
                <div class="payment-method" data-method="airtel_money">
                    <input type="radio" name="payment_method" id="airtel_money" value="airtel_money" checked>
                    <label for="airtel_money">
                        <i class="fas fa-mobile-alt"></i>
                        <div>
                            <strong>Airtel Money</strong>
                            <p>Payez directement avec votre compte Airtel Money</p>
                        </div>
                    </label>
                </div>
                
                <div class="payment-method" data-method="cash">
                    <input type="radio" name="payment_method" id="cash" value="cash">
                    <label for="cash">
                        <i class="fas fa-money-bill-wave"></i>
                        <div>
                            <strong>Espèces (Boutique)</strong>
                            <p>Payez en espèces dans notre boutique</p>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="payment-details">
                <div class="order-summary">
                    <h4>Récapitulatif de la commande</h4>
                    <div class="order-items">
                        <?php foreach ($cart as $item): ?>
                        <div class="order-item">
                            <span><?= e($item['name']) ?> x <?= $item['quantity'] ?></span>
                            <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="order-total">
                        <span>Total</span>
                        <strong><?= formatPrice($total) ?></strong>
                    </div>
                </div>
                
                <div id="payment-form" class="payment-form">
                    <!-- Formulaire Airtel Money par défaut -->
                    <form id="airtel-money-form">
                        <h4>Informations de paiement Airtel Money</h4>
                        <div class="form-group">
                            <label for="phone">Numéro Airtel Money *</label>
                            <input type="tel" id="phone" name="phone" placeholder="Ex: 66123456" required>
                            <small>Entrez votre numéro Airtel Money à 8 ou 9 chiffres</small>
                        </div>
                        <div class="form-group">
                            <label for="name">Nom complet *</label>
                            <input type="text" id="name" name="name" placeholder="Votre nom complet" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email (optionnel)</label>
                            <input type="email" id="email" name="email" placeholder="votre@email.com">
                        </div>
                        <button type="submit" class="btn-payment">
                            <i class="fas fa-check-circle"></i> Payer <?= formatPrice($total) ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-container {
    padding: 3rem 0;
    min-height: 60vh;
}
.payment-wrapper {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.payment-methods {
    margin-bottom: 2rem;
}
.payment-method {
    border: 2px solid #eee;
    border-radius: 10px;
    margin-bottom: 1rem;
    transition: all 0.3s;
}
.payment-method:has(input:checked) {
    border-color: #e60012;
    background: rgba(230,0,18,0.05);
}
.payment-method input {
    display: none;
}
.payment-method label {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    cursor: pointer;
}
.payment-method i {
    font-size: 2rem;
    color: #e60012;
}
.payment-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}
.order-summary, .payment-form {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 15px;
}
.order-items {
    margin-bottom: 1rem;
}
.order-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #ddd;
}
.order-total {
    display: flex;
    justify-content: space-between;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid #ddd;
    font-size: 1.2rem;
}
.order-total strong {
    color: #e60012;
}
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
}
.form-group small {
    display: block;
    margin-top: 0.25rem;
    color: #6c757d;
    font-size: 0.75rem;
}
.btn-payment {
    width: 100%;
    background: #e60012;
    color: white;
    border: none;
    padding: 1rem;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.btn-payment:hover {
    background: #b0000e;
    transform: translateY(-2px);
}
.btn-payment:disabled {
    background: #6c757d;
    cursor: not-allowed;
}
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid white;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}
.result-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2000;
    animation: fadeIn 0.3s ease;
}
.result-modal-content {
    background: white;
    border-radius: 20px;
    max-width: 500px;
    width: 90%;
    padding: 2rem;
    text-align: center;
    animation: slideUp 0.3s ease;
}
.result-modal-content i {
    font-size: 4rem;
    margin-bottom: 1rem;
}
.result-modal-content.success i { color: #28a745; }
.result-modal-content.error i { color: #dc3545; }
.result-modal-content h3 { margin-bottom: 1rem; }
.recharge-code-box {
    background: #f0f0f0;
    padding: 1rem;
    border-radius: 10px;
    margin: 1rem 0;
}
.recharge-code {
    font-size: 1.5rem;
    font-weight: bold;
    font-family: monospace;
    color: #e60012;
}
.modal-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 1.5rem;
}
.modal-buttons button {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    font-weight: 600;
}
.btn-modal-primary {
    background: #e60012;
    color: white;
}
.btn-modal-secondary {
    background: #6c757d;
    color: white;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes slideUp {
    from { transform: translateY(50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
@media (max-width: 768px) {
    .payment-details {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
$(document).ready(function() {
    // Changement de méthode de paiement
    $('input[name="payment_method"]').change(function() {
        const method = $(this).val();
        if (method === 'airtel_money') {
            $('#payment-form').html(`
                <form id="airtel-money-form">
                    <h4>Informations de paiement Airtel Money</h4>
                    <div class="form-group">
                        <label for="phone">Numéro Airtel Money *</label>
                        <input type="tel" id="phone" name="phone" placeholder="Ex: 66123456" required>
                        <small>Entrez votre numéro Airtel Money à 8 ou 9 chiffres</small>
                    </div>
                    <div class="form-group">
                        <label for="name">Nom complet *</label>
                        <input type="text" id="name" name="name" placeholder="Votre nom complet" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email (optionnel)</label>
                        <input type="email" id="email" name="email" placeholder="votre@email.com">
                    </div>
                    <button type="submit" class="btn-payment">
                        <i class="fas fa-check-circle"></i> Payer <?= formatPrice($total) ?>
                    </button>
                </form>
            `);
            $('#airtel-money-form').on('submit', processPayment);
        } else {
            $('#payment-form').html(`
                <form id="cash-form">
                    <h4>Paiement en espèces</h4>
                    <div class="form-group">
                        <label for="name-cash">Nom complet *</label>
                        <input type="text" id="name-cash" name="name" placeholder="Votre nom complet" required>
                    </div>
                    <div class="form-group">
                        <label for="phone-cash">Téléphone *</label>
                        <input type="tel" id="phone-cash" name="phone" placeholder="Votre numéro de téléphone" required>
                    </div>
                    <button type="submit" class="btn-payment">
                        <i class="fas fa-save"></i> Confirmer la commande
                    </button>
                </form>
            `);
            $('#cash-form').on('submit', processPayment);
        }
    });
    
    function processPayment(e) {
        e.preventDefault();
        
        const method = $('input[name="payment_method"]:checked').val();
        let formData = { method: method };
        
        if (method === 'airtel_money') {
            formData.phone = $('#phone').val();
            formData.name = $('#name').val();
            formData.email = $('#email').val();
            
            if (!formData.phone || !formData.name) {
                showModal('Erreur', 'Veuillez remplir tous les champs', 'error');
                return;
            }
            
            if (!/^[0-9]{8,9}$/.test(formData.phone)) {
                showModal('Erreur', 'Numéro de téléphone invalide (8 ou 9 chiffres)', 'error');
                return;
            }
        } else {
            formData.phone = $('#phone-cash').val();
            formData.name = $('#name-cash').val();
            
            if (!formData.phone || !formData.name) {
                showModal('Erreur', 'Veuillez remplir tous les champs', 'error');
                return;
            }
        }
        
        // Désactiver le bouton et afficher le chargement
        const btn = $('.btn-payment');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<span class="loading-spinner"></span> Traitement en cours...');
        
        $.ajax({
            url: '<?= SITE_URL ?>api/payment.php',
            method: 'POST',
            data: formData,
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                console.log('Réponse:', response);
                if (response.success) {
                    if (response.code) {
                        showRechargeSuccess(response);
                    } else {
                        showCashSuccess(response);
                    }
                } else {
                    showModal('Erreur', response.message || 'Une erreur est survenue', 'error');
                }
                btn.prop('disabled', false).html(originalText);
            },
            error: function(xhr, status, error) {
                console.error('Erreur:', error);
                console.error('Réponse:', xhr.responseText);
                showModal('Erreur', 'Erreur de connexion au serveur. Veuillez réessayer.', 'error');
                btn.prop('disabled', false).html(originalText);
            }
        });
    }
    
    function showRechargeSuccess(data) {
        const modalHtml = `
            <div class="result-modal" id="resultModal">
                <div class="result-modal-content success">
                    <i class="fas fa-check-circle"></i>
                    <h3>Paiement réussi !</h3>
                    <p>Merci ${data.name}, votre paiement de ${formatPrice(data.total)} a été effectué.</p>
                    <div class="recharge-code-box">
                        <strong>Votre code de recharge :</strong>
                        <div class="recharge-code">${data.code}</div>
                        <small>Composez *126*${data.code}# pour recharger</small>
                    </div>
                    <div class="modal-buttons">
                        <button onclick="location.href='espace-client.php'" class="btn-modal-primary">Voir mes achats</button>
                        <button onclick="location.href='produits.php'" class="btn-modal-secondary">Continuer</button>
                    </div>
                </div>
            </div>
        `;
        $('body').append(modalHtml);
        $('#resultModal').click(function(e) {
            if (e.target === this) $(this).remove();
        });
    }
    
    function showCashSuccess(data) {
        const modalHtml = `
            <div class="result-modal" id="resultModal">
                <div class="result-modal-content success">
                    <i class="fas fa-check-circle"></i>
                    <h3>Commande enregistrée !</h3>
                    <p>Merci ${data.name}, votre commande a été enregistrée.</p>
                    <div class="recharge-code-box">
                        <strong>Numéro de commande :</strong>
                        <div class="recharge-code">${data.order}</div>
                    </div>
                    <div class="recharge-code-box">
                        <strong>Notre boutique :</strong>
                        <p>${data.address}</p>
                        <p>Contact: ${data.phone}</p>
                    </div>
                    <div class="modal-buttons">
                        <button onclick="location.href='index.php'" class="btn-modal-primary">Accueil</button>
                    </div>
                </div>
            </div>
        `;
        $('body').append(modalHtml);
        $('#resultModal').click(function(e) {
            if (e.target === this) $(this).remove();
        });
    }
    
    function showModal(title, message, type) {
        const modalHtml = `
            <div class="result-modal" id="resultModal">
                <div class="result-modal-content ${type}">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                    <h3>${title}</h3>
                    <p>${message}</p>
                    <div class="modal-buttons">
                        <button onclick="$('#resultModal').remove()" class="btn-modal-primary">Fermer</button>
                    </div>
                </div>
            </div>
        `;
        $('body').append(modalHtml);
        $('#resultModal').click(function(e) {
            if (e.target === this) $(this).remove();
        });
    }
    
    function formatPrice(price) {
        return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
    }
    
    // Initialiser le formulaire par défaut
    $('#airtel-money-form').on('submit', processPayment);
});
</script>

<?php
$content = ob_get_clean();
require_once 'includes/header.php';
echo $content;
require_once 'includes/footer.php';
?>