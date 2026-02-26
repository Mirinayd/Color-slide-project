<?php
header("Content-Type: application/json");

function runSolver($playground) {
    if (!is_array($playground) || count($playground) < 2) {
        return ["success" => false, "error" => "Invalid playground format"];
    }
    
    $rows = $playground[0];
    $cols = $playground[1];
    $playground = array_slice($playground, 2, $rows * $cols);
    $playgroundStr = implode(",", $playground);
    $params = escapeshellarg($rows) . " " . escapeshellarg($cols) . " " . escapeshellarg($playgroundStr);
    
    exec("solveur.exe " . $params, $output, $return_var);
    $output = implode(", ", $output);

    if ($return_var !== 0) {
        return ["success" => false, "error" => "Solver execution failed", "output" => $output];
    }

    $solved = $return_var === 0 && !empty($output) && $output[0] !== "No solution found";
    return ["success" => true, "output" => $output, "solved" => $solved];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data["playground"])) {
        $playground = json_decode($data["playground"]);
        if (!is_array($playground)) {
            echo json_encode(["success" => false, "error" => "Failed to parse playground"]);
            exit;
        }

        $result = runSolver($playground);
        echo json_encode($result);
    } else {
        echo json_encode(["success" => false, "error" => "Invalid data"]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
}