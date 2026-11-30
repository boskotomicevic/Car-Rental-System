<?php
// index.php
require_once 'config/db.php';
session_start();
include 'includes/header.php'; // This MUST be here to show Login/Register

// Fetch all cars
$stmt = $pdo->query("SELECT * FROM cars");
$cars = $stmt->fetchAll();
?>

<div class="container mt-4">
    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <h2 class="mb-4">Available Cars to Rent</h2>
    <div class="row">
        <?php foreach ($cars as $car): ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($car['model']); ?></h5>
                    <p class="card-text">
                        <strong>Number:</strong> <?php echo htmlspecialchars($car['vehicle_number']); ?><br>
                        <strong>Capacity:</strong> <?php echo $car['seating_capacity']; ?> seater<br>
                        <strong>Rent:</strong> ₹<?php echo $car['rent_per_day']; ?> /day
                    </p>
                    
                    <form action="actions/process_booking.php" method="POST">
                        <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'customer'): ?>
                            <div class="mb-2">
                                <label class="small">Start Date:</label>
                                <input type="date" name="start_date" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-3">
                                <label class="small">Duration (Days):</label>
                                <select name="days" class="form-select form-select-sm">
                                    <?php for($i=1; $i<=30; $i++) echo "<option value='$i'>$i</option>"; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Rent Car</button>
                        
                        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'agency'): ?>
                            <div class="alert alert-info py-2 small text-center">Agency Account: Booking Disabled</div>
                        
                        <?php else: ?>
                            <a href="views/login.php" class="btn btn-outline-primary w-100">Login to Rent</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>