<?php
require_once("db.php");
$sql = "SELECT levels.id, levels.name, levels.minmoves, users.username AS creator
        FROM levels
        LEFT JOIN users ON levels.user_id = users.id
        WHERE levels.is_campaign = 0
        ORDER BY levels.id DESC";

$stmt = $pdo->query($sql); // on envoie la question à la base de données
$levels = $stmt->fetchAll(PDO::FETCH_ASSOC); // on récupère toutes les réponses et on les ranges dans $levels

header('Content-Type: application/json');
echo json_encode($levels);
?>