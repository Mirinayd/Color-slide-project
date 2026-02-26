<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once("../../php/db.php");

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['user_id'])) {
    $level = isset($_POST['level']) ? $_POST['level'] : '';
    $moves = isset($_POST['moves']) ? intval($_POST['moves']) : 0;
    $user_id = $_SESSION['user_id'];

    // Détermine le level_id selon le format (numérique ou chaîne)
    if (is_numeric($level)) {
        $level_id = intval($level);
    } else {
        // Pour les niveaux personnalisés avec des noms (comme teleport_chaos)
        // On utilise un hash ou simplement la chaîne comme identifiant
        $level_id = $level;
    }

    if (empty($level_id) || !$moves) {
        $response['message'] = 'Paramètres invalides';
        echo json_encode($response);
        exit;
    }    
    
    try {
        // Utiliser directement l'ID de l'utilisateur depuis la session
        // Pas besoin de requête supplémentaire
        // Vérifier si un record existe déjà
        $stmt = $pdo->prepare("SELECT moves FROM stats WHERE user_id = ? AND level_id = ?");
        $stmt->execute([$user_id, $level_id]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Debug pour voir les valeurs envoyées
        $response['debug'] = [
            'level_original' => $level,
            'level_id_used' => $level_id,
            'moves' => $moves,
            'user_id' => $user_id
        ];
        
        $isNewRecord = false;
        
        if ($record) {
            // Un record existe déjà - mettre à jour uniquement si nouveau record
            if ($moves < $record['moves']) {
                $stmt = $pdo->prepare("UPDATE stats SET moves = ? WHERE user_id = ? AND level_id = ?");
                $stmt->execute([$moves, $user_id, $level_id]);
                $response['success'] = true;
                $response['message'] = 'Record amélioré !';
                $response['newRecord'] = true;
            } else {
                $response['success'] = true;
                $response['message'] = 'Record inchangé';
                $response['newRecord'] = false;
            }
        } else {
            // Pas de record existant - insérer un nouveau
            $stmt = $pdo->prepare("INSERT INTO stats (user_id, level_id, moves) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $level_id, $moves]);
            $response['success'] = true;
            $response['message'] = 'Premier record enregistré !';
            $response['newRecord'] = true;
        }
    } catch (PDOException $e) {
        $response['message'] = 'Erreur de base de données: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Utilisateur non connecté';
}

echo json_encode($response);
?>