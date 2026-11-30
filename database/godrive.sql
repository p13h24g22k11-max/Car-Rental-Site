-- GoDrive Database Schema & Seed Data
CREATE DATABASE IF NOT EXISTS `godrive_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `godrive_db`;

-- 1. Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT 'default_admin.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password for admin is admin123
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `phone`, `avatar`) VALUES
(1, 'Super Admin', 'admin@godrive.com', '$2y$10$oTaR9rUxXZ7kt1.klfeBeu/m5xiwnTOUjDX8KmlvwWNz6W9e1THse', '+1 (555) 019-2834', 'default_admin.png')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 2. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `address` TEXT DEFAULT NULL,
  `license_no` VARCHAR(50) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT 'default_user.png',
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password for demo user is user123
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `address`, `license_no`, `photo`, `status`) VALUES
(1, 'John Doe', 'user@godrive.com', '+1 (555) 234-5678', '$2y$10$t7gEQxj1kRvatZp.TNGZnOwcdUdpKAcKrtbYFsI143h1Vv/DUjLD6', '742 Evergreen Terrace, Springfield', 'DL-9876543210', 'default_user.png', 'Active'),
(2, 'Sarah Jenkins', 'sarah@example.com', '+1 (555) 876-5432', '$2y$10$t7gEQxj1kRvatZp.TNGZnOwcdUdpKAcKrtbYFsI143h1Vv/DUjLD6', '123 Ocean Drive, Miami, FL', 'DL-1122334455', 'default_user.png', 'Active')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 3. Brands Table
CREATE TABLE IF NOT EXISTS `brands` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `logo` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `brands` (`id`, `name`, `logo`, `status`) VALUES
(1, 'Toyota', 'toyota.png', 'Active'),
(2, 'BMW', 'bmw.png', 'Active'),
(3, 'Audi', 'audi.png', 'Active'),
(4, 'Mahindra', 'mahindra.png', 'Active'),
(5, 'Hyundai', 'hyundai.png', 'Active'),
(6, 'Mercedes-Benz', 'mercedes.png', 'Active'),
(7, 'Porsche', 'porsche.png', 'Active')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 4. Categories Table
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`id`, `name`, `description`, `status`) VALUES
(1, 'SUV', 'Spacious, high ground clearance, powerful terrain handling.', 'Active'),
(2, 'Sedan', 'Comfortable 4-door vehicle, ideal for city and highway drives.', 'Active'),
(3, 'Luxury', 'Top-tier luxury vehicles with extreme comfort and tech.', 'Active'),
(4, 'Sports', 'High performance, sleek aerodynamics, thrilling experience.', 'Active'),
(5, 'Hatchback', 'Compact, fuel efficient, perfect for quick city commutes.', 'Active')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 5. Cars Table
CREATE TABLE IF NOT EXISTS `cars` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `brand_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  `model` VARCHAR(50) NOT NULL,
  `reg_number` VARCHAR(50) NOT NULL UNIQUE,
  `fuel_type` ENUM('Petrol', 'Diesel', 'Electric', 'Hybrid', 'CNG') DEFAULT 'Petrol',
  `transmission` ENUM('Automatic', 'Manual') DEFAULT 'Automatic',
  `seats` INT NOT NULL DEFAULT 5,
  `mileage` VARCHAR(50) DEFAULT '15 km/l',
  `color` VARCHAR(50) DEFAULT 'Black',
  `rent_per_day` DECIMAL(10,2) NOT NULL,
  `security_deposit` DECIMAL(10,2) NOT NULL DEFAULT 2000.00,
  `description` TEXT,
  `features` TEXT COMMENT 'Comma-separated features',
  `availability_status` ENUM('Available', 'Booked', 'Maintenance') DEFAULT 'Available',
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `featured` TINYINT(1) DEFAULT 0,
  `popular` TINYINT(1) DEFAULT 0,
  `main_image` VARCHAR(255) DEFAULT 'car_default.jpg',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `cars` (`id`, `name`, `brand_id`, `category_id`, `model`, `reg_number`, `fuel_type`, `transmission`, `seats`, `mileage`, `color`, `rent_per_day`, `security_deposit`, `description`, `features`, `availability_status`, `status`, `featured`, `popular`, `main_image`) VALUES
(1, 'Toyota Fortuner Legender', 1, 1, '2024', 'MH-12-GD-1001', 'Diesel', 'Automatic', 7, '12.5 km/l', 'Pearl White', 4500.00, 5000.00, 'Experience unmatched dominance and luxury with the Toyota Fortuner Legender. Comes with 4x4 capability, aggressive styling, and high-end interiors.', 'Leather Seats, 360 Camera, Sunroof, Apple CarPlay, AWD, Climate Control, Cruise Control', 'Available', 'Active', 1, 1, 'fortuner.jpg'),
(2, 'BMW 5 Series M Sport', 2, 3, '2023', 'DL-01-GD-2002', 'Petrol', 'Automatic', 5, '14.0 km/l', 'Carbon Black', 7500.00, 10000.00, 'The ultimate executive sedan. Blending dynamic driving performance with state-of-the-art interior craftsmanship.', 'M Sport Package, Harman Kardon Sound, Ambient Lighting, Gesture Control, Wireless Charging', 'Available', 'Active', 1, 1, 'bmw5.jpg'),
(3, 'Audi Q7 55 TFSI', 3, 1, '2024', 'KA-05-GD-3003', 'Petrol', 'Automatic', 7, '10.8 km/l', 'Navarra Blue', 8500.00, 10000.00, 'Seven seats of pure luxury. Quattro all-wheel drive, virtual cockpit, and adaptive air suspension for smooth highway cruising.', 'Quattro AWD, Panoramic Sunroof, Virtual Cockpit, Matrix LED, Bang & Olufsen Audio', 'Available', 'Active', 1, 0, 'audiq7.jpg'),
(4, 'Mahindra Thar 4x4 LX', 4, 1, '2023', 'HR-26-GD-4004', 'Diesel', 'Manual', 4, '13.0 km/l', 'Rage Red', 3200.00, 4000.00, 'Iconic off-roader designed for adventure seekers. Removable hardtop, water-wading capability, and rugged terrain dominance.', '4x4 Transfer Case, Touchscreen, Convertible Top, All-Terrain Tires, Hill Descent Control', 'Available', 'Active', 0, 1, 'thar.jpg'),
(5, 'Hyundai Creta SX(O)', 5, 1, '2024', 'UP-16-GD-5005', 'Petrol', 'Automatic', 5, '16.5 km/l', 'Titan Grey', 2500.00, 3000.00, 'The king of compact SUVs. Dynamic panoramic sunroof, ventilated front seats, and smooth ride quality for family trips.', 'Ventilated Seats, Panoramic Sunroof, ADAS Level 2, Bose Sound System, Wireless Apple CarPlay', 'Available', 'Active', 1, 1, 'creta.jpg'),
(6, 'Mercedes-Benz E-Class LWB', 6, 3, '2023', 'MH-02-GD-6006', 'Diesel', 'Automatic', 5, '15.2 km/l', 'Obsidian Black', 9000.00, 12000.00, 'Rear-seat luxury redefined. Extended wheelbase, recliner seats, Burmester surround sound, and cloud-like air suspension.', 'Chauffeur Package, Reclining Rear Seats, Panoramic Roof, Burmester Audio, Active Brake Assist', 'Available', 'Active', 1, 1, 'mercedes_e.jpg'),
(7, 'Porsche 911 Carrera S', 7, 4, '2024', 'DL-03-GD-7007', 'Petrol', 'Automatic', 2, '9.5 km/l', 'Guards Red', 18000.00, 25000.00, 'Pure adrenaline. Twin-turbo flat-six engine delivering explosive acceleration and iconic sports car handling.', 'Sport Chrono Package, PASM Suspension, Sport Exhaust, Carbon Fiber Trim, Launch Control', 'Available', 'Active', 1, 0, 'porsche911.jpg')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 6. Car Images Table
CREATE TABLE IF NOT EXISTS `car_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `car_id` INT NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `car_images` (`car_id`, `image_path`) VALUES
(1, 'fortuner_side.jpg'),
(1, 'fortuner_interior.jpg'),
(2, 'bmw5_rear.jpg'),
(2, 'bmw5_interior.jpg'),
(3, 'audiq7_front.jpg'),
(6, 'mercedes_interior.jpg');

-- 7. Bookings Table
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_code` VARCHAR(30) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `car_id` INT NOT NULL,
  `pickup_date` DATE NOT NULL,
  `return_date` DATE NOT NULL,
  `pickup_time` TIME NOT NULL,
  `return_time` TIME NOT NULL,
  `pickup_location` VARCHAR(255) NOT NULL,
  `return_location` VARCHAR(255) NOT NULL,
  `driver_required` TINYINT(1) DEFAULT 0,
  `special_instructions` TEXT DEFAULT NULL,
  `total_days` INT NOT NULL,
  `rent_amount` DECIMAL(10,2) NOT NULL,
  `driver_charges` DECIMAL(10,2) DEFAULT 0.00,
  `security_deposit` DECIMAL(10,2) NOT NULL,
  `grand_total` DECIMAL(10,2) NOT NULL,
  `payment_method` ENUM('Cash at Pickup', 'Pay at Office') DEFAULT 'Cash at Pickup',
  `payment_status` ENUM('Pending', 'Paid', 'Refunded') DEFAULT 'Pending',
  `booking_status` ENUM('Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled') DEFAULT 'Pending',
  `rejection_reason` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `car_id`, `pickup_date`, `return_date`, `pickup_time`, `return_time`, `pickup_location`, `return_location`, `driver_required`, `special_instructions`, `total_days`, `rent_amount`, `driver_charges`, `security_deposit`, `grand_total`, `payment_method`, `payment_status`, `booking_status`) VALUES
(1, 'GD-2026-1001', 1, 1, '2026-08-10', '2026-08-13', '10:00:00', '18:00:00', 'Airport Terminal 2', 'City Office Branch', 1, 'Please ensure car is sanitized and child seat ready.', 3, 13500.00, 1500.00, 5000.00, 20000.00, 'Cash at Pickup', 'Pending', 'Approved'),
(2, 'GD-2026-1002', 2, 2, '2026-08-15', '2026-08-17', '09:00:00', '20:00:00', 'Downtown Plaza', 'Downtown Plaza', 0, 'Self drive trip.', 2, 15000.00, 0.00, 10000.00, 25000.00, 'Pay at Office', 'Pending', 'Pending')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 8. Reviews Table
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT DEFAULT NULL,
  `user_id` INT NOT NULL,
  `car_id` INT NOT NULL,
  `rating` INT NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `comment` TEXT NOT NULL,
  `status` ENUM('Approved', 'Pending') DEFAULT 'Approved',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `reviews` (`id`, `booking_id`, `user_id`, `car_id`, `rating`, `comment`, `status`) VALUES
(1, 1, 1, 1, 5, 'Smooth delivery, brand new Fortuner in pristine condition! Driver was very polite.', 'Approved');

-- 9. Testimonials Table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `designation` VARCHAR(100) NOT NULL,
  `image` VARCHAR(255) DEFAULT 'default_user.png',
  `review` TEXT NOT NULL,
  `rating` INT DEFAULT 5,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `testimonials` (`id`, `name`, `designation`, `image`, `review`, `rating`, `status`) VALUES
(1, 'Michael Scott', 'Regional Manager, Dunder Mifflin', 'test1.jpg', 'GoDrive made our corporate luxury car rental completely hassle-free. The BMW 5 Series was spotless and punctually delivered!', 5, 'Active'),
(2, 'Elena Rostova', 'Travel & Lifestyle Blogger', 'test2.jpg', 'The splash screen and overall booking experience on GoDrive is top-notch! Best luxury fleet for wedding and weekend getaways.', 5, 'Active'),
(3, 'David Warner', 'Architect', 'test3.jpg', 'Super transparent pricing. No hidden fees, instant invoice generation, and smooth cash payment at office!', 5, 'Active')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 10. Contact Messages Table
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`) VALUES
(1, 'Alex Murphy', 'alex@example.com', '+1 555-4321', 'Monthly Corporate Rental', 'Hi, I would like to inquire about rates for renting 3 Mercedes sedans for 6 months.', 0);

-- 11. Gallery Table
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `category` VARCHAR(50) DEFAULT 'Fleet',
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `gallery` (`id`, `title`, `image`, `category`, `status`) VALUES
(1, 'Luxury Sedan Fleet', 'gallery_sedan.jpg', 'Luxury', 'Active'),
(2, 'Off-Road Thar Expedition', 'gallery_thar.jpg', 'Adventure', 'Active'),
(3, 'Wedding VIP Convoy', 'gallery_wedding.jpg', 'Events', 'Active');

-- 12. Sliders Table
CREATE TABLE IF NOT EXISTS `sliders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `subtitle` VARCHAR(255) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `button_text` VARCHAR(50) DEFAULT 'Explore Fleet',
  `button_link` VARCHAR(255) DEFAULT 'cars.php',
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `image`, `button_text`, `button_link`, `status`, `sort_order`) VALUES
(1, 'Drive Your Dreams with GoDrive', 'Experience peak performance & ultimate luxury. Premium cars available 24/7.', 'slider1.jpg', 'Book Now', 'cars.php', 'Active', 1),
(2, 'Premium Corporate & Self-Drive Rental', 'Transparent pricing, zero hidden charges, instant booking confirmation.', 'slider2.jpg', 'Browse Cars', 'cars.php', 'Active', 2),
(3, 'Unmatched Comfort for Every Journey', 'From rugged 4x4 SUVs to sleek sports sedans, find your perfect ride.', 'slider3.jpg', 'Our Services', 'services.php', 'Active', 3)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 13. Services Table
CREATE TABLE IF NOT EXISTS `services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `icon` VARCHAR(100) DEFAULT 'fa-car-side',
  `short_desc` VARCHAR(255) NOT NULL,
  `full_desc` TEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT 'service_default.jpg',
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `services` (`id`, `title`, `icon`, `short_desc`, `full_desc`, `status`) VALUES
(1, 'Airport Pickup & Drop', 'fa-plane-departure', 'Seamless, punctual luxury transfer to and from all major airport terminals.', 'Enjoy stress-free travel after a long flight. Our professional chauffeur meets you at the arrivals terminal with your preferred vehicle, handles luggage, and gets you to your destination in ultimate comfort.', 'Active'),
(2, 'Self-Drive Rentals', 'fa-key', 'Freedom of unlimited mobility with well-maintained, sanitized vehicles.', 'Experience complete freedom on the road. Pick up any vehicle from our extensive fleet and drive at your own pace with 24/7 roadside assistance.', 'Active'),
(3, 'Luxury & VIP Convoy', 'fa-crown', 'Chauffeur-driven luxury sedans & SUVs for high-profile executives.', 'Elevate your business trips and red-carpet events with our top-of-the-line Mercedes, BMW, and Audi executive vehicles driven by certified professional chauffeurs.', 'Active'),
(4, 'Wedding & Event Rentals', 'fa-ring', 'Decorated luxury fleets to make your special day memorable.', 'Make a grand entrance on your wedding day with our pristine luxury sedans and sports convertibles. Custom floral decorations and uniform drivers included.', 'Active'),
(5, 'Corporate Long-Term Rental', 'fa-building', 'Flexible monthly & annual fleet management packages for businesses.', 'Tailored corporate rental packages for companies needing executive mobility without capital expenditure. Includes full maintenance and replacement vehicles.', 'Active'),
(6, 'Outstation & Road Trips', 'fa-route', 'Unlimited mileage plans equipped for long highway journeys.', 'Plan weekend getaways or long road trips across state borders with peace of mind. All vehicles are equipped with GPS navigation and highway toll passes.', 'Active')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 14. FAQ Table
CREATE TABLE IF NOT EXISTS `faq` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `faq` (`id`, `question`, `answer`, `status`) VALUES
(1, 'What documents are required to rent a car?', 'You will need a valid Driving License, a government ID proof (Aadhaar, Passport, or National ID), and a utility bill or address proof for self-drive rentals.', 'Active'),
(2, 'Is a security deposit mandatory?', 'Yes, a refundable security deposit is collected at pickup. It is fully refunded upon vehicle inspection at return.', 'Active'),
(3, 'How does the offline payment system work?', 'You can book your car online without paying immediately. Payment is settled in cash or card when you pick up the car at our office or upon delivery.', 'Active'),
(4, 'Can I hire a driver with the rental car?', 'Yes! You can check the "Driver Required" option while making a booking. Professional driver charges are clearly calculated in your total.', 'Active'),
(5, 'What is the cancellation policy?', 'You can cancel any pending booking free of charge up to 6 hours before pickup directly from your user dashboard.', 'Active')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 15. Settings Table
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `company_name` VARCHAR(100) NOT NULL DEFAULT 'GoDrive Car Rentals',
  `phone` VARCHAR(20) DEFAULT '+1 (800) 463-7483',
  `email` VARCHAR(100) DEFAULT 'support@godrive.com',
  `address` TEXT DEFAULT '100 Luxury Drive, Fleet Tower, Suite 500, New York, NY 10001',
  `logo` VARCHAR(255) DEFAULT 'logo.png',
  `favicon` VARCHAR(255) DEFAULT 'favicon.ico',
  `footer_text` TEXT DEFAULT 'GoDrive is a premier luxury and self-drive car rental platform delivering unmatched vehicle quality, transparent pricing, and 24/7 customer support.',
  `facebook` VARCHAR(255) DEFAULT 'https://facebook.com',
  `twitter` VARCHAR(255) DEFAULT 'https://twitter.com',
  `instagram` VARCHAR(255) DEFAULT 'https://instagram.com',
  `linkedin` VARCHAR(255) DEFAULT 'https://linkedin.com',
  `map_iframe` TEXT DEFAULT '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.2543635164!2d-74.11976373946229!3d40.69767006338158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1680000000000!5m2!1sen!2sus" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`id`, `company_name`, `phone`, `email`, `address`, `logo`) VALUES
(1, 'GoDrive Car Rentals', '+1 (800) 463-7483', 'support@godrive.com', '100 Luxury Drive, Fleet Tower, Suite 500', 'logo.png')
ON DUPLICATE KEY UPDATE `id`=1;

-- 16. Wishlist Table
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `car_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `user_car` (`user_id`, `car_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 17. Activity Logs Table
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_type` ENUM('Admin', 'User') NOT NULL,
  `user_id` INT NOT NULL,
  `action` VARCHAR(100) NOT NULL,
  `details` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
