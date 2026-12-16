<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit();
}

mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

include("config.php");

$conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
mysqli_set_charset($conn, 'utf8');

$usr_id = (int) ($_POST['id'] ?? 0);
if ($usr_id > 0) {
    $disabledHash = hash('sha256', bin2hex(random_bytes(16)));
    $stmt = $conn->prepare("UPDATE " . $table_pre . "usr SET usr_delete = '1', usr_pass = ? WHERE usr_id = ?");
    $stmt->bind_param("si", $disabledHash, $usr_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header('Location: index.php');
?>