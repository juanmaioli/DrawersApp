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

$bookmarkID = trim($_POST["bookmarkID"] ?? '');
$bookmarkTitle = trim($_POST["bookmarkTitle"] ?? '');

if ($bookmarkID !== '') {
    $stmt = $conn->prepare("UPDATE drawers_fav SET fav_title = ? WHERE fav_mla = ?");
    $stmt->bind_param("ss", $bookmarkTitle, $bookmarkID);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header('Location: favs.php');
?>