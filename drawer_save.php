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

$drawer_id_status = (int) ($_POST["drawer_id_status"] ?? 0);
$drawer_owner = (int) ($_POST["drawer_owner"] ?? 0);
$drawer_name = ucwords(strtolower(trim($_POST["drawer_name"] ?? '')));
$drawer_location = ucwords(strtolower(trim($_POST["drawer_location"] ?? '')));
$drawer_descriptinon = ucwords(strtolower(trim($_POST["drawer_descriptinon"] ?? '')));
$drawer_category = (int) ($_POST["drawer_category"] ?? 0);

if ($drawer_id_status === 0) {
    $stmt = $conn->prepare("INSERT INTO drawers_drawer (drawer_name, drawer_location, drawer_descriptinon, drawer_category, drawer_owner) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssii", $drawer_name, $drawer_location, $drawer_descriptinon, $drawer_category, $drawer_owner);
    $stmt->execute();
    $drawer_id = (int) $conn->insert_id;
    $stmt->close();
    $conn->close();
    header('Location: drawer_view.php?id=' . $drawer_id);
} else {
    $stmt = $conn->prepare("UPDATE drawers_drawer SET drawer_name = ?, drawer_location = ?, drawer_descriptinon = ?, drawer_category = ? WHERE drawer_id = ?");
    $stmt->bind_param("sssii", $drawer_name, $drawer_location, $drawer_descriptinon, $drawer_category, $drawer_id_status);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: drawer_view.php?id=' . $drawer_id_status);
}
?>