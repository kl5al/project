USE hotel_booking_db;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE payments;
TRUNCATE TABLE bookings;
TRUNCATE TABLE room_amenities;
TRUNCATE TABLE amenities;
TRUNCATE TABLE rooms;
TRUNCATE TABLE room_types;
TRUNCATE TABLE hotels;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------
-- USERS
-- ---------------------------
INSERT INTO users (full_name, email, phone, password_sha) VALUES
('Ahmet Yildiz', 'ahmet.yildiz@example.com', '+905301111001', SHA2('Pass1234', 256)),
('Elif Kaya', 'elif.kaya@example.com', '+905301111002', SHA2('Pass1234', 256)),
('Mehmet Demir', 'mehmet.demir@example.com', '+905301111003', SHA2('Pass1234', 256)),
('Zeynep Arslan', 'zeynep.arslan@example.com', '+905301111004', SHA2('Pass1234', 256)),
('Can Aydin', 'can.aydin@example.com', '+905301111005', SHA2('Pass1234', 256)),
('Derya Cakir', 'derya.cakir@example.com', '+905301111006', SHA2('Pass1234', 256)),
('Burak Sahin', 'burak.sahin@example.com', '+905301111007', SHA2('Pass1234', 256)),
('Merve Polat', 'merve.polat@example.com', '+905301111008', SHA2('Pass1234', 256)),
('Omer Koc', 'omer.koc@example.com', '+905301111009', SHA2('Pass1234', 256)),
('Selin Kaplan', 'selin.kaplan@example.com', '+905301111010', SHA2('Pass1234', 256)),
('Hakan Eren', 'hakan.eren@example.com', '+905301111011', SHA2('Pass1234', 256)),
('Nisa Kurt', 'nisa.kurt@example.com', '+905301111012', SHA2('Pass1234', 256)),
('Emre Yalcin', 'emre.yalcin@example.com', '+905301111013', SHA2('Pass1234', 256)),
('Asli Gunes', 'asli.gunes@example.com', '+905301111014', SHA2('Pass1234', 256)),
('Kaan Bozkurt', 'kaan.bozkurt@example.com', '+905301111015', SHA2('Pass1234', 256));

-- ---------------------------
-- HOTELS
-- ---------------------------
INSERT INTO hotels (hotel_name, city, address_line, star_rating) VALUES
('Bosphorus Grand Hotel', 'Istanbul', 'Besiktas Sahil Cd. No:12', 5),
('Cappadocia Cave Resort', 'Nevsehir', 'Goreme Kasabasi 21', 5),
('Aegean Blue Suites', 'Izmir', 'Alsancak Kordon 58', 4),
('Anatolia Business Hotel', 'Ankara', 'Cankaya Is Merkezi Blok A', 4),
('Mediterranean Pearl', 'Antalya', 'Lara Turizm Yolu 77', 5),
('Black Sea Comfort Inn', 'Trabzon', 'Ortahisar Meydan 6', 3);

-- ---------------------------
-- ROOM TYPES
-- ---------------------------
INSERT INTO room_types (type_name, capacity_adults, capacity_children, base_price) VALUES
('Economy', 2, 1, 95.00),
('Standard', 2, 1, 130.00),
('Deluxe', 3, 2, 210.00),
('Suite', 4, 2, 320.00),
('Family Suite', 5, 3, 420.00);

-- ---------------------------
-- ROOMS (36 total)
-- ---------------------------
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
-- Bosphorus Grand Hotel
(1, 2, '101', 1, 'AVAILABLE'),
(1, 2, '102', 1, 'AVAILABLE'),
(1, 3, '201', 2, 'AVAILABLE'),
(1, 3, '202', 2, 'AVAILABLE'),
(1, 4, '301', 3, 'AVAILABLE'),
(1, 5, '401', 4, 'AVAILABLE'),
-- Cappadocia Cave Resort
(2, 1, 'C01', 1, 'AVAILABLE'),
(2, 2, 'C02', 1, 'AVAILABLE'),
(2, 3, 'C11', 2, 'AVAILABLE'),
(2, 4, 'C21', 3, 'AVAILABLE'),
(2, 5, 'C31', 4, 'AVAILABLE'),
(2, 2, 'C03', 1, 'MAINTENANCE'),
-- Aegean Blue Suites
(3, 1, 'A01', 1, 'AVAILABLE'),
(3, 2, 'A02', 1, 'AVAILABLE'),
(3, 3, 'A11', 2, 'AVAILABLE'),
(3, 3, 'A12', 2, 'AVAILABLE'),
(3, 4, 'A21', 3, 'AVAILABLE'),
(3, 5, 'A31', 4, 'AVAILABLE'),
-- Anatolia Business Hotel
(4, 1, 'B01', 1, 'AVAILABLE'),
(4, 2, 'B02', 1, 'AVAILABLE'),
(4, 2, 'B03', 1, 'AVAILABLE'),
(4, 3, 'B11', 2, 'AVAILABLE'),
(4, 3, 'B12', 2, 'AVAILABLE'),
(4, 4, 'B21', 3, 'AVAILABLE'),
-- Mediterranean Pearl
(5, 2, 'M01', 1, 'AVAILABLE'),
(5, 2, 'M02', 1, 'AVAILABLE'),
(5, 3, 'M11', 2, 'AVAILABLE'),
(5, 3, 'M12', 2, 'AVAILABLE'),
(5, 4, 'M21', 3, 'AVAILABLE'),
(5, 5, 'M31', 4, 'AVAILABLE'),
-- Black Sea Comfort Inn
(6, 1, 'T01', 1, 'AVAILABLE'),
(6, 2, 'T02', 1, 'AVAILABLE'),
(6, 2, 'T03', 1, 'AVAILABLE'),
(6, 3, 'T11', 2, 'AVAILABLE'),
(6, 3, 'T12', 2, 'AVAILABLE'),
(6, 4, 'T21', 3, 'AVAILABLE');

-- ---------------------------
-- AMENITIES
-- ---------------------------
INSERT INTO amenities (amenity_name) VALUES
('WiFi'),
('Air Conditioning'),
('Smart TV'),
('Mini Bar'),
('Sea View'),
('Balcony'),
('Breakfast Included'),
('Bathtub'),
('Work Desk'),
('Room Service'),
('Airport Transfer'),
('Free Parking');

-- ---------------------------
-- ROOM AMENITIES
-- ---------------------------
INSERT INTO room_amenities (room_id, amenity_id) VALUES
(1,1),(1,2),(1,3),(1,9),
(2,1),(2,2),(2,3),(2,7),
(3,1),(3,2),(3,3),(3,4),(3,9),
(4,1),(4,2),(4,3),(4,6),(4,10),
(5,1),(5,2),(5,3),(5,4),(5,5),(5,6),
(6,1),(6,2),(6,3),(6,4),(6,5),(6,8),(6,10),
(7,1),(7,2),(7,3),(7,7),
(8,1),(8,2),(8,3),(8,9),
(9,1),(9,2),(9,3),(9,4),(9,6),
(10,1),(10,2),(10,3),(10,4),(10,8),
(11,1),(11,2),(11,3),(11,4),(11,8),(11,10),
(13,1),(13,2),(13,3),(13,9),
(14,1),(14,2),(14,3),(14,7),
(15,1),(15,2),(15,3),(15,4),(15,6),
(16,1),(16,2),(16,3),(16,4),(16,6),
(17,1),(17,2),(17,3),(17,4),(17,5),(17,10),
(18,1),(18,2),(18,3),(18,4),(18,5),(18,6),(18,10),
(19,1),(19,2),(19,3),(19,9),
(20,1),(20,2),(20,3),(20,9),
(21,1),(21,2),(21,3),(21,7),(21,9),
(22,1),(22,2),(22,3),(22,4),(22,9),
(23,1),(23,2),(23,3),(23,4),(23,10),
(24,1),(24,2),(24,3),(24,4),(24,8),(24,10),
(25,1),(25,2),(25,3),(25,5),(25,6),
(26,1),(26,2),(26,3),(26,5),(26,7),
(27,1),(27,2),(27,3),(27,4),(27,5),
(28,1),(28,2),(28,3),(28,4),(28,5),(28,6),
(29,1),(29,2),(29,3),(29,4),(29,5),(29,8),(29,10),
(30,1),(30,2),(30,3),(30,4),(30,5),(30,6),(30,10),
(31,1),(31,2),(31,3),(31,7),
(32,1),(32,2),(32,3),(32,9),
(33,1),(33,2),(33,3),(33,7),(33,9),
(34,1),(34,2),(34,3),(34,4),(34,9),
(35,1),(35,2),(35,3),(35,4),(35,10),
(36,1),(36,2),(36,3),(36,4),(36,8),(36,10);

-- ---------------------------
-- BOOKINGS (30 rows)
-- ---------------------------
INSERT INTO bookings (user_id, room_id, check_in, check_out, adults, children, booking_status, total_amount, created_at) VALUES
(1, 1, '2026-05-15', '2026-05-18', 2, 0, 'COMPLETED', 390.00, '2026-05-01 10:10:00'),
(2, 3, '2026-05-20', '2026-05-23', 2, 1, 'COMPLETED', 630.00, '2026-05-04 09:25:00'),
(3, 5, '2026-06-02', '2026-06-05', 2, 0, 'CONFIRMED', 960.00, '2026-05-10 15:40:00'),
(4, 7, '2026-06-10', '2026-06-12', 1, 0, 'CONFIRMED', 190.00, '2026-05-12 08:10:00'),
(5, 9, '2026-06-18', '2026-06-21', 2, 1, 'CONFIRMED', 630.00, '2026-05-13 11:45:00'),
(6, 10, '2026-06-25', '2026-06-28', 2, 0, 'CONFIRMED', 960.00, '2026-05-15 19:20:00'),
(7, 13, '2026-07-01', '2026-07-03', 2, 0, 'CONFIRMED', 190.00, '2026-05-16 13:55:00'),
(8, 15, '2026-07-05', '2026-07-08', 2, 1, 'CONFIRMED', 630.00, '2026-05-17 09:40:00'),
(9, 17, '2026-07-10', '2026-07-13', 3, 1, 'CONFIRMED', 960.00, '2026-05-17 21:00:00'),
(10, 19, '2026-07-12', '2026-07-14', 1, 0, 'CANCELLED', 190.00, '2026-05-18 10:30:00'),
(11, 22, '2026-07-15', '2026-07-18', 2, 1, 'CONFIRMED', 630.00, '2026-05-19 14:18:00'),
(12, 24, '2026-07-20', '2026-07-23', 2, 0, 'CONFIRMED', 960.00, '2026-05-20 17:26:00'),
(13, 25, '2026-07-25', '2026-07-28', 2, 1, 'CONFIRMED', 390.00, '2026-05-21 09:05:00'),
(14, 27, '2026-08-01', '2026-08-04', 2, 0, 'CONFIRMED', 630.00, '2026-05-22 13:14:00'),
(15, 29, '2026-08-05', '2026-08-09', 2, 2, 'CONFIRMED', 1280.00, '2026-05-23 16:33:00'),
(1, 31, '2026-08-10', '2026-08-12', 1, 0, 'CONFIRMED', 190.00, '2026-05-24 10:47:00'),
(2, 32, '2026-08-12', '2026-08-14', 2, 0, 'CONFIRMED', 260.00, '2026-05-24 12:41:00'),
(3, 34, '2026-08-18', '2026-08-21', 2, 1, 'CONFIRMED', 630.00, '2026-05-25 08:55:00'),
(4, 36, '2026-08-22', '2026-08-25', 2, 0, 'CONFIRMED', 960.00, '2026-05-25 15:22:00'),
(5, 2, '2026-09-01', '2026-09-03', 2, 0, 'CONFIRMED', 260.00, '2026-05-26 11:33:00'),
(6, 4, '2026-09-05', '2026-09-08', 2, 1, 'CONFIRMED', 630.00, '2026-05-27 17:29:00'),
(7, 6, '2026-09-12', '2026-09-15', 3, 2, 'CONFIRMED', 1260.00, '2026-05-28 10:05:00'),
(8, 8, '2026-09-18', '2026-09-20', 2, 0, 'CONFIRMED', 260.00, '2026-05-29 09:11:00'),
(9, 11, '2026-09-25', '2026-09-28', 4, 2, 'CONFIRMED', 1260.00, '2026-05-29 22:18:00'),
(10, 14, '2026-10-01', '2026-10-03', 2, 0, 'CONFIRMED', 260.00, '2026-05-30 08:42:00'),
(11, 16, '2026-10-07', '2026-10-10', 2, 1, 'CONFIRMED', 630.00, '2026-05-30 13:50:00'),
(12, 18, '2026-10-11', '2026-10-15', 4, 2, 'CONFIRMED', 1680.00, '2026-05-31 16:09:00'),
(13, 20, '2026-10-18', '2026-10-20', 2, 0, 'CONFIRMED', 260.00, '2026-06-01 10:27:00'),
(14, 21, '2026-10-22', '2026-10-24', 2, 0, 'CONFIRMED', 260.00, '2026-06-01 19:13:00'),
(15, 23, '2026-10-28', '2026-10-31', 3, 1, 'CONFIRMED', 630.00, '2026-06-02 09:36:00');

-- ---------------------------
-- PAYMENTS
-- ---------------------------
INSERT INTO payments (booking_id, payment_date, amount, payment_method, payment_status) VALUES
(1, '2026-05-01 10:20:00', 390.00, 'CARD', 'PAID'),
(2, '2026-05-04 09:35:00', 630.00, 'CARD', 'PAID'),
(3, '2026-05-10 15:45:00', 960.00, 'BANK_TRANSFER', 'PAID'),
(4, '2026-05-12 08:20:00', 190.00, 'CARD', 'PAID'),
(5, '2026-05-13 11:55:00', 630.00, 'CARD', 'PAID'),
(6, '2026-05-15 19:30:00', 960.00, 'CARD', 'PAID'),
(7, '2026-05-16 14:00:00', 190.00, 'CASH', 'PAID'),
(8, '2026-05-17 09:50:00', 630.00, 'CARD', 'PAID'),
(9, '2026-05-17 21:10:00', 960.00, 'BANK_TRANSFER', 'PAID'),
(10, '2026-05-18 10:35:00', 190.00, 'CARD', 'FAILED'),
(11, '2026-05-19 14:25:00', 630.00, 'CARD', 'PAID'),
(12, '2026-05-20 17:35:00', 960.00, 'CARD', 'PAID'),
(13, '2026-05-21 09:15:00', 390.00, 'CARD', 'PAID'),
(14, '2026-05-22 13:25:00', 630.00, 'BANK_TRANSFER', 'PAID'),
(15, '2026-05-23 16:45:00', 1280.00, 'CARD', 'PAID'),
(16, '2026-05-24 10:55:00', 190.00, 'CARD', 'PAID'),
(17, '2026-05-24 12:48:00', 260.00, 'CARD', 'PAID'),
(18, '2026-05-25 09:05:00', 630.00, 'CARD', 'PAID'),
(19, '2026-05-25 15:30:00', 960.00, 'BANK_TRANSFER', 'PAID'),
(20, '2026-05-26 11:40:00', 260.00, 'CARD', 'PAID'),
(21, '2026-05-27 17:40:00', 630.00, 'CARD', 'PAID'),
(22, '2026-05-28 10:15:00', 1260.00, 'CARD', 'PAID'),
(23, '2026-05-29 09:18:00', 260.00, 'CASH', 'PAID'),
(24, '2026-05-29 22:25:00', 1260.00, 'CARD', 'PAID'),
(25, '2026-05-30 08:50:00', 260.00, 'CARD', 'PAID'),
(26, '2026-05-30 14:00:00', 630.00, 'BANK_TRANSFER', 'PAID'),
(27, '2026-05-31 16:20:00', 1680.00, 'CARD', 'PAID'),
(28, '2026-06-01 10:35:00', 260.00, 'CARD', 'PAID'),
(29, '2026-06-01 19:22:00', 260.00, 'CARD', 'PAID'),
(30, '2026-06-02 09:45:00', 630.00, 'CARD', 'PAID');

-- quick sanity
SELECT 'users' AS tbl, COUNT(*) AS total FROM users
UNION ALL SELECT 'hotels', COUNT(*) FROM hotels
UNION ALL SELECT 'rooms', COUNT(*) FROM rooms
UNION ALL SELECT 'bookings', COUNT(*) FROM bookings
UNION ALL SELECT 'payments', COUNT(*) FROM payments;
