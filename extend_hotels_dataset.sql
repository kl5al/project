USE hotel_booking_db;

-- Add more hotels
INSERT INTO hotels (hotel_name, city, address_line, star_rating) VALUES
('Golden Horn Palace', 'Istanbul', 'Fatih Sahil Yolu 45', 5),
('Pamukkale Thermal Spa', 'Denizli', 'Karahayit Mah. 18', 4),
('Uludag Mountain Lodge', 'Bursa', 'Uludag Oteller Bolgesi 9', 4),
('Konya Heritage Hotel', 'Konya', 'Mevlana Cd. 101', 4),
('Mardin Stone Mansion', 'Mardin', 'Artuklu Tarihi Sok. 5', 5),
('Fethiye Marina Boutique', 'Mugla', 'Karagozler Marina 27', 4);

-- Add rooms for new hotels (hotel_id assumed to continue from existing sequence)
-- Golden Horn Palace (likely id 7)
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
(7, 2, 'G101', 1, 'AVAILABLE'),
(7, 3, 'G201', 2, 'AVAILABLE'),
(7, 4, 'G301', 3, 'AVAILABLE'),
(7, 5, 'G401', 4, 'AVAILABLE');

-- Pamukkale Thermal Spa (likely id 8)
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
(8, 1, 'P101', 1, 'AVAILABLE'),
(8, 2, 'P102', 1, 'AVAILABLE'),
(8, 3, 'P201', 2, 'AVAILABLE'),
(8, 4, 'P301', 3, 'AVAILABLE');

-- Uludag Mountain Lodge (likely id 9)
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
(9, 1, 'U101', 1, 'AVAILABLE'),
(9, 2, 'U102', 1, 'AVAILABLE'),
(9, 3, 'U201', 2, 'AVAILABLE'),
(9, 5, 'U401', 4, 'AVAILABLE');

-- Konya Heritage Hotel (likely id 10)
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
(10, 1, 'K101', 1, 'AVAILABLE'),
(10, 2, 'K102', 1, 'AVAILABLE'),
(10, 3, 'K201', 2, 'AVAILABLE'),
(10, 4, 'K301', 3, 'AVAILABLE');

-- Mardin Stone Mansion (likely id 11)
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
(11, 2, 'MS101', 1, 'AVAILABLE'),
(11, 3, 'MS201', 2, 'AVAILABLE'),
(11, 4, 'MS301', 3, 'AVAILABLE'),
(11, 5, 'MS401', 4, 'AVAILABLE');

-- Fethiye Marina Boutique (likely id 12)
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_no, status) VALUES
(12, 1, 'F101', 1, 'AVAILABLE'),
(12, 2, 'F102', 1, 'AVAILABLE'),
(12, 3, 'F201', 2, 'AVAILABLE'),
(12, 4, 'F301', 3, 'AVAILABLE');

-- quick check
SELECT COUNT(*) AS total_hotels FROM hotels;
SELECT COUNT(*) AS total_rooms FROM rooms;
