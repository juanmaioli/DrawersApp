<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit();
}

$logo_arch = 'images/drawers/minilogo.png';
if (file_exists("config.php")) {
    include("config.php");
}
include("func_img.php");

$drawer_id = (int) ($_POST['drawer_id'] ?? 0);
$tmpFile = $_FILES['file-upload']['tmp_name'] ?? '';
$nombre = $_FILES['file-upload']['name'] ?? '';

if ($drawer_id > 0 && is_uploaded_file($tmpFile) && @getimagesize($tmpFile) !== false) {
    $hashBase = hash('sha256', $nombre . microtime(true));
    $nuevo_nombre = $hashBase . ".jpg";
    $nuevo_nombre_full = $hashBase . "_full.jpg";
    $ruta = "images/drawers/" . $nuevo_nombre;
    $ruta_full = "images/drawers/" . $nuevo_nombre_full;

    $resultado = @move_uploaded_file($tmpFile, $ruta);

    if (!empty($resultado)) {
        copy($ruta, $ruta_full);
        mb_internal_encoding('UTF-8');
        mb_http_output('UTF-8');
        $conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
        mysqli_set_charset($conn, 'utf8');

        $stmt = $conn->prepare("UPDATE drawers_drawer SET drawer_image = ?, drawer_image_full = ? WHERE drawer_id = ?");
        $stmt->bind_param("ssi", $nuevo_nombre, $nuevo_nombre_full, $drawer_id);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        crop_image_square($ruta);
        resize_image($ruta, 500, 500);
        add_logo_image($ruta, $logo_arch, $ruta);
    }
}
header('Location: drawer_view.php?id=' . $drawer_id);
?>
