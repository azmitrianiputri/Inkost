<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi koneksi database MySQL (Laragon)
$dbHost    = '127.0.0.1';
$dbPort    = '3306';
$dbName    = 'sistem_kos';
$dbUser    = 'root';
$dbPass    = '';
$dbCharset = 'utf8mb4';

/** @var PDO|null $pdo */
$pdo = null;
/** @var string|null $dbError */
$dbError = null;

try {
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset={$dbCharset}";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    $pdo = null;
    $dbError = $e->getMessage();
}

function db(): ?PDO
{
    global $pdo;
    return $pdo;
}

function db_ready(): bool
{
    global $pdo;
    return $pdo instanceof PDO;
}

function db_error(): ?string
{
    global $dbError;
    return $dbError;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function format_tanggal_id(?string $date): string
{
    if (empty($date)) {
        return '-';
    }
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return e($date);
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $d = date('d', $timestamp);
    $m = $bulan[(int) date('n', $timestamp)] ?? date('M', $timestamp);
    $y = date('Y', $timestamp);
    return "{$d} {$m} {$y}";
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect_self(string $query = ''): void
{
    $url = strtok($_SERVER['REQUEST_URI'] ?? $_SERVER['PHP_SELF'], '?');
    if ($query !== '') {
        $url .= '?' . ltrim($query, '?');
    }
    header('Location: ' . $url);
    exit;
}

function db_fetch_all(string $sql, array $params = []): array
{
    if (!db_ready()) {
        return [];
    }
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function db_fetch_one(string $sql, array $params = []): ?array
{
    if (!db_ready()) {
        return null;
    }
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    } catch (PDOException $e) {
        return null;
    }
}

function require_db_for_post(): bool
{
    if (!db_ready()) {
        set_flash('warning', "Database 'sistem_kos' belum terhubung. Pastikan MySQL di Laragon sudah aktif.");
        return false;
    }
    return true;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_role(): string
{
    return $_SESSION['role'] ?? 'admin';
}

function require_admin(): void
{
    if (is_logged_in() && current_role() !== 'admin') {
        set_flash('error', 'Akses ditolak: halaman ini khusus Admin.');
        header('Location: ../index.php');
        exit;
    }
}

function require_penyewa(): int
{
    if (!is_logged_in()) {
        set_flash('warning', 'Silakan login terlebih dahulu.');
        header('Location: ../auth/login.php');
        exit;
    }
    if (current_role() !== 'penyewa' || empty($_SESSION['id_penyewa'])) {
        set_flash('error', 'Halaman ini khusus akun Penyewa.');
        header('Location: ../index.php');
        exit;
    }
    return (int) $_SESSION['id_penyewa'];
}

function verify_user_password(string $plain, string $stored): bool
{
    if ($stored === '') {
        return false;
    }
    if (password_get_info($stored)['algo'] !== null && password_get_info($stored)['algo'] !== 0) {
        return password_verify($plain, $stored);
    }
    return hash_equals($stored, $plain);
}

function get_akun_id_by_kode(string $kodeAkun): ?int
{
    $row = db_fetch_one('SELECT id_akun FROM akun WHERE kode_akun = ? LIMIT 1', [$kodeAkun]);
    return $row ? (int) $row['id_akun'] : null;
}

function buat_jurnal_otomatis(string $tanggal, string $keterangan, array $entries, ?int $idTagihan = null, ?int $idPembayaran = null, ?int $idPengeluaran = null): void
{
    if (!db_ready() || empty($entries)) {
        return;
    }
    $prefix = 'JRN-' . date('Ym', strtotime($tanggal)) . '-';
    $last   = db_fetch_one('SELECT no_jurnal FROM jurnal WHERE no_jurnal LIKE ? ORDER BY id_jurnal DESC LIMIT 1', [$prefix . '%']);
    $urut   = 1;
    if ($last && preg_match('/-(\d+)$/', $last['no_jurnal'], $m)) {
        $urut = ((int) $m[1]) + 1;
    }
    $noJurnal = $prefix . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);

    $stmtJ = db()->prepare(
        'INSERT INTO jurnal (no_jurnal, tanggal_jurnal, keterangan, status_jurnal, id_tagihan, id_pembayaran, id_pengeluaran)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmtJ->execute([$noJurnal, $tanggal, $keterangan, 'posted', $idTagihan, $idPembayaran, $idPengeluaran]);
    $idJurnal = (int) db()->lastInsertId();

    $stmtD = db()->prepare('INSERT INTO detail_jurnal (id_jurnal, id_akun, debit, kredit) VALUES (?, ?, ?, ?)');
    foreach ($entries as $entry) {
        $idAkun = get_akun_id_by_kode($entry['kode']);
        if ($idAkun) {
            $stmtD->execute([$idJurnal, $idAkun, $entry['debit'] ?? 0, $entry['kredit'] ?? 0]);
        }
    }
}

function render_flash(): void
{
    $flash = get_flash();
    if ($flash) {
        $styles = [
            'success' => 'border-green-200 bg-green-50 text-green-700 dark:border-green-500/30 dark:bg-green-500/15 dark:text-green-400',
            'error'   => 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-400',
            'warning' => 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-orange-400',
        ];
        $cls = $styles[$flash['type']] ?? $styles['warning'];
        echo '<div class="mx-5 mt-5 mb-0 rounded-xl border px-4 py-3 text-sm font-medium ' . $cls . '">' . e($flash['message']) . '</div>';
    }
}
