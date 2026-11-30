<?php
session_start();
require_once __DIR__ . '/functions.php';
$message = '';
$count = (int)db()->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (strlen($username) < 4 || strlen($password) < 10) {
        $message = 'Username minimal 4 karakter dan password minimal 10 karakter.';
    } else {
        $stmt = db()->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)");
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Admin berhasil dibuat. Hapus file setup_admin.php dari hosting setelah selesai.';
        $count = 1;
    }
}
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Buat Admin - Mushola Al Barkah</title>
<style>body{font:16px Arial;background:#f3f7f3;display:grid;place-items:center;min-height:100vh;margin:0}.box{background:white;padding:30px;border-radius:16px;width:min(420px,90%);box-shadow:0 8px 30px #0001}input,button{box-sizing:border-box;width:100%;padding:12px;margin:8px 0;border:1px solid #ccd6cf;border-radius:8px}button{background:#075b43;color:white;border:0;font-weight:bold;cursor:pointer}.msg{color:#075b43}</style>
<div class="box"><h2>Buat Akun Admin</h2>
<?php if ($message): ?><p class="msg"><?=e($message)?></p><?php endif; ?>
<?php if ($count === 0): ?><form method="post">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Username</label><input name="username" required minlength="4" autocomplete="username">
<label>Password (minimal 10 karakter)</label><input type="password" name="password" required minlength="10" autocomplete="new-password">
<button>Buat Admin</button></form>
<?php else: ?><p>Akun admin sudah tersedia. Demi keamanan, hapus file <b>setup_admin.php</b> dari server.</p><a href="admin/login.php">Ke halaman login</a><?php endif; ?></div></html>
