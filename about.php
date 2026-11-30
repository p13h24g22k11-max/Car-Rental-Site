<?php
$page_title = "About Us";
require_once __DIR__ . '/config/helpers.php';
$settings = get_site_settings();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-5 bg-dark text-white text-center" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container">
    <h1 class="fw-bold text-warning mb-2">About GoDrive Car Rentals</h1>
    <p class="lead text-muted mb-0">Redefining luxury mobility with transparent pricing, zero deposit hassle, and premium vehicles.</p>
  </div>
</div>

<div class="container py-5">
  <!-- Mission & Vision Section -->
  <div class="row align-items-center g-5 mb-5">
    <div class="col-lg-6" data-aos="fade-right">
      <span class="section-subtitle">Our Journey & Philosophy</span>
      <h2 class="fw-bold mb-4">Driving Excellence Across Every Mile</h2>
      <p class="text-secondary">Established with a vision to revolutionize car rentals, <strong>GoDrive</strong> provides an unmatched fleet of premium sedans, SUVs, off-road 4x4s, and luxury vehicles. Whether you require a high-end executive ride for corporate meetings, a self-drive adventure vehicle, or a VIP wedding convoy, GoDrive delivers reliability, elegance, and safety.</p>
      
      <div class="row g-3 mt-3">
        <div class="col-sm-6">
          <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-warning">
            <h6 class="fw-bold mb-1"><i class="fa-solid fa-bullseye text-warning me-2"></i> Our Mission</h6>
            <p class="small text-muted mb-0">To make luxury mobility seamless, safe, and accessible through instant digital bookings and transparent offline payments.</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-warning">
            <h6 class="fw-bold mb-1"><i class="fa-solid fa-eye text-warning me-2"></i> Our Vision</h6>
            <p class="small text-muted mb-0">To become the world's most trusted premium car rental platform known for customer satisfaction and quality assurance.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6" data-aos="fade-left">
      <div class="position-relative">
        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80" alt="GoDrive Luxury Fleet" class="img-fluid rounded-4 shadow-lg">
        <div class="position-absolute bottom-0 end-0 bg-gold text-dark p-4 rounded-4 shadow-lg m-3 d-none d-sm-block">
          <h3 class="fw-bold mb-0">10+ Years</h3>
          <span class="small fw-semibold text-uppercase">Industry Leadership</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Achievements Banner -->
  <div class="bg-dark text-white rounded-4 p-5 my-5 shadow" data-aos="zoom-in" style="background: linear-gradient(135deg, #1F252A 0%, #111827 100%);">
    <div class="row text-center g-4">
      <div class="col-md-3 col-6">
        <div class="fs-1 fw-bold text-warning">150+</div>
        <div class="small text-muted text-uppercase">Pristine Fleet</div>
      </div>
      <div class="col-md-3 col-6">
        <div class="fs-1 fw-bold text-warning">25+</div>
        <div class="small text-muted text-uppercase">Branch Locations</div>
      </div>
      <div class="col-md-3 col-6">
        <div class="fs-1 fw-bold text-warning">15,000+</div>
        <div class="small text-muted text-uppercase">Successful Rentals</div>
      </div>
      <div class="col-md-3 col-6">
        <div class="fs-1 fw-bold text-warning">4.9 / 5</div>
        <div class="small text-muted text-uppercase">User Rating</div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
