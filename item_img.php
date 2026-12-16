<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit();
}

$logo_arch = 'images/item/minilogo.png';
if (file_exists("config.php")) {
    include("config.php");
}
include("func_img.php");

$item_id = (int) ($_POST['item_id'] ?? 0);
$item_drawer = (int) ($_POST['item_drawer_img'] ?? 0);
$tmpFile = $_FILES['file-upload']['tmp_name'] ?? '';
$nombre = $_FILES['file-upload']['name'] ?? '';

if ($item_id > 0 && is_uploaded_file($tmpFile) && @getimagesize($tmpFile) !== false) {
    $nuevo_nombre = hash('sha256', $nombre . microtime(true)) . ".jpg";
    $ruta = "images/item/" . $nuevo_nombre;
    $resultado = @move_uploaded_file($tmpFile, $ruta);

    if (!empty($resultado)) {
        mb_internal_encoding('UTF-8');
        mb_http_output('UTF-8');
        $conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
        mysqli_set_charset($conn, 'utf8');

        $stmt = $conn->prepare("UPDATE drawers_items SET item_image = ? WHERE item_id = ?");
        $stmt->bind_param("si", $nuevo_nombre, $item_id);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        crop_image_square($ruta);
        resize_image($ruta, 500, 500);
        add_logo_image($ruta, $logo_arch, $ruta);
    }
}
header('Location: item_view.php?id=' . $item_id . '&did=' . $item_drawer);
?>
