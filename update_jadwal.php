<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "db.php";

$id = intval($_POST['id'] ?? 0);
$mataKuliah = trim($_POST['mataKuliah'] ?? '');
$dosen = trim($_POST['dosen'] ?? '');
$hari = trim($_POST['hari'] ?? '');
$jam = trim($_POST['jam'] ?? '');
$ruangan = trim($_POST['ruangan'] ?? '');

if (
    $id <= 0 ||
    $mataKuliah === '' ||
    $dosen === '' ||
    $hari === '' ||
    $jam === '' ||
    $ruangan === ''
) {
    echo json_encode([
        "success" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

$stmt = $conn->prepare(
    "UPDATE jadwal SET
    mata_kuliah = ?,
    dosen = ?,
    hari = ?,
    jam = ?,
    ruangan = ?
    WHERE id = ?"
);
$stmt->bind_param(
    "sssssi",
    $mataKuliah,
    $dosen,
    $hari,
    $jam,
    $ruangan,
    $id
);

$success = $stmt->execute();
$stmt->close();

echo json_encode([
    "success" => $success,
    "message" => $success
        ? "Data berhasil diupdate"
        : "Gagal update data"
]);