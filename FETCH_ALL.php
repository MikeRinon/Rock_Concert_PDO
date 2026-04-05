<?php
include 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM attendees");

// fetch all rows
$result = $stmt->fetchAll();

echo "<pre>";
print_r($result);
echo "</pre>";
?>