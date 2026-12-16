<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    http_response_code(403);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
header('Content-Type: application/json; charset=UTF-8');

include("config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

$data = file_get_contents("php://input");
$jsonData = json_decode($data, true);
$newItem = ucwords(trim($jsonData['newItem'] ?? ''));

if ($newItem === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Nombre de marca vacío']);
    exit();
}

$conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
mysqli_set_charset($conn, 'utf8');

$stmt = $conn->prepare("INSERT INTO drawers_brand (brand_name) VALUES (?)");
$stmt->bind_param("s", $newItem);
$stmt->execute();
$newItemID = (int) $conn->insert_id;
$stmt->close();
$conn->close();

echo json_encode([['newItemID' => (string) $newItemID]], JSON_UNESCAPED_UNICODE);
?>