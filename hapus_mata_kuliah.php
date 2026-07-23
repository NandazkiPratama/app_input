<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

$id = $_POST['id'] ?? '';

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM mata_kuliah WHERE id=?"
);

mysqli_stmt_bind_param($stmt,"i",$id);

if(mysqli_stmt_execute($stmt)){
    echo json_encode([
        "success"=>true,
        "message"=>"Berhasil dihapus"
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "message"=>mysqli_error($conn)
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>