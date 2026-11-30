<?php
$page_title = "Contact Us";
require_once __DIR__ . '/config/helpers.php';
$settings = get_site_settings();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $db->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $subject, $message]);
        set_flash('success', 'Thank you! Your message has been sent successfully. We will contact you shortly.');
        redirect(BASE_URL . 'contact.php');
    } else {
        set_flash('error', 'Please fill in all required fields.');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-5 bg-dark text-white text-center" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container">
    <h1 class="fw-bold text-warning mb-2">Get in Touch</h1>
    <p class="lead text-muted mb-0">Have questions about luxury rentals or corporate packages? Contact our 24/7 team.</p>
  </div>
</div>

<div class="container py-5">
  <div class="row g-5">
    <!-- Contact Info Cards -->
    <div class="col-lg-5" data-aos="fade-right">
      <h3 class="fw-bold mb-4">Contact Information</h3>
      
      <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 shadow-sm border mb-3">
        <div class="p-3 bg-light text-warning rounded-circle fs-4"><i class="fa-solid fa-location-dot"></i></div>
        <div>
          <h6 class="fw-bold mb-0">Office Address</h6>
          <span class="text-secondary small"><?php echo sanitize($settings['address']); ?></span>
        </div>
      </div>

      <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 shadow-sm border mb-3">
        <div class="p-3 bg-light text-warning rounded-circle fs-4"><i class="fa-solid fa-phone"></i></div>
        <div>
          <h6 class="fw-bold mb-0">Phone & WhatsApp</h6>
          <span class="text-secondary small"><?php echo sanitize($settings['phone']); ?></span>
        </div>
      </div>

      <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 shadow-sm border mb-3">
        <div class="p-3 bg-light text-warning rounded-circle fs-4"><i class="fa-solid fa-envelope"></i></div>
        <div>
          <h6 class="fw-bold mb-0">Support Email</h6>
          <span class="text-secondary small"><?php echo sanitize($settings['email']); ?></span>
        </div>
      </div>

      <!-- Embedded Google Map -->
      <div class="rounded-4 overflow-hidden shadow-sm border mt-4">
        <?php echo $settings['map_iframe']; ?>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="col-lg-7" data-aos="fade-left">
      <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
        <h3 class="fw-bold mb-2">Send Us a Message</h3>
        <p class="text-muted mb-4 small">Fill out the form below and our vehicle reservation manager will respond within 30 minutes.</p>

        <form action="contact.php" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Full Name *</label>
              <input type="text" name="name" class="form-control" placeholder="John Doe" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Email Address *</label>
              <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Phone Number</label>
              <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Subject *</label>
              <input type="text" name="subject" class="form-control" placeholder="Inquiry about..." required>
            </div>

            <div class="col-12">
              <label class="form-label small fw-bold">Message *</label>
              <textarea name="message" class="form-control" rows="5" placeholder="Write your requirements here..." required></textarea>
            </div>

            <div class="col-12 mt-4">
              <button type="submit" class="btn btn-gold btn-lg w-100"><i class="fa-solid fa-paper-plane me-2"></i> Send Message</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
