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
$drawer_id = (int) ($_GET['id'] ?? 0);

if ($drawer_id > 0) {
    $stmt = $conn->prepare("UPDATE drawers_drawer SET drawer_delete = 1 WHERE drawer_id = ?");
    $stmt->bind_param("i", $drawer_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header('Location: index.php');
?>