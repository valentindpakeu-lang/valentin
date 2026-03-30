<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$error = '';
$balance = null;
$admin_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $secret_code = $_POST['secret_code'] ?? '';
    
    if (empty($secret_code)) {
        $error = "Veuillez entrer votre code secret";
    } else {
        // Rechercher l'admin avec ce code secret
        $stmt = $pdo->prepare("SELECT id, name, email, wallet_balance FROM users WHERE role = 'admin' AND secret_code = ?");
        $stmt->execute([$secret_code]);
        $admin = $stmt->fetch();
        
        if ($admin) {
            $balance = $admin['wallet_balance'];
            $admin_name = $admin['name'];
            // Stocker temporairement en session pour ne pas retaper le code
            $_SESSION['temp_balance_view'] = [
                'name' => $admin['name'],
                'balance' => $balance,
                'time' => time()
            ];
        } else {
            $error = "Code secret incorrect";
        }
    }
}

// Effacer la session si demandé
if (isset($_POST['clear'])) {
    unset($_SESSION['temp_balance_view']);
    header('Location: check_balance.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulter mon solde - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('../assets/images/airtel.png');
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
        .container {
            max-width: 450px;
            width: 100%;
        }
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            text-align: center;
        }
        .icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #e60012, #ff6b00);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        .icon i {
            font-size: 2.5rem;
            color: white;
        }
        h2 {
            color: #1a1a2e;
            margin-bottom: 0.5rem;
        }
        .subtitle {
            color: #6c757d;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            font-size: 1rem;
            text-align: center;
            letter-spacing: 2px;
            font-family: monospace;
            font-size: 1.2rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: #e60012;
        }
        .btn-verify {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #e60012, #b0000e);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(230,0,18,0.3);
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            text-align: center;
        }
        .balance-card {
            background: linear-gradient(135deg, #e60012, #ff6b00);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            color: white;
        }
        .balance-label {
            font-size: 0.8rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .balance-amount {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0.5rem 0;
        }
        .balance-name {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: #e60012;
            text-decoration: none;
            font-size: 0.85rem;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .back-to-admin {
            display: inline-block;
            margin-top: 1rem;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.8rem;
            margin-left: 1rem;
        }
        .btn-clear {
            background: #6c757d;
            margin-top: 0.5rem;
        }
        .btn-clear:hover {
            background: #5a6268;
        }
        @media (max-width: 480px) {
            .card { padding: 1.5rem; }
            .balance-amount { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
            
            <?php if (isset($_SESSION['temp_balance_view']) && (time() - $_SESSION['temp_balance_view']['time'] < 300)): ?>
                <!-- Affichage du solde (valable 5 minutes) -->
                <div class="balance-card">
                    <div class="balance-label">Mon solde actuel</div>
                    <div class="balance-amount"><?= formatPrice($_SESSION['temp_balance_view']['balance']) ?></div>
                    <div class="balance-name"><?= htmlspecialchars($_SESSION['temp_balance_view']['name']) ?></div>
                </div>
                
                <p style="color: #6c757d; font-size: 0.8rem; margin-bottom: 1rem;">
                    <i class="fas fa-info-circle"></i> Cette information est valable 5 minutes
                </p>
                
                <form method="POST" action="">
                    <button type="submit" name="clear" value="1" class="btn-verify btn-clear">
                        <i class="fas fa-lock"></i> Verrouiller
                    </button>
                </form>
                
            <?php else: ?>
                <!-- Formulaire de code secret -->
                <h2>Consulter mon solde</h2>
                <p class="subtitle">Entrez votre code secret pour voir votre solde</p>
                
                <?php if ($error): ?>
                <div class="error">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <input type="password" name="secret_code" placeholder="Code secret" maxlength="10" autofocus>
                    </div>
                    <button type="submit" class="btn-verify">
                        <i class="fas fa-unlock-alt"></i> Vérifier et voir mon solde
                    </button>
                </form>
                
                <div>
                    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à l'administration</a>
                    <a href="../index.php" class="back-to-admin"><i class="fas fa-home"></i> Site</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>