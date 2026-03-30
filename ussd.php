<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Activer les erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ==================== GÉNÉRER UN CODE DE RECHARGE ====================
if ($action == 'generate_recharge_code') {
    $amount = intval($_POST['amount'] ?? 0);
    $use_wallet = isset($_POST['use_wallet']) && $_POST['use_wallet'] == '1';
    
    if ($amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Montant invalide']);
        exit;
    }
    
    // Vérifier les montants disponibles
    $allowed_amounts = [500, 1000, 2000, 5000, 10000];
    if (!in_array($amount, $allowed_amounts)) {
        echo json_encode(['success' => false, 'message' => 'Montant non disponible. Choisissez parmi: 500, 1000, 2000, 5000, 10000 FCFA']);
        exit;
    }
    
    if ($use_wallet) {
        // Vérifier le solde du portefeuille
        $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user['wallet_balance'] < $amount) {
            echo json_encode(['success' => false, 'message' => 'Solde insuffisant. Votre solde est de ' . formatPrice($user['wallet_balance'])]);
            exit;
        }
        
        // Déduire du portefeuille
        $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
        $stmt->execute([$amount, $_SESSION['user_id']]);
    }
    
    // Générer un code USSD unique de 12 caractères
    $ussd_code = generateUSSDCode();
    
    // Enregistrer la transaction
    $items = [['name' => 'Recharge Airtel', 'amount' => $amount, 'quantity' => 1]];
    
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, phone, name, total, items, method, recharge_code, ussd_code, status) VALUES (?, ?, ?, ?, ?, 'ussd', ?, ?, 'completed')");
    $stmt->execute([
        $_SESSION['user_id'],
        $_SESSION['user_phone'],
        $_SESSION['user_name'],
        $amount,
        json_encode($items),
        $ussd_code,
        $ussd_code
    ]);
    
    echo json_encode([
        'success' => true,
        'data' => [
            'ussd_code' => $ussd_code,
            'amount' => $amount,
            'instruction' => "Composez *126*{$ussd_code}# sur votre téléphone Airtel",
            'ussd_string' => "*126*{$ussd_code}#",
            'full_instruction' => "1. Composez *126*{$ussd_code}#\n2. Appuyez sur ENVOYER\n3. Confirmez la recharge"
        ],
        'message' => 'Code de recharge généré avec succès !'
    ]);
    exit;
}

// ==================== ENVOYER DU CRÉDIT À UN AUTRE NUMÉRO ====================
elseif ($action == 'send_credit') {
    $receiver_phone = $_POST['receiver_phone'] ?? '';
    $amount = intval($_POST['amount'] ?? 0);
    
    // Nettoyer le numéro de téléphone
    $receiver_phone = preg_replace('/[^0-9]/', '', $receiver_phone);
    
    if (empty($receiver_phone)) {
        echo json_encode(['success' => false, 'message' => 'Veuillez entrer un numéro de téléphone valide']);
        exit;
    }
    
    if (strlen($receiver_phone) < 8 || strlen($receiver_phone) > 9) {
        echo json_encode(['success' => false, 'message' => 'Numéro invalide. Doit contenir 8 ou 9 chiffres']);
        exit;
    }
    
    if ($amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Montant invalide']);
        exit;
    }
    
    if ($amount < 100) {
        echo json_encode(['success' => false, 'message' => 'Le montant minimum est de 100 FCFA']);
        exit;
    }
    
    // Vérifier le solde
    $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if ($user['wallet_balance'] < $amount) {
        echo json_encode(['success' => false, 'message' => 'Solde insuffisant. Votre solde est de ' . formatPrice($user['wallet_balance'])]);
        exit;
    }
    
    // Générer un code USSD pour le transfert
    $ussd_code = generateUSSDCode();
    
    // Enregistrer le transfert
    $stmt = $pdo->prepare("INSERT INTO credit_transfers (sender_id, receiver_phone, amount, ussd_code, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $receiver_phone, $amount, $ussd_code]);
    
    $transfer_id = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'data' => [
            'ussd_code' => $ussd_code,
            'receiver_phone' => $receiver_phone,
            'amount' => $amount,
            'transfer_id' => $transfer_id,
            'ussd_string' => "*126*{$ussd_code}#",
            'direct_ussd' => "*123*{$receiver_phone}*{$amount}#",
            'instruction' => "Composez *126*{$ussd_code}# pour confirmer l'envoi",
            'alternative' => "OU composez directement *123*{$receiver_phone}*{$amount}#"
        ],
        'message' => 'Transfert préparé !'
    ]);
    exit;
}

// ==================== CONFIRMER UN TRANSFERT ====================
elseif ($action == 'confirm_transfer') {
    $ussd_code = $_POST['ussd_code'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM credit_transfers WHERE ussd_code = ? AND status = 'pending'");
    $stmt->execute([$ussd_code]);
    $transfer = $stmt->fetch();
    
    if (!$transfer) {
        echo json_encode(['success' => false, 'message' => 'Code invalide ou déjà utilisé']);
        exit;
    }
    
    // Déduire le solde de l'expéditeur
    $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
    $stmt->execute([$transfer['amount'], $transfer['sender_id']]);
    
    // Marquer le transfert comme complété
    $stmt = $pdo->prepare("UPDATE credit_transfers SET status = 'completed', completed_at = NOW() WHERE id = ?");
    $stmt->execute([$transfer['id']]);
    
    // Enregistrer la transaction
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, phone, name, total, items, method, recharge_code, status) VALUES (?, ?, ?, ?, ?, 'transfer', ?, 'completed')");
    $stmt->execute([
        $transfer['sender_id'],
        $_SESSION['user_phone'],
        $_SESSION['user_name'],
        $transfer['amount'],
        json_encode([['name' => 'Transfert de crédit', 'receiver' => $transfer['receiver_phone'], 'amount' => $transfer['amount']]]),
        $ussd_code
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Transfert confirmé avec succès ! ' . formatPrice($transfer['amount']) . ' envoyé à ' . $transfer['receiver_phone']
    ]);
    exit;
}

// ==================== VÉRIFIER LE SOLDE ====================
elseif ($action == 'check_balance') {
    $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    echo json_encode([
        'success' => true,
        'data' => [
            'balance' => $user['wallet_balance'],
            'formatted_balance' => formatPrice($user['wallet_balance']),
            'ussd_balance' => "*122#"
        ]
    ]);
    exit;
}

// ==================== GÉNÉRER UN CODE USSD ====================
function generateUSSDCode() {
    // Génère un code de 10 caractères alphanumériques
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ0123456789';
    $code = '';
    for ($i = 0; $i < 10; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $code;
}

// Si action non reconnue
echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
?>