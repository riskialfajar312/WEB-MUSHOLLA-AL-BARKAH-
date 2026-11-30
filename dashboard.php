<?php
session_start();
require_once __DIR__ . '/../functions.php';
require_admin();
$posts = db()->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
$gallery = db()->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
$msg = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
$settings = [];
foreach(db()->query("SELECT setting_key,setting_value FROM settings") as $r) $settings[$r['setting_key']]=$r['setting_value'];
function val($key,$default=''){global $settings;return e($settings[$key]??$default);}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard Admin</title>
<style>
*{box-sizing:border-box}body{margin:0;font:14px Arial;background:#f3f6f4;color:#26352e}.top{background:#075b43;color:white;padding:18px 4%;display:flex;justify-content:space-between;align-items:center}.top a{color:white}.wrap{max-width:1100px;margin:25px auto;padding:0 16px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.panel{background:white;padding:22px;border-radius:12px;box-shadow:0 3px 15px #0000000a;margin-bottom:18px}.panel h2{color:#075b43;margin:0 0 15px}label{display:block;font-weight:bold;margin:12px 0 5px}input,textarea{width:100%;padding:10px;border:1px solid #ccd6cf;border-radius:7px;font:inherit}textarea{min-height:90px}button,.btn{display:inline-block;background:#075b43;color:white;padding:10px 15px;border:0;border-radius:7px;cursor:pointer;text-decoration:none;margin-top:12px}.danger{background:#a72c2c}.muted{color:#68756d}.item{border-top:1px solid #e6ece7;padding:12px 0}.item img{width:90px;height:65px;object-fit:cover;border-radius:6px;vertical-align:middle;margin-right:10px}.inline{display:inline}.flash{background:#e7f5e9;padding:12px;border-radius:8px;margin-bottom:15px}.two{display:grid;grid-template-columns:1fr 1fr;gap:12px}@media(max-width:760px){.grid,.two{grid-template-columns:1fr}.top{gap:10px;flex-wrap:wrap}}
</style></head><body>
<div class="top"><strong>Panel Admin — Mushola Al Barkah</strong><span>Halo, <?=e($_SESSION['admin_username']??'Admin')?> | <a href="../index.php" target="_blank">Lihat Website</a> | <a href="logout.php">Logout</a></span></div>
<div class="wrap"><?php if($msg): ?><div class="flash"><?=e($msg)?></div><?php endif; ?>
<div class="grid">
<section class="panel"><h2>Konten Utama Website</h2><form method="post" action="save.php" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="settings">
<label>Judul utama</label><input name="hero_title" value="<?=val('hero_title','MUSHOLA AL BARKAH')?>">
<label>Deskripsi beranda</label><textarea name="hero_text"><?=val('hero_text')?></textarea>
<label>Gambar banner (opsional, unggah untuk mengganti)</label><input type="file" name="hero_image" accept="image/*">
<label>Judul profil</label><input name="about_title" value="<?=val('about_title')?>">
<label>Isi profil</label><textarea name="about_text"><?=val('about_text')?></textarea>
<label>Gambar profil (opsional)</label><input type="file" name="about_image" accept="image/*">
<div class="two"><?php foreach(['subuh'=>'Subuh','dzuhur'=>'Dzuhur','ashar'=>'Ashar','maghrib'=>'Maghrib','isya'=>'Isya'] as $k=>$label): ?><div><label>Jadwal <?=$label?></label><input name="prayer_<?=$k?>" value="<?=val('prayer_'.$k)?>" placeholder="04:30"></div><?php endforeach; ?></div>
<label>Alamat</label><textarea name="address"><?=val('address')?></textarea><label>WhatsApp</label><input name="whatsapp" value="<?=val('whatsapp')?>"><label>Email</label><input name="email" value="<?=val('email')?>">
<button>Simpan Perubahan Website</button></form></section>
<section class="panel"><h2>Tambah Berita / Kegiatan</h2><form method="post" action="save.php" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="post_add"><label>Judul berita</label><input name="title" required maxlength="200"><label>Isi berita</label><textarea name="content" required></textarea><label>Gambar berita</label><input type="file" name="image" accept="image/*"><button>Terbitkan Berita</button></form>
<h2 style="margin-top:28px">Daftar Berita</h2><?php foreach($posts as $p): ?><div class="item"><?php if($p['image']): ?><img src="../<?=e($p['image'])?>"><?php endif; ?><strong><?=e($p['title'])?></strong><p class="muted"><?=e(substr($p['content'],0,120))?></p><a class="btn" href="edit_post.php?id=<?=$p['id']?>">Edit</a><form class="inline" method="post" action="save.php" onsubmit="return confirm('Hapus berita ini?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="post_delete"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="danger">Hapus</button></form></div><?php endforeach; ?><?php if(!$posts): ?><p class="muted">Belum ada berita.</p><?php endif; ?></section>
</div>
<section class="panel"><h2>Kelola Galeri Foto</h2><form method="post" action="save.php" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="gallery_add"><label>Unggah foto</label><input type="file" name="image" accept="image/*" required><label>Keterangan foto</label><input name="caption"><button>Tambah Foto</button></form>
<div class="two"><?php foreach($gallery as $g): ?><div class="item"><img src="../<?=e($g['image'])?>" alt=""><strong><?=e($g['caption'])?></strong><form method="post" action="save.php" onsubmit="return confirm('Hapus foto ini?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="gallery_delete"><input type="hidden" name="id" value="<?=$g['id']?>"><button class="danger">Hapus Foto</button></form></div><?php endforeach; ?></div></section>
<p class="muted">Perubahan tersimpan di database dan langsung terlihat pada website publik. Jangan bagikan akun admin.</p></div></body></html>
