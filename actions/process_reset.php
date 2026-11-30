<?php
require_once '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pin = $_POST['pin'];
    $new_pass = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ? AND secret_pin = ?");
    if ($stmt->execute([$new_pass, $email, $pin]) && $stmt->rowCount() > 0) {
        header("Location: ../views/login.php?msg=Password updated successfully");
    } else {
        header("Location: ../views/forgot_password.php?error=Invalid Email or PIN");
    }
}