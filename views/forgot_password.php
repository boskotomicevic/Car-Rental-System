<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-center mb-4">Account Recovery</h4>
                <p class="text-muted small text-center">Enter your email and 4-digit PIN to set a new password.</p>
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger small"><?php echo htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <form action="../actions/process_reset.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Secret PIN (Default: 1234)</label>
                        <input type="password" name="pin" class="form-control" maxlength="4" placeholder="****" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Reset Password</button>
                </form>
                
                <div class="mt-3 text-center">
                    <a href="login.php" class="small text-decoration-none">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>