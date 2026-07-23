<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$nim = isset($_GET['nim']) ? trim($_GET['nim']) : '';

$sql = "SELECT
    id,
    nim,
    nama,
    kode_jadwal,
    mata_kuliah AS namaMk,
    dosen,
    hari,
    jam,
    ruangan,
    semester,
    status
FROM krs_pengajuan";

if ($nim !== '') {
    $safeNim = mysqli_real_escape_string($conn, $nim);
    $sql .= " WHERE nim = '{$safeNim}'";
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);

$conn->close();