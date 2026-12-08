<?php
// DEBUG: buang 2 baris ini sebelum hantar projek
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// ====== Konfigurasi MySQL ======
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'dfp40443';

// Cookies tamat selepas 2 minit (120 saat)
$tempoh_cookie = 120;

// Kalau buka fail ini terus (bukan dari borang), balik ke borang
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

// Fungsi: kalau MySQL gagal, balik ke borang dengan mesej error
function gagal($mesej) {
    $_SESSION['mesej_db'] = $mesej;
    header('Location: index.php?sumber=mysql');
    exit;
}

// ====== Ambil data dari borang ======
$data = array(
    'nama'       => isset($_POST['nama']) ? trim($_POST['nama']) : '',
    'no_matrik'  => isset($_POST['no_matrik']) ? trim($_POST['no_matrik']) : '',
    'no_telefon' => isset($_POST['no_telefon']) ? trim($_POST['no_telefon']) : '',
    'emel'       => isset($_POST['emel']) ? trim($_POST['emel']) : '',
    'alamat'     => isset($_POST['alamat']) ? trim($_POST['alamat']) : '',
    'masa'       => isset($_POST['masa']) ? trim($_POST['masa']) : '',
    'alasan'     => isset($_POST['alasan']) ? trim($_POST['alasan']) : ''
);

// ====== Validasi (PHP sahaja) ======
$ralat = array();

if ($data['nama'] == '') {
    $ralat['nama'] = 'Sila isi nama penuh.';
} elseif (strlen($data['nama']) > 100) {
    $ralat['nama'] = 'Nama terlalu panjang (maksimum 100 aksara).';
}

if ($data['no_matrik'] == '') {
    $ralat['no_matrik'] = 'Sila isi nombor matrik.';
} elseif (!ctype_alnum($data['no_matrik'])) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah huruf dan nombor sahaja.';
} elseif (strlen($data['no_matrik']) < 8 || strlen($data['no_matrik']) > 15) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah antara 8 hingga 15 aksara.';
}

if ($data['no_telefon'] == '') {
    $ralat['no_telefon'] = 'Sila isi nombor telefon.';
} elseif (!ctype_digit($data['no_telefon'])) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah angka semata-mata.';
} elseif (strlen($data['no_telefon']) < 10 || strlen($data['no_telefon']) > 11) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah 10 atau 11 digit.';
}

if ($data['emel'] == '') {
    $ralat['emel'] = 'Sila isi e-mel.';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $ralat['emel'] = 'E-mel anda tidak lengkap.';
} elseif (strlen($data['emel']) > 100) {
    $ralat['emel'] = 'E-mel terlalu panjang (maksimum 100 aksara).';
}

if ($data['alamat'] == '') {
    $ralat['alamat'] = 'Sila isi alamat.';
} elseif (strlen($data['alamat']) > 300) {
    $ralat['alamat'] = 'Alamat terlalu panjang (maksimum 300 aksara).';
}

if ($data['masa'] == '') {
    $ralat['masa'] = 'Sila isi masa.';
} elseif (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $data['masa'])) {
    $ralat['masa'] = 'Format masa tidak sah. Contoh: 14:30.';
}

if ($data['alasan'] == '') {
    $ralat['alasan'] = 'Sila isi alasan permohonan.';
} elseif (strlen($data['alasan']) > 300) {
    $ralat['alasan'] = 'Alasan terlalu panjang (maksimum 300 aksara).';
}

// Ada ralat? Balik ke borang, jangan simpan apa-apa
if (count($ralat) > 0) {
    $_SESSION['ralat'] = $ralat;
    $_SESSION['lama'] = $data;
    header('Location: index.php');
    exit;
}

// ====== 1) MYSQL (disimpan dulu supaya ketiga-tiganya sentiasa sama) ======
$db = @mysqli_connect($db_host, $db_user, $db_pass);
if (!$db) {
    gagal('Tak boleh sambung MySQL: ' . mysqli_connect_error());
}
mysqli_set_charset($db, 'utf8mb4');

if (!mysqli_query($db, "CREATE DATABASE IF NOT EXISTS $db_nama")) {
    gagal('Gagal cipta database: ' . mysqli_error($db));
}
mysqli_select_db($db, $db_nama);

$sql_jadual = "CREATE TABLE IF NOT EXISTS permohonan (
    id INT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_matrik VARCHAR(15) NOT NULL,
    no_telefon VARCHAR(11) NOT NULL,
    emel VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    masa TIME NOT NULL,
    alasan TEXT NOT NULL
)";
if (!mysqli_query($db, $sql_jadual)) {
    gagal('Gagal cipta jadual: ' . mysqli_error($db));
}

// Escape data sebelum masuk dalam query
$nama       = mysqli_real_escape_string($db, $data['nama']);
$no_matrik  = mysqli_real_escape_string($db, $data['no_matrik']);
$no_telefon = mysqli_real_escape_string($db, $data['no_telefon']);
$emel       = mysqli_real_escape_string($db, $data['emel']);
$alamat     = mysqli_real_escape_string($db, $data['alamat']);
$masa       = mysqli_real_escape_string($db, $data['masa']);
$alasan     = mysqli_real_escape_string($db, $data['alasan']);

// Dah ada data? (hanya 1 data: id = 1)
$semak = mysqli_query($db, "SELECT id FROM permohonan WHERE id = 1");
if (!$semak) {
    gagal('Gagal semak data: ' . mysqli_error($db));
}

if (mysqli_num_rows($semak) > 0) {
    // Kali kedua dan seterusnya: UPDATE
    $sql = "UPDATE permohonan SET
                nama = '$nama',
                no_matrik = '$no_matrik',
                no_telefon = '$no_telefon',
                emel = '$emel',
                alamat = '$alamat',
                masa = '$masa',
                alasan = '$alasan'
            WHERE id = 1";
} else {
    // Kali pertama: INSERT
    $sql = "INSERT INTO permohonan (id, nama, no_matrik, no_telefon, emel, alamat, masa, alasan)
            VALUES (1, '$nama', '$no_matrik', '$no_telefon', '$emel', '$alamat', '$masa', '$alasan')";
}

if (!mysqli_query($db, $sql)) {
    gagal('Gagal simpan data: ' . mysqli_error($db));
}

// ====== 2) SESSION ======
$_SESSION['permohonan'] = $data;

// ====== 3) COOKIES ======
setcookie('permohonan', json_encode($data), time() + $tempoh_cookie, '/');

// ====== Balik ke borang, papar data yang baru diisi ======
header('Location: index.php?sumber=session');
exit;