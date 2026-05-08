# Project Title

Hotel Booking Web System

---

# 1) Project Description

The Hotel Booking Web System is a web-based application developed to manage hotel room reservations through a structured relational database and a dynamic web interface. The system enables users to register, authenticate, search available rooms, create bookings, update existing bookings, cancel bookings, and review booking details.

The project integrates:

- **Database Systems (DBS):** conceptual and logical data modeling, ERD design, relational mapping, DDL/DML implementation.
- **Internet-Based Programming (IBP):** PHP backend, HTML/CSS frontend, JavaScript validation, and AJAX-based dynamic operations.

---

# 2) Project Purpose

The purpose of this project is to demonstrate end-to-end integration between database design and internet-based software development in a realistic hospitality domain. The system aims to:

- provide secure user authentication,
- guarantee data consistency through relational constraints,
- support core reservation operations,
- and improve user experience through asynchronous (AJAX) communication.

---

# 3) System Scenario (DBS Requirement)

The company operates multiple hotels in different cities and needs a centralized reservation system. Customers create accounts and book rooms based on dates and capacity requirements. Each room belongs to a hotel and has a room type (e.g., Standard, Deluxe, Suite) that defines price and capacity. Rooms can have multiple amenities (e.g., WiFi, TV, Mini Bar), and each amenity can be associated with multiple rooms.

When a user creates a booking, the system checks date availability and calculates the total amount based on nightly price and number of nights. Payment records are associated with bookings. Bookings can later be updated or cancelled by the same user. The system keeps reservation history and payment status for reporting and management.

---

# 4) Entities and Attributes

The database contains **8 entities** (minimum requirement was 7):

1. **users**
   - user_id (PK), full_name, email, phone, password_sha, created_at
2. **hotels**
   - hotel_id (PK), hotel_name, city, address_line, star_rating
3. **room_types**
   - room_type_id (PK), type_name, capacity_adults, capacity_children, base_price
4. **rooms**
   - room_id (PK), hotel_id (FK), room_type_id (FK), room_number, floor_no, status
5. **amenities**
   - amenity_id (PK), amenity_name
6. **room_amenities**
   - room_id (PK/FK), amenity_id (PK/FK)
7. **bookings**
   - booking_id (PK), user_id (FK), room_id (FK), check_in, check_out, adults, children, booking_status, total_amount, created_at
8. **payments**
   - payment_id (PK), booking_id (FK), payment_date, amount, payment_method, payment_status

---

# 5) Relationships and Cardinalities

- One **user** can have many **bookings** (1:M).
- One **room** can appear in many **bookings** over time (1:M).
- One **hotel** has many **rooms** (1:M).
- One **room_type** can classify many **rooms** (1:M).
- One **booking** can have many **payments** records if needed (1:M).
- **rooms** and **amenities** have a many-to-many relation resolved by **room_amenities** (M:N).

The Oracle notation summary is provided in `ERD_Oracle_Notation.md`.

---

# 6) ERD Explanation

The ERD was modeled with Oracle-style crow's-foot notation:

- parent entities on the "one" side (double line),
- child entities on the "many" side (crow's-foot),
- associative entity (`room_amenities`) for M:N decomposition.

Design rationale:

- Authentication data is isolated in `users`.
- Hotel inventory is normalized into `hotels`, `rooms`, and `room_types`.
- Amenity flexibility is handled by bridge table design.
- Booking and payment are transactional entities to track lifecycle and financial status.

---

# 7) Mapping ERD to Relational Tables

The table instance chart is provided in `Table_Instance_Chart.md`.

It shows direct mapping from conceptual entities to relational tables with PK/FK definitions and cardinality transformation into foreign key constraints.

---

# 8) SQL Implementation (DDL + Data + DML)

All SQL is provided in `database.sql`, including:

- Database creation and table creation (`CREATE TABLE`) for all entities
- Constraints: `PRIMARY KEY`, `FOREIGN KEY`, `NOT NULL`, `UNIQUE`, `CHECK`, and status enums
- Realistic `INSERT INTO` sample data
- Required DML queries:
  - Subquery query
  - Join query
  - Group By query
  - Date function query (`DATEDIFF`)
  - Character function query (`UPPER`, `LEFT`)

---

# 9) Website Implementation (IBP Requirement)

## 9.1 Technologies Used

- **Backend:** PHP (`api.php`, `config.php`)
- **Frontend:** HTML (`index.php`), CSS (`style.css`)
- **Client-side scripting:** JavaScript (`script.js`)
- **Database:** MySQL (`database.sql`)
- **Dynamic requests:** AJAX using Fetch API

## 9.2 User Authentication

- **Registration + Login** implemented via AJAX POST requests.
- **JavaScript validation**:
  - minimum input checks,
  - email format checks,
  - date range checks.
- **PHP validation**:
  - server-side sanitization,
  - request method checks,
  - format and length checks.
- **Password security**:
  - SHA-256 hashing via PHP `hash('sha256', $password)` before database insertion/comparison.

## 9.3 Main Functionality

- Search available rooms by date and capacity.
- Create booking.
- Update booking details.
- Delete (cancel) booking.
- Display booking details in a table.

## 9.4 AJAX Integration

No full-page refresh is required for:

- register/login/logout,
- room search,
- booking creation,
- booking listing,
- booking update,
- booking cancellation.

All operations are handled by asynchronous requests to `api.php?action=...`.

---

# 10) Explanation of Code Sections

1. **`config.php`**
   - Creates database connection, session management, reusable JSON response helper.
2. **`api.php`**
   - Central endpoint implementing module actions:
     - `register`, `login`, `logout`, `session`
     - `search_rooms`, `create_booking`, `list_bookings`, `update_booking`, `delete_booking`
3. **`index.php`**
   - UI forms for all required modules and result sections.
4. **`script.js`**
   - Performs client-side validation and AJAX requests.
   - Dynamically renders room and booking tables.
5. **`style.css`**
   - Provides responsive academic-style interface layout.
6. **`database.sql`**
   - Contains complete DBS implementation.

---

# 11) Screenshot Plan (What Should Be Shown)

For the report PDF, include screenshots of:

1. Database schema execution success (all tables created).
2. ERD diagram view.
3. Sample data inserted (`SELECT *` from major tables).
4. Result of each required SQL query (subquery, join, group by, date function, character function).
5. Registration success message.
6. Login success with session status shown.
7. Room search results loaded dynamically.
8. Booking creation success.
9. Booking list table loaded through AJAX.
10. Booking update success and changed values visible.
11. Booking cancellation success and status update.

---

# 12) How to Run

1. Create database and tables:
   - Run `database.sql` in MySQL (phpMyAdmin/MySQL Workbench/CLI).
2. Set DB credentials in `config.php` if needed.
3. Place project in web server root (e.g., `htdocs` for XAMPP).
4. Start Apache + MySQL.
5. Open `http://localhost/project111/index.php`.
6. Test all modules in order:
   - Register -> Login -> Search -> Create -> Load -> Update -> Delete.

---

# 13) Conclusion

This project successfully combines DBS and IBP requirements in a coherent, realistic system. The database model is normalized and constraint-driven, while the web application provides secure authentication, complete booking workflows, and AJAX-based responsiveness. The final output is suitable for academic submission and presentation.
