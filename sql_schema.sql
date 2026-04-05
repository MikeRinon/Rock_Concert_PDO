CREATE DATABASE concert_db;

USE concert_db;

CREATE TABLE attendees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    concert_name VARCHAR(100),
    seat_number VARCHAR(20),
    ticket_price DECIMAL(10,2),
    date_attended DATE
);

INSERT INTO attendees (name, concert_name, seat_number, ticket_price, date_attended)
VALUES
('Mike', 'RockFest 2026', 'A12', 1500.00, '2026-03-01'),
('Bhrent', 'Metallica', 'B05', 1200.00, '2026-03-05'),
('Ced', 'Rocksteddy', 'C22', 1000.00, '2026-03-10');