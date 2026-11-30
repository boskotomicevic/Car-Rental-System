<?php 
require_once '../config/db.php';
require_once '../includes/auth_check.php';
restrict_access('customer'); // Security check
include '../includes/header.php'; 

$customer_id = $_SESSION['user_id'];

// Fetch only this customer's bookings with car details
$stmt = $pdo->prepare("SELECT c.model, c.vehicle_number, c.rent_per_day, b.start_date, b.days 
                       FROM bookings b 
                       JOIN cars c ON b.car_id = c.id 
                       WHERE b.customer_id = ? 
                       ORDER BY b.booking_date DESC");
$stmt->execute([$customer_id]);
$my_bookings = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>My Rental History</h3>
    <a href="../index.php" class="btn btn-outline-secondary btn-sm">← Back to Explore Cars</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <?php if(empty($my_bookings)): ?>
            <div class="text-center py-5">
                <p class="text-muted">You haven't rented any cars yet.</p>
                <a href="../index.php" class="btn btn-primary">Browse Available Cars</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Vehicle Model</th>
                            <th>Vehicle Number</th>
                            <th>Start Date</th>
                            <th>Duration</th>
                            <th>Total Rent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($my_bookings as $b): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($b['model']); ?></strong></td>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($b['vehicle_number']); ?></span></td>
                            <td><?php echo date('D, M jS, Y', strtotime($b['start_date'])); ?></td>
                            <td><?php echo $b['days']; ?> Days</td>
                            <td>₹<?php echo number_format($b['rent_per_day'] * $b['days'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>