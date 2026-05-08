# ERD (Oracle Notation) - Hotel Booking Web System

## Scenario-Oriented ERD Summary

Entities are modeled according to Oracle-style crow's-foot logic:

- `users (1) ----< bookings (M)`
- `rooms (1) ----< bookings (M)`
- `bookings (1) ----< payments (M)`
- `hotels (1) ----< rooms (M)`
- `room_types (1) ----< rooms (M)`
- `rooms (M) >----< (M) amenities` through `room_amenities`

## Oracle Notation (Textual)

- `USERS ||--o{ BOOKINGS`
- `ROOMS ||--o{ BOOKINGS`
- `BOOKINGS ||--o{ PAYMENTS`
- `HOTELS ||--o{ ROOMS`
- `ROOM_TYPES ||--o{ ROOMS`
- `ROOMS ||--o{ ROOM_AMENITIES }o--|| AMENITIES`

## Entity Attributes with PK/FK

1. **users**
   - `user_id` (PK)
   - `full_name`
   - `email` (UNIQUE)
   - `phone`
   - `password_sha`
   - `created_at`

2. **hotels**
   - `hotel_id` (PK)
   - `hotel_name`
   - `city`
   - `address_line`
   - `star_rating`

3. **room_types**
   - `room_type_id` (PK)
   - `type_name`
   - `capacity_adults`
   - `capacity_children`
   - `base_price`

4. **rooms**
   - `room_id` (PK)
   - `hotel_id` (FK -> hotels.hotel_id)
   - `room_type_id` (FK -> room_types.room_type_id)
   - `room_number`
   - `floor_no`
   - `status`

5. **amenities**
   - `amenity_id` (PK)
   - `amenity_name`

6. **room_amenities**
   - `room_id` (PK, FK -> rooms.room_id)
   - `amenity_id` (PK, FK -> amenities.amenity_id)

7. **bookings**
   - `booking_id` (PK)
   - `user_id` (FK -> users.user_id)
   - `room_id` (FK -> rooms.room_id)
   - `check_in`
   - `check_out`
   - `adults`
   - `children`
   - `booking_status`
   - `total_amount`
   - `created_at`

8. **payments**
   - `payment_id` (PK)
   - `booking_id` (FK -> bookings.booking_id)
   - `payment_date`
   - `amount`
   - `payment_method`
   - `payment_status`
