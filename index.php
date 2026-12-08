<?php
session_start();

// ====== Konfigurasi MySQL ======
$db_host = 'localhost';
$db_nama = 'dfp40443';
$db_user = 'root';
$db_pass = '';

$medan = ['nama', 'no_kp', 'emel', 'no_telefon', 'alamat', 'tambahan_minit', 'alasan'];
$sumber = $_GET['sumber'] ?? 'session';
$data = array_fill_keys($medan, '');
$ralat = [];

if (isset($_SESSION['ralat'])) {
    // Ada ralat validasi dari proses.php: papar semula input tadi + mesej error
    $ralat = $_SESSION['ralat'];
    $data = array_merge($data, $_SESSION['lama'] ?? []);
    unset($_SESSION['ralat'], $_SESSION['lama']);
} elseif ($sumber === 'session') {
    if (isset($_SESSION['permohonan'])) {
        $data = array_merge($data, $_SESSION['permohonan']);
    }
} elseif ($sumber === 'cookies') {
    if (isset($_COOKIE['permohonan'])) {
        $c = json_decode($_COOKIE['permohonan'], true);
        if (is_array($c)) {
            $data = array_merge($data, $c);
        }
    }
} elseif ($sumber === 'mysql') {
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_nama;charset=utf8mb4", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $pdo->query("SELECT nama, no_kp, emel, no_telefon, alamat, tambahan_minit, alasan FROM permohonan WHERE id = 1");
        $baris = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($baris) {
            $data = array_merge($data, $baris);
        }
    } catch (PDOException $e) {
        // jadual/pangkalan data belum wujud: biar borang kosong
    }
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function aktif($a, $b) { return $a === $b ? 'btn-primary' : 'btn-outline-primary'; }

// Papar satu medan: label (bintang merah), input, dan mesej error di bawah input
function medan($id, $label, $jenis, $data, $ralat) {
    $kelas = 'form-control' . (isset($ralat[$id]) ? ' is-invalid' : '');
    echo '<div class="mb-3">';
    echo '<label for="' . $id . '" class="form-label">' . e($label) . ' <span class="text-danger">*</span></label>';
    if ($jenis === 'textarea') {
        echo '<textarea class="' . $kelas . '" id="' . $id . '" name="' . $id . '" rows="3">' . e($data[$id]) . '</textarea>';
    } else {
        echo '<input type="' . $jenis . '" class="' . $kelas . '" id="' . $id . '" name="' . $id . '" value="' . e($data[$id]) . '">';
    }
    if (isset($ralat[$id])) {
        echo '<div class="invalid-feedback">' . e($ralat[$id]) . '</div>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Permohonan Tambah Masa Rehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="index.php?sumber=session" class="btn <?= aktif($sumber, 'session') ?>">Session</a>
        <a href="index.php?sumber=cookies" class="btn <?= aktif($sumber, 'cookies') ?>">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn <?= aktif($sumber, 'mysql') ?>">MySQL</a>
    </div>

    <h3 class="mb-4">Borang Permohonan Tambah Masa Rehat</h3>

    <form action="proses.php" method="post" novalidate>
        <?php
        medan('nama', 'Nama Penuh', 'text', $data, $ralat);
        medan('no_kp', 'No. Kad Pengenalan', 'text', $data, $ralat);
        medan('emel', 'E-mel', 'text', $data, $ralat);
        medan('no_telefon', 'No. Telefon', 'text', $data, $ralat);
        medan('alamat', 'Alamat', 'textarea', $data, $ralat);
        medan('tambahan_minit', 'Tambahan Masa Rehat (minit)', 'text', $data, $ralat);
        medan('alasan', 'Alasan Permohonan', 'textarea', $data, $ralat);
        ?>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>

</div>
</body>
</html>