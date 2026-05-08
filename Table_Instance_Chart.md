# Table Instance Chart (ERD to Relational Mapping)

| ERD Entity | Relational Table | Primary Key | Foreign Keys | Notes |
|---|---|---|---|---|
| User | `users` | `user_id` | - | Stores account and authentication info |
| Hotel | `hotels` | `hotel_id` | - | Hotel master data |
| Room Type | `room_types` | `room_type_id` | - | Capacity and base price |
| Room | `rooms` | `room_id` | `hotel_id`, `room_type_id` | Physical room inventory |
| Amenity | `amenities` | `amenity_id` | - | Amenity catalog |
| Room-Amenity Bridge | `room_amenities` | (`room_id`, `amenity_id`) | `room_id`, `amenity_id` | Resolves M:N relation |
| Booking | `bookings` | `booking_id` | `user_id`, `room_id` | Reservation transaction |
| Payment | `payments` | `payment_id` | `booking_id` | Payment transaction details |

## Cardinality Mapping Notes

- `users` 1:M `bookings` via `bookings.user_id`
- `rooms` 1:M `bookings` via `bookings.room_id`
- `bookings` 1:M `payments` via `payments.booking_id`
- `hotels` 1:M `rooms` via `rooms.hotel_id`
- `room_types` 1:M `rooms` via `rooms.room_type_id`
- `rooms` M:N `amenities` via `room_amenities`
