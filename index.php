<?php



ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();


$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'dfp40443';

// Sumber data yang dipaparkan dalam borang: session / cookies / mysql
$sumber = isset($_GET['sumber']) ? $_GET['sumber'] : 'session';


$data = array(
    'nama' => '', 'no_matrik' => '', 'no_telefon' => '',
    'emel' => '', 'alamat' => '', 'masa' => '', 'alasan' => ''
);
$ralat = array();
$mesej_db = '';

// Mesej error MySQL dari proses.php (kalau ada)
if (isset($_SESSION['mesej_db'])) {
    $mesej_db = $_SESSION['mesej_db'];
    unset($_SESSION['mesej_db']);
}

if (isset($_SESSION['ralat'])) {
    
    $ralat = $_SESSION['ralat'];
    $data = $_SESSION['lama'];
    unset($_SESSION['ralat']);
    unset($_SESSION['lama']);

} elseif ($sumber == 'session') {
    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }

} elseif ($sumber == 'cookies') {
    if (isset($_COOKIE['permohonan'])) {
        $c = json_decode($_COOKIE['permohonan'], true);
        if (is_array($c)) {
            $data = $c;
        }
    }

} elseif ($sumber == 'mysql') {
    $db = @mysqli_connect($db_host, $db_user, $db_pass, $db_nama);
    if (!$db) {
        $mesej_db = 'Tak boleh sambung MySQL: ' . mysqli_connect_error();
    } else {
        $hasil = mysqli_query($db, "SELECT * FROM permohonan WHERE id = 1");
        if ($hasil) {
            $baris = mysqli_fetch_assoc($hasil);
            if ($baris) {
                $data['nama']       = $baris['nama'];
                $data['no_matrik']  = $baris['no_matrik'];
                $data['no_telefon'] = $baris['no_telefon'];
                $data['emel']       = $baris['emel'];
                $data['alamat']     = $baris['alamat'];
                $data['masa']       = substr($baris['masa'], 0, 5);
                $data['alasan']     = $baris['alasan'];
            }
        }
      
    }
}

function h($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}
function salah($nama) {
    global $ralat;
    return isset($ralat[$nama]) ? ' is-invalid' : '';
}
function mesej($nama) {
    global $ralat;
    if (isset($ralat[$nama])) {
        echo '<div class="invalid-feedback">' . h($ralat[$nama]) . '</div>';
    }
}
function aktif($a, $b) {
    return $a == $b ? 'btn-primary' : 'btn-outline-primary';
}

require 'borang.view.php';
?>

