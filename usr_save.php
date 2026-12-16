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

$usr_id = (int) ($_POST['usr_id'] ?? 0);
$usr_name = trim($_POST['usr_name'] ?? '');
$usr_lastname = trim($_POST['usr_lastname'] ?? '');
$usr_email = strtolower(trim($_POST['usr_email'] ?? ''));

if ($usr_id > 0) {
    $stmt = $conn->prepare("UPDATE " . $table_pre . "usr SET usr_name = ?, usr_lastname = ?, usr_email = ? WHERE usr_id = ?");
    $stmt->bind_param("sssi", $usr_name, $usr_lastname, $usr_email, $usr_id);
    $stmt->execute();
    $stmt->close();
} else {
    $usr_pass = hash('sha256', '123456789');
    $stmt = $conn->prepare("INSERT INTO " . $table_pre . "usr (usr_name, usr_lastname, usr_email, usr_pass) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $usr_name, $usr_lastname, $usr_email, $usr_pass);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header('Location: index.php');
?>