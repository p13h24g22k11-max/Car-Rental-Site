<?php
$page_title = "User Registration";
require_once __DIR__ . '/config/helpers.php';

if (is_user_logged_in()) {
    redirect(BASE_URL . 'dashboard.php');
}

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $license_no = sanitize($_POST['license_no'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!empty($name) && !empty($email) && !empty($phone) && !empty($password)) {
        if ($password !== $confirm_password) {
            set_flash('error', 'Passwords do not match.');
            
        } else {
            // Check existing email
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                set_flash('error', 'An account with this email address already exists.');
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert = $db->prepare("INSERT INTO users (name, email, phone, license_no, address, password) VALUES (?, ?, ?, ?, ?, ?)");
                $insert->execute([$name, $email, $phone, $license_no, $address, $hashed_password]);
                set_flash('success', 'Registration successful! Please login to continue.');
                redirect(BASE_URL . 'login.php');
            }
        }
    } else {
        set_flash('error', 'Please fill in all required fields.');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5 my-3">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6" data-aos="fade-up">
      <div class="bg-white rounded-4 p-4 p-md-5 shadow-lg border">
        <div class="text-center mb-4">
          <h4 class="fw-bold text-white mb-1">Create GoDrive Account</h4>
          <p class="text-light small">Register to book cars, track rentals, and print invoices.</p>
        </div>

        <form action="register.php" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Full Name *</label>
              <input type="text" name="name" class="form-control" placeholder="John Doe" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Email Address *</label>
              <input type="email" name="email" class="form-control" placeholder="user@godrive.com" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Phone Number *</label>
              <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Driving License No.</label>
              <input type="text" name="license_no" class="form-control" placeholder="DL-9876543210">
            </div>

            <div class="col-12">
              <label class="form-label small fw-bold">Residential Address</label>
              <textarea name="address" class="form-control" rows="2" placeholder="Street address, city..."></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Password *</label>
              <div class="input-group">
                <input type="password" name="password" id="regPassword" class="form-control" placeholder="••••••••" required>
                <button type="button" class="input-group-text bg-light" onclick="togglePass('regPassword','eyeReg1')" title="Show/Hide Password">
                  <i class="fa-solid fa-eye text-muted" id="eyeReg1"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Confirm Password *</label>
              <div class="input-group">
                <input type="password" name="confirm_password" id="regConfirmPassword" class="form-control" placeholder="••••••••" required>
                <button type="button" class="input-group-text bg-light" onclick="togglePass('regConfirmPassword','eyeReg2')" title="Show/Hide Password">
                  <i class="fa-solid fa-eye text-muted" id="eyeReg2"></i>
                </button>
              </div>
            </div>

            <script>
              function togglePass(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon  = document.getElementById(iconId);
                if (input.type === 'password') {
                  input.type = 'text';
                  icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                  input.type = 'password';
                  icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
              }
            </script>

            <div class="col-12 mt-4">


              <button type="submit" class="btn btn-gold btn-lg w-100">
                <i class="fa-solid fa-user-plus me-2"></i> Register Account
              </button>
            </div>
          </div>
        </form>

        <div class="text-center mt-4 small text-muted">
          Already have an account? <a href="login.php" class="text-warning fw-bold text-decoration-none">Log In</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
