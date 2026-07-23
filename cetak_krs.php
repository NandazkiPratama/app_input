<?php
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/db.php';

$nim = trim($_GET['nim'] ?? '');

if ($nim == '') {
    die("NIM tidak ditemukan.");
}

$stmt = $conn->prepare("
SELECT
    nim,
    nama,
    kode_jadwal,
    mata_kuliah,
    dosen,
    hari,
    jam,
    ruangan,
    semester
FROM krs_pengajuan
WHERE nim = ?
AND status = 'Disetujui'
ORDER BY semester ASC, mata_kuliah ASC
");

$stmt->bind_param("s", $nim);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("
    <h2 style='font-family:Arial;text-align:center;margin-top:50px;'>
    Tidak ada KRS yang telah disetujui.
    </h2>
    ");
}

$data = [];
$nama = "";
$totalSks = 0;

while ($row = $result->fetch_assoc()) {

    $nama = $row['nama'];

    // ambil jumlah sks dari tabel mata_kuliah
    $mk = $conn->prepare("
    SELECT sks
    FROM mata_kuliah
    WHERE namaMk = ?
    LIMIT 1
    ");

    $mk->bind_param("s", $row['mata_kuliah']);
    $mk->execute();

    $mkResult = $mk->get_result();

    $sks = 0;

    if($mkResult->num_rows > 0){
        $sks = (int)$mkResult->fetch_assoc()['sks'];
    }

    $row['sks'] = $sks;

    $totalSks += $sks;

    $data[] = $row;
}

$tanggal = date("d-m-Y");

?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Kartu Rencana Studi</title>

<style>

body{

    font-family:Arial,Helvetica,sans-serif;
    margin:40px;
    color:#000;

}

h2,h3{

    text-align:center;
    margin:0;

}

table{

    width:100%;
    border-collapse:collapse;
    margin-top:20px;

}

table th{

    background:#e5e5e5;
}

table th,
table td{

    border:1px solid #000;
    padding:8px;
    text-align:center;
    font-size:13px;

}

.info{

    margin-top:25px;
    line-height:28px;

}

.ttd{

    width:100%;
    margin-top:70px;

}

.ttd td{

    border:none;
    text-align:center;

}

@media print{

button{

display:none;

}

}

</style>

</head>

<body>

<h2>UNIVERSITAS</h2>
<h3>KARTU RENCANA STUDI (KRS)</h3>

<div class="info">

<b>NIM</b> :
<?= htmlspecialchars($nim) ?>

<br>

<b>Nama</b> :
<?= htmlspecialchars($nama) ?>

<br>

<b>Status</b> :
DISETUJUI

<br>

<b>Tanggal Cetak</b> :
<?= $tanggal ?>

</div>

<table>

<tr>

<th>No</th>

<th>Kode Jadwal</th>

<th>Mata Kuliah</th>

<th>SKS</th>

<th>Dosen</th>

<th>Hari</th>

<th>Jam</th>

<th>Ruangan</th>

<th>Semester</th>

</tr>

<?php

$no=1;

foreach($data as $row){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= htmlspecialchars($row['kode_jadwal']) ?></td>

<td style="text-align:left">
<?= htmlspecialchars($row['mata_kuliah']) ?>
</td>

<td><?= $row['sks'] ?></td>

<td><?= htmlspecialchars($row['dosen']) ?></td>

<td><?= htmlspecialchars($row['hari']) ?></td>

<td><?= htmlspecialchars($row['jam']) ?></td>

<td><?= htmlspecialchars($row['ruangan']) ?></td>

<td><?= htmlspecialchars($row['semester']) ?></td>

</tr>

<?php

}

?>

<tr>

<td colspan="3" style="text-align:right">

<b>Total SKS</b>

</td>

<td>

<b><?= $totalSks ?></b>

</td>

<td colspan="5"></td>

</tr>

</table>

<table class="ttd">

<tr>

<td>

Mengetahui,

<br><br><br><br>

_________________________

<br>

Ketua Program Studi

</td>

<td>

Medan,
<?= $tanggal ?>

<br><br><br><br>

_________________________

<br>

Mahasiswa

</td>

</tr>

</table>

<script>

window.onload=function(){

window.print();

}

</script>

</body>

</html>