const toast = document.getElementById("toast");
const sessionArea = document.getElementById("sessionArea");
let availableRooms = [];
const hotelImages = {
    1: "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80",
    2: "https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1200&q=80",
    3: "https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1200&q=80",
    4: "https://images.unsplash.com/photo-1455587734955-081b22074882?auto=format&fit=crop&w=1200&q=80",
    5: "https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80",
    6: "https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80",
    7: "https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=1200&q=80",
    8: "https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1200&q=80",
    9: "https://images.unsplash.com/photo-1517292987719-0369a794ec0f?auto=format&fit=crop&w=1200&q=80",
    10: "https://images.unsplash.com/photo-1496417263034-38ec4f0b665a?auto=format&fit=crop&w=1200&q=80",
    11: "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80",
    12: "https://images.unsplash.com/photo-1468824357306-a439d58ccb1c?auto=format&fit=crop&w=1200&q=80"
};

function showToast(message, isError = false) {
    if (!toast) return;
    toast.textContent = message;
    toast.style.background = isError ? "#b91c1c" : "#111827";
    toast.classList.add("show");
    setTimeout(() => toast.classList.remove("show"), 2500);
}

function encodeForm(data) {
    return new URLSearchParams(data).toString();
}

async function api(action, method = "GET", payload = null) {
    const options = { method, headers: {} };
    if (payload) {
        options.headers["Content-Type"] = "application/x-www-form-urlencoded";
        options.body = encodeForm(payload);
    }
    const res = await fetch(`api.php?action=${encodeURIComponent(action)}`, options);
    const text = await res.text();
    try {
        return JSON.parse(text);
    } catch (_) {
        throw new Error("Server returned an unexpected response.");
    }
}

function validateDateRange(checkIn, checkOut) {
    if (!checkIn || !checkOut) return false;
    return new Date(checkOut) > new Date(checkIn);
}

function initDateRangePicker() {
    const dateRangeToggle = document.getElementById("dateRangeToggle");
    const dateRangePanel = document.getElementById("dateRangePanel");
    const dateRangeDone = document.getElementById("dateRangeDone");
    const dateRangeSummary = document.getElementById("dateRangeSummary");
    const checkInPicker = document.getElementById("checkInPicker");
    const checkOutPicker = document.getElementById("checkOutPicker");
    const checkInInput = document.getElementById("checkInInput");
    const checkOutInput = document.getElementById("checkOutInput");
    if (!dateRangeToggle || !dateRangePanel || !dateRangeSummary || !checkInPicker || !checkOutPicker || !checkInInput || !checkOutInput) return;

    function prettyDate(value) {
        if (!value) return "";
        const d = new Date(value);
        return d.toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
    }

    function syncSummary() {
        const ci = checkInInput.value;
        const co = checkOutInput.value;
        if (ci && co) {
            dateRangeSummary.textContent = `${prettyDate(ci)} — ${prettyDate(co)}`;
        } else {
            dateRangeSummary.textContent = "Select your stay dates";
        }
    }

    dateRangeToggle.addEventListener("click", () => {
        dateRangePanel.classList.toggle("is-hidden");
    });

    checkInPicker.addEventListener("change", () => {
        checkInInput.value = checkInPicker.value;
        if (checkOutPicker.value && new Date(checkOutPicker.value) <= new Date(checkInPicker.value)) {
            checkOutPicker.value = "";
            checkOutInput.value = "";
        }
        checkOutPicker.min = checkInPicker.value;
        syncSummary();
    });

    checkOutPicker.addEventListener("change", () => {
        checkOutInput.value = checkOutPicker.value;
        syncSummary();
    });

    if (dateRangeDone) {
        dateRangeDone.addEventListener("click", () => {
            dateRangePanel.classList.add("is-hidden");
        });
    }

    document.addEventListener("click", (event) => {
        if (!dateRangePanel.contains(event.target) && !dateRangeToggle.contains(event.target)) {
            dateRangePanel.classList.add("is-hidden");
        }
    });

    syncSummary();
}

function initGuestPicker() {
    const guestToggle = document.getElementById("guestToggle");
    const guestPanel = document.getElementById("guestPanel");
    const guestDone = document.getElementById("guestDone");
    const guestSummary = document.getElementById("guestSummary");
    const adultsValue = document.getElementById("adultsValue");
    const childrenValue = document.getElementById("childrenValue");
    const roomsValue = document.getElementById("roomsValue");
    const adultsInput = document.getElementById("adultsInput");
    const childrenInput = document.getElementById("childrenInput");
    const roomsInput = document.getElementById("roomsInput");
    if (!guestToggle || !guestPanel || !guestSummary || !adultsValue || !childrenValue || !roomsValue) return;

    const minimums = { adults: 1, children: 0, rooms: 1 };
    const maximums = { adults: 10, children: 10, rooms: 6 };
    const state = {
        adults: Number(adultsInput?.value || 2),
        children: Number(childrenInput?.value || 0),
        rooms: Number(roomsInput?.value || 1)
    };

    function refresh() {
        adultsValue.textContent = String(state.adults);
        childrenValue.textContent = String(state.children);
        roomsValue.textContent = String(state.rooms);
        if (adultsInput) adultsInput.value = String(state.adults);
        if (childrenInput) childrenInput.value = String(state.children);
        if (roomsInput) roomsInput.value = String(state.rooms);
        guestSummary.textContent = `${state.adults} adults · ${state.children} children · ${state.rooms} room${state.rooms > 1 ? "s" : ""}`;
    }

    guestToggle.addEventListener("click", () => {
        guestPanel.classList.toggle("is-hidden");
    });

    if (guestDone) {
        guestDone.addEventListener("click", () => {
            guestPanel.classList.add("is-hidden");
        });
    }

    document.querySelectorAll(".counter-btn").forEach((btn) => {
        btn.addEventListener("click", () => {
            const target = btn.getAttribute("data-target");
            const step = Number(btn.getAttribute("data-step") || 0);
            if (!target || !(target in state)) return;
            const nextValue = state[target] + step;
            state[target] = Math.max(minimums[target], Math.min(maximums[target], nextValue));
            refresh();
        });
    });

    document.addEventListener("click", (event) => {
        if (!guestPanel.contains(event.target) && !guestToggle.contains(event.target)) {
            guestPanel.classList.add("is-hidden");
        }
    });

    refresh();
}

async function loadHotels() {
    const hotelSelect = document.getElementById("hotelSelect");
    if (!hotelSelect) return;
    try {
        const res = await api("list_hotels");
        if (!res.ok) throw new Error("Could not load hotels");
        hotelSelect.innerHTML = '<option value="">Select hotel</option>';
        res.hotels.forEach((hotel) => {
            const option = document.createElement("option");
            option.value = hotel.hotel_id;
            option.textContent = `${hotel.hotel_name} (${hotel.city}) - ${hotel.star_rating}★`;
            hotelSelect.appendChild(option);
        });
        renderHotelGallery(res.hotels);
    } catch (error) {
        hotelSelect.innerHTML = '<option value="">Could not load hotels</option>';
        console.error(error);
    }
}

function renderHotelGallery(hotels) {
    const gallery = document.getElementById("hotelGallery");
    if (!gallery) return;
    gallery.innerHTML = "";
    hotels.forEach((hotel) => {
        const card = document.createElement("article");
        card.className = "hotel-card";

        const image = document.createElement("img");
        image.className = "hotel-photo";
        image.src = hotelImages[hotel.hotel_id] || "https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=1200&q=80";
        image.alt = `${hotel.hotel_name} photo`;
        image.loading = "lazy";

        const body = document.createElement("div");
        body.className = "hotel-card-body";
        body.innerHTML = `
            <h3>${hotel.hotel_name}</h3>
            <p>${hotel.city}</p>
            <p>${hotel.star_rating} Star Hotel</p>
        `;

        card.appendChild(image);
        card.appendChild(body);
        card.addEventListener("click", () => {
            const hotelSelect = document.getElementById("hotelSelect");
            if (hotelSelect) {
                hotelSelect.value = String(hotel.hotel_id);
                showToast(`${hotel.hotel_name} selected.`);
            }
        });
        gallery.appendChild(card);
    });
}

const registerForm = document.getElementById("registerForm");
const showRegisterLink = document.getElementById("showRegister");
const showLoginLink = document.getElementById("showLogin");

function toggleAuthView(showRegister) {
    if (!registerForm || !loginForm) return;
    registerForm.classList.toggle("is-hidden", !showRegister);
    loginForm.classList.toggle("is-hidden", showRegister);
}

if (showRegisterLink) {
    showRegisterLink.addEventListener("click", (e) => {
        e.preventDefault();
        toggleAuthView(true);
    });
}

if (showLoginLink) {
    showLoginLink.addEventListener("click", (e) => {
        e.preventDefault();
        toggleAuthView(false);
    });
}

if (registerForm) {
    registerForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.target).entries());

        if (data.full_name.length < 3 || data.password.length < 6 || !data.email.includes("@")) {
            showToast("Register form validation failed.", true);
            return;
        }

        const res = await api("register", "POST", data);
        showToast(res.message, !res.ok);
        if (res.ok) {
            e.target.reset();
            toggleAuthView(false);
        }
    });
}

const loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.target).entries());

        if (data.password.length < 6 || !data.email.includes("@")) {
            showToast("Login form validation failed.", true);
            return;
        }

        const res = await api("login", "POST", data);
        showToast(res.message, !res.ok);
        if (res.ok) {
            e.target.reset();
            await refreshSession();
        }
    });
}

const searchForm = document.getElementById("searchForm");
if (searchForm) {
    searchForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.target).entries());

        if (!validateDateRange(data.check_in, data.check_out)) {
            showToast("Check-out must be after check-in.", true);
            return;
        }
        if (!data.hotel_id) {
            showToast("Please choose a hotel.", true);
            return;
        }
        const resultsPage = searchForm.getAttribute("data-results-page");
        if (resultsPage) {
            const query = new URLSearchParams(data).toString();
            window.location.href = `${resultsPage}?${query}`;
            return;
        }
    });
}

const bookingForm = document.getElementById("bookingForm");
if (bookingForm) {
    bookingForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.target).entries());

        if (!validateDateRange(data.check_in, data.check_out)) {
            showToast("Check-out must be after check-in.", true);
            return;
        }
        if (!data.room_id) {
            showToast("Please select a room from search results.", true);
            return;
        }

        try {
            const res = await api("create_booking", "POST", data);
            showToast(res.message, !res.ok);

            if (!res.ok && res.message && res.message.toLowerCase().includes("authentication")) {
                showToast("Please login first from Authentication page.", true);
                setTimeout(() => {
                    window.location.href = "auth.php";
                }, 900);
                return;
            }

            if (res.ok) {
                e.target.reset();
            }
        } catch (error) {
            showToast("Booking request failed. Please try again.", true);
            console.error(error);
        }
    });
}

const updateForm = document.getElementById("updateForm");
if (updateForm) {
    updateForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.target).entries());

        if (!validateDateRange(data.check_in, data.check_out)) {
            showToast("Check-out must be after check-in.", true);
            return;
        }

        const res = await api("update_booking", "POST", data);
        showToast(res.message, !res.ok);
        if (res.ok) {
            e.target.reset();
            await loadBookings();
        }
    });
}

const deleteForm = document.getElementById("deleteForm");
if (deleteForm) {
    deleteForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.target).entries());
        const res = await api("delete_booking", "POST", data);
        showToast(res.message, !res.ok);
        if (res.ok) {
            e.target.reset();
            await loadBookings();
        }
    });
}

const refreshBtn = document.getElementById("refreshBookings");
if (refreshBtn) {
    refreshBtn.addEventListener("click", loadBookings);
}

function renderRooms(rooms) {
    const root = document.getElementById("roomsResult");
    if (!rooms.length) {
        root.innerHTML = "<p>No available rooms found for this date range.</p>";
        return;
    }

    let html = `
        <table>
            <thead>
                <tr>
                    <th>Room ID</th><th>Hotel</th><th>City</th><th>Room No</th>
                    <th>Type</th><th>Adult Capacity</th><th>Child Capacity</th><th>Price/Night</th>
                </tr>
            </thead>
            <tbody>
    `;
    rooms.forEach((r) => {
        html += `
            <tr>
                <td>${r.room_id}</td>
                <td>${r.hotel_name}</td>
                <td>${r.city}</td>
                <td>${r.room_number}</td>
                <td>${r.type_name}</td>
                <td>${r.capacity_adults}</td>
                <td>${r.capacity_children}</td>
                <td>${r.base_price}</td>
            </tr>
        `;
    });
    html += "</tbody></table>";
    root.innerHTML = html;
}

function syncRoomDropdown(rooms) {
    const roomSelect = document.getElementById("roomSelect");
    if (!roomSelect) return;
    roomSelect.innerHTML = '<option value="">Select available room</option>';
    rooms.forEach((room) => {
        const option = document.createElement("option");
        option.value = room.room_id;
        option.textContent = `${room.hotel_name} - Room ${room.room_number} (${room.type_name}) - ${room.base_price} / night`;
        roomSelect.appendChild(option);
    });
}

function renderAnalytics(data) {
    const summaryRoot = document.getElementById("analyticsSummary");
    const topHotelsRoot = document.getElementById("topHotelsResult");
    const monthlyRoot = document.getElementById("monthlyRevenueResult");
    const statusRoot = document.getElementById("statusDistributionResult");
    if (!summaryRoot || !topHotelsRoot || !monthlyRoot || !statusRoot) return;

    const s = data.summary;
    summaryRoot.innerHTML = `
        <article class="stat-card"><h3>Total Users</h3><p>${s.total_users}</p></article>
        <article class="stat-card"><h3>Total Hotels</h3><p>${s.total_hotels}</p></article>
        <article class="stat-card"><h3>Total Rooms</h3><p>${s.total_rooms}</p></article>
        <article class="stat-card"><h3>Total Bookings</h3><p>${s.total_bookings}</p></article>
        <article class="stat-card"><h3>Confirmed</h3><p>${s.confirmed_bookings}</p></article>
        <article class="stat-card"><h3>Cancelled</h3><p>${s.cancelled_bookings}</p></article>
        <article class="stat-card"><h3>Total Revenue</h3><p>${Number(s.total_revenue).toFixed(2)}</p></article>
    `;

    let topHotelsHtml = `
        <table>
            <thead>
                <tr><th>Hotel</th><th>City</th><th>Bookings</th><th>Revenue</th></tr>
            </thead>
            <tbody>
    `;
    data.top_hotels.forEach((row) => {
        topHotelsHtml += `<tr><td>${row.hotel_name}</td><td>${row.city}</td><td>${row.booking_count}</td><td>${Number(row.revenue).toFixed(2)}</td></tr>`;
    });
    topHotelsHtml += "</tbody></table>";
    topHotelsRoot.innerHTML = topHotelsHtml;

    let monthlyHtml = `
        <table>
            <thead>
                <tr><th>Month</th><th>Revenue</th></tr>
            </thead>
            <tbody>
    `;
    data.monthly_revenue.forEach((row) => {
        monthlyHtml += `<tr><td>${row.month_key}</td><td>${Number(row.revenue).toFixed(2)}</td></tr>`;
    });
    monthlyHtml += "</tbody></table>";
    monthlyRoot.innerHTML = monthlyHtml;

    let statusHtml = `
        <table>
            <thead>
                <tr><th>Status</th><th>Total</th></tr>
            </thead>
            <tbody>
    `;
    data.status_distribution.forEach((row) => {
        statusHtml += `<tr><td>${row.booking_status}</td><td>${row.total}</td></tr>`;
    });
    statusHtml += "</tbody></table>";
    statusRoot.innerHTML = statusHtml;
}

async function loadAnalytics() {
    const summaryRoot = document.getElementById("analyticsSummary");
    if (!summaryRoot) return;
    try {
        const res = await api("analytics_summary");
        if (!res.ok) {
            showToast("Analytics could not be loaded.", true);
            return;
        }
        renderAnalytics(res);
    } catch (error) {
        showToast("Analytics service error.", true);
        console.error(error);
    }
}

function renderBookings(bookings) {
    const root = document.getElementById("bookingsResult");
    if (!bookings.length) {
        root.innerHTML = "<p>No bookings to display.</p>";
        return;
    }

    let html = `
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Hotel</th><th>City</th><th>Room</th><th>Type</th>
                    <th>Check-in</th><th>Check-out</th><th>Adults</th><th>Children</th>
                    <th>Status</th><th>Total</th>
                </tr>
            </thead>
            <tbody>
    `;
    bookings.forEach((b) => {
        html += `
            <tr>
                <td>${b.booking_id}</td>
                <td>${b.hotel_name}</td>
                <td>${b.city}</td>
                <td>${b.room_number}</td>
                <td>${b.type_name}</td>
                <td>${b.check_in}</td>
                <td>${b.check_out}</td>
                <td>${b.adults}</td>
                <td>${b.children}</td>
                <td>${b.booking_status}</td>
                <td>${b.total_amount}</td>
            </tr>
        `;
    });
    html += "</tbody></table>";
    root.innerHTML = html;
}

async function loadBookings() {
    const bookingsRoot = document.getElementById("bookingsResult");
    if (!bookingsRoot) return;
    const res = await api("list_bookings");
    if (!res.ok) {
        bookingsRoot.innerHTML = "<p>Please login to load booking details.</p>";
        return;
    }
    renderBookings(res.bookings);
}

async function refreshSession() {
    if (!sessionArea) return;
    try {
        const res = await api("session");
        if (!res.ok || !res.is_logged_in) {
            sessionArea.innerHTML = `
                <span>Status: Guest</span>
            `;
            return;
        }

        sessionArea.innerHTML = `
            <span>Status: Logged in as ${res.full_name}</span>
            <button id="logoutBtn" type="button">Logout</button>
        `;
        document.getElementById("logoutBtn").addEventListener("click", async () => {
            const out = await api("logout", "POST");
            showToast(out.message, !out.ok);
            await refreshSession();
            await loadBookings();
        });
    } catch (error) {
        sessionArea.innerHTML = `<span>Status: Service unavailable</span>`;
        console.error(error);
    }
}

function initResultCardGalleries() {
    document.querySelectorAll("[data-carousel]").forEach((root) => {
        const track = root.querySelector(".carousel-track");
        const slides = track ? track.querySelectorAll(".carousel-slide") : [];
        const prev = root.querySelector(".carousel-prev");
        const next = root.querySelector(".carousel-next");
        const dots = root.querySelectorAll(".carousel-dot");
        if (!track || slides.length <= 1) return;

        let index = 0;

        function go(nextIndex) {
            index = (nextIndex + slides.length) % slides.length;
            track.style.transform = `translateX(-${index * 100}%)`;
            dots.forEach((dot, j) => dot.classList.toggle("active", j === index));
        }

        prev.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            go(index - 1);
        });
        next.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            go(index + 1);
        });
        dots.forEach((dot, j) => {
            dot.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                go(j);
            });
        });
    });
}

(async function init() {
    initDateRangePicker();
    initGuestPicker();
    initResultCardGalleries();

    await refreshSession();
    await loadHotels();
    await loadAnalytics();
    if (document.getElementById("bookingsResult")) {
        await loadBookings();
    }
})();
