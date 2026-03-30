<?php
// FONCTIONS UTILITAIRES

// Échapper les caractères HTML
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Formater le prix
function formatPrice($price) {
    return number_format($price ?? 0, 0, ',', ' ') . ' FCFA';
}

// Redirection
function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit;
}

// Récupérer un paramètre avec gestion d'erreur
function getSetting($key, $default = null) {
    global $pdo;
    
    // Vérifier si la connexion PDO existe
    if (!isset($pdo) || !$pdo) {
        return $default !== null ? $default : '';
    }
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        // La table n'existe pas encore
        return $default !== null ? $default : '';
    }
}

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Vérifier si l'utilisateur est admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Définir un message flash
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Récupérer et effacer le message flash
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Récupérer tous les services
function getAllServices($category = null) {
    global $pdo;
    try {
        if ($category && $category != 'all') {
            $stmt = $pdo->prepare("SELECT * FROM services WHERE active = 1 AND category = ? ORDER BY price ASC");
            $stmt->execute([$category]);
        } else {
            $stmt = $pdo->query("SELECT * FROM services WHERE active = 1 ORDER BY category, price ASC");
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Récupérer les services populaires
function getPopularServices($limit = 6) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM services WHERE active = 1 AND popular = 1 LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Récupérer un service par ID
function getServiceById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? AND active = 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Récupérer les avis clients
function getTestimonials() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM testimonials WHERE approved = 1 ORDER BY created_at DESC LIMIT 6");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Créer une transaction
function createTransaction($userId, $phone, $name, $total, $items, $method) {
    global $pdo;
    $code = 'AIR' . strtoupper(substr(uniqid(), -8));
    try {
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, phone, name, total, items, method, recharge_code, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'completed')");
        $stmt->execute([$userId, $phone, $name, $total, json_encode($items), $method, $code]);
        return ['id' => $pdo->lastInsertId(), 'code' => $code];
    } catch (PDOException $e) {
        return null;
    }
}

// Récupérer les transactions d'un utilisateur
function getUserTransactions($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Récupérer toutes les transactions
function getAllTransactions() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM transactions ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Connexion simple avec téléphone
function loginWithPhone($phone, $name) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $stmt = $pdo->prepare("INSERT INTO users (name, phone, role) VALUES (?, ?, 'user')");
            $stmt->execute([$name, $phone]);
            $userId = $pdo->lastInsertId();
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = 'user';
            $_SESSION['user_phone'] = $phone;
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_phone'] = $user['phone'];
        }
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// Déconnexion
function logoutUser() {
    session_destroy();
    redirect('index.php');
}

// API Response
function apiResponse($success, $data = null, $message = '') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ]);
    exit;
}
?>