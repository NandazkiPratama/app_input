<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "db.php";

$kodeJadwal = trim($_POST['kodeJadwal'] ?? '');
$mataKuliah = trim($_POST['mataKuliah'] ?? '');
$dosen = trim($_POST['dosen'] ?? '');
$hari = trim($_POST['hari'] ?? '');
$jam = trim($_POST['jam'] ?? '');
$ruangan = trim($_POST['ruangan'] ?? '');

if (
    $kodeJadwal === '' ||
    $mataKuliah === '' ||
    $dosen === '' ||
    $hari === '' ||
    $jam === '' ||
    $ruangan === ''
) {
    echo json_encode([
        "success" => false,
        "message" => "Semua data wajib diisi"
    ]);
    exit;
}

$cek = $conn->prepare("SELECT id FROM jadwal WHERE kode_jadwal = ?");
$cek->bind_param("s", $kodeJadwal);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Kode Jadwal sudah digunakan"
    ]);
    $cek->close();
    exit;
}
$cek->close();

$stmt = $conn->prepare(
    "INSERT INTO jadwal
    (kode_jadwal, mata_kuliah, dosen, hari, jam, ruangan)
    VALUES
    (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param(
    "ssssss",
    $kodeJadwal,
    $mataKuliah,
    $dosen,
    $hari,
    $jam,
    $ruangan
);

$success = $stmt->execute();
$stmt->close();

echo json_encode([
    "success" => $success,
    "message" => $success
        ? "Data berhasil disimpan"
        : "Gagal menyimpan data"
]);