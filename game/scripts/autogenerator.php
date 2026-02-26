<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Method not allowed"]);
    exit;
}

try {
    // Get JSON data from request body
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON input: ' . json_last_error_msg());
    }
    
    // Vérifier que le paramètre gendifficulty existe
    if (!isset($data["gendifficulty"])) {
        throw new Exception('Missing gendifficulty parameter');
    }
    
    // Récupérer le niveau de difficulté
    $difficulty = intval($data["gendifficulty"]);
    if ($difficulty < 0 || $difficulty > 4) {
        throw new Exception('Invalid difficulty value');
    }

    // Préparer les paramètres pour l'exécutable
    $params = escapeshellarg($difficulty);
    
    // Exécuter autogenerator.exe
    exec("autogenerator.exe " . $params, $output, $return_var);
    
    if ($return_var !== 0) {
        throw new Exception('Generator execution failed');
    }
    
    // Traiter la sortie
    // Si l'exécutable renvoie directement un tableau formaté en JSON
    // Sinon, si l'exécutable renvoie des valeurs séparées par des virgules
    $playground = '';
    if (count($output) > 0) {
        // Prendre toutes les lignes de sortie et les joindre
        $playground = implode("", $output);
    } else {
        throw new Exception('No output from generator');
    }


    
    echo json_encode([
        "success" => true,
        "playground" => $playground,
        "error" => null
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>