<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Activer les erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrer la session si ce n'est pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier le panier
if (empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Panier vide']);
    exit;
}

$method = $_POST['method'] ?? '';
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';

// Calculer le total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

if ($method == 'airtel_money') {
    // Validation
    if (empty($name) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs']);
        exit;
    }
    
    if (!preg_match('/^[0-9]{8,9}$/', $phone)) {
        echo json_encode(['success' => false, 'message' => 'Numéro de téléphone invalide']);
        exit;
    }
    
    // Générer un code de recharge unique
    $code = 'AIR' . strtoupper(substr(uniqid(), -8));
    
    // Enregistrer la transaction
    $userId = $_SESSION['user_id'] ?? null;
    $itemsJson = json_encode($_SESSION['cart']);
    
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, phone, name, total, items, method, recharge_code, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'completed')");
    $result = $stmt->execute([$userId, $phone, $name, $total, $itemsJson, $method, $code]);
    
    if ($result) {
        // Vider le panier
        $_SESSION['cart'] = [];
        
        echo json_encode([
            'success' => true,
            'message' => 'Paiement réussi !',
            'code' => $code,
            'name' => $name,
            'total' => $total
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
    }
    exit;
}
elseif ($method == 'cash') {
    // Validation
    if (empty($name) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs']);
        exit;
    }
    
    // Générer un numéro de commande
    $orderNumber = 'CMD-' . date('Ymd') . '-' . rand(1000, 9999);
    
    // Enregistrer la transaction
    $userId = $_SESSION['user_id'] ?? null;
    $itemsJson = json_encode($_SESSION['cart']);
    
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, phone, name, total, items, method, recharge_code, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $result = $stmt->execute([$userId, $phone, $name, $total, $itemsJson, $method, $orderNumber]);
    
    if ($result) {
        // Vider le panier
        $_SESSION['cart'] = [];
        
        echo json_encode([
            'success' => true,
            'message' => 'Commande enregistrée !',
            'order' => $orderNumber,
            'name' => $name,
            'total' => $total,
            'address' => getSetting('site_address', "N'Djamena, Tchad"),
            'phone' => getSetting('site_phone', '+235 XX XX XX XX')
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
    }
    exit;
}
else {
    echo json_encode(['success' => false, 'message' => 'Méthode de paiement invalide']);
    exit;
}
?>