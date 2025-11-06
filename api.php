<?php
header('Content-Type: application/json');

$dataFile = 'biler-data.json';

// Opret tom fil hvis den ikke findes
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([]));
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Læs alle biler
        $data = file_get_contents($dataFile);
        echo $data;
        break;

    case 'POST':
        // Gem alle biler
        $input = file_get_contents('php://input');
        $cars = json_decode($input, true);

        if ($cars !== null) {
            file_put_contents($dataFile, json_encode($cars, JSON_PRETTY_PRINT));
            echo json_encode(['success' => true, 'message' => 'Biler gemt']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Ugyldig data']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Metode ikke tilladt']);
}
?>
