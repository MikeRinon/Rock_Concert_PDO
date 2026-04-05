<?php
include 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM attendees");
$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Concert Dashboard</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 0;
        padding: 20px;
        color: #333;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        color: #2c3e50;
    }

    .container {
        max-width: 1000px;
        margin: auto;
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #2c3e50;
        color: white;
        font-size: 14px;
    }

    td {
        border-bottom: 1px solid #ddd;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #eef3f7;
        transition: 0.2s;
    }

    .badge {
        background-color: #dfe6e9;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
    }

    .price {
        color: #2980b9;
        font-weight: bold;
    }

</style>
</head>

<body>

<h1>Concert Attendees Dashboard</h1>

<div class="container">
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Concert</th>
            <th>Seat</th>
            <th>Price</th>
            <th>Date</th>
        </tr>

        <?php foreach($rows as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><span class="badge"><?= $row['concert_name'] ?></span></td>
            <td><?= $row['seat_number'] ?></td>
            <td class="price">₱<?= $row['ticket_price'] ?></td>
            <td><?= $row['date_attended'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>