<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

$id = $_POST['id'] ?? '';

$sql = "DELETE FROM dosen WHERE id=?";

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

if(mysqli_stmt_execute($stmt)){
    echo json_encode([
        "success"=>true,
        "message"=>"Data berhasil dihapus"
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