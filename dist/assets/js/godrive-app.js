/* ==========================================================================
   GoDrive Car Rental - Static Client Application (Netlify Edition)
   ========================================================================== */

(function () {
  const FALLBACK_CAR_IMG = 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80';

  const SETTINGS = {
    company_name: 'GoDrive Car Rentals',
    phone: '+1 (800) 463-7483',
    email: 'support@godrive.com',
    address: '100 Luxury Drive, Fleet Tower, Suite 500, New York, NY 10001',
    footer_text: 'GoDrive is a premier luxury and self-drive car rental platform delivering unmatched vehicle quality, transparent pricing, and 24/7 customer support.',
    facebook: 'https://facebook.com',
    twitter: 'https://twitter.com',
    instagram: 'https://instagram.com',
    linkedin: 'https://linkedin.com',
    currency: '$'
  };

  const BRANDS = [
    { id: 1, name: 'Toyota' },
    { id: 2, name: 'BMW' },
    { id: 3, name: 'Audi' },
    { id: 4, name: 'Mahindra' },
    { id: 5, name: 'Hyundai' },
    { id: 6, name: 'Mercedes-Benz' },
    { id: 7, name: 'Porsche' }
  ];

  const CATEGORIES = [
    { id: 1, name: 'SUV', description: 'Spacious, high ground clearance, powerful terrain handling.' },
    { id: 2, name: 'Sedan', description: 'Comfortable 4-door vehicle, ideal for city and highway drives.' },
    { id: 3, name: 'Luxury', description: 'Top-tier luxury vehicles with extreme comfort and tech.' },
    { id: 4, name: 'Sports', description: 'High performance, sleek aerodynamics, thrilling experience.' },
    { id: 5, name: 'Hatchback', description: 'Compact, fuel efficient, perfect for quick city commutes.' }
  ];

  const CARS = [
    {
      id: 1,
      name: 'Toyota Fortuner Legender',
      brand_id: 1,
      brand_name: 'Toyota',
      category_id: 1,
      category_name: 'SUV',
      model: '2024',
      reg_number: 'MH-12-GD-1001',
      fuel_type: 'Diesel',
      transmission: 'Automatic',
      seats: 7,
      mileage: '12.5 km/l',
      color: 'Pearl White',
      rent_per_day: 4500,
      security_deposit: 5000,
      description: 'Experience unmatched dominance and luxury with the Toyota Fortuner Legender. Comes with 4x4 capability, aggressive styling, and high-end interiors.',
      features: ['Leather Seats', '360 Camera', 'Sunroof', 'Apple CarPlay', 'AWD', 'Climate Control', 'Cruise Control'],
      availability_status: 'Available',
      featured: true,
      popular: true,
      main_image: 'assets/images/cars/cars_6a85a20879c6a.jpg',
      gallery: ['assets/images/cars/cars_6a85a20879c6a.jpg', 'assets/images/cars/cars_6a86954c1fc56.jpg']
    },
    {
      id: 2,
      name: 'BMW 5 Series M Sport',
      brand_id: 2,
      brand_name: 'BMW',
      category_id: 3,
      category_name: 'Luxury',
      model: '2023',
      reg_number: 'DL-01-GD-2002',
      fuel_type: 'Petrol',
      transmission: 'Automatic',
      seats: 5,
      mileage: '14.0 km/l',
      color: 'Carbon Black',
      rent_per_day: 7500,
      security_deposit: 10000,
      description: 'The ultimate executive sedan. Blending dynamic driving performance with state-of-the-art interior craftsmanship.',
      features: ['M Sport Package', 'Harman Kardon Sound', 'Ambient Lighting', 'Gesture Control', 'Wireless Charging'],
      availability_status: 'Available',
      featured: true,
      popular: true,
      main_image: 'assets/images/BMW 5 Series M Sport.jpg',
      gallery: ['assets/images/BMW 5 Series M Sport.jpg', 'assets/images/BMW 5 Series M Sport1.jpg']
    },
    {
      id: 3,
      name: 'Audi Q7 55 TFSI',
      brand_id: 3,
      brand_name: 'Audi',
      category_id: 1,
      category_name: 'SUV',
      model: '2024',
      reg_number: 'KA-05-GD-3003',
      fuel_type: 'Petrol',
      transmission: 'Automatic',
      seats: 7,
      mileage: '10.8 km/l',
      color: 'Navarra Blue',
      rent_per_day: 8500,
      security_deposit: 10000,
      description: 'Seven seats of pure luxury. Quattro all-wheel drive, virtual cockpit, and adaptive air suspension for smooth highway cruising.',
      features: ['Quattro AWD', 'Panoramic Sunroof', 'Virtual Cockpit', 'Matrix LED', 'Bang & Olufsen Audio'],
      availability_status: 'Available',
      featured: true,
      popular: false,
      main_image: 'assets/images/cars/cars_6a8691d6e4b7a.jpg',
      gallery: ['assets/images/cars/cars_6a8691d6e4b7a.jpg', 'assets/images/cars/cars_6a8695ad6e582.jpg']
    },
    {
      id: 4,
      name: 'Mahindra Thar 4x4 LX',
      brand_id: 4,
      brand_name: 'Mahindra',
      category_id: 1,
      category_name: 'SUV',
      model: '2023',
      reg_number: 'HR-26-GD-4004',
      fuel_type: 'Diesel',
      transmission: 'Manual',
      seats: 4,
      mileage: '13.0 km/l',
      color: 'Rage Red',
      rent_per_day: 3200,
      security_deposit: 4000,
      description: 'Iconic off-roader designed for adventure seekers. Removable hardtop, water-wading capability, and rugged terrain dominance.',
      features: ['4x4 Transfer Case', 'Touchscreen', 'Convertible Top', 'All-Terrain Tires', 'Hill Descent Control'],
      availability_status: 'Available',
      featured: false,
      popular: true,
      main_image: 'assets/images/Mahindra Thar 4x4 LX.jpg',
      gallery: ['assets/images/Mahindra Thar 4x4 LX.jpg']
    },
    {
      id: 5,
      name: 'Hyundai Creta SX(O)',
      brand_id: 5,
      brand_name: 'Hyundai',
      category_id: 1,
      category_name: 'SUV',
      model: '2024',
      reg_number: 'UP-16-GD-5005',
      fuel_type: 'Petrol',
      transmission: 'Automatic',
      seats: 5,
      mileage: '16.5 km/l',
      color: 'Titan Grey',
      rent_per_day: 2500,
      security_deposit: 3000,
      description: 'The king of compact SUVs. Dynamic panoramic sunroof, ventilated front seats, and smooth ride quality for family trips.',
      features: ['Ventilated Seats', 'Panoramic Sunroof', 'ADAS Level 2', 'Bose Sound System', 'Wireless Apple CarPlay'],
      availability_status: 'Available',
      featured: true,
      popular: true,
      main_image: 'assets/images/Hyundai Creta SX(O).jpg',
      gallery: ['assets/images/Hyundai Creta SX(O).jpg']
    },
    {
      id: 6,
      name: 'Mercedes-Benz E-Class LWB',
      brand_id: 6,
      brand_name: 'Mercedes-Benz',
      category_id: 3,
      category_name: 'Luxury',
      model: '2023',
      reg_number: 'MH-02-GD-6006',
      fuel_type: 'Diesel',
      transmission: 'Automatic',
      seats: 5,
      mileage: '15.2 km/l',
      color: 'Obsidian Black',
      rent_per_day: 9000,
      security_deposit: 12000,
      description: 'Rear-seat luxury redefined. Extended wheelbase, recliner seats, Burmester surround sound, and cloud-like air suspension.',
      features: ['Chauffeur Package', 'Reclining Rear Seats', 'Panoramic Roof', 'Burmester Audio', 'Active Brake Assist'],
      availability_status: 'Available',
      featured: true,
      popular: true,
      main_image: 'assets/images/Mercedes-Benz E-Class LWB.png',
      gallery: ['assets/images/Mercedes-Benz E-Class LWB.png']
    },
    {
      id: 7,
      name: 'Porsche 911 Carrera S',
      brand_id: 7,
      brand_name: 'Porsche',
      category_id: 4,
      category_name: 'Sports',
      model: '2024',
      reg_number: 'DL-03-GD-7007',
      fuel_type: 'Petrol',
      transmission: 'Automatic',
      seats: 2,
      mileage: '9.5 km/l',
      color: 'Guards Red',
      rent_per_day: 18000,
      security_deposit: 25000,
      description: 'Pure adrenaline. Twin-turbo flat-six engine delivering explosive acceleration and iconic sports car handling.',
      features: ['Sport Chrono Package', 'PASM Suspension', 'Sport Exhaust', 'Carbon Fiber Trim', 'Launch Control'],
      availability_status: 'Available',
      featured: true,
      popular: false,
      main_image: 'assets/images/Porsche 911 Carrera S.jpg',
      gallery: ['assets/images/Porsche 911 Carrera S.jpg', 'assets/images/Porsche 911 Carrera S1.jpg']
    }
  ];

  const SLIDERS = [
    {
      title: 'Drive Your Dreams with GoDrive',
      subtitle: 'Experience peak performance & ultimate luxury. Premium cars available 24/7.',
      image: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1920&q=80',
      button_text: 'Book Now',
      button_link: 'cars.html'
    },
    {
      title: 'Premium Corporate & Self-Drive Rental',
      subtitle: 'Transparent pricing, zero hidden charges, instant booking confirmation.',
      image: 'https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1920&q=80',
      button_text: 'Browse Cars',
      button_link: 'cars.html'
    },
    {
      title: 'Unmatched Comfort for Every Journey',
      subtitle: 'From rugged 4x4 SUVs to sleek sports sedans, find your perfect ride.',
      image: 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?auto=format&fit=crop&w=1920&q=80',
      button_text: 'Our Services',
      button_link: 'services.html'
    }
  ];

  const SERVICES = [
    {
      title: 'Airport Pickup & Drop',
      icon: 'fa-plane-departure',
      short_desc: 'Seamless, punctual luxury transfer to and from all major airport terminals.',
      full_desc: 'Enjoy stress-free travel after a long flight. Our professional chauffeur meets you at the arrivals terminal with your preferred vehicle, handles luggage, and gets you to your destination in ultimate comfort.'
    },
    {
      title: 'Self-Drive Rentals',
      icon: 'fa-key',
      short_desc: 'Freedom of unlimited mobility with well-maintained, sanitized vehicles.',
      full_desc: 'Experience complete freedom on the road. Pick up any vehicle from our extensive fleet and drive at your own pace with 24/7 roadside assistance.'
    },
    {
      title: 'Luxury & VIP Convoy',
      icon: 'fa-crown',
      short_desc: 'Chauffeur-driven luxury sedans & SUVs for high-profile executives.',
      full_desc: 'Elevate your business trips and red-carpet events with our top-of-the-line Mercedes, BMW, and Audi executive vehicles driven by certified professional chauffeurs.'
    },
    {
      title: 'Wedding & Event Rentals',
      icon: 'fa-ring',
      short_desc: 'Decorated luxury fleets to make your special day memorable.',
      full_desc: 'Make a grand entrance on your wedding day with our pristine luxury sedans and sports convertibles. Custom floral decorations and uniform drivers included.'
    },
    {
      title: 'Corporate Long-Term Rental',
      icon: 'fa-building',
      short_desc: 'Flexible monthly & annual fleet management packages for businesses.',
      full_desc: 'Tailored corporate rental packages for companies needing executive mobility without capital expenditure. Includes full maintenance and replacement vehicles.'
    },
    {
      title: 'Outstation & Road Trips',
      icon: 'fa-route',
      short_desc: 'Unlimited mileage plans equipped for long highway journeys.',
      full_desc: 'Plan weekend getaways or long road trips across state borders with peace of mind. All vehicles are equipped with GPS navigation and highway toll passes.'
    }
  ];

  const TESTIMONIALS = [
    {
      name: 'Michael Scott',
      designation: 'Regional Manager, Dunder Mifflin',
      review: 'GoDrive made our corporate luxury car rental completely hassle-free. The BMW 5 Series was spotless and punctually delivered!',
      rating: 5
    },
    {
      name: 'Elena Rostova',
      designation: 'Travel & Lifestyle Blogger',
      review: 'The splash screen and overall booking experience on GoDrive is top-notch! Best luxury fleet for wedding and weekend getaways.',
      rating: 5
    },
    {
      name: 'David Warner',
      designation: 'Architect',
      review: 'Super transparent pricing. No hidden fees, instant invoice generation, and smooth cash payment at office!',
      rating: 5
    }
  ];

  const FAQS = [
    {
      id: 1,
      question: 'What documents are required to rent a car?',
      answer: 'You will need a valid Driving License, a government ID proof (Aadhaar, Passport, or National ID), and a utility bill or address proof for self-drive rentals.'
    },
    {
      id: 2,
      question: 'Is a security deposit mandatory?',
      answer: 'Yes, a refundable security deposit is collected at pickup. It is fully refunded upon vehicle inspection at return.'
    },
    {
      id: 3,
      question: 'How does the offline payment system work?',
      answer: 'You can book your car online without paying immediately. Payment is settled in cash or card when you pick up the car at our office or upon delivery.'
    },
    {
      id: 4,
      question: 'Can I hire a driver with the rental car?',
      answer: 'Yes! You can check the "Driver Required" option while making a booking. Professional driver charges are clearly calculated in your total.'
    },
    {
      id: 5,
      question: 'What is the cancellation policy?',
      answer: 'You can cancel any pending booking free of charge up to 6 hours before pickup directly from your user dashboard.'
    }
  ];

  const INITIAL_REVIEWS = [
    {
      car_id: 1,
      user_name: 'John Doe',
      rating: 5,
      comment: 'Smooth delivery, brand new Fortuner in pristine condition! Driver was very polite.',
      created_at: 'Aug 13, 2026'
    }
  ];

  const INITIAL_BOOKINGS = [
    {
      booking_code: 'GD-2026-1001',
      car_id: 1,
      car_name: 'Toyota Fortuner Legender',
      brand_name: 'Toyota',
      pickup_date: '2026-08-10',
      return_date: '2026-08-13',
      pickup_time: '10:00',
      return_time: '18:00',
      pickup_location: 'Airport Terminal 2',
      return_location: 'City Office Branch',
      driver_required: true,
      special_instructions: 'Please ensure car is sanitized and child seat ready.',
      total_days: 3,
      rent_amount: 13500,
      driver_charges: 150,
      security_deposit: 5000,
      grand_total: 18650,
      payment_method: 'Cash at Pickup',
      booking_status: 'Approved',
      customer_name: 'John Doe',
      customer_email: 'user@godrive.com',
      created_at: '2026-08-08'
    }
  ];

  const STORAGE_KEYS = {
    USER: 'godrive_user',
    BOOKINGS: 'godrive_bookings',
    WISHLIST: 'godrive_wishlist'
  };

  function esc(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function formatMoney(amount) {
    return SETTINGS.currency + Number(amount || 0).toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function getUser() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEYS.USER) || 'null');
    } catch {
      return null;
    }
  }

  function setUser(user) {
    if (user) {
      localStorage.setItem(STORAGE_KEYS.USER, JSON.stringify(user));
    } else {
      localStorage.removeItem(STORAGE_KEYS.USER);
    }
  }

  function getBookings() {
    try {
      const saved = JSON.parse(localStorage.getItem(STORAGE_KEYS.BOOKINGS) || 'null');
      if (Array.isArray(saved)) return saved;
    } catch {}
    localStorage.setItem(STORAGE_KEYS.BOOKINGS, JSON.stringify(INITIAL_BOOKINGS));
    return [...INITIAL_BOOKINGS];
  }

  function saveBookings(list) {
    localStorage.setItem(STORAGE_KEYS.BOOKINGS, JSON.stringify(list));
  }

  function getWishlist() {
    try {
      const saved = JSON.parse(localStorage.getItem(STORAGE_KEYS.WISHLIST) || '[]');
      return Array.isArray(saved) ? saved.map(Number) : [];
    } catch {
      return [];
    }
  }

  function saveWishlist(ids) {
    localStorage.setItem(STORAGE_KEYS.WISHLIST, JSON.stringify(ids));
  }

  function toggleWishlist(carId) {
    const id = Number(carId);
    const list = getWishlist();
    const idx = list.indexOf(id);
    let added = false;
    if (idx === -1) {
      list.push(id);
      added = true;
    } else {
      list.splice(idx, 1);
    }
    saveWishlist(list);
    return added;
  }

  function getQueryParam(name) {
    return new URLSearchParams(window.location.search).get(name) || '';
  }

  function renderNavbar(activePage) {
    const mount = document.getElementById('app-navbar');
    if (!mount) return;
    const user = getUser();
    const wishlistCount = getWishlist().length;

    const authHtml = user
      ? `
        <div class="dropdown">
          <button class="btn btn-outline-gold dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-user-circle"></i>
            <span>${esc(user.name)}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userMenuDropdown">
            <li><a class="dropdown-item" href="my-bookings.html"><i class="fa-solid fa-calendar-check me-2 text-warning"></i> My Bookings</a></li>
            <li><a class="dropdown-item" href="wishlist.html"><i class="fa-solid fa-heart me-2 text-warning"></i> Wishlist <span class="badge bg-warning text-dark ms-1">${wishlistCount}</span></a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" id="logoutBtn"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
          </ul>
        </div>`
      : `
        <a href="wishlist.html" class="btn btn-outline-light position-relative" title="Saved Vehicles">
          <i class="fa-solid fa-heart text-warning"></i>
          ${wishlistCount > 0 ? `<span class="badge bg-warning text-dark ms-1">${wishlistCount}</span>` : ''}
        </a>
        <a href="login.html" class="btn btn-outline-gold">Login</a>
        <a href="register.html" class="btn btn-gold">Register</a>`;

    mount.innerHTML = `
      <nav class="navbar navbar-expand-lg navbar-godrive sticky-top">
        <div class="container">
          <a class="navbar-brand" href="index.html">
            <img src="logo.jpg" alt="GoDrive Logo" onerror="this.src='assets/images/logo.jpg'">
          </a>
          <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGoDrive" aria-controls="navbarGoDrive" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars text-white fs-3"></i>
          </button>
          <div class="collapse navbar-collapse" id="navbarGoDrive">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
              <li class="nav-item"><a class="nav-link ${activePage === 'home' ? 'active' : ''}" href="index.html">Home</a></li>
              <li class="nav-item"><a class="nav-link ${activePage === 'cars' || activePage === 'car-details' ? 'active' : ''}" href="cars.html">Fleet & Cars</a></li>
              <li class="nav-item"><a class="nav-link ${activePage === 'services' ? 'active' : ''}" href="services.html">Services</a></li>
              <li class="nav-item"><a class="nav-link ${activePage === 'about' ? 'active' : ''}" href="about.html">About Us</a></li>
              <li class="nav-item"><a class="nav-link ${activePage === 'contact' ? 'active' : ''}" href="contact.html">Contact</a></li>
              <li class="nav-item"><a class="nav-link ${activePage === 'my-bookings' ? 'active' : ''}" href="my-bookings.html">My Bookings</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">${authHtml}</div>
          </div>
        </div>
      </nav>`;

    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
      logoutBtn.addEventListener('click', function (e) {
        e.preventDefault();
        setUser(null);
        window.location.href = 'index.html';
      });
    }
  }

  function renderFooter() {
    const mount = document.getElementById('app-footer');
    if (!mount) return;
    mount.innerHTML = `
      <footer class="footer-godrive">
        <div class="container">
          <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
              <a href="index.html">
                <img src="logo.jpg" alt="GoDrive Logo" class="footer-brand-logo" onerror="this.src='assets/images/logo.jpg'">
              </a>
              <p class="mt-3">${esc(SETTINGS.footer_text)}</p>
              <div class="d-flex mt-4">
                <a href="${SETTINGS.facebook}" class="footer-social-icon" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="${SETTINGS.twitter}" class="footer-social-icon" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="${SETTINGS.instagram}" class="footer-social-icon" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
                <a href="${SETTINGS.linkedin}" class="footer-social-icon" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a>
              </div>
            </div>
            <div class="col-lg-2 col-md-6">
              <h5 class="footer-title">Quick Links</h5>
              <ul class="footer-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="cars.html">Fleet & Cars</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="contact.html">Contact</a></li>
              </ul>
            </div>
            <div class="col-lg-3 col-md-6">
              <h5 class="footer-title">Vehicle Fleet</h5>
              <ul class="footer-links">
                <li><a href="cars.html?category=1">Luxury SUVs</a></li>
                <li><a href="cars.html?category=2">Executive Sedans</a></li>
                <li><a href="cars.html?category=3">Luxury Class</a></li>
                <li><a href="cars.html?category=4">Sports Cars</a></li>
                <li><a href="cars.html?category=5">City Hatchbacks</a></li>
              </ul>
            </div>
            <div class="col-lg-3 col-md-6">
              <h5 class="footer-title">Headquarters</h5>
              <p><i class="fa-solid fa-location-dot me-2 text-warning"></i> ${esc(SETTINGS.address)}</p>
              <p><i class="fa-solid fa-phone me-2 text-warning"></i> ${esc(SETTINGS.phone)}</p>
              <p><i class="fa-solid fa-envelope me-2 text-warning"></i> ${esc(SETTINGS.email)}</p>
            </div>
          </div>
          <hr class="border-secondary">
          <div class="row align-items-center py-3">
            <div class="col-md-6 text-center text-md-start">
              <p class="mb-0 text-muted">&copy; ${new Date().getFullYear()} <strong>GoDrive</strong>. All Rights Reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
              <span class="text-muted small me-3"><i class="fa-solid fa-shield-halved text-success me-1"></i> Safe & Secure Offline Payments</span>
            </div>
          </div>
        </div>
      </footer>
      <button id="scroll-to-top" title="Go to top"><i class="fa-solid fa-arrow-up"></i></button>`;
  }

  function renderCarCard(car) {
    const wishlisted = getWishlist().includes(car.id);
    return `
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="godrive-card h-100 d-flex flex-column">
          <div class="car-card-img-wrapper">
            <img src="${esc(car.main_image)}" alt="${esc(car.name)}" class="car-card-img" onerror="this.src='${FALLBACK_CAR_IMG}'">
            <span class="car-badge-status badge-${car.availability_status.toLowerCase()}">${esc(car.availability_status)}</span>
            <span class="car-badge-price">${formatMoney(car.rent_per_day)}<small class="fs-6 text-white-50">/day</small></span>
            <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-2 rounded-circle js-wishlist-btn" data-car-id="${car.id}" title="Toggle Wishlist" style="width:36px;height:36px;">
              <i class="${wishlisted ? 'fa-solid fa-heart text-danger' : 'fa-regular fa-heart text-white'}"></i>
            </button>
          </div>
          <div class="p-4 flex-grow-1 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-dark text-warning">${esc(car.brand_name)}</span>
              <span class="text-muted small">${esc(car.category_name)}</span>
            </div>
            <h5 class="fw-bold mb-3">${esc(car.name)}</h5>
            <div class="car-specs-grid">
              <div class="car-spec-item"><i class="fa-solid fa-chair"></i> ${car.seats} Seats</div>
              <div class="car-spec-item"><i class="fa-solid fa-gas-pump"></i> ${esc(car.fuel_type)}</div>
              <div class="car-spec-item"><i class="fa-solid fa-gears"></i> ${esc(car.transmission)}</div>
            </div>
            <div class="d-flex gap-2 mt-auto pt-3">
              <a href="car-details.html?id=${car.id}" class="btn btn-outline-gold flex-grow-1">Details</a>
              <a href="booking.html?car_id=${car.id}" class="btn btn-gold flex-grow-1">Book Now</a>
            </div>
          </div>
        </div>
      </div>`;
  }

  function bindWishlistButtons(root = document) {
    root.querySelectorAll('.js-wishlist-btn').forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        const added = toggleWishlist(this.dataset.carId);
        const icon = this.querySelector('i');
        if (icon) {
          icon.className = added ? 'fa-solid fa-heart text-danger' : 'fa-regular fa-heart text-white';
        }
        renderNavbar(document.body.dataset.page);
        if (window.Swal) {
          Swal.fire({
            icon: added ? 'success' : 'info',
            title: added ? 'Added to Wishlist' : 'Removed from Wishlist',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1800
          });
        }
      });
    });
  }

  function initHomePage() {
    const sliderWrap = document.getElementById('hero-slides');
    if (sliderWrap) {
      sliderWrap.innerHTML = SLIDERS.map(slide => `
        <div class="swiper-slide hero-slide-item" style="background-image: url('${esc(slide.image)}');">
          <div class="hero-overlay"></div>
          <div class="container position-relative">
            <div class="hero-content" data-aos="fade-up">
              <span class="hero-subtitle">${esc(slide.subtitle)}</span>
              <h1 class="hero-title">${esc(slide.title)}</h1>
              <a href="${esc(slide.button_link)}" class="btn btn-gold btn-lg me-3">
                ${esc(slide.button_text)} <i class="fa-solid fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>`).join('');
    }

    const brandSelect = document.getElementById('home-brand-select');
    if (brandSelect) {
      brandSelect.innerHTML = '<option value="">All Brands</option>' +
        BRANDS.map(b => `<option value="${b.id}">${esc(b.name)}</option>`).join('');
    }

    const categorySelect = document.getElementById('home-category-select');
    if (categorySelect) {
      categorySelect.innerHTML = '<option value="">All Categories</option>' +
        CATEGORIES.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
    }

    const featuredGrid = document.getElementById('featured-cars-grid');
    if (featuredGrid) {
      featuredGrid.innerHTML = CARS.filter(c => c.featured).slice(0, 6).map(renderCarCard).join('');
      bindWishlistButtons(featuredGrid);
    }

    const testimonialsWrap = document.getElementById('testimonials-slides');
    if (testimonialsWrap) {
      testimonialsWrap.innerHTML = TESTIMONIALS.map(t => `
        <div class="swiper-slide">
          <div class="p-4 bg-dark rounded-4 shadow-sm border text-center">
            <div class="text-warning mb-3 fs-5">${'<i class="fa-solid fa-star"></i> '.repeat(t.rating)}</div>
            <p class="fst-italic text-light mb-4">"${esc(t.review)}"</p>
            <h6 class="fw-bold mb-1 text-white">${esc(t.name)}</h6>
            <small class="text-muted">${esc(t.designation)}</small>
          </div>
        </div>`).join('');
    }

    const faqWrap = document.getElementById('faqAccordion');
    if (faqWrap) {
      faqWrap.innerHTML = FAQS.map((faq, idx) => `
        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
          <h2 class="accordion-header" id="heading${faq.id}">
            <button class="accordion-button ${idx !== 0 ? 'collapsed' : ''} fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${faq.id}" aria-expanded="${idx === 0}" aria-controls="collapse${faq.id}">
              ${esc(faq.question)}
            </button>
          </h2>
          <div id="collapse${faq.id}" class="accordion-collapse collapse ${idx === 0 ? 'show' : ''}" aria-labelledby="heading${faq.id}" data-bs-parent="#faqAccordion">
            <div class="accordion-body">${esc(faq.answer)}</div>
          </div>
        </div>`).join('');
    }

    if (window.Swiper) {
      new Swiper('.swiper-hero', {
        loop: true,
        autoplay: { delay: 5000 },
        pagination: { el: '.swiper-pagination', clickable: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
      });

      new Swiper('.swiper-testimonials', {
        slidesPerView: 1,
        spaceBetween: 25,
        loop: true,
        autoplay: { delay: 4000 },
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
      });
    }
  }

  function initCarsPage() {
    const form = document.getElementById('cars-filter-form');
    const grid = document.getElementById('cars-grid');
    const countLabel = document.getElementById('cars-count-label');
    if (!form || !grid) return;

    const brandSel = form.querySelector('[name="brand"]');
    const catSel = form.querySelector('[name="category"]');
    brandSel.innerHTML = '<option value="0">All Brands</option>' + BRANDS.map(b => `<option value="${b.id}">${esc(b.name)}</option>`).join('');
    catSel.innerHTML = '<option value="0">All Categories</option>' + CATEGORIES.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');

    // Apply initial query params
    ['q', 'brand', 'category', 'fuel', 'transmission', 'seats', 'sort'].forEach(key => {
      const val = getQueryParam(key);
      if (val && form.elements[key]) {
        form.elements[key].value = val;
      }
    });

    function renderFiltered() {
      const q = (form.elements.q.value || '').trim().toLowerCase();
      const brand = Number(form.elements.brand.value || 0);
      const category = Number(form.elements.category.value || 0);
      const fuel = form.elements.fuel.value || '';
      const transmission = form.elements.transmission.value || '';
      const seats = Number(form.elements.seats.value || 0);
      const sort = form.elements.sort.value || 'newest';

      let list = CARS.filter(car => {
        if (brand > 0 && car.brand_id !== brand) return false;
        if (category > 0 && car.category_id !== category) return false;
        if (fuel && car.fuel_type !== fuel) return false;
        if (transmission && car.transmission !== transmission) return false;
        if (seats > 0 && car.seats < seats) return false;
        if (q) {
          const hay = `${car.name} ${car.brand_name} ${car.category_name} ${car.description}`.toLowerCase();
          if (!hay.includes(q)) return false;
        }
        return true;
      });

      if (sort === 'price_asc') list.sort((a, b) => a.rent_per_day - b.rent_per_day);
      else if (sort === 'price_desc') list.sort((a, b) => b.rent_per_day - a.rent_per_day);
      else list.sort((a, b) => b.id - a.id);

      countLabel.innerHTML = `Showing <strong>${list.length}</strong> of <strong>${CARS.length}</strong> vehicles`;

      if (list.length === 0) {
        grid.innerHTML = `
          <div class="col-12">
            <div class="p-5 text-center rounded-4 border bg-dark">
              <i class="fa-solid fa-car-burst fs-1 text-warning mb-3"></i>
              <h4 class="fw-bold">No Vehicles Match Your Filters</h4>
              <p class="text-muted mb-3">Try clearing one or more filters to view our full luxury fleet.</p>
              <a href="cars.html" class="btn btn-gold">Reset All Filters</a>
            </div>
          </div>`;
      } else {
        grid.innerHTML = list.map(car => renderCarCard(car).replace('col-lg-4 col-md-6', 'col-md-6 col-lg-4')).join('');
        bindWishlistButtons(grid);
      }
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      renderFiltered();
    });
    form.querySelectorAll('select').forEach(sel => sel.addEventListener('change', renderFiltered));
    renderFiltered();
  }

  function initCarDetailsPage() {
    const id = Number(getQueryParam('id') || 1);
    const car = CARS.find(c => c.id === id) || CARS[0];
    document.title = `${car.name} - ${SETTINGS.company_name}`;

    const headerMount = document.getElementById('car-details-header');
    const bodyMount = document.getElementById('car-details-body');
    if (!headerMount || !bodyMount) return;

    headerMount.innerHTML = `
      <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <span class="badge bg-gold text-dark mb-1">${esc(car.brand_name)} &bull; ${esc(car.category_name)}</span>
          <h2 class="fw-bold text-white mb-0">${esc(car.name)}</h2>
        </div>
        <div class="text-md-end">
          <div class="fs-2 fw-bold text-warning">${formatMoney(car.rent_per_day)}<small class="fs-6 text-white-50">/day</small></div>
          <small class="text-muted">Security Deposit: ${formatMoney(car.security_deposit)}</small>
        </div>
      </div>`;

    const thumbs = (car.gallery && car.gallery.length ? car.gallery : [car.main_image]).map((img, i) => `
      <img src="${esc(img)}" class="rounded-3 border cursor-pointer gallery-thumb ${i === 0 ? 'border-warning' : ''}" style="width:100px;height:70px;object-fit:cover;cursor:pointer;" onerror="this.src='${FALLBACK_CAR_IMG}'" onclick="document.getElementById('mainCarImage').src=this.src;">`).join('');

    const reviews = INITIAL_REVIEWS.filter(r => r.car_id === car.id);
    const reviewsHtml = reviews.length
      ? reviews.map(r => `
        <div class="border-bottom py-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-2">
              <strong>${esc(r.user_name)}</strong>
              <span class="text-warning small">${'<i class="fa-solid fa-star"></i>'.repeat(r.rating)}</span>
            </div>
            <small class="text-muted">${esc(r.created_at)}</small>
          </div>
          <p class="text-secondary mb-0 small">${esc(r.comment)}</p>
        </div>`).join('')
      : '<p class="text-muted mb-0">No reviews yet for this vehicle. Be the first to rent and review!</p>';

    const related = CARS.filter(c => c.id !== car.id && (c.category_id === car.category_id || c.featured)).slice(0, 3);
    const wishlisted = getWishlist().includes(car.id);

    bodyMount.innerHTML = `
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
            <img id="mainCarImage" src="${esc(car.main_image)}" alt="${esc(car.name)}" class="w-100 object-fit-cover" style="max-height: 450px;" onerror="this.src='${FALLBACK_CAR_IMG}'">
          </div>
          <div class="d-flex gap-2 mb-4 overflow-auto pb-2">${thumbs}</div>

          <div class="rounded-4 p-4 shadow-sm border mb-4" style="background: var(--dark-card);">
            <h4 class="fw-bold mb-3">Vehicle Overview</h4>
            <p class="text-secondary">${esc(car.description)}</p>
            <h5 class="fw-bold mt-4 mb-3">Key Features & Amenities</h5>
            <div class="row g-2">
              ${car.features.map(f => `
                <div class="col-md-6">
                  <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background: var(--dark-surface);">
                    <i class="fa-solid fa-circle-check text-warning"></i>
                    <span class="fw-medium small">${esc(f)}</span>
                  </div>
                </div>`).join('')}
            </div>
          </div>

          <div class="rounded-4 p-4 shadow-sm border mb-4" style="background: var(--dark-card);">
            <h4 class="fw-bold mb-3">Customer Reviews (${reviews.length})</h4>
            ${reviewsHtml}
          </div>
        </div>

        <div class="col-lg-4">
          <div class="rounded-4 p-4 shadow-sm border sticky-top" style="top: 90px; background: var(--dark-card);">
            <h4 class="fw-bold mb-4 border-bottom pb-2">Technical Specs</h4>
            <ul class="list-group list-group-flush mb-4">
              <li class="list-group-item bg-transparent text-light d-flex justify-content-between px-0 py-2"><span class="text-muted"><i class="fa-solid fa-car me-2 text-warning"></i> Model Year</span><strong>${esc(car.model)}</strong></li>
              <li class="list-group-item bg-transparent text-light d-flex justify-content-between px-0 py-2"><span class="text-muted"><i class="fa-solid fa-gas-pump me-2 text-warning"></i> Fuel Type</span><strong>${esc(car.fuel_type)}</strong></li>
              <li class="list-group-item bg-transparent text-light d-flex justify-content-between px-0 py-2"><span class="text-muted"><i class="fa-solid fa-gears me-2 text-warning"></i> Transmission</span><strong>${esc(car.transmission)}</strong></li>
              <li class="list-group-item bg-transparent text-light d-flex justify-content-between px-0 py-2"><span class="text-muted"><i class="fa-solid fa-chair me-2 text-warning"></i> Seating Capacity</span><strong>${car.seats} Persons</strong></li>
              <li class="list-group-item bg-transparent text-light d-flex justify-content-between px-0 py-2"><span class="text-muted"><i class="fa-solid fa-gauge-high me-2 text-warning"></i> Mileage</span><strong>${esc(car.mileage)}</strong></li>
              <li class="list-group-item bg-transparent text-light d-flex justify-content-between px-0 py-2"><span class="text-muted"><i class="fa-solid fa-palette me-2 text-warning"></i> Color</span><strong>${esc(car.color)}</strong></li>
            </ul>
            <div class="d-grid gap-2">
              <a href="booking.html?car_id=${car.id}" class="btn btn-gold btn-lg"><i class="fa-solid fa-calendar-check me-2"></i> Book This Vehicle</a>
              <button type="button" class="btn btn-outline-gold js-wishlist-btn" data-car-id="${car.id}">
                <i class="${wishlisted ? 'fa-solid fa-heart text-danger' : 'fa-regular fa-heart'} me-2"></i> Toggle Wishlist
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-5">
        <h3 class="fw-bold mb-4">Similar Luxury Vehicles</h3>
        <div class="row g-4">${related.map(renderCarCard).join('')}</div>
      </div>`;

    bindWishlistButtons(bodyMount);
  }

  function initBookingPage() {
    const carId = Number(getQueryParam('car_id') || 1);
    const car = CARS.find(c => c.id === carId) || CARS[0];
    const titleEl = document.getElementById('booking-car-title');
    if (titleEl) titleEl.textContent = `Book ${car.name}`;

    const summaryCard = document.getElementById('booking-car-summary');
    if (summaryCard) {
      summaryCard.innerHTML = `
        <img src="${esc(car.main_image)}" class="w-100 rounded-3 mb-3 object-fit-cover" style="height:180px;" onerror="this.src='${FALLBACK_CAR_IMG}'">
        <span class="badge bg-warning text-dark mb-1">${esc(car.brand_name)}</span>
        <h5 class="fw-bold mb-1">${esc(car.name)}</h5>
        <p class="text-muted small mb-0">${formatMoney(car.rent_per_day)} / day &bull; Deposit ${formatMoney(car.security_deposit)}</p>`;
    }

    document.getElementById('rent_per_day').value = car.rent_per_day;
    document.getElementById('security_deposit').value = car.security_deposit;

    const today = new Date();
    const plus3 = new Date(today.getTime() + 3 * 86400000);
    const pickupInput = document.getElementById('pickup_date');
    const returnInput = document.getElementById('return_date');
    pickupInput.value = today.toISOString().slice(0, 10);
    pickupInput.min = pickupInput.value;
    returnInput.value = plus3.toISOString().slice(0, 10);
    returnInput.min = pickupInput.value;

    const user = getUser();
    if (user) {
      const cname = document.getElementById('customer_name');
      const cemail = document.getElementById('customer_email');
      if (cname && !cname.value) cname.value = user.name;
      if (cemail && !cemail.value) cemail.value = user.email;
    }

    const form = document.getElementById('booking-form');
    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const fd = new FormData(form);
        const start = new Date(fd.get('pickup_date'));
        const end = new Date(fd.get('return_date'));
        if (end < start) {
          Swal.fire({ icon: 'error', title: 'Invalid Dates', text: 'Return date must be on or after pickup date.' });
          return;
        }
        const totalDays = Math.max(1, Math.ceil((end - start) / 86400000));
        const driverReq = fd.get('driver_required') === '1';
        const rentAmount = totalDays * car.rent_per_day;
        const driverCharges = driverReq ? totalDays * 50 : 0;
        const grandTotal = rentAmount + driverCharges + car.security_deposit;
        const code = `GD-${new Date().getFullYear()}-${Math.floor(1000 + Math.random() * 9000)}`;

        const bookings = getBookings();
        bookings.unshift({
          booking_code: code,
          car_id: car.id,
          car_name: car.name,
          brand_name: car.brand_name,
          pickup_date: fd.get('pickup_date'),
          return_date: fd.get('return_date'),
          pickup_time: fd.get('pickup_time'),
          return_time: fd.get('return_time'),
          pickup_location: fd.get('pickup_location'),
          return_location: fd.get('return_location'),
          driver_required: driverReq,
          special_instructions: fd.get('special_instructions') || '',
          total_days: totalDays,
          rent_amount: rentAmount,
          driver_charges: driverCharges,
          security_deposit: car.security_deposit,
          grand_total: grandTotal,
          payment_method: fd.get('payment_method') || 'Cash at Pickup',
          booking_status: 'Pending',
          customer_name: fd.get('customer_name'),
          customer_email: fd.get('customer_email'),
          created_at: new Date().toISOString().slice(0, 10)
        });
        saveBookings(bookings);
        window.location.href = `invoice.html?code=${encodeURIComponent(code)}`;
      });
    }
  }

  function initInvoicePage() {
    const code = getQueryParam('code');
    const bookings = getBookings();
    const booking = bookings.find(b => b.booking_code === code) || bookings[0];
    const mount = document.getElementById('invoice-container');
    if (!mount || !booking) return;

    mount.innerHTML = `
      <div class="rounded-4 p-4 p-md-5 shadow-lg border" style="background: var(--dark-card);">
        <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-4 mb-4 gap-3">
          <div>
            <span class="badge bg-success mb-2">${esc(booking.booking_status)}</span>
            <h2 class="fw-bold text-warning mb-1">Booking Invoice #${esc(booking.booking_code)}</h2>
            <p class="text-muted mb-0">Issued by ${esc(SETTINGS.company_name)} &bull; Date: ${esc(booking.created_at)}</p>
          </div>
          <div class="d-flex gap-2 d-print-none">
            <button onclick="window.print()" class="btn btn-outline-gold"><i class="fa-solid fa-print me-2"></i> Print Invoice</button>
            <a href="my-bookings.html" class="btn btn-gold">My Bookings</a>
          </div>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-md-6">
            <h6 class="text-uppercase text-muted small fw-bold">Customer</h6>
            <p class="mb-1 fw-bold">${esc(booking.customer_name || 'Guest Customer')}</p>
            <p class="text-muted small mb-0">${esc(booking.customer_email || '')}</p>
          </div>
          <div class="col-md-6 text-md-end">
            <h6 class="text-uppercase text-muted small fw-bold">Payment Method</h6>
            <p class="mb-1 fw-bold">${esc(booking.payment_method)}</p>
            <p class="text-muted small mb-0">Offline settlement at pickup / office</p>
          </div>
        </div>

        <div class="table-responsive mb-4">
          <table class="table table-dark table-bordered align-middle mb-0">
            <thead>
              <tr>
                <th>Vehicle</th>
                <th>Schedule</th>
                <th>Locations</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>${esc(booking.car_name)}</strong><br><small class="text-muted">${esc(booking.brand_name)} &bull; ${booking.total_days} day(s)</small></td>
                <td>Pickup: ${esc(booking.pickup_date)} ${esc(booking.pickup_time)}<br>Return: ${esc(booking.return_date)} ${esc(booking.return_time)}</td>
                <td>From: ${esc(booking.pickup_location)}<br>To: ${esc(booking.return_location)}</td>
                <td class="text-end">${formatMoney(booking.rent_amount)}</td>
              </tr>
              <tr>
                <td colspan="3" class="text-end">Chauffeur Driver Fee</td>
                <td class="text-end">${formatMoney(booking.driver_charges)}</td>
              </tr>
              <tr>
                <td colspan="3" class="text-end">Refundable Security Deposit</td>
                <td class="text-end">${formatMoney(booking.security_deposit)}</td>
              </tr>
              <tr>
                <td colspan="3" class="text-end fw-bold text-warning fs-5">Grand Total</td>
                <td class="text-end fw-bold text-warning fs-5">${formatMoney(booking.grand_total)}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>`;
  }

  function initMyBookingsPage() {
    const mount = document.getElementById('my-bookings-list');
    if (!mount) return;
    const render = () => {
      const bookings = getBookings();
      if (!bookings.length) {
        mount.innerHTML = `<div class="p-5 text-center rounded-4 border bg-dark"><h4 class="fw-bold">No Bookings Yet</h4><p class="text-muted">Explore our luxury fleet to reserve your first vehicle.</p><a href="cars.html" class="btn btn-gold">Browse Fleet</a></div>`;
        return;
      }
      mount.innerHTML = bookings.map(b => `
        <div class="rounded-4 p-4 border shadow-sm mb-3" style="background: var(--dark-card);">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
              <span class="badge ${b.booking_status === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark'} mb-2">${esc(b.booking_status)}</span>
              <h5 class="fw-bold mb-1">${esc(b.car_name)} <small class="text-muted">(${esc(b.booking_code)})</small></h5>
              <p class="text-muted small mb-0">${esc(b.pickup_date)} to ${esc(b.return_date)} &bull; ${esc(b.pickup_location)} &rarr; ${esc(b.return_location)}</p>
            </div>
            <div class="text-md-end">
              <div class="fs-4 fw-bold text-warning mb-2">${formatMoney(b.grand_total)}</div>
              <div class="d-flex gap-2">
                <a href="invoice.html?code=${encodeURIComponent(b.booking_code)}" class="btn btn-sm btn-outline-gold">View Invoice</a>
                ${b.booking_status === 'Pending' ? `<button class="btn btn-sm btn-outline-danger js-cancel-booking" data-code="${esc(b.booking_code)}">Cancel</button>` : ''}
              </div>
            </div>
          </div>
        </div>`).join('');

      mount.querySelectorAll('.js-cancel-booking').forEach(btn => {
        btn.addEventListener('click', function () {
          const list = getBookings().map(item =>
            item.booking_code === this.dataset.code ? { ...item, booking_status: 'Cancelled' } : item
          );
          saveBookings(list);
          render();
        });
      });
    };
    render();
  }

  function initWishlistPage() {
    const mount = document.getElementById('wishlist-grid');
    if (!mount) return;
    const render = () => {
      const ids = getWishlist();
      const items = CARS.filter(c => ids.includes(c.id));
      if (!items.length) {
        mount.innerHTML = `<div class="col-12"><div class="p-5 text-center rounded-4 border bg-dark"><h4 class="fw-bold">Your Wishlist is Empty</h4><p class="text-muted">Save your favorite vehicles from the fleet to compare them later.</p><a href="cars.html" class="btn btn-gold">Explore Fleet</a></div></div>`;
        return;
      }
      mount.innerHTML = items.map(renderCarCard).join('');
      bindWishlistButtons(mount);
      mount.querySelectorAll('.js-wishlist-btn').forEach(b => b.addEventListener('click', () => setTimeout(render, 50)));
    };
    render();
  }

  function initServicesPage() {
    const mount = document.getElementById('services-grid');
    if (!mount) return;
    mount.innerHTML = SERVICES.map(s => `
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="godrive-card h-100 p-4 d-flex flex-column text-center">
          <div class="process-number mb-3"><i class="fa-solid ${esc(s.icon)} fs-2"></i></div>
          <h4 class="fw-bold mb-2">${esc(s.title)}</h4>
          <p class="text-warning small fw-semibold mb-3">${esc(s.short_desc)}</p>
          <p class="text-secondary small flex-grow-1">${esc(s.full_desc)}</p>
          <a href="cars.html" class="btn btn-outline-gold mt-3">Book for This Service</a>
        </div>
      </div>`).join('');
  }

  function initAuthPages(mode) {
    const form = document.getElementById('auth-form');
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const fd = new FormData(form);
      const email = (fd.get('email') || '').trim();
      const name = mode === 'register' ? (fd.get('name') || 'GoDrive Driver').trim() : (email.split('@')[0] || 'John Doe');
      setUser({ name, email });
      Swal.fire({
        icon: 'success',
        title: mode === 'register' ? 'Account Created' : 'Welcome Back',
        text: `Signed in as ${name}`,
        confirmButtonColor: '#3B82F6'
      }).then(() => {
        window.location.href = 'cars.html';
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    const page = document.body.dataset.page || 'home';
    renderNavbar(page);
    renderFooter();

    if (page === 'home') initHomePage();
    if (page === 'cars') initCarsPage();
    if (page === 'car-details') initCarDetailsPage();
    if (page === 'booking') initBookingPage();
    if (page === 'invoice') initInvoicePage();
    if (page === 'my-bookings') initMyBookingsPage();
    if (page === 'wishlist') initWishlistPage();
    if (page === 'services') initServicesPage();
    if (page === 'contact' && getQueryParam('sent') === '1' && window.Swal) {
      Swal.fire({
        icon: 'success',
        title: 'Message Sent',
        text: 'Thank you! Your message has been received. We will contact you shortly.',
        confirmButtonColor: '#3B82F6'
      });
    }
    if (page === 'login') initAuthPages('login');
    if (page === 'register') initAuthPages('register');

    if (window.AOS) {
      AOS.init({ duration: 800, once: true });
    }
  });
})();
