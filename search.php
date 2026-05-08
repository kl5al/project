<?php
declare(strict_types=1);
require __DIR__ . '/partials/layout.php';
render_header('Hotel Booking System - Search & Book', 'search');
?>

<section class="card">
    <h2>Search Available Rooms</h2>
    <p class="section-note">Use the booking bar to choose destination, dates, and guests.</p>
    <div id="hotelGallery" class="hotel-gallery"></div>
    <form id="searchForm" class="booking-bar" data-results-page="search_results.php">
        <div class="booking-field destination-field">
            <span class="field-label">Where are you going?</span>
            <select name="hotel_id" id="hotelSelect" required>
                <option value="">Loading hotels...</option>
            </select>
        </div>

        <div class="booking-field date-range-field">
            <span class="field-label">Check-in date — Check-out date</span>
            <button type="button" id="dateRangeToggle" class="date-range-toggle">
                <span id="dateRangeSummary">Select your stay dates</span>
            </button>
            <div id="dateRangePanel" class="date-range-panel is-hidden">
                <div class="date-grid">
                    <div>
                        <label for="checkInPicker">Check-in</label>
                        <input id="checkInPicker" type="date">
                    </div>
                    <div>
                        <label for="checkOutPicker">Check-out</label>
                        <input id="checkOutPicker" type="date">
                    </div>
                </div>
                <button type="button" id="dateRangeDone" class="guest-done">Done</button>
            </div>
            <input type="hidden" name="check_in" id="checkInInput" required>
            <input type="hidden" name="check_out" id="checkOutInput" required>
        </div>

        <div class="booking-field guest-field">
            <span class="field-label">Guests</span>
            <button type="button" id="guestToggle" class="guest-toggle">
                <span id="guestSummary">2 adults · 0 children · 1 room</span>
            </button>
            <div id="guestPanel" class="guest-panel is-hidden">
                <div class="guest-row">
                    <span>Adults</span>
                    <div class="counter">
                        <button type="button" class="counter-btn" data-target="adults" data-step="-1">-</button>
                        <span id="adultsValue">2</span>
                        <button type="button" class="counter-btn" data-target="adults" data-step="1">+</button>
                    </div>
                </div>
                <div class="guest-row">
                    <span>Children</span>
                    <div class="counter">
                        <button type="button" class="counter-btn" data-target="children" data-step="-1">-</button>
                        <span id="childrenValue">0</span>
                        <button type="button" class="counter-btn" data-target="children" data-step="1">+</button>
                    </div>
                </div>
                <div class="guest-row">
                    <span>Rooms</span>
                    <div class="counter">
                        <button type="button" class="counter-btn" data-target="rooms" data-step="-1">-</button>
                        <span id="roomsValue">1</span>
                        <button type="button" class="counter-btn" data-target="rooms" data-step="1">+</button>
                    </div>
                </div>
                <button type="button" id="guestDone" class="guest-done">Done</button>
            </div>
            <input type="hidden" name="adults" id="adultsInput" value="2">
            <input type="hidden" name="children" id="childrenInput" value="0">
            <input type="hidden" name="rooms" id="roomsInput" value="1">
        </div>

        <button type="submit" class="search-btn">Search</button>
    </form>
</section>

<section class="card">
    <h2>Create Booking</h2>
    <p class="section-note">After clicking Search, you will be redirected to the results page where you can choose and book your preferred room.</p>
</section>

<?php render_footer(); ?>
