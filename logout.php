<?php
include("config.php");
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$dateShow = (new DateTime())->format('Y-m-d H:i:s');
session_start();

$usuarioId = (int) ($_SESSION["usuario_id"] ?? 0);
if ($usuarioId === 0 && isset($_COOKIE[$site_cookie])) {
    $datosCuenta = explode(":", $_COOKIE[$site_cookie]);
    $usuarioId = (int) ($datosCuenta[1] ?? 0);
}

if ($usuarioId > 0) {
    $conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
    $stmt = $conn->prepare("INSERT INTO " . $table_pre . "session (sess_usr, sess_ip, sess_date, sess_action) VALUES (?, ?, ?, 2)");
    $stmt->bind_param("iss", $usuarioId, $ip, $dateShow);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

unset($_SESSION["usuario"], $_SESSION["loggedin"], $_SESSION["usuario_id"]);
session_destroy();
setcookie($site_cookie, '', time() - 3600, '/', $www_host);
header('Location: login.php');
?>
