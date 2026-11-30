<?php
require_once '../config/db.php';
require_once '../includes/auth_check.php';
restrict_access('customer');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_id      = $_POST['car_id'];
    $customer_id = $_SESSION['user_id'];
    $start_date  = $_POST['start_date'];
    $days        = (int)$_POST['days'];

    // 1. Date Validation (Ensure start date is not in the past)
    $today = date('Y-m-d');
    if ($start_date < $today) {
        header("Location: ../index.php?error=Cannot book for a past date");
        exit();
    }

    // 2. Duration Validation
    if ($days < 1 || $days > 30) {
        header("Location: ../index.php?error=Invalid rental duration");
        exit();
    }

    $sql = "INSERT INTO bookings (car_id, customer_id, start_date, days) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$car_id, $customer_id, $start_date, $days])) {
        header("Location: ../index.php?success=Booking confirmed!");
    } else {
        header("Location: ../index.php?error=Could not complete booking");
    }
    exit();
}