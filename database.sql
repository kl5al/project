-- =========================================================
-- Hotel Booking Web System (DBS + IBP Joint Project)
-- DBMS: MySQL 8.x
-- =========================================================

CREATE DATABASE IF NOT EXISTS hotel_booking_db;
USE hotel_booking_db;

-- -------------------------
-- 1) ENTITY TABLES (DDL)
-- -------------------------

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_sha CHAR(64) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE hotels (
    hotel_id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_name VARCHAR(120) NOT NULL,
    city VARCHAR(80) NOT NULL,
    address_line VARCHAR(180) NOT NULL,
    star_rating TINYINT NOT NULL CHECK (star_rating BETWEEN 1 AND 5)
);

CREATE TABLE room_types (
    room_type_id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(60) NOT NULL,
    capacity_adults INT NOT NULL CHECK (capacity_adults > 0),
    capacity_children INT NOT NULL DEFAULT 0 CHECK (capacity_children >= 0),
    base_price DECIMAL(10,2) NOT NULL CHECK (base_price > 0)
);

CREATE TABLE rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    room_type_id INT NOT NULL,
    room_number VARCHAR(12) NOT NULL,
    floor_no INT NOT NULL,
    status ENUM('AVAILABLE', 'MAINTENANCE') NOT NULL DEFAULT 'AVAILABLE',
    CONSTRAINT uq_room UNIQUE (hotel_id, room_number),
    CONSTRAINT fk_rooms_hotel FOREIGN KEY (hotel_id) REFERENCES hotels(hotel_id),
    CONSTRAINT fk_rooms_room_type FOREIGN KEY (room_type_id) REFERENCES room_types(room_type_id)
);

CREATE TABLE amenities (
    amenity_id INT AUTO_INCREMENT PRIMARY KEY,
    amenity_name VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE room_amenities (
    room_id INT NOT NULL,
    amenity_id INT NOT NULL,
    PRIMARY KEY (room_id, amenity_id),
    CONSTRAINT fk_ra_room FOREIGN KEY (room_id) REFERENCES rooms(room_id),
    CONSTRAINT fk_ra_amenity FOREIGN KEY (amenity_id) REFERENCES amenities(amenity_id)
);

CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    adults INT NOT NULL CHECK (adults > 0),
    children INT NOT NULL DEFAULT 0 CHECK (children >= 0),
    booking_status ENUM('CONFIRMED', 'CANCELLED', 'COMPLETED') NOT NULL DEFAULT 'CONFIRMED',
    total_amount DECIMAL(10,2) NOT NULL CHECK (total_amount >= 0),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT ck_booking_dates CHECK (check_out > check_in),
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(room_id)
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    amount DECIMAL(10,2) NOT NULL CHECK (amount >= 0),
    payment_method ENUM('CARD', 'CASH', 'BANK_TRANSFER') NOT NULL,
    payment_status ENUM('PAID', 'PENDING', 'FAILED') NOT NULL DEFAULT 'PAID',
    CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);

-- -------------------------
-- 2) SAMPLE DATA (INSERT)
-- -------------------------

INSERT INTO users (full_name, email, phone, password_sha) VALUES
('Ali Yilmaz', 'ali@example.com', '+905551112233', SHA2('Ali12345', 256)),
('Ayse Demir', 'ayse@example.com', '+905554445566', SHA2('Ayse12345', 256)),
('Mehmet Kaya', 'mehmet@example.com', '+905557778899', SHA2('Mehmet12345', 256));

INSERT INTO hotels (hotel_name, city, address_line, star_rating) VALUES
('Sunrise Palace', 'Istanbul', 'Besiktas Mah. 101', 5),
('Lakeview Hotel', 'Ankara', 'Cankaya Cad. 45', 4);

INSERT INTO room_types (type_name, capacity_adults, capacity_children, base_price) VALUES
('Standard', 2, 1, 120.00),
('Deluxe', 3, 2, 190.00),
('Suite', 4, 2, 300.00);

INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
(1, 1, '101', 1, 'AVAILABLE'),
(1, 2, '205', 2, 'AVAILABLE'),
(1, 3, '301', 3, 'AVAILABLE'),
(2, 1, '110', 1, 'AVAILABLE'),
(2, 2, '210', 2, 'MAINTENANCE');

INSERT INTO amenities (amenity_name) VALUES
('WiFi'),
('Air Conditioning'),
('Mini Bar'),
('Sea View'),
('TV');

INSERT INTO room_amenities (room_id, amenity_id) VALUES
(1, 1), (1, 2), (1, 5),
(2, 1), (2, 2), (2, 3), (2, 5),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 5),
(4, 1), (4, 2), (4, 5);

INSERT INTO bookings (user_id, room_id, check_in, check_out, adults, children, booking_status, total_amount) VALUES
(1, 1, '2026-05-20', '2026-05-23', 2, 0, 'CONFIRMED', 360.00),
(2, 2, '2026-05-25', '2026-05-28', 2, 1, 'CONFIRMED', 570.00),
(3, 4, '2026-06-02', '2026-06-05', 1, 0, 'COMPLETED', 360.00);

INSERT INTO payments (booking_id, amount, payment_method, payment_status) VALUES
(1, 360.00, 'CARD', 'PAID'),
(2, 570.00, 'BANK_TRANSFER', 'PAID'),
(3, 360.00, 'CASH', 'PAID');

-- -------------------------
-- 3) REQUIRED DML QUERIES
-- -------------------------

-- 3.1 Subquery:
-- List hotels that have more confirmed bookings than the average confirmed bookings per hotel.
SELECT h.hotel_id, h.hotel_name, COUNT(b.booking_id) AS confirmed_count
FROM hotels h
JOIN rooms r ON r.hotel_id = h.hotel_id
JOIN bookings b ON b.room_id = r.room_id
WHERE b.booking_status = 'CONFIRMED'
GROUP BY h.hotel_id, h.hotel_name
HAVING COUNT(b.booking_id) > (
    SELECT AVG(x.booking_count)
    FROM (
        SELECT h2.hotel_id, COUNT(b2.booking_id) AS booking_count
        FROM hotels h2
        LEFT JOIN rooms r2 ON r2.hotel_id = h2.hotel_id
        LEFT JOIN bookings b2 ON b2.room_id = r2.room_id AND b2.booking_status = 'CONFIRMED'
        GROUP BY h2.hotel_id
    ) x
);

-- 3.2 JOIN:
-- Show booking details with user, hotel, and room type.
SELECT b.booking_id, u.full_name, h.hotel_name, rt.type_name, b.check_in, b.check_out, b.total_amount
FROM bookings b
JOIN users u ON u.user_id = b.user_id
JOIN rooms r ON r.room_id = b.room_id
JOIN hotels h ON h.hotel_id = r.hotel_id
JOIN room_types rt ON rt.room_type_id = r.room_type_id
ORDER BY b.booking_id;

-- 3.3 GROUP BY:
-- Number of bookings by booking status.
SELECT booking_status, COUNT(*) AS total_bookings
FROM bookings
GROUP BY booking_status;

-- 3.4 DATE FUNCTION:
-- Nights per booking using DATEDIFF.
SELECT booking_id, check_in, check_out, DATEDIFF(check_out, check_in) AS nights
FROM bookings;

-- 3.5 CHARACTER FUNCTION:
-- Uppercase names and first 3 letters of city.
SELECT UPPER(hotel_name) AS hotel_name_upper, LEFT(city, 3) AS city_prefix
FROM hotels;
