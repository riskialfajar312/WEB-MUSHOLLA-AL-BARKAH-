<?php
session_start();
require_once __DIR__ . '/../functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
verify_csrf();
$action = $_POST['action'] ?? '';
try {
    if ($action === 'settings') {
        $keys = ['hero_title','hero_text','about_title','about_text','address','whatsapp','email','prayer_subuh','prayer_dzuhur','prayer_ashar','prayer_maghrib','prayer_isya'];
        foreach ($keys as $key) save_setting($key, trim((string)($_POST[$key] ?? '')));
        foreach (['hero_image','about_image'] as $field) {
            $new = upload_image($field);
            if ($new) {
                $old = setting($field);
                save_setting($field, $new);
                remove_uploaded_image($old);
            }
        }
        $_SESSION['flash'] = 'Konten website berhasil diperbarui.';
    } elseif ($action === 'post_add') {
        $title = trim($_POST['title'] ?? ''); $content = trim($_POST['content'] ?? '');
        if ($title === '' || $content === '') throw new RuntimeException('Judul dan isi berita wajib diisi.');
        $image = upload_image('image');
        $stmt = db()->prepare("INSERT INTO posts (title,content,image) VALUES (?,?,?)");
        $stmt->execute([$title,$content,$image]);
        $_SESSION['flash'] = 'Berita berhasil diterbitkan.';
    } elseif ($action === 'post_update') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = db()->prepare("SELECT image FROM posts WHERE id=?"); $stmt->execute([$id]); $old=$stmt->fetch();
        if (!$old) throw new RuntimeException('Berita tidak ditemukan.');
        $image = upload_image('image') ?: $old['image'];
        $stmt = db()->prepare("UPDATE posts SET title=?,content=?,image=? WHERE id=?");
        $stmt->execute([trim($_POST['title']??''),trim($_POST['content']??''),$image,$id]);
        if ($image !== $old['image']) remove_uploaded_image($old['image']);
        $_SESSION['flash'] = 'Berita berhasil diperbarui.';
    } elseif ($action === 'post_delete') {
        $id=(int)($_POST['id']??0); $stmt=db()->prepare("SELECT image FROM posts WHERE id=?");$stmt->execute([$id]);$old=$stmt->fetch();
        db()->prepare("DELETE FROM posts WHERE id=?")->execute([$id]); if($old) remove_uploaded_image($old['image']);
        $_SESSION['flash'] = 'Berita berhasil dihapus.';
    } elseif ($action === 'gallery_add') {
        $image=upload_image('image'); if(!$image) throw new RuntimeException('Pilih gambar terlebih dahulu.');
        $stmt=db()->prepare("INSERT INTO gallery(image,caption) VALUES(?,?)");$stmt->execute([$image,trim($_POST['caption']??'')]);
        $_SESSION['flash'] = 'Foto galeri berhasil ditambahkan.';
    } elseif ($action === 'gallery_delete') {
        $id=(int)($_POST['id']??0);$stmt=db()->prepare("SELECT image FROM gallery WHERE id=?");$stmt->execute([$id]);$old=$stmt->fetch();
        db()->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);if($old)remove_uploaded_image($old['image']);
        $_SESSION['flash'] = 'Foto galeri berhasil dihapus.';
    } else { throw new RuntimeException('Aksi tidak dikenal.'); }
} catch (Throwable $ex) {
    $_SESSION['flash'] = 'Gagal: ' . $ex->getMessage();
}
header('Location: dashboard.php');
exit;
