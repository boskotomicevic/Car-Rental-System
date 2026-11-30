<?php
require_once '../config/db.php';
require_once '../includes/auth_check.php';
restrict_access('agency');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $model    = trim($_POST['model']);
    $number   = trim($_POST['vehicle_number']);
    $capacity = (int)$_POST['capacity'];
    $rent     = (float)$_POST['rent'];
    $agency_id = $_SESSION['user_id'];

    // 1. Basic Content Validation
    if (empty($model) || empty($number)) {
        header("Location: ../views/add_car.php?error=Please fill in all details");
        exit();
    }

    // 2. Logical Numerical Validation
    if ($capacity <= 0 || $rent <= 0) {
        header("Location: ../views/add_car.php?error=Capacity and Rent must be greater than zero");
        exit();
    }

    $sql = "INSERT INTO cars (agency_id, model, vehicle_number, seating_capacity, rent_per_day) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$agency_id, $model, $number, $capacity, $rent])) {
        header("Location: ../index.php?success=Car listed successfully");
    } else {
        header("Location: ../views/add_car.php?error=Database error");
    }
    exit();
}