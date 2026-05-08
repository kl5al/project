<?php
declare(strict_types=1);
require __DIR__ . '/partials/layout.php';
render_header('Hotel Booking System - Analytics', 'analytics');
?>

<section class="card">
    <h2>Analytics & Reports Dashboard</h2>
    <p class="section-note">Presentation-ready insights for bookings, revenue, and hotel performance.</p>
    <div id="analyticsSummary" class="stats-grid"></div>
</section>

<section class="card">
    <h2>Top Hotels by Bookings</h2>
    <div id="topHotelsResult" class="table-wrap"></div>
</section>

<section class="card">
    <h2>Monthly Revenue</h2>
    <div id="monthlyRevenueResult" class="table-wrap"></div>
</section>

<section class="card">
    <h2>Booking Status Distribution</h2>
    <div id="statusDistributionResult" class="table-wrap"></div>
</section>

<?php render_footer(); ?>
