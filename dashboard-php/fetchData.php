<?php
header('Content-Type: application/json');

$token = "TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh";

// Blynk Virtual Pins
$tempUrl = "https://blynk.cloud/external/api/get?token=$token&v0"; // Temperature
$humUrl  = "https://blynk.cloud/external/api/get?token=$token&v1"; // Humidity
$gasUrl  = "https://blynk.cloud/external/api/get?token=$token&v2"; // Gas level

// Fetch data from Blynk
$temp = file_get_contents($tempUrl);
$hum  = file_get_contents($humUrl);
$gas  = file_get_contents($gasUrl);

// Send JSON response
echo json_encode([
  "temperature" => floatval($temp),
  "humidity"    => floatval($hum),
  "gas"         => floatval($gas)
]);
?>
