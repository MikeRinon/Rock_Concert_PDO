<?php
include 'dbconfig.php';

$sql = "UPDATE attendees SET ticket_price = ? WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([2000, 2]);

echo "Record updated!";
?>