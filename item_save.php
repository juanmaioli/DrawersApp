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

$item_id_status = (int) ($_POST["item_id_status"] ?? 0);
$item_owner = (int) ($_POST["item_owner"] ?? 0);
$item_name = ucwords(strtolower(trim($_POST["item_name"] ?? '')));
$item_amount = trim($_POST["item_amount"] ?? '');
$item_descriptinon = ucwords(strtolower(trim($_POST["item_descriptinon"] ?? '')));
$item_category = (int) ($_POST["item_category"] ?? 0);
$item_drawer = (int) ($_POST["item_drawer"] ?? 0);
$item_brand = (int) ($_POST["item_brand"] ?? 0);
$item_model = trim($_POST["item_model"] ?? '');
$item_price = empty($_POST['item_price']) ? 0.0 : (float) $_POST["item_price"];

if ($item_id_status === 0) {
    $stmt = $conn->prepare("INSERT INTO drawers_items (item_name, item_amount, item_descrption, item_category, item_owner, item_drawer) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiii", $item_name, $item_amount, $item_descriptinon, $item_category, $item_owner, $item_drawer);
    $stmt->execute();
    $item_id = (int) $conn->insert_id;
    $stmt->close();
    $conn->close();
    header('Location: item_view.php?id=' . $item_id . '&did=' . $item_drawer);
} else {
    $stmt = $conn->prepare("UPDATE drawers_items SET item_name = ?, item_amount = ?, item_descrption = ?, item_category = ?, item_drawer = ?, item_price = ?, item_brand = ?, item_model = ? WHERE item_id = ?");
    $stmt->bind_param("sssiidisi", $item_name, $item_amount, $item_descriptinon, $item_category, $item_drawer, $item_price, $item_brand, $item_model, $item_id_status);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: item_view.php?id=' . $item_id_status . '&did=' . $item_drawer);
}
?>