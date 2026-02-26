<?php
// Ajouter ces lignes au début du fichier pour gérer la session
session_start();

header("Content-Type: application/json");

try {
    $inp = file_get_contents("php://input");
    if (!$inp) throw new Exception("No data received");

    $data = json_decode($inp, true);
    if (json_last_error() !== JSON_ERROR_NONE) throw new Exception("Invalid JSON data: " . json_last_error_msg());

    // vérification
    $required = ["data", "solution", "minmoves", "name"];
    foreach ($required as $field) {
        if (!isset($data[$field])) throw new Exception("Missing required field: " . $field);
    }

    // nettoyage
    $name = trim($data["name"]);

    if (empty($name)) throw new Exception("Level name cannot be empty");
    
    // vérification des dimensions (possibilité de "carréfier")
    $rows = $data["data"][0];
    $cols = $data["data"][1];
    if ($rows < 5 || $rows > 20 || $cols < 5 || $cols > 20) throw new Exception("Invalid level dimensions");
    
    require_once "../../php/db.php";
    
    if (!isset($pdo)) throw new Exception("Database connection failed");
    
    // Extraire le plateau de jeu (tableau 1D)
    $playground = array_slice($data["data"], 2, $rows * $cols);
      // Trouver les positions des téléporteurs
    $tp_positions = [];
    for ($i = 0; $i < count($playground); $i++) {
        if ($playground[$i] == 3) {
            $row = intval($i / $cols);
            $col = $i % $cols;
            $tp_positions[] = [$row, $col];
        }
    }
    
    // Vérifier la configuration des téléporteurs
    $is_trapped_on_line = false;
    if (count($tp_positions) >= 2) {
        $pos1 = $tp_positions[0];
        $pos2 = $tp_positions[1];
        
        // Même ligne
        if ($pos1[0] == $pos2[0]) {
            $all_path_between = true;
            if (abs($pos1[1] - $pos2[1]) > 1) { // Seulement si les TPs ne sont pas adjacents
                for ($c_check = min($pos1[1], $pos2[1]) + 1; $c_check < max($pos1[1], $pos2[1]); $c_check++) {
                    $index = $pos1[0] * $cols + $c_check;
                    if ($playground[$index] != 1) {
                        $all_path_between = false;
                        break;
                    }
                }
                if ($all_path_between) { // Si toutes les cellules entre sont des chemins
                    $is_trapped_on_line = true; // Marquer comme configuration indésirable
                }
            }
        }
        // Même colonne
        elseif ($pos1[1] == $pos2[1]) {
            $all_path_between = true;
            if (abs($pos1[0] - $pos2[0]) > 1) { // Seulement si les TPs ne sont pas adjacents
                for ($r_check = min($pos1[0], $pos2[0]) + 1; $r_check < max($pos1[0], $pos2[0]); $r_check++) {
                    $index = $r_check * $cols + $pos1[1];
                    if ($playground[$index] != 1) {
                        $all_path_between = false;
                        break;
                    }
                }
                if ($all_path_between) { // Si toutes les cellules entre sont des chemins
                    $is_trapped_on_line = true; // Marquer comme configuration indésirable
                }
            }
        }
    }
    
    // Vérifier si la configuration est valide
    if ($is_trapped_on_line) {
        throw new Exception("Invalid teleporter configuration: teleporters aligned with only paths between them");
    }

    $jsonData = json_encode($data["data"]);
    if (json_last_error() !== JSON_ERROR_NONE) throw new Exception("Error encoding level data");

    $minmoves = intval($data["minmoves"]);
    $solution = htmlspecialchars($data["solution"], ENT_QUOTES, "UTF-8");
    if (!isset($solution) || $solution === "No solution found") throw new Exception("No solution found.");
    $name = htmlspecialchars($name, ENT_QUOTES, "UTF-8");

    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    $stmt = "INSERT INTO levels (data, minmoves, optisol, name, is_campaign, user_id) VALUES (?, ?, ?, ?, ?, ?)";
    $req = $pdo->prepare($stmt);
    if (!$req) throw new Exception("Error preparing database query");
    $res = $req->execute([$jsonData, $minmoves, $solution, $name, 0, $user_id]);

    if (!$res) throw new Exception("Database error while saving level: " . implode(" ", $req->errorInfo()));

    echo json_encode(["success" => true, "message" => "Level uploaded successfully", "levelId" => $pdo->lastInsertId()]);
}
catch (Exception $e) {
    error_log("Upload error: " . $e->getMessage());
    http_response_code(400);
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
catch (Error $e) {
    error_log("PHP Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Internal server error"]);
}