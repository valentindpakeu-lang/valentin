<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Vérifier que l'utilisateur est admin
if (!isAdmin()) {
    die('Accès non autorisé');
}

// Ajouter des codes
if (isset($_POST['add_codes'])) {
    $amount = intval($_POST['amount']);
    $quantity = intval($_POST['quantity']);
    
    for ($i = 0; $i < $quantity; $i++) {
        $code = strtoupper('AIR' . substr(uniqid(), -6) . rand(100, 999));
        $stmt = $pdo->prepare("INSERT INTO recharge_codes (code, amount) VALUES (?, ?)");
        $stmt->execute([$code, $amount]);
    }
    setFlash('success', "$quantity codes de $amount FCFA ajoutés");
    redirect('admin/add_recharge_codes.php');
}

// Supprimer un code
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM recharge_codes WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    setFlash('success', 'Code supprimé');
    redirect('admin/add_recharge_codes.php');
}

// Récupérer tous les codes
$codes = $pdo->query("SELECT * FROM recharge_codes ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestion des codes de recharge</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; padding: 2rem; }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { background: white; border-radius: 15px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #e60012; margin-bottom: 1rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        input, select { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; }
        button { background: #e60012; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #eee; }
        .used { color: #28a745; }
        .unused { color: #dc3545; }
        .badge { padding: 0.25rem 0.5rem; border-radius: 5px; font-size: 0.75rem; }
        .badge-used { background: #d4edda; color: #155724; }
        .badge-unused { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestion des codes de recharge</h1>
        
        <div class="card">
            <h2>Ajouter des codes de recharge</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Montant (FCFA)</label>
                    <select name="amount">
                        <option value="500">500 FCFA</option>
                        <option value="1000">1000 FCFA</option>
                        <option value="2000">2000 FCFA</option>
                        <option value="5000">5000 FCFA</option>
                        <option value="10000">10000 FCFA</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nombre de codes</label>
                    <input type="number" name="quantity" value="1" min="1" max="100">
                </div>
                <button type="submit" name="add_codes">Générer les codes</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Liste des codes de recharge</h2>
             <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Utilisé par</th>
                        <th>Date d'utilisation</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($codes as $code): ?>
                    <tr>
                        <td><?= $code['id'] ?></td>
                        <td><code><?= $code['code'] ?></code></td>
                        <td><?= formatPrice($code['amount']) ?></td>
                        <td>
                            <?php if ($code['is_used']): ?>
                                <span class="badge badge-used">✓ Utilisé</span>
                            <?php else: ?>
                                <span class="badge badge-unused">○ Disponible</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            if ($code['used_by']) {
                                $stmt = $pdo->prepare("SELECT name, phone FROM users WHERE id = ?");
                                $stmt->execute([$code['used_by']]);
                                $user = $stmt->fetch();
                                echo $user ? e($user['name']) . ' (' . $user['phone'] . ')' : '-';
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td><?= $code['used_at'] ? date('d/m/Y H:i', strtotime($code['used_at'])) : '-' ?></td>
                        <td>
                            <?php if (!$code['is_used']): ?>
                                <a href="?delete=<?= $code['id'] ?>" onclick="return confirm('Supprimer ce code ?')" style="color:#dc3545;">Supprimer</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>