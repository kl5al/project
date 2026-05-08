# Presentation Script (Short Version)

Good morning. Our project title is **Hotel Booking Web System**.  
This project combines two courses: **Database Systems** and **Internet-Based Programming**.

First, the purpose of the system is to manage hotel reservations digitally.  
Users can create accounts, log in, search available rooms, make reservations, update or cancel reservations, and see their booking details.

From the database perspective, we designed a relational model with 8 entities: users, hotels, room types, rooms, amenities, room_amenities, bookings, and payments.  
We defined all primary keys and foreign keys, and we modeled one-to-many and many-to-many relationships.  
For example, one user can create many bookings, and rooms and amenities have many-to-many relation through a bridge table.

We created the ERD in Oracle-style notation and converted it into relational tables using a table instance chart.  
Then we implemented all tables with SQL DDL and inserted realistic sample data.

For SQL queries, we prepared all required examples:
- a subquery,
- a join query,
- a group by query,
- a date function query using `DATEDIFF`,
- and a character function query using `UPPER` and `LEFT`.

For the web part, we used PHP for backend, HTML/CSS for interface, JavaScript for client validation, and MySQL for database.  
Authentication includes registration and login with both JavaScript and PHP validation, and passwords are secured with SHA-256 hashing.

All core operations are functional:
- search room,
- create booking,
- update booking,
- delete booking,
- display booking details.

We integrated AJAX so data is loaded dynamically without page refresh, improving user experience.

In conclusion, our project is fully integrated, realistic, and satisfies all requirements of both courses.
