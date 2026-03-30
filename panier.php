<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Mon Panier';

ob_start();
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-shopping-basket"></i> Mon Panier</h1>
        <p>Vérifiez vos articles avant de procéder au paiement</p>
    </div>
</div>

<div class="cart-container">
    <div class="container">
        <div id="cart-content" class="cart-content">
            <div style="text-align: center; padding: 2rem;">
                <i class="fas fa-spinner fa-spin" style="font-size: 2rem;"></i>
                <p>Chargement du panier...</p>
            </div>
        </div>
    </div>
</div>

<style>
.cart-container {
    padding: 3rem 0;
    min-height: 60vh;
}

.cart-content {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #eee;
    flex-wrap: wrap;
    gap: 1rem;
}

.cart-item-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 2;
}

.cart-item-info i {
    font-size: 1.5rem;
    color: #e60012;
    width: 40px;
    text-align: center;
}

.cart-item-info h4 {
    margin: 0;
    font-size: 1rem;
}

.cart-item-price {
    color: #6c757d;
    font-size: 0.9rem;
}

.cart-item-controls {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex: 1;
    justify-content: center;
}

.quantity-btn {
    width: 32px;
    height: 32px;
    background: #f0f0f0;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s;
}

.quantity-btn:hover {
    background: #e60012;
    color: white;
}

.remove-btn {
    background: #dc3545;
    color: white;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.remove-btn:hover {
    background: #c82333;
    transform: scale(1.05);
}

.cart-item-total {
    flex: 1;
    text-align: right;
    font-weight: bold;
    color: #e60012;
}

.cart-summary {
    text-align: right;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 15px;
    margin-top: 1.5rem;
}

.cart-total {
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

.cart-total strong {
    font-size: 1.8rem;
    color: #e60012;
}

.empty-cart {
    text-align: center;
    padding: 3rem;
}

.empty-cart i {
    font-size: 4rem;
    color: #6c757d;
    margin-bottom: 1rem;
}

.empty-cart h3 {
    margin-bottom: 1rem;
}

.btn-checkout {
    background: #e60012;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-checkout:hover {
    background: #b0000e;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .cart-item {
        flex-direction: column;
        text-align: center;
    }
    
    .cart-item-info {
        flex-direction: column;
    }
    
    .cart-item-controls {
        order: 2;
    }
    
    .cart-item-total {
        text-align: center;
        order: 3;
    }
    
    .cart-summary {
        text-align: center;
    }
}
</style>

<script>
function loadCart() {
    console.log('Chargement du panier...');
    
    $.ajax({
        url: '<?= SITE_URL ?>api/cart.php',
        method: 'GET',
        data: { action: 'get' },
        dataType: 'json',
        success: function(response) {
            console.log('Réponse du panier:', response);
            
            if (!response.success) {
                $('#cart-content').html('<div class="empty-cart"><i class="fas fa-exclamation-circle"></i><h3>Erreur de chargement</h3><p>' + response.message + '</p><a href="produits.php" class="btn-primary">Voir les services</a></div>');
                return;
            }
            
            const items = response.items;
            const count = response.count;
            const total = response.total;
            
            if (items.length === 0) {
                $('#cart-content').html(`
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Votre panier est vide</h3>
                        <p>Ajoutez des services pour continuer vos achats</p>
                        <a href="produits.php" class="btn-primary">
                            <i class="fas fa-shopping-cart"></i> Voir les services
                        </a>
                    </div>
                `);
                $('#cart-count').text('0');
                return;
            }
            
            let html = '<div class="cart-items">';
            
            items.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                html += `
                    <div class="cart-item" data-index="${index}">
                        <div class="cart-item-info">
                            <i class="fas ${item.icon}"></i>
                            <div>
                                <h4>${escapeHtml(item.name)}</h4>
                                <div class="cart-item-price">${formatPrice(item.price)}</div>
                            </div>
                        </div>
                        <div class="cart-item-controls">
                            <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">-</button>
                            <span style="min-width: 30px; text-align: center;">${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">+</button>
                            <button class="remove-btn" onclick="removeItem(${index})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="cart-item-total">
                            ${formatPrice(itemTotal)}
                        </div>
                    </div>
                `;
            });
            
            html += `
                </div>
                <div class="cart-summary">
                    <div class="cart-total">
                        <span>Total de la commande :</span>
                        <strong>${formatPrice(total)}</strong>
                    </div>
                    <button class="btn-checkout" onclick="proceedToCheckout()">
                        <i class="fas fa-credit-card"></i> Procéder au paiement
                    </button>
                </div>
            `;
            
            $('#cart-content').html(html);
            $('#cart-count').text(count);
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', error);
            $('#cart-content').html('<div class="empty-cart"><i class="fas fa-exclamation-circle"></i><h3>Erreur de connexion</h3><p>Impossible de charger le panier</p><a href="produits.php" class="btn-primary">Voir les services</a></div>');
        }
    });
}

function updateQuantity(index, change) {
    $.ajax({
        url: '<?= SITE_URL ?>api/cart.php',
        method: 'POST',
        data: { action: 'update', index: index, change: change },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                loadCart();
                showNotification('Panier mis à jour', 'success');
            } else {
                showNotification(response.message || 'Erreur', 'error');
            }
        },
        error: function() {
            showNotification('Erreur de connexion', 'error');
        }
    });
}

function removeItem(index) {
    if (confirm('Supprimer cet article du panier ?')) {
        $.ajax({
            url: '<?= SITE_URL ?>api/cart.php',
            method: 'POST',
            data: { action: 'remove', index: index },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    loadCart();
                    showNotification('Article supprimé', 'success');
                }
            },
            error: function() {
                showNotification('Erreur de connexion', 'error');
            }
        });
    }
}

function proceedToCheckout() {
    window.location.href = '<?= SITE_URL ?>paiement.php';
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
}

function escapeHtml(text) {
    if (!text) return '';
    return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function showNotification(message, type) {
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    const notif = $(`<div class="notification ${type}">
        <i class="fas ${icon}"></i>
        <span>${message}</span>
    </div>`);
    $('body').append(notif);
    setTimeout(() => {
        notif.fadeOut(300, function() { $(this).remove(); });
    }, 3000);
}

$(document).ready(function() {
    loadCart();
});
</script>

<?php
$content = ob_get_clean();
require_once 'includes/header.php';
echo $content;
require_once 'includes/footer.php';
?>