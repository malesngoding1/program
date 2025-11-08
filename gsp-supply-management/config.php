<?php
/**
 * File Konfigurasi Database dan Aplikasi
 * GSP Supply Management System
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gsp_supply_management');

// Konfigurasi Aplikasi
define('APP_NAME', 'GSP Supply Management');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/gsp-supply-management/');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Koneksi Database menggunakan MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset UTF-8
$conn->set_charset("utf8mb4");

// Fungsi untuk sanitasi input
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

// Fungsi untuk format rupiah
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk konversi angka ke terbilang
function terbilang($angka) {
    $angka = abs($angka);
    $baca = array('', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas');
    $terbilang = '';
    
    if ($angka < 12) {
        $terbilang = ' ' . $baca[$angka];
    } else if ($angka < 20) {
        $terbilang = terbilang($angka - 10) . ' Belas';
    } else if ($angka < 100) {
        $terbilang = terbilang($angka / 10) . ' Puluh' . terbilang($angka % 10);
    } else if ($angka < 200) {
        $terbilang = ' Seratus' . terbilang($angka - 100);
    } else if ($angka < 1000) {
        $terbilang = terbilang($angka / 100) . ' Ratus' . terbilang($angka % 100);
    } else if ($angka < 2000) {
        $terbilang = ' Seribu' . terbilang($angka - 1000);
    } else if ($angka < 1000000) {
        $terbilang = terbilang($angka / 1000) . ' Ribu' . terbilang($angka % 1000);
    } else if ($angka < 1000000000) {
        $terbilang = terbilang($angka / 1000000) . ' Juta' . terbilang($angka % 1000000);
    } else if ($angka < 1000000000000) {
        $terbilang = terbilang($angka / 1000000000) . ' Milyar' . terbilang(fmod($angka, 1000000000));
    } else if ($angka < 1000000000000000) {
        $terbilang = terbilang($angka / 1000000000000) . ' Trilyun' . terbilang(fmod($angka, 1000000000000));
    }
    
    return trim($terbilang) . ' Rupiah';
}

// Fungsi untuk mendapatkan nama hari dalam Bahasa Indonesia
function get_hari($tanggal) {
    $hari_array = array(
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    );
    $hari_inggris = date('l', strtotime($tanggal));
    return $hari_array[$hari_inggris];
}

// Fungsi untuk format tanggal Indonesia
function format_tanggal_indonesia($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $split = explode('-', $tanggal);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// Fungsi untuk generate nomor nota otomatis
function generate_no_nota($conn) {
    $tahun = date('Y');
    $bulan = date('m');
    
    // Ambil nomor terakhir
    $query = "SELECT no_nota FROM nota WHERE no_nota LIKE 'NOTA/GSP/$tahun/%' ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_no = $row['no_nota'];
        $parts = explode('/', $last_no);
        $urut = (int)$parts[3] + 1;
    } else {
        $urut = 1;
    }
    
    return sprintf("NOTA/GSP/%s/%03d", $tahun, $urut);
}

// Fungsi untuk mendapatkan periode berdasarkan tanggal
function get_periode_by_date($conn, $tanggal) {
    $stmt = $conn->prepare("SELECT * FROM periode WHERE ? BETWEEN tanggal_mulai AND tanggal_selesai");
    $stmt->bind_param("s", $tanggal);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
