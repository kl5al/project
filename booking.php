<?php
declare(strict_types=1);
require __DIR__ . '/partials/layout.php';
require __DIR__ . '/config.php';

$roomId = (int)($_REQUEST['room_id'] ?? 0);
$checkIn = (string)($_REQUEST['check_in'] ?? '');
$checkOut = (string)($_REQUEST['check_out'] ?? '');
$adults = (int)($_REQUEST['adults'] ?? 1);
$children = (int)($_REQUEST['children'] ?? 0);
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$message = '';
$isError = false;

$stmt = $conn->prepare("
    SELECT r.room_id, r.room_number, h.hotel_name, h.city, rt.type_name, rt.base_price
    FROM rooms r
    JOIN hotels h ON h.hotel_id = r.hotel_id
    JOIN room_types rt ON rt.room_type_id = r.room_type_id
    WHERE r.room_id = ?
");
$stmt->bind_param('i', $roomId);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if ($isPost) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: auth.php');
        exit;
    }
    if (!$room || strtotime($checkOut) <= strtotime($checkIn) || $adults < 1 || $children < 0) {
        $message = 'Invalid booking request.';
        $isError = true;
    } else {
        $nights = (int)((strtotime($checkOut) - strtotime($checkIn)) / 86400);
        $totalAmount = $nights * (float)$room['base_price'];

        $stmtInsert = $conn->prepare("
            INSERT INTO bookings (user_id, room_id, check_in, check_out, adults, children, booking_status, total_amount)
            VALUES (?, ?, ?, ?, ?, ?, 'CONFIRMED', ?)
        ");
        $userId = (int)$_SESSION['user_id'];
        $stmtInsert->bind_param('iissiid', $userId, $roomId, $checkIn, $checkOut, $adults, $children, $totalAmount);
        $stmtInsert->execute();

        $bookingId = (int)$conn->insert_id;
        $stmtPay = $conn->prepare("
            INSERT INTO payments (booking_id, amount, payment_method, payment_status)
            VALUES (?, ?, 'CARD', 'PAID')
        ");
        $stmtPay->bind_param('id', $bookingId, $totalAmount);
        $stmtPay->execute();

        $message = 'Booking confirmed successfully.';
    }
}

render_header('Hotel Booking System - Booking Confirmation', 'search');
?>

<section class="card">
    <h2>Booking Confirmation</h2>
    <?php if ($message !== ''): ?>
        <p class="<?php echo $isError ? 'status-error' : 'status-ok'; ?>"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <?php if (!$room): ?>
        <p>Selected room was not found. Please return to search results.</p>
        <a class="link-btn" href="search.php">Back to Search</a>
    <?php else: ?>
        <?php
            $nights = max(1, (int)((strtotime($checkOut) - strtotime($checkIn)) / 86400));
            $total = $nights * (float)$room['base_price'];
        ?>
        <div class="booking-summary">
            <h3><?php echo htmlspecialchars($room['hotel_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo htmlspecialchars($room['city'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Room <?php echo htmlspecialchars($room['room_number'], ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($room['type_name'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Stay: <?php echo htmlspecialchars($checkIn, ENT_QUOTES, 'UTF-8'); ?> to <?php echo htmlspecialchars($checkOut, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Guests: <?php echo $adults; ?> adults, <?php echo $children; ?> children</p>
            <p>Nights: <?php echo $nights; ?></p>
            <p class="price-tag">Estimated Total: <?php echo number_format($total, 2); ?></p>
        </div>

        <?php if (!$isPost): ?>
            <form method="post" class="confirm-form">
                <input type="hidden" name="room_id" value="<?php echo $roomId; ?>">
                <input type="hidden" name="check_in" value="<?php echo htmlspecialchars($checkIn, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="check_out" value="<?php echo htmlspecialchars($checkOut, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="adults" value="<?php echo $adults; ?>">
                <input type="hidden" name="children" value="<?php echo $children; ?>">
                <button type="submit">Confirm Booking</button>
            </form>
        <?php else: ?>
            <a class="link-btn" href="bookings.php">Go to My Bookings</a>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php render_footer(); ?>
