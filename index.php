<?php
session_start();

$medan = ['nama', 'no_matrik', 'no_telefon', 'emel', 'alamat', 'masa', 'alasan'];
$data = array_fill_keys($medan, '');
$ralat = [];

// Ada ralat dari proses.php: papar semula input tadi + mesej error
if (isset($_SESSION['ralat'])) {
    $ralat = $_SESSION['ralat'];
    $data = array_merge($data, $_SESSION['lama'] ?? []);
    unset($_SESSION['ralat'], $_SESSION['lama']);
} elseif (isset($_SESSION['lama'])) {
    $data = array_merge($data, $_SESSION['lama']);
    unset($_SESSION['lama']);
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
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
        <a href="#" class="btn btn-outline-primary">Session</a>
        <a href="#" class="btn btn-outline-primary">Cookies</a>
        <a href="#" class="btn btn-outline-primary">MySQL</a>
    </div>

    <h3 class="mb-4">Borang Permohonan Tambah Masa Rehat</h3>

    <form action="proses.php" method="post" novalidate>
        <?php
        medan('nama', 'Nama Penuh', 'text', $data, $ralat);
        medan('no_matrik', 'No. Matrik', 'text', $data, $ralat);
        medan('no_telefon', 'No. Telefon', 'text', $data, $ralat);
        medan('emel', 'E-mel', 'text', $data, $ralat);
        medan('alamat', 'Alamat', 'textarea', $data, $ralat);
        medan('masa', 'Masa (Jam)', 'time', $data, $ralat);
        medan('alasan', 'Alasan Permohonan', 'textarea', $data, $ralat);
        ?>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>

</div>
</body>
</html>