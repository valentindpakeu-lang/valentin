<?php
// Authentification

// Vérifier si l'utilisateur est connecté, sinon rediriger
function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('warning', 'Veuillez vous connecter pour accéder à cette page.');
        redirect('login.php');
        exit;
    }
}

// Vérifier si l'utilisateur est admin, sinon rediriger
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        setFlash('danger', 'Accès non autorisé.');
        redirect('index.php');
        exit;
    }
}

// Connexion utilisateur
function loginUser($email, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
    $stmt->execute([$email, $email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_phone'] = $user['phone'];
        
        // Mettre à jour la dernière connexion
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        return true;
    }
    
    return false;
}

// Connexion avec téléphone (sans mot de passe pour inscription simple)
function loginWithPhone($phone, $name) {
    global $pdo;
    
    // Vérifier si l'utilisateur existe
    $stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ?");
    $stmt->execute([$phone]);
    $user = $stmt->fetch();
    
    if (!$user) {
        // Créer un nouvel utilisateur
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
}

// Déconnexion
function logoutUser() {
    session_destroy();
    redirect('index.php');
}

// Inscription
function registerUser($name, $email, $phone, $password) {
    global $pdo;
    
    // Vérifier si l'email ou le téléphone existe déjà
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
    $stmt->execute([$email, $phone]);
    if ($stmt->fetch()) {
        return false;
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
    return $stmt->execute([$name, $email, $phone, $hashedPassword]);
}

// API pour les requêtes AJAX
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