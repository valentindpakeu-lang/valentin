<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Vérifier que l'utilisateur est admin
if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_code = $_POST['old_code'] ?? '';
    $new_code = $_POST['new_code'] ?? '';
    $confirm_code = $_POST['confirm_code'] ?? '';
    
    // Vérifier l'ancien code
    $stmt = $pdo->prepare("SELECT secret_code FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $current_code = $stmt->fetch()['secret_code'];
    
    if ($old_code != $current_code) {
        $error = "Ancien code secret incorrect";
    } elseif (strlen($new_code) < 4) {
        $error = "Le nouveau code doit contenir au moins 4 caractères";
    } elseif ($new_code != $confirm_code) {
        $error = "Les nouveaux codes ne correspondent pas";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET secret_code = ? WHERE id = ?");
        $stmt->execute([$new_code, $_SESSION['user_id']]);
        $message = "Code secret modifié avec succès !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer mon code secret - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('../assets/images/Airtel.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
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
            background: rgba(0, 0, 0, 0.7);
            z-index: -1;
        }
        .container { max-width: 450px; width: 100%; }
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #e60012, #ff6b00);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .icon i { font-size: 2rem; color: white; }
        h2 { text-align: center; color: #1a1a2e; margin-bottom: 0.5rem; }
        .subtitle { text-align: center; color: #6c757d; font-size: 0.85rem; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: monospace;
            letter-spacing: 1px;
        }
        .form-group input:focus { outline: none; border-color: #e60012; }
        .btn-save {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #e60012, #b0000e);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
        }
        .message { background: #d4edda; color: #155724; padding: 0.8rem; border-radius: 12px; margin-bottom: 1rem; text-align: center; }
        .error { background: #f8d7da; color: #721c24; padding: 0.8rem; border-radius: 12px; margin-bottom: 1rem; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 1rem; color: #e60012; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon"><i class="fas fa-key"></i></div>
            <h2>Changer mon code secret</h2>
            <p class="subtitle">Utilisez ce code pour consulter votre solde</p>
            
            <?php if ($message): ?>
            <div class="message"><i class="fas fa-check-circle"></i> <?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Ancien code secret</label>
                    <input type="password" name="old_code" placeholder="••••••" required>
                </div>
                <div class="form-group">
                    <label>Nouveau code secret</label>
                    <input type="password" name="new_code" placeholder="••••••" required>
                </div>
                <div class="form-group">
                    <label>Confirmer le nouveau code</label>
                    <input type="password" name="confirm_code" placeholder="••••••" required>
                </div>
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Modifier mon code secret</button>
            </form>
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à l'administration</a>
        </div>
    </div>
</body>
</html>