<?php
session_start();
if (isset($_POST['user_id']) && $_POST['user_id'] == $_SESSION['user_id']) {
    // Utilisation de db.php pour la connexion à la base de données
    require_once 'db.php'; // Inclusion du fichier de connexion
    
    $stmt = $pdo->prepare("UPDATE users SET avatar = '' WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}
header("Location: dashboard.php");
exit();
?>