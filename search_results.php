<?php
declare(strict_types=1);

if (!headers_sent()) {
    header('Cache-Control: no-store, must-revalidate');
}

require __DIR__ . '/partials/layout.php';
require __DIR__ . '/config.php';

render_header('Hotel Booking System - Search Results', 'search');

$hotelId = (int)($_GET['hotel_id'] ?? 0);
$checkIn = (string)($_GET['check_in'] ?? '');
$checkOut = (string)($_GET['check_out'] ?? '');
$adults = (int)($_GET['adults'] ?? 1);
$children = (int)($_GET['children'] ?? 0);
$roomsRequested = max(1, (int)($_GET['rooms'] ?? 1));

$valid = $hotelId > 0 && $checkIn !== '' && $checkOut !== '' && $adults > 0 && $children >= 0 && strtotime($checkOut) > strtotime($checkIn);

$rooms = [];
if ($valid) {
    $sql = "
        SELECT
            r.room_id, h.hotel_id, h.hotel_name, h.city, h.star_rating, r.room_number,
            rt.type_name, rt.capacity_adults, rt.capacity_children, rt.base_price
        FROM rooms r
        JOIN hotels h ON h.hotel_id = r.hotel_id
        JOIN room_types rt ON rt.room_type_id = r.room_type_id
        WHERE r.status = 'AVAILABLE'
          AND h.hotel_id = ?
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
    $stmt->bind_param('iiiss', $hotelId, $adults, $children, $checkIn, $checkOut);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
}

/**
 * Four distinct photos per room card — varies by room id, room number, and hotel so adjacent cards differ.
 *
 * @return list<string>
 */
function room_photo_gallery(int $roomId, string $roomNumber, int $hotelId): array
{
    static $pool = [
        'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1611892440504-42a792e54d4d?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1569163139599-0f451efa03dc?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1615880484746-a134be9a6ecf?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1596436889106-be35e843f974?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1455587734955-081b22074882?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1615460549969-36fa19521a4f?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1584132967334-10e2bd60faa9?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1476610182048-b716b8518aae?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1517292987719-0369a794ec0f?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1483921020237-2bf51ac37097?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1478131143081-80f7f84caae0?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1496417263034-38ec4f0b665a?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1468824357306-a439d58ccb1c?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=1200&q=80'
    ];

    $n = count($pool);
    $step = 11;

    $mix = crc32((string)$roomId . "\0" . $roomNumber . "\0" . (string)$hotelId);
    $x = $mix ^ ($roomId * 7919) ^ ($hotelId * 104729);
    $start = (($x % $n) + $n) % $n;

    $urls = [];
    for ($i = 0; $i < 4; $i++) {
        $idx = ($start + $i * $step) % $n;
        $urls[] = $pool[$idx];
    }

    return $urls;
}
?>

<section class="card">
    <h2>Search Results</h2>
    <p class="section-note">
        <?php if ($valid): ?>
            <?php echo htmlspecialchars($checkIn, ENT_QUOTES, 'UTF-8'); ?> to <?php echo htmlspecialchars($checkOut, ENT_QUOTES, 'UTF-8'); ?> ·
            <?php echo $adults; ?> adults · <?php echo $children; ?> children · <?php echo $roomsRequested; ?> room(s)
        <?php else: ?>
            Invalid search criteria. Please go back and search again.
        <?php endif; ?>
    </p>
    <a class="link-btn" href="search.php">Modify Search</a>
</section>

<?php if ($valid && count($rooms) > 0): ?>
    <section class="result-grid">
        <?php foreach ($rooms as $room): ?>
            <?php $photos = room_photo_gallery((int)$room['room_id'], (string)$room['room_number'], (int)$room['hotel_id']); ?>
            <?php $photoCount = count($photos); ?>
            <article class="result-card">
                <div class="result-card-gallery" data-carousel>
                    <div class="carousel-viewport">
                        <div class="carousel-track">
                            <?php foreach ($photos as $photoUrl): ?>
                                <img class="carousel-slide" src="<?php echo htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars('Room ' . $room['room_number'] . ' · ' . $room['hotel_name'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if ($photoCount > 1): ?>
                        <button type="button" class="carousel-btn carousel-prev" aria-label="Previous photo">‹</button>
                        <button type="button" class="carousel-btn carousel-next" aria-label="Next photo">›</button>
                        <div class="carousel-dots" role="tablist">
                            <?php foreach ($photos as $idx => $_): ?>
                                <button type="button" class="carousel-dot<?php echo $idx === 0 ? ' active' : ''; ?>" aria-label="Photo <?php echo $idx + 1; ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="result-body">
                    <h3><?php echo htmlspecialchars($room['hotel_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($room['city'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo (int)$room['star_rating']; ?>★</p>
                    <p>Room <?php echo htmlspecialchars($room['room_number'], ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($room['type_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p>Capacity: <?php echo (int)$room['capacity_adults']; ?> adults, <?php echo (int)$room['capacity_children']; ?> children</p>
                    <p class="price-tag"><?php echo number_format((float)$room['base_price'], 2); ?> per night</p>
                    <form action="booking.php" method="get">
                        <input type="hidden" name="room_id" value="<?php echo (int)$room['room_id']; ?>">
                        <input type="hidden" name="check_in" value="<?php echo htmlspecialchars($checkIn, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="check_out" value="<?php echo htmlspecialchars($checkOut, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="adults" value="<?php echo $adults; ?>">
                        <input type="hidden" name="children" value="<?php echo $children; ?>">
                        <button type="submit">Book This Room</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php elseif ($valid): ?>
    <section class="card">
        <h3>No Rooms Found</h3>
        <p>No available rooms matched your criteria. Please try other dates or another hotel.</p>
    </section>
<?php endif; ?>

<?php render_footer(); ?>
