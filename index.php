<?php
$page_title = "Home";
require_once __DIR__ . '/config/helpers.php';

// Fetch Sliders
$db = getDB();
$stmt_sliders = $db->query("SELECT * FROM sliders WHERE status = 'Active' ORDER BY sort_order ASC");
$sliders = $stmt_sliders->fetchAll();

// Fetch Brands & Categories for search filter
$brands = $db->query("SELECT * FROM brands WHERE status = 'Active'")->fetchAll();
$categories = $db->query("SELECT * FROM categories WHERE status = 'Active'")->fetchAll();

// Fetch Featured Cars
$stmt_featured = $db->query("SELECT c.*, b.name as brand_name, cat.name as category_name FROM cars c 
                             JOIN brands b ON c.brand_id = b.id 
                             JOIN categories cat ON c.category_id = cat.id 
                             WHERE c.status = 'Active' AND c.featured = 1 
                             ORDER BY c.id DESC LIMIT 6");
$featured_cars = $stmt_featured->fetchAll();

// Fetch Popular Cars
$stmt_popular = $db->query("SELECT c.*, b.name as brand_name, cat.name as category_name FROM cars c 
                            JOIN brands b ON c.brand_id = b.id 
                            JOIN categories cat ON c.category_id = cat.id 
                            WHERE c.status = 'Active' AND c.popular = 1 
                            ORDER BY c.id DESC LIMIT 6");
$popular_cars = $stmt_popular->fetchAll();

// Fetch Services
$services = $db->query("SELECT * FROM services WHERE status = 'Active' LIMIT 6")->fetchAll();

// Fetch Testimonials
$testimonials = $db->query("SELECT * FROM testimonials WHERE status = 'Active'")->fetchAll();

// Fetch FAQs
$faqs = $db->query("SELECT * FROM faq WHERE status = 'Active' LIMIT 5")->fetchAll();

require_once __DIR__ . '/includes/splash.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Hero Slider Section -->
<section class="hero-slider-section">
  <div class="swiper swiper-hero">
    <div class="swiper-wrapper">
      <?php if (!empty($sliders)): ?>
        <?php foreach ($sliders as $slide): ?>
          <div class="swiper-slide hero-slide-item" style="background-image: url('<?php echo BASE_URL; ?>assets/images/<?php echo $slide['image']; ?>');">
            <div class="hero-overlay"></div>
            <div class="container position-relative">
              <div class="hero-content" data-aos="fade-up">
                <span class="hero-subtitle"><?php echo sanitize($slide['subtitle']); ?></span>
                <h1 class="hero-title"><?php echo sanitize($slide['title']); ?></h1>
                <a href="<?php echo BASE_URL . $slide['button_link']; ?>" class="btn btn-gold btn-lg me-3">
                  <?php echo sanitize($slide['button_text']); ?> <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Default Hero Slide Fallback -->
        <div class="swiper-slide hero-slide-item" style="background-image: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1920&q=80');">
          <div class="hero-overlay"></div>
          <div class="container position-relative">
            <div class="hero-content" data-aos="fade-up">
              <span class="hero-subtitle">Premium Luxury Fleet</span>
              <h1 class="hero-title">Drive Your Dreams with GoDrive</h1>
              <p class="hero-description">Experience peak performance & ultimate luxury. Top-rated vehicles available for self-drive & chauffeur rentals.</p>
              <a href="cars.php" class="btn btn-gold btn-lg me-3">Explore Fleet <i class="fa-solid fa-arrow-right ms-2"></i></a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next text-gold"></div>
    <div class="swiper-button-prev text-gold"></div>
  </div>
</section>

<!-- Quick Search Form Widget -->
<div class="container">
  <div class="quick-search-box" data-aos="fade-up" data-aos-delay="100">
    <form action="cars.php" method="GET" class="row g-3 align-items-end">
      <div class="col-lg-3 col-md-6">
        <label><i class="fa-solid fa-car me-1 text-gold"></i> Brand</label>
        <select name="brand" class="form-select border-gold">
          <option value="">All Brands</option>
          <?php foreach ($brands as $b): ?>
            <option value="<?php echo $b['id']; ?>"><?php echo sanitize($b['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-lg-3 col-md-6">
        <label><i class="fa-solid fa-layer-group me-1 text-gold"></i> Category</label>
        <select name="category" class="form-select border-gold">
          <option value="">All Categories</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?php echo $c['id']; ?>"><?php echo sanitize($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-lg-2 col-md-4">
        <label><i class="fa-solid fa-gas-pump me-1 text-gold"></i> Fuel</label>
        <select name="fuel" class="form-select border-gold">
          <option value="">Any Fuel</option>
          <option value="Petrol">Petrol</option>
          <option value="Diesel">Diesel</option>
          <option value="Electric">Electric</option>
          <option value="Hybrid">Hybrid</option>
        </select>
      </div>

      <div class="col-lg-2 col-md-4">
        <label><i class="fa-solid fa-gears me-1 text-gold"></i> Transmission</label>
        <select name="transmission" class="form-select border-gold">
          <option value="">Any</option>
          <option value="Automatic">Automatic</option>
          <option value="Manual">Manual</option>
        </select>
      </div>

      <div class="col-lg-2 col-md-4">
        <button type="submit" class="btn btn-gold w-100 py-2">
          <i class="fa-solid fa-magnifying-glass me-2"></i> Search
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Featured Cars Section -->
<section class="py-5 mt-4">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-subtitle">Top Recommendations</span>
      <h2 class="section-title">Featured Cars</h2>
      <div class="gold-divider"></div>
    </div>

    <div class="row g-4">
      <?php foreach ($featured_cars as $car): ?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up">
          <div class="godrive-card">
            <div class="car-card-img-wrapper">
              <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $car['main_image']; ?>" alt="<?php echo sanitize($car['name']); ?>" class="car-card-img" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'">
              <span class="car-badge-status badge-<?php echo strtolower($car['availability_status']); ?>">
                <?php echo $car['availability_status']; ?>
              </span>
              <span class="car-badge-price">
                <?php echo format_price($car['rent_per_day']); ?><small class="fs-6 text-white-50">/day</small>
              </span>
            </div>
            <div class="p-4">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-dark text-warning"><?php echo sanitize($car['brand_name']); ?></span>
                <span class="text-muted small"><?php echo sanitize($car['category_name']); ?></span>
              </div>
              <h5 class="fw-bold mb-3"><?php echo sanitize($car['name']); ?></h5>

              <div class="car-specs-grid">
                <div class="car-spec-item"><i class="fa-solid fa-chair"></i> <?php echo $car['seats']; ?> Seats</div>
                <div class="car-spec-item"><i class="fa-solid fa-gas-pump"></i> <?php echo $car['fuel_type']; ?></div>
                <div class="car-spec-item"><i class="fa-solid fa-gears"></i> <?php echo $car['transmission']; ?></div>
              </div>

              <div class="d-flex gap-2 mt-3">
                <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-gold flex-grow-1">Details</a>
                <a href="booking.php?car_id=<?php echo $car['id']; ?>" class="btn btn-gold flex-grow-1">Book Now</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="py-5 bg-white border-top border-bottom">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-subtitle">The GoDrive Advantage</span>
      <h2 class="section-title">Why Choose Us</h2>
      <div class="gold-divider"></div>
    </div>

    <div class="row g-4">
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="process-card">
          <div class="process-number"><i class="fa-solid fa-shield-halved"></i></div>
          <h5 class="fw-bold mb-2">Pristine Fleet</h5>
          <p class="text-muted small">All vehicles are fully insured, regularly serviced, and thoroughly sanitized before delivery.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="process-card">
          <div class="process-number"><i class="fa-solid fa-coins"></i></div>
          <h5 class="fw-bold mb-2">Transparent Pricing</h5>
          <p class="text-muted small">No hidden surcharges. Complete break-down of daily rent, deposit, and driver fees.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="process-card">
          <div class="process-number"><i class="fa-solid fa-hand-holding-dollar"></i></div>
          <h5 class="fw-bold mb-2">Offline Payments</h5>
          <p class="text-muted small">Book online with instant confirmation and pay via cash or card at office pickup.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="process-card">
          <div class="process-number"><i class="fa-solid fa-headset"></i></div>
          <h5 class="fw-bold mb-2">24/7 Roadside Help</h5>
          <p class="text-muted small">Dedicated support team and breakdown assistance ready whenever you need us.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4-Step Rental Process -->
<section class="py-5">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-subtitle">How It Works</span>
      <h2 class="section-title">4 Simple Steps to Drive</h2>
      <div class="gold-divider"></div>
    </div>

    <div class="row g-4">
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-center p-4 bg-white rounded-3 shadow-sm border">
          <div class="fs-1 text-warning mb-3"><i class="fa-solid fa-car-side"></i></div>
          <h5 class="fw-bold">1. Select Vehicle</h5>
          <p class="text-muted small mb-0">Browse our luxury fleet and select the car matching your journey.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-center p-4 bg-white rounded-3 shadow-sm border">
          <div class="fs-1 text-warning mb-3"><i class="fa-solid fa-calendar-days"></i></div>
          <h5 class="fw-bold">2. Choose Dates</h5>
          <p class="text-muted small mb-0">Set your pickup & return dates with optional driver add-on.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="text-center p-4 bg-white rounded-3 shadow-sm border">
          <div class="fs-1 text-warning mb-3"><i class="fa-solid fa-file-invoice-dollar"></i></div>
          <h5 class="fw-bold">3. Confirm Booking</h5>
          <p class="text-muted small mb-0">Get instant booking ID with full printable PDF invoice statement.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
        <div class="text-center p-4 bg-white rounded-3 shadow-sm border">
          <div class="fs-1 text-warning mb-3"><i class="fa-solid fa-key"></i></div>
          <h5 class="fw-bold">4. Pay & Drive</h5>
          <p class="text-muted small mb-0">Pay offline at office or cash at pickup and hit the open road!</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Statistics Counter -->
<section class="counter-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3 col-6" data-aos="fade-up">
        <div class="counter-item">
          <div class="counter-value">150+</div>
          <div class="counter-label">Luxury Vehicles</div>
        </div>
      </div>
      <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
        <div class="counter-item">
          <div class="counter-value">12,500+</div>
          <div class="counter-label">Happy Drivers</div>
        </div>
      </div>
      <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
        <div class="counter-item">
          <div class="counter-value">25+</div>
          <div class="counter-label">Cities Covered</div>
        </div>
      </div>
      <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
        <div class="counter-item">
          <div class="counter-value">99.8%</div>
          <div class="counter-label">Punctuality Score</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Customer Reviews Testimonials Slider -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-subtitle">Client Experiences</span>
      <h2 class="section-title">Customer Reviews</h2>
      <div class="gold-divider"></div>
    </div>

    <div class="swiper swiper-testimonials py-4" data-aos="fade-up">
      <div class="swiper-wrapper">
        <?php foreach ($testimonials as $t): ?>
          <div class="swiper-slide">
            <div class="p-4 bg-light rounded-4 shadow-sm border text-center">
              <div class="text-warning mb-3 fs-5">
                <?php for ($i = 0; $i < $t['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
              </div>
              <p class="fst-italic text-secondary mb-4">"<?php echo sanitize($t['review']); ?>"</p>
              <h6 class="fw-bold mb-1"><?php echo sanitize($t['name']); ?></h6>
              <small class="text-muted"><?php echo sanitize($t['designation']); ?></small>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination mt-4"></div>
    </div>
  </div>
</section>

<!-- FAQ Accordion -->
<section class="py-5">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-subtitle">Questions & Answers</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <div class="gold-divider"></div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8" data-aos="fade-up">
        <div class="accordion border-0" id="faqAccordion">
          <?php foreach ($faqs as $index => $faq): ?>
            <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
              <h2 class="accordion-header" id="heading<?php echo $faq['id']; ?>">
                <button class="accordion-button <?php echo ($index !== 0) ? 'collapsed' : ''; ?> fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $faq['id']; ?>" aria-expanded="<?php echo ($index === 0) ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $faq['id']; ?>">
                  <?php echo sanitize($faq['question']); ?>
                </button>
              </h2>
              <div id="collapse<?php echo $faq['id']; ?>" class="accordion-collapse collapse <?php echo ($index === 0) ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $faq['id']; ?>" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-secondary">
                  <?php echo sanitize($faq['answer']); ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Swiper Initialize Script for Hero & Testimonials -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.swiper-hero', {
      loop: true,
      autoplay: {
        delay: 5000
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
      }
    });

    new Swiper('.swiper-testimonials', {
      slidesPerView: 1,
      spaceBetween: 25,
      loop: true,
      autoplay: {
        delay: 4000
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true
      },
      breakpoints: {
        768: {
          slidesPerView: 2
        },
        1024: {
          slidesPerView: 3
        }
      }
    });
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>