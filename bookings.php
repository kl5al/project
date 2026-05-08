<?php
declare(strict_types=1);
require __DIR__ . '/partials/layout.php';
render_header('Hotel Booking System - Manage Bookings', 'bookings');
?>

<section class="card">
    <h2>My Bookings</h2>
    <p class="section-note">Load and review your booking details.</p>
    <button id="refreshBookings" type="button">Load Booking Details</button>
    <div id="bookingsResult" class="table-wrap"></div>
</section>

<section class="card">
    <h2>Update Booking</h2>
    <p class="section-note">Modify dates and guest count for an existing confirmed booking.</p>
    <form id="updateForm" class="inline-form">
        <label>Booking ID</label>
        <input type="number" name="booking_id" min="1" required>
        <label>New Check-in</label>
        <input type="date" name="check_in" required>
        <label>New Check-out</label>
        <input type="date" name="check_out" required>
        <label>Adults</label>
        <input type="number" name="adults" min="1" value="1" required>
        <label>Children</label>
        <input type="number" name="children" min="0" value="0" required>
        <button type="submit">Update Booking</button>
    </form>
</section>

<section class="card">
    <h2>Cancel Booking</h2>
    <p class="section-note">Cancel a confirmed reservation by entering the booking ID.</p>
    <form id="deleteForm" class="inline-form">
        <label>Booking ID</label>
        <input type="number" name="booking_id" min="1" required>
        <button type="submit" class="danger">Cancel Booking</button>
    </form>
</section>

<?php render_footer(); ?>
