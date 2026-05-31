<?php
$conn = new mysqli("localhost", "root", "", "salon_db");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM services WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h2><?= $row['name'] ?></h2>
<p><?= $row['description'] ?></p>
<img src="<?= $row['image'] ?>" width="200">
