<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

$data = [];

$sql = "SELECT * FROM mata_kuliah ORDER BY id DESC";

$query = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);

mysqli_close($conn);

?>