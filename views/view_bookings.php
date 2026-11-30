<?php 
require_once '../config/db.php';
require_once '../includes/auth_check.php';
restrict_access('agency');
include '../includes/header.php'; 

$agency_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT c.model, c.vehicle_number, u.fullname, u.email, b.start_date, b.days 
                       FROM bookings b 
                       JOIN cars c ON b.car_id = c.id 
                       JOIN users u ON b.customer_id = u.id 
                       WHERE c.agency_id = ?");
$stmt->execute([$agency_id]);
$bookings = $stmt->fetchAll();
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Current Bookings</div>
    <div class="card-body">
        <?php if(empty($bookings)): ?>
            <p class="text-muted">No cars have been booked yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Vehicle</th>
                            <th>Customer Name</th>
                            <th>Customer Email</th>
                            <th>Start Date</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookings as $b): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($b['model']); ?> (<?php echo htmlspecialchars($b['vehicle_number']); ?>)</td>
                            <td><?php echo htmlspecialchars($b['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($b['email']); ?></td>
                            <td><?php echo $b['start_date']; ?></td>
                            <td><?php echo $b['days']; ?> Days</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>