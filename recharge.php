<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    apiResponse(false, null, 'Veuillez vous connecter');
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'recharge_with_code') {
    $code = $_POST['code'] ?? '';
    $code = strtoupper(trim($code));
    
    if (empty($code)) {
        apiResponse(false, null, 'Veuillez entrer un code de recharge');
    }
    
    // Vérifier si le code existe et n'est pas utilisé
    $stmt = $pdo->prepare("SELECT * FROM recharge_codes WHERE code = ? AND is_used = 0");
    $stmt->execute([$code]);
    $recharge = $stmt->fetch();
    
    if (!$recharge) {
        apiResponse(false, null, 'Code invalide ou déjà utilisé');
    }
    
    // Marquer le code comme utilisé
    $stmt = $pdo->prepare("UPDATE recharge_codes SET is_used = 1, used_by = ?, used_at = NOW() WHERE id = ?");
    $stmt->execute([$_SESSION['user_id'], $recharge['id']]);
    
    // Ajouter le crédit au portefeuille de l'utilisateur
    $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
    $stmt->execute([$recharge['amount'], $_SESSION['user_id']]);
    
    // Enregistrer la transaction
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, phone, name, total, items, method, status) VALUES (?, ?, ?, ?, ?, ?, 'completed')");
    $stmt->execute([
        $_SESSION['user_id'],
        $_SESSION['user_phone'],
        $_SESSION['user_name'],
        $recharge['amount'],
        json_encode([['name' => 'Recharge de crédit', 'amount' => $recharge['amount']]]),
        'recharge_code'
    ]);
    
    apiResponse(true, ['new_balance' => getWalletBalance($_SESSION['user_id'])], 'Recharge de ' . formatPrice($recharge['amount']) . ' effectuée avec succès !');
}

elseif ($action == 'get_balance') {
    $balance = getWalletBalance($_SESSION['user_id']);
    apiResponse(true, ['balance' => $balance], 'Solde récupéré');
}

elseif ($action == 'buy_with_wallet') {
    $service_id = $_POST['service_id'] ?? 0;
    $service = getServiceById($service_id);
    
    if (!$service) {
        apiResponse(false, null, 'Service introuvable');
    }
    
    $balance = getWalletBalance($_SESSION['user_id']);
    
    if ($balance < $service['price']) {
        apiResponse(false, null, 'Solde insuffisant. Votre solde est de ' . formatPrice($balance));
    }
    
    // Déduire du portefeuille
    $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
    $stmt->execute([$service['price'], $_SESSION['user_id']]);
    
    // Générer un code de recharge
    $rechargeCode = 'AIR' . strtoupper(substr(uniqid(), -8));
    
    // Enregistrer la transaction
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, phone, name, total, items, method, recharge_code, status) VALUES (?, ?, ?, ?, ?, 'wallet', ?, 'completed')");
    $stmt->execute([
        $_SESSION['user_id'],
        $_SESSION['user_phone'],
        $_SESSION['user_name'],
        $service['price'],
        json_encode([$service]),
        $rechargeCode
    ]);
    
    apiResponse(true, [
        'code' => $rechargeCode,
        'new_balance' => getWalletBalance($_SESSION['user_id'])
    ], 'Achat effectué avec succès ! Votre code : ' . $rechargeCode);
}

function getWalletBalance($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    return $user['wallet_balance'] ?? 0;
}
?>