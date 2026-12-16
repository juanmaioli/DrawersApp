<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit();
}

$logo_arch = 'images/minilogo.png';
if (file_exists("config.php")) {
    include("config.php");
}
include("func_img.php");

$usr_id = (int) ($_POST['image_usr_id'] ?? 0);
$tmpFile = $_FILES['file-upload']['tmp_name'] ?? '';
$origName = $_FILES['file-upload']['name'] ?? '';

if ($usr_id > 0 && is_uploaded_file($tmpFile) && @getimagesize($tmpFile) !== false) {
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        $ext = 'jpg';
    }
    $nombrer = "images/usr/" . $usr_id . "-" . hash('sha256', $origName . microtime(true)) . "." . $ext;
    $resultado = @move_uploaded_file($tmpFile, $nombrer);

    if (!empty($resultado)) {
        mb_internal_encoding('UTF-8');
        mb_http_output('UTF-8');
        $conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
        mysqli_set_charset($conn, 'utf8');

        $stmt = $conn->prepare("UPDATE " . $table_pre . "usr SET usr_image = ? WHERE usr_id = ?");
        $stmt->bind_param("si", $nombrer, $usr_id);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        crop_image_square($nombrer);
        resize_image($nombrer, 750, 750);
    }
}
header('Location: index.php');
?>
