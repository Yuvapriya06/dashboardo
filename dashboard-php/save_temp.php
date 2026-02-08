<?php
$conn = new mysqli("localhost","root","","onion_storage");

$temp = $_GET['temp'];

$stmt = $conn->prepare("INSERT INTO temperature_log (temperature) VALUES (?)");
$stmt->bind_param("d",$temp);
$stmt->execute();
?>
