-- Create property_photos table
CREATE TABLE property_photos (
    photo_id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT,
    photo_url VARCHAR(255),
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create payments table
CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT,
    amount DECIMAL(10,2),
    payment_method ENUM('CASH', 'CARD', 'TRANSFER'),
    payment_status ENUM('PENDING', 'PAID', 'FAILED'),
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Add status column to properties table if not exists
ALTER TABLE properties ADD COLUMN status ENUM('AVAILABLE', 'BOOKED', 'MAINTENANCE') DEFAULT 'AVAILABLE';

-- Add booking dates to booking_requests table
ALTER TABLE booking_requests ADD COLUMN check_in_date DATE;
ALTER TABLE booking_requests ADD COLUMN check_out_date DATE;
