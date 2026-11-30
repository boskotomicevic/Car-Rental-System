<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // 1. Server-side Empty Check
    if (empty($fullname) || empty($email) || empty($password)) {
        header("Location: ../views/register_$role.php?error=All fields are required");
        exit();
    }

    // 2. Validate Email Format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../views/register_$role.php?error=Invalid email format");
        exit();
    }

    // 3. Password Length Validation
    if (strlen($password) < 6) {
        header("Location: ../views/register_$role.php?error=Password must be at least 6 characters");
        exit();
    }

    try {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fullname, $email, $hashed_password, $role]);
        
        header("Location: ../views/login.php?msg=Account created successfully");
        exit();
    } catch (PDOException $e) {
        header("Location: ../views/register_$role.php?error=Email already registered");
        exit();
    }
}