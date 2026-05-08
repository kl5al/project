<?php
declare(strict_types=1);
require __DIR__ . '/partials/layout.php';
render_header('Hotel Booking System - Home', 'home');
?>

<section class="hero card">
    <h2>Welcome to the Official Reservation Portal</h2>
    <p>
        This portal is designed for secure room reservation management and was developed
        as a joint project for Database Systems and Internet-Based Programming courses.
    </p>
    <div class="quick-actions">
        <a class="link-btn" href="auth.php">Go to Authentication</a>
        <a class="link-btn" href="search.php">Search Available Rooms</a>
        <a class="link-btn" href="bookings.php">Manage My Bookings</a>
    </div>
</section>

<section class="card">
    <h2>System Modules</h2>
    <div class="module-grid">
        <article>
            <h3>User Authentication</h3>
            <p>Registration and login with client/server validation and SHA-256 password hashing.</p>
        </article>
        <article>
            <h3>Room Search & Booking</h3>
            <p>Search rooms by date and capacity, then create booking records dynamically with AJAX.</p>
        </article>
        <article>
            <h3>Booking Management</h3>
            <p>Display, update, and cancel bookings through asynchronous requests.</p>
        </article>
    </div>
</section>

<?php render_footer(); ?>
