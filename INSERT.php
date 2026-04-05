<?php
include 'dbconfig.php';

$sql = "INSERT INTO attendees (name, concert_name, seat_number, ticket_price, date_attended)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    "Carlos",
    "RockFest 2026",
    "D10",
    1300,
    "2026-03-15"
]);

echo "Record inserted successfully!";
?>