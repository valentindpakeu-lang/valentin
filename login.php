<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Si déjà connecté, rediriger vers l'admin
if (isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['user_name'] = $admin['name'];
        $_SESSION['user_role'] = $admin['role'];
        $_SESSION['user_phone'] = $admin['phone'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Point Airtel Tchad</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* ========== IMAGE DE FOND ========== */
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('../assets/images/airtel.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.65);
            z-index: -1;
        }
        
        /* Conteneur principal - transparent */
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.5rem;
            width: 100%;
            max-width: 350px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .logo-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #e60012, #ff6b00);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.6rem;
            box-shadow: 0 5px 12px rgba(230,0,18,0.3);
        }
        
        .logo-icon i {
            font-size: 1.8rem;
            color: white;
        }
        
        .logo h2 {
            font-size: 1.2rem;
            color: #1a1a2e;
            margin-bottom: 0.1rem;
        }
        
        .logo p {
            font-size: 0.7rem;
            color: #6c757d;
        }
        
        /* Boîte d'erreur - couleur rouge */
        .error-box {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border-radius: 10px;
            padding: 0.6rem;
            margin-bottom: 1rem;
            text-align: center;
            border-left: 3px solid #dc3545;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }
        
        .error-box i {
            color: #dc3545;
            font-size: 0.8rem;
            margin-right: 0.3rem;
        }
        
        .error-box span {
            font-size: 0.75rem;
            color: #721c24;
        }
        
        /* Formulaire */
        .form-group {
            margin-bottom: 0.8rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 500;
            font-size: 0.75rem;
            color: #333;
        }
        
        .form-group label i {
            width: 18px;
            color: #e60012;
            font-size: 0.7rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.85rem;
            transition: all 0.3s;
            background: rgba(248, 249, 250, 0.9);
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #e60012;
            background: white;
            box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
        }
        
        /* Bouton - couleur rouge */
        .btn-login {
            width: 100%;
            padding: 0.6rem;
            background: linear-gradient(135deg, #e60012, #b0000e);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 0.3rem;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230,0,18,0.3);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        /* Lien retour - couleur grise */
        .back-link {
            text-align: center;
            margin-top: 1rem;
            padding-top: 0.6rem;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        
        .back-link a {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.7rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .back-link a:hover {
            color: #e60012;
        }
        
        /* Pied de page */
        .footer-note {
            text-align: center;
            margin-top: 0.8rem;
            font-size: 0.6rem;
            color: #adb5bd;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                padding: 1.2rem;
                max-width: 95%;
            }
            
            .logo-icon {
                width: 45px;
                height: 45px;
            }
            
            .logo-icon i {
                font-size: 1.5rem;
            }
            
            .logo h2 {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo -->
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-crown"></i>
            </div>
            <h2>Administration</h2>
            <p>Point Airtel Tchad</p>
        </div>
        
        <!-- Boîte d'erreur (ROUGE) - apparaît seulement en cas d'erreur -->
        <?php if ($error): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>
        
        <!-- Formulaire -->
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" placeholder="admin@airteltchad.com" required autofocus>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Connexion
            </button>
        </form>
        
        <!-- Lien retour -->
        <div class="back-link">
            <a href="<?= SITE_URL ?>">
                <i class="fas fa-arrow-left"></i> Retour au site
            </a>
        </div>
        
        <!-- Pied de page -->
        <div class="footer-note">
            <i class="fas fa-shield-alt"></i> Accès sécurisé
        </div>
    </div>
</body>
</html>