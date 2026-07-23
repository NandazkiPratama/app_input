<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

$id     = $_POST['id'] ?? '';
$nama   = trim($_POST['nama'] ?? '');
$email  = trim($_POST['email'] ?? '');
$no_hp  = trim($_POST['no_hp'] ?? '');

$sql = "UPDATE dosen
SET
nama=?,
email=?,
no_hp=?
WHERE id=?";

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssi",
    $nama,
    $email,
    $no_hp,
    $id
);

if(mysqli_stmt_execute($stmt)){
    echo json_encode([
        "success"=>true,
        "message"=>"Data berhasil diupdate"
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