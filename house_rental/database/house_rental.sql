-- Create the database
CREATE DATABASE IF NOT EXISTS house_rental;
USE house_rental;

-- Users table
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role ENUM('ADMIN', 'OWNER', 'TENANT') NOT NULL,
    status ENUM('PENDING', 'APPROVED', 'REJECTED') DEFAULT 'PENDING',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Properties table
CREATE TABLE properties (
    property_id INT PRIMARY KEY AUTO_INCREMENT,
    owner_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    property_type VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    address TEXT NOT NULL,
    status ENUM('AVAILABLE', 'BOOKED', 'MAINTENANCE') DEFAULT 'AVAILABLE',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Property Photos table
CREATE TABLE property_photos (
    photo_id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT NOT NULL,
    photo_url VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE CASCADE
);

-- Booking Requests table
CREATE TABLE booking_requests (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    property_id INT NOT NULL,
    request_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    status ENUM('PENDING', 'APPROVED', 'REJECTED', 'CANCELLED') DEFAULT 'PENDING',
    approved_by INT,
    approved_at DATETIME,
    total_amount DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Payments table
CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('CASH', 'CARD', 'TRANSFER') NOT NULL,
    payment_status ENUM('PENDING', 'PAID', 'FAILED', 'REFUNDED') DEFAULT 'PENDING',
    transaction_id VARCHAR(100),
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES booking_requests(booking_id) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT NOT NULL,
    tenant_id INT NOT NULL,
    booking_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE CASCADE,
    FOREIGN KEY (tenant_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES booking_requests(booking_id) ON DELETE CASCADE
);

-- Property Amenities table
CREATE TABLE property_amenities (
    amenity_id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT NOT NULL,
    amenity_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE CASCADE
);

-- Insert default admin user
INSERT INTO users (name, email, phone, password, role, status) 
VALUES ('Admin User', 'admin@example.com', '1234567890', 'admin123', 'ADMIN', 'APPROVED');

-- Create indexes for better performance
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_user_role ON users(role);
CREATE INDEX idx_property_status ON properties(status);
CREATE INDEX idx_property_type ON properties(property_type);
CREATE INDEX idx_booking_dates ON booking_requests(check_in_date, check_out_date);
CREATE INDEX idx_booking_status ON booking_requests(status);
CREATE INDEX idx_payment_status ON payments(payment_status);

-- Create views for common queries
-- Available Properties View
CREATE VIEW available_properties AS
SELECT p.*, u.name as owner_name, 
       (SELECT photo_url FROM property_photos WHERE property_id = p.property_id AND is_primary = 1 LIMIT 1) as primary_photo
FROM properties p
JOIN users u ON p.owner_id = u.user_id
WHERE p.status = 'AVAILABLE';

-- Booking History View
CREATE VIEW booking_history AS
SELECT 
    br.booking_id,
    br.check_in_date,
    br.check_out_date,
    br.status as booking_status,
    br.total_amount,
    p.property_id,
    p.title as property_title,
    u_tenant.name as tenant_name,
    u_owner.name as owner_name,
    pm.payment_status,
    pm.payment_method
FROM booking_requests br
JOIN properties p ON br.property_id = p.property_id
JOIN users u_tenant ON br.tenant_id = u_tenant.user_id
JOIN users u_owner ON p.owner_id = u_owner.user_id
LEFT JOIN payments pm ON br.booking_id = pm.booking_id;

-- Property Reviews View
CREATE VIEW property_reviews AS
SELECT 
    p.property_id,
    p.title as property_title,
    r.rating,
    r.comment,
    u.name as tenant_name,
    r.created_at
FROM reviews r
JOIN properties p ON r.property_id = p.property_id
JOIN users u ON r.tenant_id = u.user_id;

-- Triggers for data integrity
-- Update property status when booking is approved
DELIMITER //
CREATE TRIGGER after_booking_approved
AFTER UPDATE ON booking_requests
FOR EACH ROW
BEGIN
    IF NEW.status = 'APPROVED' AND OLD.status != 'APPROVED' THEN
        UPDATE properties 
        SET status = 'BOOKED' 
        WHERE property_id = NEW.property_id;
    END IF;
END //
DELIMITER ;

-- Set property status back to available when booking ends
DELIMITER //
CREATE TRIGGER after_booking_completed
AFTER UPDATE ON booking_requests
FOR EACH ROW
BEGIN
    IF NEW.check_out_date < CURDATE() AND OLD.check_out_date >= CURDATE() THEN
        UPDATE properties 
        SET status = 'AVAILABLE' 
        WHERE property_id = NEW.property_id;
    END IF;
END //
DELIMITER ;

-- Sample property types for dropdown
INSERT INTO properties (owner_id, title, description, property_type, price, address, status)
VALUES 
(1, 'Sample Apartment', 'A beautiful apartment', 'APARTMENT', 1000.00, '123 Main St', 'AVAILABLE'),
(1, 'Sample House', 'A spacious house', 'HOUSE', 2000.00, '456 Oak Ave', 'AVAILABLE');

-- Sample amenities
INSERT INTO property_amenities (property_id, amenity_name)
VALUES 
(1, 'WiFi'),
(1, 'Parking'),
(1, 'Air Conditioning'),
(2, 'Swimming Pool'),
(2, 'Garden'),
(2, 'Security');
