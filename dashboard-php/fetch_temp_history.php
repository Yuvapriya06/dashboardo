<?php
$conn = new mysqli("localhost","root","","onion_storage");

$result = $conn->query(
  "SELECT temperature, created_at 
   FROM temperature_log 
   ORDER BY id DESC 
   LIMIT 50"
);

$data = [];

while($row = $result->fetch_assoc()){
  $data[] = $row;
}

echo json_encode(array_reverse($data));
?>
