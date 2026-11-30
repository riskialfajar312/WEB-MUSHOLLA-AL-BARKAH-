<?php
session_start();
require_once __DIR__ . '/../functions.php';
if (admin_logged_in()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin</title>
<style>body{font:15px Arial;background:#f2f6f2;display:grid;place-items:center;min-height:100vh;margin:0}.box{background:white;padding:32px;border-radius:16px;width:min(400px,90%);box-shadow:0 8px 30px #0001}h2{color:#075b43}input,button{width:100%;box-sizing:border-box;padding:13px;margin:9px 0;border:1px solid #ccd6cf;border-radius:8px}button{background:#075b43;color:white;border:0;font-weight:bold;cursor:pointer}.err{color:#b42318}</style>
<div class="box"><h2>Login Admin</h2><p>Mushola Al Barkah</p><?php if($error): ?><p class="err"><?=e($error)?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username</label><input name="username" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button>Masuk</button></form><a href="../index.php">← Kembali ke website</a></div></html>
