<?php
include 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM attendees");

while ($row = $stmt->fetch()) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}
?>