<?php
// Membuat database dan tabel. Dipanggil oleh jalankan.bat.
require __DIR__.'/vendor/autoload.php';

$env = Dotenv\Dotenv::createArrayBacked(__DIR__)->load();
$db = $env['DB_DATABASE'];

try {
    $pdo = new PDO("mysql:host={$env['DB_HOST']};port={$env['DB_PORT']}", $env['DB_USERNAME'], $env['DB_PASSWORD'] ?? '');
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
} catch (PDOException $e) {
    echo "Gagal terhubung ke MySQL. Nyalakan MySQL di XAMPP, lalu coba lagi.\n".$e->getMessage()."\n";
    exit(1);
}

$ada = fn ($tabel) => (bool) $pdo->query("SHOW TABLES FROM `$db` LIKE '$tabel'")->fetch();
$artisan = '"'.PHP_BINARY.'" "'.__DIR__.'/artisan" ';

// Jika tabel sudah diimpor lewat skrip SQL PBD, tidak perlu migrate.
if ($ada('admin') && ! $ada('migrations')) {
    echo "Tabel sudah ada dari skrip SQL.\n";
    exit(0);
}
passthru($artisan.'migrate --seed --force', $kode);
exit($kode);
