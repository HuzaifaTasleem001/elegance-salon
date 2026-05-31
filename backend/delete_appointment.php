<?php
include '../db_connect.php';

$id = $_GET['id'];

$sql = "DELETE FROM appointments WHERE id = $id";
mysqli_query($conn, $sql);

header("Location: manage_appointments.php");
exit;
?>
