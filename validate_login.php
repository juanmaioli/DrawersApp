<?php
include("config.php");

$usr_email = trim($_POST['usr_email'] ?? '');
$usr_passwd_raw = $_POST['usr_passwd'] ?? '';

$usr_remember = empty($_POST['usr_remember']) ? 1 : 1000;

if ($usr_email === '' || $usr_passwd_raw === '') {
    header("Location: index.php");
    exit();
}

$usr_passwd = hash('sha256', $usr_passwd_raw);
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$dateShow = (new DateTime())->format('Y-m-d H:i:s');

$conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
$conn->set_charset('utf8mb4');

$stmt = $conn->prepare("SELECT usr_id, usr_email, usr_pass, usr_right, usr_image FROM " . $table_pre . "usr WHERE usr_email = ? AND usr_pass = ? LIMIT 1");
$stmt->bind_param("ss", $usr_email, $usr_passwd);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $usr_email = $row["usr_email"];
    $usr_id = (int) $row["usr_id"];
    $usr_image = $row["usr_image"];
    $usr_right = $row["usr_right"];
    $stmt->close();

    session_start();
    session_regenerate_id(true);
    $_SESSION["usuario_id"] = $usr_id;
    $_SESSION["usuario"] = $usr_email;
    $_SESSION["avatar"] = $usr_image;
    $_SESSION["right"] = $usr_right;
    $_SESSION["loggedin"] = true;

    $secureCookie = ($www_https == "on");
    setcookie($site_cookie, hash('sha256', $usr_email) . ":" . $usr_id, time() + 60 * 60 * 24 * $usr_remember, '/', $www_host, $secureCookie, true);

    $stmtSess = $conn->prepare("INSERT INTO " . $table_pre . "session (sess_usr, sess_ip, sess_date, sess_action) VALUES (?, ?, ?, 1)");
    $stmtSess->bind_param("iss", $usr_id, $ip, $dateShow);
    $stmtSess->execute();
    $stmtSess->close();

    header('Location: index.php');
} else {
    $stmt->close();
    header('Location: login.php?id=1');
}

$conn->close();
?>