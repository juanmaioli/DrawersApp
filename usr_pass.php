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

$usr_id = (int) ($_POST['usr_id_pass'] ?? 0);
$usr_pass_raw = $_POST['usr_pass_confirm'] ?? '';

if ($usr_id > 0 && $usr_pass_raw !== '') {
    $usr_pass_hash = hash('sha256', $usr_pass_raw);
    $stmt = $conn->prepare("UPDATE " . $table_pre . "usr SET usr_pass = ? WHERE usr_id = ?");
    $stmt->bind_param("si", $usr_pass_hash, $usr_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header('Location: index.php');
?>