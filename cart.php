<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Démarrer la session si ce n'est pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? 'get';

// Fonction pour calculer le total
function getCartTotal() {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Fonction pour compter les articles
function getCartCount() {
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

if ($action == 'add') {
    $id = $_POST['id'] ?? 0;
    
    // Récupérer le service depuis la base de données
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? AND active = 1");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
    
    if ($service) {
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $service['id'],
                'name' => $service['name'],
                'price' => $service['price'],
                'quantity' => 1,
                'icon' => $service['icon']
            ];
        }
        
        $count = getCartCount();
        $total = getCartTotal();
        
        // Retourner la réponse en JSON
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Service ajouté au panier',
            'count' => $count,
            'total' => $total,
            'cart' => $_SESSION['cart']
        ]);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Service introuvable'
        ]);
        exit;
    }
}
elseif ($action == 'update') {
    $index = $_POST['index'] ?? -1;
    $change = $_POST['change'] ?? 0;
    
    if (isset($_SESSION['cart'][$index])) {
        $newQuantity = $_SESSION['cart'][$index]['quantity'] + $change;
        
        if ($newQuantity <= 0) {
            array_splice($_SESSION['cart'], $index, 1);
        } else {
            $_SESSION['cart'][$index]['quantity'] = $newQuantity;
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'count' => getCartCount(),
            'total' => getCartTotal()
        ]);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Article non trouvé']);
        exit;
    }
}
elseif ($action == 'remove') {
    $index = $_POST['index'] ?? -1;
    
    if (isset($_SESSION['cart'][$index])) {
        array_splice($_SESSION['cart'], $index, 1);
    }
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'count' => getCartCount(),
        'total' => getCartTotal()
    ]);
    exit;
}
elseif ($action == 'clear') {
    $_SESSION['cart'] = [];
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => 0, 'total' => 0]);
    exit;
}
elseif ($action == 'get') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'items' => $_SESSION['cart'],
        'count' => getCartCount(),
        'total' => getCartTotal()
    ]);
    exit;
}
else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
    exit;
}
?>