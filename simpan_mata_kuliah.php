<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

$kodeMk = trim($_POST['kodeMk'] ?? '');
$namaMk = trim($_POST['namaMk'] ?? '');
$sks = trim($_POST['sks'] ?? '');
$semester = trim($_POST['semester'] ?? '');

if($kodeMk=='' || $namaMk=='' || $sks=='' || $semester==''){
    echo json_encode([
        "success"=>false,
        "message"=>"Semua data wajib diisi"
    ]);
    exit;
}

$cek = mysqli_prepare($conn,"SELECT id FROM mata_kuliah WHERE kodeMk=?");
mysqli_stmt_bind_param($cek,"s",$kodeMk);
mysqli_stmt_execute($cek);
$result = mysqli_stmt_get_result($cek);

if(mysqli_num_rows($result)>0){
    echo json_encode([
        "success"=>false,
        "message"=>"Kode Mata Kuliah sudah ada"
    ]);
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO mata_kuliah(kodeMk,namaMk,sks,semester)
    VALUES(?,?,?,?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssis",
    $kodeMk,
    $namaMk,
    $sks,
    $semester
);

if(mysqli_stmt_execute($stmt)){
    echo json_encode([
        "success"=>true,
        "message"=>"Berhasil disimpan"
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