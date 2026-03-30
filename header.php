<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php 
        try {
            $site_name = getSetting('site_name');
            echo e($site_name ?: 'Point Airtel Tchad');
        } catch (Exception $e) {
            echo 'Point Airtel Tchad';
        }
    ?> - <?= $page_title ?? 'Accueil' ?></title>
    <meta name="description" content="Point de vente officiel Airtel Tchad. Rechargez vos forfaits, internet et services Airtel en ligne. Paiement sécurisé par Airtel Money.">
    <meta name="keywords" content="Airtel, Tchad, recharge, forfait, internet, Airtel Money">
    <meta name="author" content="Point Airtel Tchad">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Styles supplémentaires pour le header */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        
        .header {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
        }
        
        .logo a {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.3rem;
            font-weight: 700;
            text-decoration: none;
            color: #1a1a2e;
        }
        
        .logo i {
            color: #e60012;
            font-size: 1.5rem;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 0.8rem;
            align-items: center;
            flex-wrap: wrap;
        }
        
        /* Style de base pour tous les liens */
        .nav-menu a {
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 8px 16px;
            border-radius: 30px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        /* === COULEURS DES LIENS AVEC BORDURES === */
        
        /* Lien Accueil - Bleu foncé avec bordure */
        .nav-menu li:nth-child(1) a {
            background: transparent;
            border: 2px solid #1a1a2e;
            color: #1a1a2e;
        }
        .nav-menu li:nth-child(1) a:hover {
            background: #1a1a2e;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Lien Services - Rouge Airtel avec bordure */
        .nav-menu li:nth-child(2) a {
            background: transparent;
            border: 2px solid #e60012;
            color: #e60012;
        }
        .nav-menu li:nth-child(2) a:hover {
            background: #e60012;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Lien Panier - Orange avec bordure */
        .nav-menu li:nth-child(3) a {
            background: transparent;
            border: 2px solid #ff6b00;
            color: #ff6b00;
        }
        .nav-menu li:nth-child(3) a:hover {
            background: #ff6b00;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Lien Mon compte - Bleu clair avec bordure */
        .nav-menu li:nth-child(4) a {
            background: transparent;
            border: 2px solid #17a2b8;
            color: #17a2b8;
        }
        .nav-menu li:nth-child(4) a:hover {
            background: #17a2b8;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Lien Contact - Violet avec bordure */
        .nav-menu li:nth-child(5) a {
            background: transparent;
            border: 2px solid #6f42c1;
            color: #6f42c1;
        }
        .nav-menu li:nth-child(5) a:hover {
            background: #6f42c1;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Lien Admin - Rouge rempli (comme avant) */
        .nav-menu li:nth-child(6) a {
            background: #e60012;
            border: 2px solid #e60012;
            color: white;
        }
        .nav-menu li:nth-child(6) a:hover {
            background: #b0000e;
            border-color: #b0000e;
            transform: translateY(-2px);
        }
        
        /* Lien WhatsApp - Vert rempli (comme avant) */
        .nav-menu li:nth-child(7) a {
            background: #25d366;
            border: 2px solid #25d366;
            color: white;
        }
        .nav-menu li:nth-child(7) a:hover {
            background: #128c7e;
            border-color: #128c7e;
            transform: translateY(-2px);
        }
        
        .badge {
            background: #e60012;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.65rem;
            margin-left: 4px;
        }
        
        .menu-toggle {
            display: none;
            font-size: 1.3rem;
            cursor: pointer;
            background: #1a1a2e;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* WhatsApp flottant */
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: #25d366;
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transition: all 0.3s;
            z-index: 1000;
            text-decoration: none;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            background: #128c7e;
        }
        
        /* Notification */
        .notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 2000;
            animation: slideInRight 0.3s ease;
        }
        
        .notification.success { border-left: 4px solid #28a745; }
        .notification.error { border-left: 4px solid #dc3545; }
        .notification i { font-size: 1rem; }
        .notification.success i { color: #28a745; }
        .notification.error i { color: #dc3545; }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .nav-menu {
                gap: 0.5rem;
            }
            .nav-menu a {
                padding: 6px 12px;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: flex;
            }
            .nav-menu {
                display: none;
                position: fixed;
                top: 65px;
                left: 0;
                width: 100%;
                background: white;
                flex-direction: column;
                padding: 1.5rem;
                gap: 1rem;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                z-index: 999;
            }
            .nav-menu.active {
                display: flex;
            }
            .nav-menu li {
                width: 100%;
            }
            .nav-menu a {
                justify-content: center;
                width: 100%;
            }
            .whatsapp-float {
                width: 45px;
                height: 45px;
                font-size: 1.5rem;
                bottom: 15px;
                left: 15px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <a href="<?= SITE_URL ?>">
                        <i class="fas fa-tower-cell"></i>
                        <span><?php 
                            try {
                                $site_name = getSetting('site_name');
                                echo e($site_name ?: 'Point Airtel Tchad');
                            } catch (Exception $e) {
                                echo 'Point Airtel Tchad';
                            }
                        ?></span>
                    </a>
                </div>
                <ul class="nav-menu">
                    <!-- Accueil -->
                    <li><a href="<?= SITE_URL ?>"><i class="fas fa-home"></i> Accueil</a></li>
                    
                    <!-- Services -->
                    <li><a href="<?= SITE_URL ?>produits.php"><i class="fas fa-shopping-cart"></i> Services</a></li>
                    
                    <!-- Panier -->
                    <li><a href="<?= SITE_URL ?>panier.php"><i class="fas fa-shopping-basket"></i> Panier <span id="cart-count" class="badge">0</span></a></li>
                    
                    <!-- Mon compte -->
                    <li><a href="<?= SITE_URL ?>espace-client.php"><i class="fas fa-user"></i> Connexion</a></li>
                    
                    <!-- Contact -->
                    <li><a href="<?= SITE_URL ?>contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                    
                    <!-- Admin (rempli) -->
                    <li><a href="<?= SITE_URL ?>admin/index.php"><i class="fas fa-crown"></i> Admin</a></li>
                    
                    <!-- WhatsApp (rempli) -->
                    <li><a href="https://wa.me/23560349594" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a></li>
                </ul>
                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Affichage des notifications flash -->
    <?php if (function_exists('getFlash') && $flash = getFlash()): ?>
    <div class="notification <?= $flash['type'] ?>" id="notification">
        <i class="fas <?= $flash['type'] == 'success' ? 'fa-check-circle' : ($flash['type'] == 'error' ? 'fa-exclamation-circle' : 'fa-info-circle') ?>"></i>
        <span><?= e($flash['msg'] ?? $flash['message'] ?? '') ?></span>
    </div>
    <script>
        setTimeout(function() {
            var notif = document.getElementById('notification');
            if(notif) notif.style.display = 'none';
        }, 4000);
    </script>
    <?php endif; ?>

    <!-- Bouton WhatsApp flottant -->
    <a href="https://wa.me/23560349594" target="_blank" class="whatsapp-float" title="Contactez-nous sur WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <main>