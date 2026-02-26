<?php
header("Content-Type: application/json");

try {
    $inp = file_get_contents("php://input");
    
    if (!$inp) throw new Exception("No data received");

    $data = json_decode($inp, true);
    if (json_last_error() !== JSON_ERROR_NONE) throw new Exception("Invalid JSON data: " . json_last_error_msg());

    // vérification
    if (!isset($data["id"])) throw new Exception("Missing required field: id");

    // nettoyage
    $id = htmlspecialchars($data["id"], ENT_QUOTES, "UTF-8");
    $id = trim($id);
    if (empty($id)) throw new Exception("Level ID cannot be empty");
    
    require_once "../../php/db.php";
    
    if (!isset($pdo)) throw new Exception("Database connection failed");

    $stmt = "SELECT * FROM levels WHERE id = ?";
    $req = $pdo->prepare($stmt);
    if (!$req) throw new Exception("Error preparing database query");
    $res = $req->execute([$id]);
    $levelData = $req->fetch(PDO::FETCH_ASSOC);

    if (!$res || count($levelData) === 0) throw new Exception("Cannot fetch level data: " . implode(" ", $req->errorInfo()));
    
    if (!$levelData) throw new Exception("Level not found");
    $data = json_decode($levelData["data"], true);
    if (json_last_error() !== JSON_ERROR_NONE) throw new Exception("Error decoding level data");
    $sol = htmlspecialchars($levelData["optisol"], ENT_QUOTES, "UTF-8");
    $name = htmlspecialchars($levelData["name"], ENT_QUOTES, "UTF-8");
    $minmoves = intval($levelData["minmoves"]);

    echo json_encode([
        "success" => true, 
        "message" => "Level data fetched successfully",
        "data" => $data, 
        "solution" => $sol,
        "levelName" => $name,
        "minMoves" => $minmoves, 
        "user_id" => $levelData["user_id"] ?? "null",
        "is_campaign" => (int)$levelData["is_campaign"]
        
    ]);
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