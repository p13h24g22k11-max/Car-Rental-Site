<?php
require_once __DIR__ . '/../config/helpers.php';

if (is_admin_logged_in()) {
    redirect(ADMIN_URL . 'dashboard.php');
}

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $db->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            log_activity('Admin', $admin['id'], 'Admin Login', 'Logged into admin panel.');
            set_flash('success', 'Welcome to GoDrive Admin Panel!');
            redirect(ADMIN_URL . 'dashboard.php');
        } else {
            set_flash('error', 'Invalid admin credentials.');
        }
    } else {
        set_flash('error', 'Please enter email and password.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body style="background-color: #111827; height: 100vh; display: flex; align-items: center; justify-content: center;">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="bg-white rounded-4 p-4 p-md-5 shadow-lg border text-center">
        <img src="<?php echo BASE_URL; ?>logo.jpg" alt="GoDrive" class="mb-3" style="max-width: 190px; width: 100%; height: auto;" onerror="this.src='<?php echo BASE_URL; ?>assets/images/logo.jpg'">
        <h4 class="fw-bold text-dark mb-1">Admin Panel</h4>
        <p class="text-muted small mb-4">Authorized Personnel Access Only</p>

        <form action="login.php" method="POST">
          <div class="mb-3 text-start">
            <label class="form-label small fw-bold">Admin Email</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-user-shield text-warning"></i></span>
              <input type="email" name="email" class="form-control" placeholder="admin@godrive.com" required>
            </div>
          </div>

          <div class="mb-4 text-start">
            <label class="form-label small fw-bold">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-warning"></i></span>
              <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
          </div>

          <button type="submit" class="btn btn-gold btn-lg w-100">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Log In to Dashboard
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  <?php $flash = get_flash(); if ($flash): ?>
  Swal.fire({
    icon: '<?php echo $flash['type']; ?>',
    title: '<?php echo ucfirst($flash['type']); ?>',
    text: '<?php echo addslashes($flash['message']); ?>',
    confirmButtonColor: '#C8A124'
  });
  <?php endif; ?>
</script>
</body>
</html>
