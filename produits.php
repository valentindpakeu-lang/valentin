<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Nos Services';
$cat = $_GET['cat'] ?? 'all';
$services = getAllServices($cat);

ob_start();
?>
<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-tags"></i> Nos Services Airtel</h1>
        <p>Découvrez tous nos forfaits et recharges disponibles</p>
    </div>
</div>

<div class="filters">
    <div class="container">
        <div class="filter-buttons">
            <a href="?cat=all" class="filter <?= $cat == 'all' ? 'active' : '' ?>">
                <i class="fas fa-th-large"></i> Tous
            </a>
            <a href="?cat=recharge" class="filter <?= $cat == 'recharge' ? 'active' : '' ?>">
                <i class="fas fa-mobile-alt"></i> Recharges
            </a>
            <a href="?cat=internet" class="filter <?= $cat == 'internet' ? 'active' : '' ?>">
                <i class="fas fa-wifi"></i> Internet
            </a>
            <a href="?cat=forfait" class="filter <?= $cat == 'forfait' ? 'active' : '' ?>">
                <i class="fas fa-calendar-alt"></i> Forfaits
            </a>
        </div>
    </div>
</div>

<section class="products">
    <div class="container">
        <?php if(empty($services)): ?>
        <div class="empty-cart">
            <i class="fas fa-box-open"></i>
            <h3>Aucun service trouvé</h3>
            <p>Essayez une autre catégorie</p>
        </div>
        <?php else: ?>
        <div class="services-grid">
            <?php foreach($services as $s): ?>
            <div class="service-card" data-id="<?= $s['id'] ?>">
                <div class="service-icon">
                    <i class="fas <?= $s['icon'] ?>"></i>
                </div>
                <div class="service-info">
                    <h3><?= e($s['name']) ?></h3>
                    <div class="service-price">
                        <?= formatPrice($s['price']) ?>
                    </div>
                    <div class="service-description">
                        <?= e($s['description']) ?>
                    </div>
                    <button class="btn-add" onclick="addToCart(<?= $s['id'] ?>)">
                        <i class="fas fa-shopping-cart"></i> Ajouter au panier
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* Styles additionnels pour la page produits */
.products {
    padding: 3rem 0;
    min-height: 60vh;
}

.empty-cart {
    text-align: center;
    padding: 4rem;
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow);
}

.empty-cart i {
    font-size: 4rem;
    color: var(--gray);
    margin-bottom: 1rem;
}

.empty-cart h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

/* Animation au survol des cartes */
.service-card {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
// Fonction améliorée pour ajouter au panier avec feedback visuel
function addToCart(serviceId) {
    // Désactiver temporairement le bouton pour éviter les doubles clics
    const btn = event.currentTarget;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajout...';
    btn.disabled = true;
    
    $.post('<?= SITE_URL ?>api/cart.php', {action:'add', id:serviceId}, function(r) {
        if(r.success) {
            // Mettre à jour le compteur du panier
            $('#cart-count').text(r.data.count);
            
            // Animation de confirmation sur le bouton
            btn.innerHTML = '<i class="fas fa-check"></i> Ajouté !';
            btn.style.background = '#28a745';
            
            // Notification
            showNotification(r.message, 'success');
            
            // Réinitialiser le bouton après 1.5s
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = '#e60012';
                btn.disabled = false;
            }, 1500);
        } else {
            btn.innerHTML = originalText;
            btn.disabled = false;
            showNotification(r.message, 'error');
        }
    }, 'json').fail(function() {
        btn.innerHTML = originalText;
        btn.disabled = false;
        showNotification('Erreur de connexion', 'error');
    });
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
</script>

<?php
$content = ob_get_clean();
require_once 'includes/header.php';
echo $content;
require_once 'includes/footer.php';
?>