<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

$id = $_POST['id'] ?? '';

$namaMk = trim($_POST['namaMk'] ?? '');
$sks = trim($_POST['sks'] ?? '');
$semester = trim($_POST['semester'] ?? '');

$stmt = mysqli_prepare(
    $conn,
    "UPDATE mata_kuliah
    SET namaMk=?,
        sks=?,
        semester=?
    WHERE id=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "siii",
    $namaMk,
    $sks,
    $semester,
    $id
);

if(mysqli_stmt_execute($stmt)){
    echo json_encode([
        "success"=>true,
        "message"=>"Berhasil diupdate"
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