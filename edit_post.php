<?php
session_start();
require_once __DIR__ . '/../functions.php';
require_admin();
$id=(int)($_GET['id']??0);$stmt=db()->prepare("SELECT * FROM posts WHERE id=?");$stmt->execute([$id]);$post=$stmt->fetch();
if(!$post){http_response_code(404);exit('Berita tidak ditemukan.');}
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit Berita</title>
<style>body{font:15px Arial;background:#f3f6f4;margin:0;padding:25px}.box{max-width:700px;margin:auto;background:white;padding:25px;border-radius:12px}input,textarea{width:100%;box-sizing:border-box;padding:11px;margin:8px 0;border:1px solid #ccd6cf;border-radius:7px}textarea{min-height:180px}button{background:#075b43;color:white;border:0;padding:12px 18px;border-radius:7px;cursor:pointer}img{max-width:180px;display:block;margin:10px 0}</style>
<div class="box"><h2>Edit Berita</h2><form method="post" action="save.php" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="post_update"><input type="hidden" name="id" value="<?=$id?>"><label>Judul</label><input name="title" required value="<?=e($post['title'])?>"><label>Isi berita</label><textarea name="content" required><?=e($post['content'])?></textarea><label>Gambar saat ini</label><?php if($post['image']): ?><img src="../<?=e($post['image'])?>"><?php else: ?><p>Tidak ada gambar.</p><?php endif; ?><label>Ganti gambar (kosongkan jika tidak diganti)</label><input type="file" name="image" accept="image/*"><button>Simpan Perubahan</button></form><p><a href="dashboard.php">← Kembali ke dashboard</a></p></div></html>
