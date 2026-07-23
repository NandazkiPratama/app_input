<?php

header("Content-Type: application/json");
include "db.php";

$response = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama == "" || $username == "" || $password == "") {

        echo json_encode([
            "success" => false,
            "message" => "Semua data wajib diisi."
        ]);
        exit;
    }

    // Cek username
    $cek = mysqli_prepare($conn,
        "SELECT id FROM users WHERE username=? LIMIT 1");

    mysqli_stmt_bind_param($cek,"s",$username);

    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);

    if(mysqli_num_rows($hasil)>0){

        echo json_encode([
            "success"=>false,
            "message"=>"Username sudah digunakan."
        ]);
        exit;
    }

    // Cek email jika diisi
    if($email!=""){

        $cekEmail = mysqli_prepare($conn,
            "SELECT id FROM users WHERE email=? LIMIT 1");

        mysqli_stmt_bind_param($cekEmail,"s",$email);

        mysqli_stmt_execute($cekEmail);

        $hasilEmail = mysqli_stmt_get_result($cekEmail);

        if(mysqli_num_rows($hasilEmail)>0){

            echo json_encode([
                "success"=>false,
                "message"=>"Email sudah digunakan."
            ]);
            exit;
        }
    }

    $hash = password_hash($password,PASSWORD_DEFAULT);

    $role="mahasiswa";

    $status="aktif";

    $insert = mysqli_prepare($conn,

        "INSERT INTO users
        (nama,username,password,role,status,email)
        VALUES (?,?,?,?,?,?)"

    );

    mysqli_stmt_bind_param(
        $insert,
        "ssssss",
        $nama,
        $username,
        $hash,
        $role,
        $status,
        $email
    );

    if(mysqli_stmt_execute($insert)){

        echo json_encode([

            "success"=>true,

            "message"=>"Registrasi berhasil."

        ]);

    }else{

        echo json_encode([

            "success"=>false,

            "message"=>"Registrasi gagal."

        ]);

    }

}else{

    echo json_encode([

        "success"=>false,

        "message"=>"Request tidak valid."

    ]);

}
?>