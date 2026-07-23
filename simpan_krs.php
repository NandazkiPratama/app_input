<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

$mahasiswa_id = intval($_POST['mahasiswa_id'] ?? 0);
$mata_kuliah_id = intval($_POST['mata_kuliah_id'] ?? 0);

if ($mahasiswa_id == 0 || $mata_kuliah_id == 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Data tidak lengkap'
    ]);
    exit;
}

try {
    $mahasiswaStmt = $conn->prepare("SELECT nim, nama FROM mahasiswa WHERE id = ?");
    $mahasiswaStmt->bind_param("i", $mahasiswa_id);
    $mahasiswaStmt->execute();
    $mahasiswaResult = $mahasiswaStmt->get_result();

    if ($mahasiswaResult->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Mahasiswa tidak ditemukan.'
        ]);
        exit;
    }

    $mahasiswa = $mahasiswaResult->fetch_assoc();
    $nim = $mahasiswa['nim'];
    $nama = $mahasiswa['nama'];

    $mataKuliahStmt = $conn->prepare("SELECT namaMk, semester FROM mata_kuliah WHERE id = ?");
    $mataKuliahStmt->bind_param("i", $mata_kuliah_id);
    $mataKuliahStmt->execute();
    $mataKuliahResult = $mataKuliahStmt->get_result();

    if ($mataKuliahResult->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Mata kuliah tidak ditemukan.'
        ]);
        exit;
    }

    $mataKuliah = $mataKuliahResult->fetch_assoc();
    $mataKuliahNama = $mataKuliah['namaMk'];
    $semester = (string) $mataKuliah['semester'];

    $cek = $conn->prepare("SELECT id FROM krs_pengajuan WHERE nim = ? AND mata_kuliah = ?");
    $cek->bind_param("ss", $nim, $mataKuliahNama);
    $cek->execute();
    $hasil = $cek->get_result();

    if ($hasil->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Mata kuliah sudah pernah diajukan.'
        ]);
        exit;
    }

    $jadwalStmt = $conn->prepare("SELECT kode_jadwal, dosen, hari, jam, ruangan FROM jadwal WHERE mata_kuliah = ? LIMIT 1");
    $jadwalStmt->bind_param("s", $mataKuliahNama);
    $jadwalStmt->execute();
    $jadwalResult = $jadwalStmt->get_result();

    $kodeJadwal = '';
    $dosen = '';
    $hari = '';
    $jam = '';
    $ruangan = '';

    if ($jadwalResult->num_rows > 0) {
        $jadwal = $jadwalResult->fetch_assoc();
        $kodeJadwal = $jadwal['kode_jadwal'];
        $dosen = $jadwal['dosen'];
        $hari = $jadwal['hari'];
        $jam = $jadwal['jam'];
        $ruangan = $jadwal['ruangan'];
    }

    $stmt = $conn->prepare(
        "INSERT INTO krs_pengajuan
        (
            nim,
            nama,
            kode_jadwal,
            mata_kuliah,
            dosen,
            hari,
            jam,
            ruangan,
            semester,
            status
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu'
        )"
    );

    $stmt->bind_param(
        "sssssssss",
        $nim,
        $nama,
        $kodeJadwal,
        $mataKuliahNama,
        $dosen,
        $hari,
        $jam,
        $ruangan,
        $semester
    );

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'KRS berhasil diajukan.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan KRS.'
        ]);
    }
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();