<?php
// Pemasang otomatis: cek PHP, sambungkan MySQL, tulis .env, dan import database.
if (PHP_SAPI !== 'cli') {
    exit('Jalankan dari terminal: php pasang.php');
}
chdir(__DIR__);

function berhenti(string $pesan): void
{
    echo PHP_EOL . 'GAGAL: ' . $pesan . PHP_EOL;
    exit(1);
}

function tanya(string $label): string
{
    echo $label;

    return rtrim((string) fgets(STDIN), "\r\n");
}

if (PHP_VERSION_ID < 80200) {
    berhenti('PHP Anda versi ' . PHP_VERSION . '. Dibutuhkan 8.2 atau lebih baru.');
}
foreach (['mysqli', 'intl', 'mbstring'] as $ext) {
    if (! extension_loaded($ext)) {
        berhenti("Ekstensi {$ext} belum aktif. Buka C:\\xampp\\php\\php.ini, hapus tanda ; di depan extension={$ext}");
    }
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$port = 3306;
$nama = 'perpustakaan';
$user = 'root';
$pass = '';
$db   = null;

for ($i = 0; $i < 4 && ! $db; $i++) {
    try {
        $db = new mysqli($host, $user, $pass, '', $port);
    } catch (mysqli_sql_exception $e) {
        if (! in_array($e->getCode(), [1045, 1698], true)) {
            berhenti('MySQL tidak bisa dihubungi. Klik Start pada MySQL di XAMPP. Pesan: ' . $e->getMessage());
        }
        if ($i === 3) {
            break;
        }
        echo PHP_EOL . 'MySQL menolak username/password. Isi akun MySQL (yang biasa untuk phpMyAdmin).' . PHP_EOL;
        $user = tanya('Username MySQL [root]: ') ?: 'root';
        $pass = tanya('Password MySQL (kosong = langsung Enter): ');
    }
}
if (! $db) {
    berhenti('Username atau password MySQL masih salah.');
}

try {
    $db->query("CREATE DATABASE IF NOT EXISTS `{$nama}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $db->select_db($nama);

    $ada = [];
    foreach ($db->query('SHOW TABLES')->fetch_all() as $baris) {
        $ada[] = strtolower($baris[0]);
    }
    $punya = array_intersect(['users', 'kategori', 'buku', 'peminjaman'], $ada);

    if (count($punya) === 0) {
        $sql = file_get_contents('database/perpustakaan.sql');
        $sql = preg_replace('/^(CREATE DATABASE|USE) .*$/m', '', $sql);
        $db->multi_query($sql);
        do {
            if ($hasil = $db->store_result()) {
                $hasil->free();
            }
        } while ($db->more_results() && $db->next_result());
        echo 'Database dan data contoh berhasil dibuat.' . PHP_EOL;
    } elseif (count($punya) === 4) {
        // Pastikan strukturnya memang milik aplikasi ini (bukan proyek lain bernama sama).
        $db->query('SELECT id, nama, email, password, role FROM users LIMIT 1');
        $db->query('SELECT id, kategori_id, judul, penulis, stok FROM buku LIMIT 1');
        echo 'Database sudah ada, datanya tidak diubah.' . PHP_EOL;
    } else {
        berhenti("Database {$nama} berisi sebagian tabel saja. Hapus database itu di phpMyAdmin, lalu jalankan lagi.");
    }
} catch (mysqli_sql_exception $e) {
    berhenti('Masalah database: ' . $e->getMessage() . PHP_EOL . "Bila database {$nama} milik proyek lama, ganti namanya atau hapus di phpMyAdmin.");
}

$kutip = $pass === '' ? '' : "'" . addcslashes($pass, "'\\") . "'";
$env   = "CI_ENVIRONMENT = development\n\n"
    . "app.baseURL = 'http://localhost:8080/'\n\n"
    . "database.default.hostname = {$host}\n"
    . "database.default.database = {$nama}\n"
    . "database.default.username = {$user}\n"
    . "database.default.password = {$kutip}\n"
    . "database.default.DBDriver = MySQLi\n"
    . "database.default.port = {$port}\n";

if (file_put_contents('.env', $env) === false) {
    berhenti('File .env tidak bisa ditulis.');
}

echo 'Siap. Login: admin@perpus.id / admin123' . PHP_EOL;
