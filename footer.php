    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3><?= e(getSetting('site_name', 'Point Airtel Tchad')) ?></h3>
                    <p>Votre partenaire Airtel au Tchad</p>
                    <div class="social">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL) ?>" target="_blank">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://wa.me/23560349594" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="tel:+23560349594">
                            <i class="fas fa-phone"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p><i class="fas fa-phone"></i> <a href="tel:+23560349594" style="color:white;">+235 60 34 95 94</a></p>
                    <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/23560349594" target="_blank" style="color:white;">+235 60 34 95 94 (WhatsApp)</a></p>
                    <p><i class="fas fa-envelope"></i> <?= e(getSetting('site_email', 'valentin@airteltchad.com')) ?></p>
                </div>
                <div>
                    <h4>Adresse</h4>
                    <p><?= e(getSetting('site_address', "N'Djamena, Tchad")) ?></p>
                </div>
            </div>
            <div class="copyright">
                &copy; <?= date('Y') ?> <?= e(getSetting('site_name', 'Point Airtel Tchad')) ?> - Tous droits réservés
            </div>
        </div>
    </footer>

    <script src="<?= SITE_URL ?>assets/js/main.js"></script>
    <script>
        // Mettre à jour le compteur du panier
        function updateCartCount() {
            $.get('<?= SITE_URL ?>api/cart.php', {action:'get'}, function(r) {
                $('#cart-count').text(r.count || 0);
            });
        }
        
        function addToCart(id) {
            $.post('<?= SITE_URL ?>api/cart.php', {action:'add', id:id}, function(r) {
                if(r.success) {
                    $('#cart-count').text(r.count);
                    showNotification(r.message, 'success');
                } else {
                    showNotification(r.message, 'error');
                }
            }, 'json');
        }
        
        function showNotification(message, type) {
            let icon = type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            let notif = $('<div>').addClass('notification ' + type).html('<i class="fas ' + icon + '"></i><span>' + message + '</span>');
            $('body').append(notif);
            setTimeout(() => {
                notif.fadeOut(300, function() { $(this).remove(); });
            }, 3000);
        }
        
        function formatPrice(price) {
            return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
        }
        
        $('.menu-toggle').click(function() {
            $('.nav-menu').toggleClass('active');
        });
        
        $(document).ready(function() {
            updateCartCount();
        });
    </script>
    <!-- Bouton WhatsApp flottant -->
    <a href="https://wa.me/23560349594" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>
    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: #25d366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: all 0.3s;
            z-index: 100;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            background: #128c7e;
        }
        @media (max-width: 768px) {
            .whatsapp-float {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
                bottom: 15px;
                left: 15px;
            }
        }
    </style>
</body>
</html>