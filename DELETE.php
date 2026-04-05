<?php
include 'dbconfig.php';

$sql = "DELETE FROM attendees WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([1]); // delete id = 1

echo "Record deleted!";
?>