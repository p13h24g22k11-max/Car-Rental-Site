<?php
$page_title = "User Login";
require_once __DIR__ . '/config/helpers.php';

if (is_user_logged_in()) {
    redirect(BASE_URL . 'dashboard.php');
}

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'Inactive') {
                set_flash('error', 'Your account has been deactivated. Please contact support.');
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                log_activity('User', $user['id'], 'Login Successful', 'Logged in from web portal.');
                set_flash('success', 'Welcome back, ' . $user['name'] . '!');
                redirect(BASE_URL . 'dashboard.php');
            }
        } else {
            set_flash('error', 'Invalid email address or password.');
        }
    } else {
        set_flash('error', 'Please fill in all fields.');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5 my-4">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5" data-aos="fade-up">
      <div class="bg-white rounded-4 p-4 p-md-5 shadow-lg border">
        <div class="text-center mb-4">
          <img src="<?php echo BASE_URL; ?>logo.jpg" alt="GoDrive" class="mb-3" style="max-width: 180px; width: 100%; height: auto;" onerror="this.src='<?php echo BASE_URL; ?>assets/images/logo.jpg'">
          <h4 class="fw-bold text-white mb-1">User Account Login</h4>
          <p class="text-light small">Access your bookings, profile, and wishlist.</p>
        </div>

        <form action="login.php" method="POST">
          <div class="mb-3">
            <label class="form-label small fw-bold">Email Address</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-envelope text-warning"></i></span>
              <input type="email" name="email" class="form-control" placeholder="user@godrive.com" required>
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
              <label class="form-label small fw-bold">Password</label>
              <a href="forgot-password.php" class="small text-warning text-decoration-none">Forgot Password?</a>
            </div>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-warning"></i></span>
              <input type="password" name="password" id="loginPassword" class="form-control" placeholder="••••••••" required>
              <button type="button" class="input-group-text bg-light border-start-0" id="togglePassword" onclick="togglePasswordVisibility()" title="Show/Hide Password">
                <i class="fa-solid fa-eye text-muted" id="eyeIcon"></i>
              </button>
            </div>
          </div>

          <script>
            function togglePasswordVisibility() {
              const input = document.getElementById('loginPassword');
              const icon  = document.getElementById('eyeIcon');
              if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
              } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
              }
            }
          </script>



          <button type="submit" class="btn btn-gold btn-lg w-100">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Log In
          </button>

          <hr class="my-4">

          <div class="text-center small text-muted">
            Don't have an account? <a href="register.php" class="text-warning fw-bold text-decoration-none">Register Now</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
