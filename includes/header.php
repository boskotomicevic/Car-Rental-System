<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get the current file name to highlight active links
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-link.active { font-weight: bold; color: #fff !important; border-bottom: 2px solid #0d6efd; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/car_rental/index.php">
            <span class="text-primary">Car</span>Rent
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="/car_rental/index.php">Available Cars</a>
                </li>
                
                <?php if (isset($_SESSION['role'])): ?>
                    <?php if ($_SESSION['role'] == 'agency'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-info <?php echo $current_page == 'add_car.php' ? 'active' : ''; ?>" href="/car_rental/views/add_car.php">+ Add New Car</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-info <?php echo $current_page == 'view_bookings.php' ? 'active' : ''; ?>" href="/car_rental/views/view_bookings.php">Agency Bookings</a>
                        </li>
                    <?php elseif ($_SESSION['role'] == 'customer'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'customer_bookings.php' ? 'active' : ''; ?>" href="/car_rental/views/customer_bookings.php">My Bookings</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item d-flex align-items-center">
                        <span class="badge bg-secondary me-2"><?php echo ucfirst($_SESSION['role']); ?></span>
                        <span class="nav-link text-light pe-3">Welcome, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm px-3" href="/car_rental/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'login.php' ? 'active' : ''; ?>" href="/car_rental/views/login.php">Login</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="regDrop" role="button" data-bs-toggle="dropdown">Register</a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/car_rental/views/register_customer.php">As Customer</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/car_rental/views/register_agency.php">As Agency</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">