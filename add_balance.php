<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Vérifier que l'utilisateur est admin
if (!isAdmin()) {
    die('Accès non autorisé');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = intval($_POST['amount'] ?? 0);
    $phone = $_POST['phone'] ?? '60349594';
    
    if ($amount <= 0) {
        $error = "Veuillez entrer un montant valide";
    } else {
        // Ajouter le montant
        $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE phone = ? OR role = 'admin'");
        $result = $stmt->execute([$amount, $phone]);
        
        if ($result) {
            // Récupérer le nouveau solde
            $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE phone = ? OR role = 'admin'");
            $stmt->execute([$phone]);
            $newBalance = $stmt->fetch()['wallet_balance'];
            $message = "✅ " . formatPrice($amount) . " ajoutés au compte admin. Nouveau solde : " . formatPrice($newBalance);
        } else {
            $error = "❌ Erreur lors de l'ajout";
        }
    }
}

// Récupérer le solde actuel
$stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE phone = '60349594' OR role = 'admin'");
$stmt->execute();
$currentBalance = $stmt->fetch()['wallet_balance'] ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter du solde - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #2d2d4a);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container { max-width: 500px; width: 100%; }
        .card {
            background: white;
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        h2 {
            color: #e60012;
            margin-bottom: 1rem;
            text-align: center;
        }
        .current-balance {
            background: linear-gradient(135deg, #e60012, #ff6b00);
            color: white;
            padding: 1rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .current-balance .label {
            font-size: 0.8rem;
            opacity: 0.9;
        }
        .current-balance .amount {
            font-size: 2rem;
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
        }
        input:focus {
            outline: none;
            border-color: #e60012;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: #e60012;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #b0000e;
            transform: translateY(-2px);
        }
        .message {
            background: #d4edda;
            color: #155724;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            text-align: center;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            text-align: center;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: #6c757d;
            text-decoration: none;
        }
        .preset-buttons {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        .preset-btn {
            flex: 1;
            background: #f0f0f0;
            color: #333;
            font-size: 0.8rem;
            padding: 0.5rem;
        }
        .preset-btn:hover {
            background: #e0e0e0;
            transform: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-wallet"></i> Ajouter du solde</h2>
            
            <div class="current-balance">
                <div class="label">Solde actuel</div>
                <div class="amount"><?= formatPrice($currentBalance) ?></div>
                <div class="label">Compte: +235 60 34 95 94</div>
            </div>
            
            <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="preset-buttons">
                    <button type="button" class="preset-btn" onclick="setAmount(50000)">+50 000</button>
                    <button type="button" class="preset-btn" onclick="setAmount(100000)">+100 000</button>
                    <button type="button" class="preset-btn" onclick="setAmount(500000)">+500 000</button>
                    <button type="button" class="preset-btn" onclick="setAmount(1000000)">+1 000 000</button>
                </div>
                
                <div class="form-group">
                    <label>Montant à ajouter (FCFA)</label>
                    <input type="number" name="amount" id="amount" placeholder="Ex: 500000" required min="1" step="1000">
                </div>
                
                <div class="form-group">
                    <label>Téléphone du compte</label>
                    <input type="text" name="phone" value="60349594" readonly style="background:#f5f5f5;">
                </div>
                
                <button type="submit"><i class="fas fa-plus-circle"></i> Ajouter au solde</button>
            </form>
            
            <a href="admin/index.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à l'administration</a>
        </div>
    </div>
    
    <script>
        function setAmount(amount) {
            document.getElementById('amount').value = amount;
        }
    </script>
</body>
</html>