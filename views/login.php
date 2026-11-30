<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mt-5">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Login</h3>
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger small"><?php echo htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success small"><?php echo htmlspecialchars($_GET['msg']); ?></div>
                <?php endif; ?>

                <form action="../actions/process_login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Sign In</button>
                    <div class="mt-3 text-center">
    <a href="forgot_password.php" class="text-decoration-none small text-danger">Forgot Password?</a>
</div>
                </form>
                <div class="mt-3 text-center">
                    <small>New here? Register as <a href="register_customer.php">Customer</a> or <a href="register_agency.php">Agency</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>