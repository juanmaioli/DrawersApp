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

$category_id_status = (int) ($_POST["category_id_status"] ?? 0);
$category_name = ucwords(strtolower(trim($_POST["category_name"] ?? '')));
$category_color = trim($_POST["category_color"] ?? '');

if ($category_id_status === 0) {
    $stmt = $conn->prepare("INSERT INTO drawers_category (category_name, category_color) VALUES (?, ?)");
    $stmt->bind_param("ss", $category_name, $category_color);
    $stmt->execute();
    $category_id = (int) $conn->insert_id;
    $stmt->close();
    $conn->close();
    header('Location: category_view.php?id=' . $category_id);
} else {
    $stmt = $conn->prepare("UPDATE drawers_category SET category_name = ?, category_color = ? WHERE category_id = ?");
    $stmt->bind_param("ssi", $category_name, $category_color, $category_id_status);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: category_view.php?id=' . $category_id_status);
}
?>