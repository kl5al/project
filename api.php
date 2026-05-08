<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        json_response(['ok' => false, 'message' => 'Invalid request method.'], 405);
    }
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function require_login(): int
{
    $userId = current_user_id();
    if ($userId === null) {
        json_response(['ok' => false, 'message' => 'Authentication required.'], 401);
    }
    return $userId;
}

$action = $_GET['action'] ?? '';

if ($action === 'register') {
    require_method('POST');

    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || strlen($password) < 6) {
        json_response(['ok' => false, 'message' => 'Validation failed.'], 422);
    }

    $passwordSha = hash('sha256', $password);
    $stmt = $conn->prepare('INSERT INTO users (full_name, email, phone, password_sha) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $fullName, $email, $phone, $passwordSha);
    if (!$stmt->execute()) {
        json_response(['ok' => false, 'message' => 'Email already exists or invalid data.'], 409);
    }

    json_response(['ok' => true, 'message' => 'Registration successful.']);
}

if ($action === 'login') {
    require_method('POST');

    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        json_response(['ok' => false, 'message' => 'Validation failed.'], 422);
    }

    $stmt = $conn->prepare('SELECT user_id, full_name, password_sha FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user || !hash_equals($user['password_sha'], hash('sha256', $password))) {
        json_response(['ok' => false, 'message' => 'Invalid email or password.'], 401);
    }

    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];

    json_response(['ok' => true, 'message' => 'Login successful.', 'full_name' => $user['full_name']]);
}

if ($action === 'logout') {
    require_method('POST');
    session_unset();
    session_destroy();
    json_response(['ok' => true, 'message' => 'Logged out successfully.']);
}

if ($action === 'session') {
    require_method('GET');
    $isLoggedIn = current_user_id() !== null;
    json_response([
        'ok' => true,
        'is_logged_in' => $isLoggedIn,
        'full_name' => $isLoggedIn ? ($_SESSION['full_name'] ?? '') : ''
    ]);
}

if ($action === 'list_hotels') {
    require_method('GET');
    $result = $conn->query("SELECT hotel_id, hotel_name, city, star_rating FROM hotels ORDER BY hotel_name");
    $hotels = [];
    while ($row = $result->fetch_assoc()) {
        $hotels[] = $row;
    }
    json_response(['ok' => true, 'hotels' => $hotels]);
}

if ($action === 'analytics_summary') {
    require_method('GET');

    $summarySql = "
        SELECT
            (SELECT COUNT(*) FROM users) AS total_users,
            (SELECT COUNT(*) FROM hotels) AS total_hotels,
            (SELECT COUNT(*) FROM rooms) AS total_rooms,
            (SELECT COUNT(*) FROM bookings) AS total_bookings,
            (SELECT COUNT(*) FROM bookings WHERE booking_status = 'CONFIRMED') AS confirmed_bookings,
            (SELECT COUNT(*) FROM bookings WHERE booking_status = 'CANCELLED') AS cancelled_bookings,
            (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payment_status = 'PAID') AS total_revenue
    ";
    $summary = $conn->query($summarySql)->fetch_assoc();

    $topHotels = [];
    $sqlTopHotels = "
        SELECT h.hotel_name, h.city, COUNT(b.booking_id) AS booking_count, COALESCE(SUM(b.total_amount), 0) AS revenue
        FROM hotels h
        LEFT JOIN rooms r ON r.hotel_id = h.hotel_id
        LEFT JOIN bookings b ON b.room_id = r.room_id
        GROUP BY h.hotel_id, h.hotel_name, h.city
        ORDER BY booking_count DESC, revenue DESC
        LIMIT 5
    ";
    $resultTopHotels = $conn->query($sqlTopHotels);
    while ($row = $resultTopHotels->fetch_assoc()) {
        $topHotels[] = $row;
    }

    $monthlyRevenue = [];
    $sqlMonthlyRevenue = "
        SELECT DATE_FORMAT(payment_date, '%Y-%m') AS month_key, COALESCE(SUM(amount), 0) AS revenue
        FROM payments
        WHERE payment_status = 'PAID'
        GROUP BY DATE_FORMAT(payment_date, '%Y-%m')
        ORDER BY month_key
    ";
    $resultMonthlyRevenue = $conn->query($sqlMonthlyRevenue);
    while ($row = $resultMonthlyRevenue->fetch_assoc()) {
        $monthlyRevenue[] = $row;
    }

    $statusDistribution = [];
    $sqlStatus = "
        SELECT booking_status, COUNT(*) AS total
        FROM bookings
        GROUP BY booking_status
        ORDER BY total DESC
    ";
    $resultStatus = $conn->query($sqlStatus);
    while ($row = $resultStatus->fetch_assoc()) {
        $statusDistribution[] = $row;
    }

    json_response([
        'ok' => true,
        'summary' => $summary,
        'top_hotels' => $topHotels,
        'monthly_revenue' => $monthlyRevenue,
        'status_distribution' => $statusDistribution
    ]);
}

if ($action === 'search_rooms') {
    require_method('GET');

    $checkIn = (string) ($_GET['check_in'] ?? '');
    $checkOut = (string) ($_GET['check_out'] ?? '');
    $adults = (int) ($_GET['adults'] ?? 1);
    $children = (int) ($_GET['children'] ?? 0);
    $hotelId = (int) ($_GET['hotel_id'] ?? 0);

    if ($checkIn === '' || $checkOut === '' || $adults < 1 || $children < 0 || strtotime($checkOut) <= strtotime($checkIn)) {
        json_response(['ok' => false, 'message' => 'Invalid search criteria.'], 422);
    }

    $sql = "
        SELECT
            r.room_id, h.hotel_id, h.hotel_name, h.city, r.room_number,
            rt.type_name, rt.capacity_adults, rt.capacity_children, rt.base_price
        FROM rooms r
        JOIN hotels h ON h.hotel_id = r.hotel_id
        JOIN room_types rt ON rt.room_type_id = r.room_type_id
        WHERE r.status = 'AVAILABLE'
          AND (? = 0 OR h.hotel_id = ?)
          AND rt.capacity_adults >= ?
          AND rt.capacity_children >= ?
          AND r.room_id NOT IN (
              SELECT b.room_id
              FROM bookings b
              WHERE b.booking_status = 'CONFIRMED'
                AND NOT (? >= b.check_out OR ? <= b.check_in)
          )
        ORDER BY rt.base_price ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiiiss', $hotelId, $hotelId, $adults, $children, $checkIn, $checkOut);
    $stmt->execute();
    $result = $stmt->get_result();

    $rooms = [];
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }

    json_response(['ok' => true, 'rooms' => $rooms]);
}

if ($action === 'create_booking') {
    require_method('POST');
    $userId = require_login();

    $roomId = (int) ($_POST['room_id'] ?? 0);
    $checkIn = (string) ($_POST['check_in'] ?? '');
    $checkOut = (string) ($_POST['check_out'] ?? '');
    $adults = (int) ($_POST['adults'] ?? 0);
    $children = (int) ($_POST['children'] ?? 0);

    if ($roomId <= 0 || $adults < 1 || $children < 0 || strtotime($checkOut) <= strtotime($checkIn)) {
        json_response(['ok' => false, 'message' => 'Invalid booking data.'], 422);
    }

    $stmtPrice = $conn->prepare("
        SELECT rt.base_price
        FROM rooms r
        JOIN room_types rt ON rt.room_type_id = r.room_type_id
        WHERE r.room_id = ?
    ");
    $stmtPrice->bind_param('i', $roomId);
    $stmtPrice->execute();
    $priceResult = $stmtPrice->get_result()->fetch_assoc();
    if (!$priceResult) {
        json_response(['ok' => false, 'message' => 'Room not found.'], 404);
    }

    $nights = (int) ((strtotime($checkOut) - strtotime($checkIn)) / 86400);
    $totalAmount = $nights * (float) $priceResult['base_price'];

    $stmt = $conn->prepare("
        INSERT INTO bookings (user_id, room_id, check_in, check_out, adults, children, booking_status, total_amount)
        VALUES (?, ?, ?, ?, ?, ?, 'CONFIRMED', ?)
    ");
    $stmt->bind_param('iissiid', $userId, $roomId, $checkIn, $checkOut, $adults, $children, $totalAmount);
    $stmt->execute();

    $bookingId = $conn->insert_id;
    $stmtPay = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, payment_status) VALUES (?, ?, 'CARD', 'PAID')");
    $stmtPay->bind_param('id', $bookingId, $totalAmount);
    $stmtPay->execute();

    json_response(['ok' => true, 'message' => 'Booking created successfully.']);
}

if ($action === 'list_bookings') {
    require_method('GET');
    $userId = require_login();

    $stmt = $conn->prepare("
        SELECT
            b.booking_id, b.check_in, b.check_out, b.adults, b.children, b.booking_status, b.total_amount,
            h.hotel_name, h.city, r.room_number, rt.type_name
        FROM bookings b
        JOIN rooms r ON r.room_id = b.room_id
        JOIN hotels h ON h.hotel_id = r.hotel_id
        JOIN room_types rt ON rt.room_type_id = r.room_type_id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
    ");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    json_response(['ok' => true, 'bookings' => $bookings]);
}

if ($action === 'update_booking') {
    require_method('POST');
    $userId = require_login();

    $bookingId = (int) ($_POST['booking_id'] ?? 0);
    $checkIn = (string) ($_POST['check_in'] ?? '');
    $checkOut = (string) ($_POST['check_out'] ?? '');
    $adults = (int) ($_POST['adults'] ?? 0);
    $children = (int) ($_POST['children'] ?? 0);

    if ($bookingId <= 0 || strtotime($checkOut) <= strtotime($checkIn) || $adults < 1 || $children < 0) {
        json_response(['ok' => false, 'message' => 'Invalid update data.'], 422);
    }

    $stmtGet = $conn->prepare("
        SELECT b.room_id, rt.base_price
        FROM bookings b
        JOIN rooms r ON r.room_id = b.room_id
        JOIN room_types rt ON rt.room_type_id = r.room_type_id
        WHERE b.booking_id = ? AND b.user_id = ? AND b.booking_status = 'CONFIRMED'
    ");
    $stmtGet->bind_param('ii', $bookingId, $userId);
    $stmtGet->execute();
    $booking = $stmtGet->get_result()->fetch_assoc();
    if (!$booking) {
        json_response(['ok' => false, 'message' => 'Booking not found or cannot be updated.'], 404);
    }

    $nights = (int) ((strtotime($checkOut) - strtotime($checkIn)) / 86400);
    $totalAmount = $nights * (float) $booking['base_price'];

    $stmt = $conn->prepare("
        UPDATE bookings
        SET check_in = ?, check_out = ?, adults = ?, children = ?, total_amount = ?
        WHERE booking_id = ? AND user_id = ?
    ");
    $stmt->bind_param('ssiidii', $checkIn, $checkOut, $adults, $children, $totalAmount, $bookingId, $userId);
    $stmt->execute();

    $stmtPay = $conn->prepare("UPDATE payments SET amount = ? WHERE booking_id = ?");
    $stmtPay->bind_param('di', $totalAmount, $bookingId);
    $stmtPay->execute();

    json_response(['ok' => true, 'message' => 'Booking updated successfully.']);
}

if ($action === 'delete_booking') {
    require_method('POST');
    $userId = require_login();

    $bookingId = (int) ($_POST['booking_id'] ?? 0);
    if ($bookingId <= 0) {
        json_response(['ok' => false, 'message' => 'Invalid booking id.'], 422);
    }

    $stmt = $conn->prepare("
        UPDATE bookings
        SET booking_status = 'CANCELLED'
        WHERE booking_id = ? AND user_id = ? AND booking_status = 'CONFIRMED'
    ");
    $stmt->bind_param('ii', $bookingId, $userId);
    $stmt->execute();

    if ($stmt->affected_rows < 1) {
        json_response(['ok' => false, 'message' => 'Booking not found or already processed.'], 404);
    }

    $stmtPay = $conn->prepare("UPDATE payments SET payment_status = 'FAILED' WHERE booking_id = ?");
    $stmtPay->bind_param('i', $bookingId);
    $stmtPay->execute();

    json_response(['ok' => true, 'message' => 'Booking cancelled successfully.']);
}

json_response(['ok' => false, 'message' => 'Unknown action.'], 404);
