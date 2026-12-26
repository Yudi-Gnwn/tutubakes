<?php
/**
 * Skrip CLI sekali jalan untuk membuat atau memperbarui akun admin Tutu Bakes.
 * TIDAK BOLEH diakses melalui browser/web.
 *
 * Penggunaan:
 *   php scripts/create_admin.php <username> <password> "<Nama Admin>"
 * Contoh:
 *   C:\xampp3\php\php.exe scripts\create_admin.php admin Rahasia123! "Owner Tutu Bakes"
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Akses ditolak. Skrip ini hanya dapat dijalankan melalui CLI.\n");
}

require_once __DIR__ . '/../config/db.php';

$username = trim((string) ($argv[1] ?? ''));
$password = (string) ($argv[2] ?? '');
$name     = trim((string) ($argv[3] ?? 'Owner Tutu Bakes'));

if ($username === '' || $password === '') {
    fwrite(STDERR, "Penggunaan:\n  php scripts/create_admin.php <username> <password> \"<Nama Admin>\"\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Password minimal 8 karakter.\n");
    exit(1);
}

try {
    $pdo = get_db();
    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare(
        'INSERT INTO admins (username, name, password_hash)
         VALUES (:username, :name, :hash)
         ON DUPLICATE KEY UPDATE
           name = VALUES(name),
           password_hash = VALUES(password_hash)'
    );
    $stmt->execute([
        ':username' => $username,
        ':name'     => $name,
        ':hash'     => $hash,
    ]);

    echo "Akun admin '{$username}' ({$name}) berhasil dibuat/diperbarui.\n";
    echo "Silakan login di: http://localhost:8082" . BASE_URL . "admin/login.php\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Gagal membuat akun admin: " . $e->getMessage() . "\n");
    exit(1);
}
