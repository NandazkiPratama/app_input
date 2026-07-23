<?php

header("Content-Type: application/json");
include "db.php";

$krs_id = $_POST['krs_id'] ?? '';
$nilai = $_POST['nilai'] ?? '';

if ($krs_id == "" || $nilai == "") {
    echo json_encode([
        "success" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

$status = "Sudah Dinilai";

$sql = "UPDATE krs
        SET nilai='$nilai',
            status='Sudah Dinilai'
        WHERE id='$krs_id'";

if(mysqli_query($conn,$sql)){
    echo json_encode([
        "success"=>true,
        "message"=>"Nilai berhasil disimpan"
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "message"=>"Gagal menyimpan nilai"
    ]);
}