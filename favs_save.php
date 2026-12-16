<?php
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

include("config.php");

$conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
mysqli_set_charset($conn, 'utf8');

$dateShow = (new DateTime())->format('Y-m-d H:i:s');

$jsonData = file_get_contents("php://input");
$data = json_decode($jsonData, true);
$procesados = 0;

if (is_array($data)) {
    $stmtCheck = $conn->prepare("SELECT count(*) AS total FROM drawers_fav WHERE fav_mla = ?");
    $stmtInsert = $conn->prepare("INSERT INTO drawers_fav (fav_title, fav_link, fav_img, fav_price, fav_mla, fav_desc, fav_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmtUpdate = $conn->prepare("UPDATE drawers_fav SET fav_desc = ?, fav_link = ?, fav_img = ?, fav_price = ?, fav_date = ? WHERE fav_mla = ?");

    foreach ($data as $producto) {
        $titulo = (string) ($producto['titulo'] ?? '');
        $link = (string) ($producto['link'] ?? '');
        $precio = (float) ($producto['precio'] ?? 0);
        $imagen = (string) ($producto['imagen'] ?? '');
        $mlaID = (string) ($producto['mlaID'] ?? '');

        $stmtCheck->bind_param("s", $mlaID);
        $stmtCheck->execute();
        $resCheck = $stmtCheck->get_result();
        $rowCheck = $resCheck ? $resCheck->fetch_assoc() : null;
        $existe = (int) ($rowCheck['total'] ?? 0);

        if ($existe === 0) {
            $stmtInsert->bind_param("sssdsss", $titulo, $link, $imagen, $precio, $mlaID, $titulo, $dateShow);
            $stmtInsert->execute();
        } else {
            $stmtUpdate->bind_param("sssdss", $titulo, $link, $imagen, $precio, $dateShow, $mlaID);
            $stmtUpdate->execute();
        }
        $procesados++;
    }

    $stmtCheck->close();
    $stmtInsert->close();
    $stmtUpdate->close();
}

$response = [
    'status' => 'ok',
    'message' => 'Datos recibidos correctamente',
    'procesados' => $procesados
];

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($response);
$conn->close();
?>

