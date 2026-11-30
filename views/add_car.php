<?php 
require_once '../includes/auth_check.php';
restrict_access('agency');
include '../includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Add New Vehicle</div>
            <div class="card-body">
                <form action="../actions/process_add_car.php" method="POST">
                    <div class="mb-3">
                        <label>Vehicle Model</label>
                        <input type="text" name="model" class="form-control" placeholder="e.g., Tesla Model 3" required>
                    </div>
                    <div class="mb-3">
                        <label>Vehicle Number</label>
                        <input type="text" name="vehicle_number" class="form-control" placeholder="e.g., MH12AB1234" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Seating Capacity</label>
                            <input type="number" name="capacity" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Rent Per Day (₹)</label>
                            <input type="number" name="rent" class="form-control" min="1" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">List Car for Rent</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>