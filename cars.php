<?php
$page_title = "Browse Cars";
require_once __DIR__ . '/config/helpers.php';

$db = getDB();

// Filters Input
$brand_filter = isset($_GET['brand']) ? (int)$_GET['brand'] : 0;
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$fuel_filter = isset($_GET['fuel']) ? sanitize($_GET['fuel']) : '';
$transmission_filter = isset($_GET['transmission']) ? sanitize($_GET['transmission']) : '';
$seats_filter = isset($_GET['seats']) ? (int)$_GET['seats'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
$search_query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$sort_by = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Construct SQL query
$where_clauses = ["c.status = 'Active'"];
$params = [];

if ($brand_filter > 0) {
    $where_clauses[] = "c.brand_id = ?";
    $params[] = $brand_filter;
}
if ($category_filter > 0) {
    $where_clauses[] = "c.category_id = ?";
    $params[] = $category_filter;
}
if (!empty($fuel_filter)) {
    $where_clauses[] = "c.fuel_type = ?";
    $params[] = $fuel_filter;
}
if (!empty($transmission_filter)) {
    $where_clauses[] = "c.transmission = ?";
    $params[] = $transmission_filter;
}
if ($seats_filter > 0) {
    $where_clauses[] = "c.seats >= ?";
    $params[] = $seats_filter;
}
if ($max_price > 0) {
    $where_clauses[] = "c.rent_per_day <= ?";
    $params[] = $max_price;
}
if (!empty($search_query)) {
    $where_clauses[] = "(c.name LIKE ? OR c.description LIKE ? OR b.name LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$where_sql = implode(' AND ', $where_clauses);

// Order BY
$order_sql = "ORDER BY c.id DESC";
if ($sort_by === 'price_asc') $order_sql = "ORDER BY c.rent_per_day ASC";
if ($sort_by === 'price_desc') $order_sql = "ORDER BY c.rent_per_day DESC";

// Count total
$count_stmt = $db->prepare("SELECT COUNT(*) FROM cars c JOIN brands b ON c.brand_id = b.id WHERE $where_sql");
$count_stmt->execute($params);
$total_cars = $count_stmt->fetchColumn();
$total_pages = ceil($total_cars / $limit);

// Fetch Cars
$sql = "SELECT c.*, b.name as brand_name, cat.name as category_name FROM cars c 
        JOIN brands b ON c.brand_id = b.id 
        JOIN categories cat ON c.category_id = cat.id 
        WHERE $where_sql $order_sql LIMIT $limit OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// Fetch filter datasets
$brands = $db->query("SELECT * FROM brands WHERE status = 'Active'")->fetchAll();
$categories = $db->query("SELECT * FROM categories WHERE status = 'Active'")->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container text-center">
    <h2 class="fw-bold text-warning mb-1">Our Luxury Vehicle Fleet</h2>
    <p class="text-muted mb-0">Browse and filter from top-tier luxury SUVs, sedans, sports, and executive cars.</p>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4">
    <!-- Sidebar Filters -->
    <div class="col-lg-3">
      <div class="p-4 bg-white rounded-3 border shadow-sm sticky-top" style="top: 90px; z-index: 10;">
        <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark d-flex justify-content-between align-items-center">
          <span><i class="fa-solid fa-filter text-warning me-2"></i> Filter Vehicles</span>
          <a href="cars.php" class="small text-muted text-decoration-none fw-normal">Reset</a>
        </h5>

        <form action="cars.php" method="GET">
          <!-- Keyword Search -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-uppercase">Search Keyword</label>
            <input type="text" name="q" class="form-control" placeholder="Model, name..." value="<?php echo sanitize($search_query); ?>">
          </div>

          <!-- Brand Filter -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-uppercase">Brand</label>
            <select name="brand" class="form-select">
              <option value="0">All Brands</option>
              <?php foreach ($brands as $b): ?>
                <option value="<?php echo $b['id']; ?>" <?php echo ($brand_filter == $b['id']) ? 'selected' : ''; ?>>
                  <?php echo sanitize($b['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Category Filter -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-uppercase">Category</label>
            <select name="category" class="form-select">
              <option value="0">All Categories</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo ($category_filter == $c['id']) ? 'selected' : ''; ?>>
                  <?php echo sanitize($c['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Fuel Type -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-uppercase">Fuel Type</label>
            <select name="fuel" class="form-select">
              <option value="">Any Fuel</option>
              <option value="Petrol" <?php echo ($fuel_filter === 'Petrol') ? 'selected' : ''; ?>>Petrol</option>
              <option value="Diesel" <?php echo ($fuel_filter === 'Diesel') ? 'selected' : ''; ?>>Diesel</option>
              <option value="Electric" <?php echo ($fuel_filter === 'Electric') ? 'selected' : ''; ?>>Electric</option>
              <option value="Hybrid" <?php echo ($fuel_filter === 'Hybrid') ? 'selected' : ''; ?>>Hybrid</option>
            </select>
          </div>

          <!-- Transmission -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-uppercase">Transmission</label>
            <select name="transmission" class="form-select">
              <option value="">Any</option>
              <option value="Automatic" <?php echo ($transmission_filter === 'Automatic') ? 'selected' : ''; ?>>Automatic</option>
              <option value="Manual" <?php echo ($transmission_filter === 'Manual') ? 'selected' : ''; ?>>Manual</option>
            </select>
          </div>

          <!-- Minimum Seats -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-uppercase">Min Seats</label>
            <select name="seats" class="form-select">
              <option value="0">Any Capacity</option>
              <option value="2" <?php echo ($seats_filter == 2) ? 'selected' : ''; ?>>2+ Seats</option>
              <option value="4" <?php echo ($seats_filter == 4) ? 'selected' : ''; ?>>4+ Seats</option>
              <option value="5" <?php echo ($seats_filter == 5) ? 'selected' : ''; ?>>5+ Seats</option>
              <option value="7" <?php echo ($seats_filter == 7) ? 'selected' : ''; ?>>7+ Seats</option>
            </select>
          </div>

          <!-- Sort Order -->
          <div class="mb-4">
            <label class="form-label small fw-bold text-uppercase">Sort By</label>
            <select name="sort" class="form-select">
              <option value="newest" <?php echo ($sort_by === 'newest') ? 'selected' : ''; ?>>Newest First</option>
              <option value="price_asc" <?php echo ($sort_by === 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
              <option value="price_desc" <?php echo ($sort_by === 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
            </select>
          </div>

          <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-check me-2"></i> Apply Filters</button>
        </form>
      </div>
    </div>

    <!-- Vehicles List Grid -->
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Showing <strong><?php echo count($cars); ?></strong> of <strong><?php echo $total_cars; ?></strong> vehicles</p>
      </div>

      <?php if (!empty($cars)): ?>
        <div class="row g-4">
          <?php foreach ($cars as $car): ?>
            <div class="col-md-6 col-lg-4">
              <div class="godrive-card h-100 d-flex flex-column">
                <div class="car-card-img-wrapper">
                  <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $car['main_image']; ?>" alt="<?php echo sanitize($car['name']); ?>" class="car-card-img" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'">
                  <span class="car-badge-status badge-<?php echo strtolower($car['availability_status']); ?>">
                    <?php echo $car['availability_status']; ?>
                  </span>
                  <span class="car-badge-price">
                    <?php echo format_price($car['rent_per_day']); ?><small class="fs-6 text-white-50">/day</small>
                  </span>
                </div>
                <div class="p-4 d-flex flex-column flex-grow-1">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark text-warning"><?php echo sanitize($car['brand_name']); ?></span>
                    <span class="text-muted small"><?php echo sanitize($car['category_name']); ?></span>
                  </div>
                  <h5 class="fw-bold mb-3"><?php echo sanitize($car['name']); ?></h5>
                  
                  <div class="car-specs-grid mt-auto">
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

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
          <nav class="mt-5">
            <ul class="pagination justify-content-center">
              <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo ($page === $i) ? 'active' : ''; ?>">
                  <a class="page-item link-gold page-link" href="cars.php?page=<?php echo $i; ?>&brand=<?php echo $brand_filter; ?>&category=<?php echo $category_filter; ?>&fuel=<?php echo $fuel_filter; ?>&transmission=<?php echo $transmission_filter; ?>&sort=<?php echo $sort_by; ?>">
                    <?php echo $i; ?>
                  </a>
                </li>
              <?php endfor; ?>
            </ul>
          </nav>
        <?php endif; ?>

      <?php else: ?>
        <div class="text-center py-5 bg-white rounded-3 border">
          <i class="fa-solid fa-car-rear fs-1 text-muted mb-3"></i>
          <h4 class="fw-bold">No Vehicles Match Your Criteria</h4>
          <p class="text-muted">Try resetting your filters or adjusting search parameters.</p>
          <a href="cars.php" class="btn btn-gold mt-2">View All Cars</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
