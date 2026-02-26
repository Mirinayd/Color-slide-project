<?php
require_once("db.php");
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer uniquement les niveaux personnalisés de l'utilisateur connecté
$sql = "SELECT id, name, minmoves 
        FROM levels 
        WHERE user_id = ? AND is_campaign = 0
        ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$levels = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($levels);
?>