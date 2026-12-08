<?php
session_start();


$db_host = 'localhost';
$db_nama = 'dfp40443';
$db_user = 'root';
$db_pass = '';


$tempoh_cookie = 120; // 2 minit

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$data = [
    'nama'       => trim($_POST['nama'] ?? ''),
    'no_matrik'  => trim($_POST['no_matrik'] ?? ''),
    'no_telefon' => trim($_POST['no_telefon'] ?? ''),
    'emel'       => trim($_POST['emel'] ?? ''),
    'alamat'     => trim($_POST['alamat'] ?? ''),
    'masa'       => trim($_POST['masa'] ?? ''),
    'alasan'     => trim($_POST['alasan'] ?? ''),
];


$ralat = [];

if ($data['nama'] === '') {
    $ralat['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_matrik'] === '') {
    $ralat['no_matrik'] = 'Sila isi nombor matrik.';
} elseif (!ctype_alnum($data['no_matrik'])) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah huruf dan nombor sahaja, tanpa ruang atau simbol.';
} elseif (strlen($data['no_matrik']) < 8 || strlen($data['no_matrik']) > 15) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah antara 8 hingga 15 aksara.';
}

if ($data['no_telefon'] === '') {
    $ralat['no_telefon'] = 'Sila isi nombor telefon.';
} elseif (!ctype_digit($data['no_telefon'])) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah angka semata-mata, tanpa tanda "-" atau ruang.';
} elseif (strlen($data['no_telefon']) < 10 || strlen($data['no_telefon']) > 11) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah 10 atau 11 digit.';
}

if ($data['emel'] === '') {
    $ralat['emel'] = 'Sila isi e-mel.';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $ralat['emel'] = 'E-mel anda tidak lengkap.';
}

if ($data['alamat'] === '') {
    $ralat['alamat'] = 'Sila isi alamat.';
}

if ($data['masa'] === '') {
    $ralat['masa'] = 'Sila isi masa.';
} elseif (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $data['masa'])) {
    $ralat['masa'] = 'Format masa tidak sah. Contoh: 14:30.';
}

if ($data['alasan'] === '') {
    $ralat['alasan'] = 'Sila isi alasan permohonan.';
}


if (!empty($ralat)) {
    $_SESSION['ralat'] = $ralat;
    $_SESSION['lama'] = $data;
    header('Location: index.php');
    exit;
}

// 1) SESSION
$_SESSION['permohonan'] = $data;

// 2) COOKIES
setcookie('permohonan', json_encode($data), time() + $tempoh_cookie, '/');

// 3) MYSQL (hanya 1 data: INSERT kali pertama, lepas tu UPDATE)
$pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_nama` CHARACTER SET utf8mb4");
$pdo->exec("USE `$db_nama`");
$pdo->exec("CREATE TABLE IF NOT EXISTS permohonan (
    id INT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_matrik VARCHAR(15) NOT NULL,
    no_telefon VARCHAR(11) NOT NULL,
    emel VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    masa TIME NOT NULL,
    alasan TEXT NOT NULL
)");

$ada = $pdo->query("SELECT COUNT(*) FROM permohonan WHERE id = 1")->fetchColumn();

if ($ada) {
    $sql = "UPDATE permohonan SET nama = :nama, no_matrik = :no_matrik, no_telefon = :no_telefon, emel = :emel, alamat = :alamat, masa = :masa, alasan = :alasan WHERE id = 1";
} else {
    $sql = "INSERT INTO permohonan (id, nama, no_matrik, no_telefon, emel, alamat, masa, alasan) VALUES (1, :nama, :no_matrik, :no_telefon, :emel, :alamat, :masa, :alasan)";
}
$pdo->prepare($sql)->execute($data);

// Balik ke borang, paparkan data yang baru diisi
header('Location: index.php?sumber=session');
exit;