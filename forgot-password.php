<?php
$page_title = "Forgot Password";
require_once __DIR__ . '/config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    set_flash('info', 'If an account exists for ' . $email . ', password reset instructions have been sent.');
    redirect(BASE_URL . 'login.php');
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5 my-4">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4" data-aos="fade-up">
      <div class="bg-white rounded-4 p-4 p-md-5 shadow-lg border text-center">
        <i class="fa-solid fa-key text-warning fs-1 mb-3"></i>
        <h4 class="fw-bold text-dark mb-1">Reset Password</h4>
        <p class="text-muted small mb-4">Enter your account email to receive a password reset link.</p>

        <form action="forgot-password.php" method="POST">
          <div class="mb-3 text-start">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="user@godrive.com" required>
          </div>
          <button type="submit" class="btn btn-gold w-100">Send Reset Link</button>
        </form>

        <div class="mt-4 small">
          <a href="login.php" class="text-secondary text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Back to Login</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
