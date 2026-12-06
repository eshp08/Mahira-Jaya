<?php
require_once dirname(__DIR__).'/app/bootstrap.php';require_role('owner');$pdo=db();
$keys=['store_name','store_tagline','store_accent','store_announcement','store_hero_title','store_hero_text','store_address','store_hours','store_phone','store_footer','store_menu_style'];
$defaults=['store_name'=>'Mahira Jaya','store_tagline'=>'Belanja mudah di toko kami','store_accent'=>'#4b78c8','store_announcement'=>'Selamat datang di toko kami','store_hero_title'=>'Belanja pilihan terbaik, langsung dari toko kami','store_hero_text'=>'Temukan produk favorit Anda dengan mudah dan nyaman.','store_address'=>'','store_hours'=>'','store_phone'=>'','store_footer'=>'Mahira Jaya','store_menu_style'=>'standard'];
$menuDefinitions=store_menu_definitions();
$menuConfiguration=store_menu_configuration();
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_post();$values=[];foreach($keys as $key)$values[$key]=trim((string)($_POST[$key]??''));
 $submittedMenu=$_POST['menu']??[];$menuConfiguration=[];$menuErrors=false;
 foreach($menuDefinitions as $group=>$items){
  $menuConfiguration[$group]=[];
  foreach($items as $id=>$item){
   $entry=$submittedMenu[$group][$id]??[];
   if(!is_array($entry)){$menuErrors=true;$entry=[];}
   $label=trim((string)($entry['label']??''));$order=filter_var($entry['order']??null,FILTER_VALIDATE_INT);
   if($label===''||mb_strlen($label)>32||$order===false||$order<0||$order>99){$menuErrors=true;$label=$item['label'];$order=count($menuConfiguration[$group])*10;}
   $menuConfiguration[$group][$id]=['label'=>$label,'visible'=>isset($entry['visible']),'order'=>$order];
  }
 }
 $values['store_menu_config']=json_encode($menuConfiguration,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
 $phoneDigits=preg_replace('/\D+/','',$values['store_phone']);
 if($menuErrors||!in_array($values['store_menu_style'],['standard','pill','underline'],true)||$values['store_name']===''||mb_strlen($values['store_name'])>120||mb_strlen($values['store_tagline'])>160||!preg_match('/^#[0-9a-fA-F]{6}$/',$values['store_accent'])||mb_strlen($values['store_announcement'])>200||$values['store_hero_title']===''||mb_strlen($values['store_hero_title'])>180||mb_strlen($values['store_hero_text'])>1000||mb_strlen($values['store_address'])>180||mb_strlen($values['store_hours'])>120||mb_strlen($values['store_footer'])>180||($values['store_phone']!==''&&(!preg_match('/^[0-9+()\-\s]{8,30}$/',$values['store_phone'])||strlen($phoneDigits)<8||strlen($phoneDigits)>15))){
  flash('error','Periksa kembali isi pengaturan tampilan dan menu. Nama menu wajib diisi dan urutan harus 0–99.');go('store_settings.php');
 }
 try{$pdo->beginTransaction();$save=$pdo->prepare('INSERT INTO app_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');foreach($values as $key=>$value)$save->execute([$key,$value]);audit('update','store_settings',null,['keys'=>array_keys($values)]);$pdo->commit();flash('success','Tampilan toko berhasil diperbarui dan diterapkan ke seluruh halaman.');}
 catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('Store settings update error: '.$e->getMessage());flash('error','Pengaturan tampilan gagal disimpan.');}
 go('store_settings.php');
}
$settings=array_merge($defaults,store_settings());$settings['store_menu_style']=store_menu_style();$menuConfiguration=store_menu_configuration();page_title('Tampilan toko');require dirname(__DIR__).'/app/views/header.php';
?>
<div class="page-head"><div><p class="eyebrow">KUSTOMISASI PEMILIK</p><h1>Tampilan toko</h1><p class="muted">Identitas dan warna ini dipakai di storefront publik dan seluruh halaman operasional.</p></div><a class="btn btn-soft" href="<?=url('shop.php')?>">Pratinjau toko ↗</a></div>
<form method="post" class="glass card"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
 <div class="form-grid">
  <div class="field"><label for="storeName">Nama toko *</label><input id="storeName" name="store_name" maxlength="120" required value="<?=e($settings['store_name'])?>"></div>
  <div class="field"><label for="storeTagline">Tagline</label><input id="storeTagline" name="store_tagline" maxlength="160" value="<?=e($settings['store_tagline'])?>"></div>
  <div class="field"><label for="storeAccent">Warna utama</label><input id="storeAccent" name="store_accent" type="color" value="<?=e($settings['store_accent'])?>"><span class="note">Warna tombol, penanda, dan aksen dipakai pada semua menu.</span></div>
  <div class="field"><label for="storeMenuStyle">Gaya menu seluruh akun</label><select id="storeMenuStyle" name="store_menu_style"><option value="standard" <?=$settings['store_menu_style']==='standard'?'selected':''?>>Kartu lembut</option><option value="pill" <?=$settings['store_menu_style']==='pill'?'selected':''?>>Pil kapsul</option><option value="underline" <?=$settings['store_menu_style']==='underline'?'selected':''?>>Garis aktif</option></select><span class="note">Diterapkan ke navigasi staf dan tautan akun pembeli.</span></div>
  <div class="field full"><label for="storeAddress">Alamat singkat toko</label><input id="storeAddress" name="store_address" maxlength="180" value="<?=e($settings['store_address'])?>" placeholder="Contoh: Jl. Melati No. 10, Kota Anda"><span class="note">Ditampilkan pada footer halaman toko publik.</span></div>
  <div class="field"><label for="storeHours">Jam buka</label><input id="storeHours" name="store_hours" maxlength="120" value="<?=e($settings['store_hours'])?>" placeholder="Contoh: Senin–Sabtu, 08.00–17.00"></div>
  <div class="field"><label for="storePhone">WhatsApp toko</label><input id="storePhone" name="store_phone" type="tel" maxlength="30" value="<?=e($settings['store_phone'])?>" placeholder="6281234567890"><span class="note">Gunakan kode negara, misalnya 62. Kosongkan jika tidak ingin menampilkan tautan kontak.</span></div>
  <div class="field full"><label for="storeAnnouncement">Pengumuman toko</label><input id="storeAnnouncement" name="store_announcement" maxlength="200" value="<?=e($settings['store_announcement'])?>"></div>
  <div class="field full"><label for="storeHeroTitle">Judul utama storefront *</label><input id="storeHeroTitle" name="store_hero_title" maxlength="180" required value="<?=e($settings['store_hero_title'])?>"></div>
  <div class="field full"><label for="storeHeroText">Deskripsi storefront</label><textarea id="storeHeroText" name="store_hero_text" maxlength="1000"><?=e($settings['store_hero_text'])?></textarea></div>
  <div class="field full"><label for="storeFooter">Teks footer seluruh halaman</label><input id="storeFooter" name="store_footer" maxlength="180" value="<?=e($settings['store_footer'])?>"></div>
 </div>
 <section class="menu-editor">
  <div class="menu-editor-heading"><div><p class="eyebrow">NAVIGASI BERSAMA</p><h2>Atur menu untuk semua akun</h2><p class="muted">Ubah nama, posisi, dan visibilitas tautan. Hak akses menu owner tetap khusus owner.</p></div></div>
  <?php foreach($menuDefinitions as $group=>$items):?><fieldset class="menu-editor-group"><legend><?=e(['primary'=>'Menu staf utama','more'=>'Menu operasional tambahan','customer'=>'Menu pembeli'][$group])?></legend><div class="menu-editor-list"><?php foreach($items as $id=>$item):$config=$menuConfiguration[$group][$id];?><div class="menu-editor-row"><strong><?=e($item['label'])?><?=!empty($item['owner'])?' · Owner':''?></strong><label class="menu-editor-label" for="menu-<?=$group?>-<?=$id?>">Nama menu<input id="menu-<?=$group?>-<?=$id?>" name="menu[<?=$group?>][<?=$id?>][label]" maxlength="32" required value="<?=e($config['label'])?>"></label><label class="menu-editor-order" for="order-<?=$group?>-<?=$id?>">Urutan<input id="order-<?=$group?>-<?=$id?>" name="menu[<?=$group?>][<?=$id?>][order]" type="number" min="0" max="99" required value="<?=e($config['order'])?>"></label><label class="menu-editor-visible"><input type="checkbox" name="menu[<?=$group?>][<?=$id?>][visible]" value="1" <?=$config['visible']?'checked':''?>> Tampilkan</label></div><?php endforeach;?></div></fieldset><?php endforeach;?>
 </section>
 <div class="form-actions"><button class="btn btn-primary">Simpan tampilan</button></div>
</form>
<section class="glass card"><h2>Kelola produk dan menu operasional</h2><p class="muted">Owner dapat mengubah nama, kategori, harga, stok, deskripsi, foto, dan pilihan produk di Data barang. Foto produk bisa diunggah langsung dari perangkat. Pesanan yang masuk dapat diproses di Pesanan online. Menu disembunyikan hanya dari navigasi; pengaturan ini tidak memberikan atau mengubah hak akses akun.</p><div class="row-actions"><a class="btn btn-soft" href="<?=url('products.php')?>">Kelola produk</a><a class="btn btn-soft" href="<?=url('orders.php')?>">Kelola pesanan</a></div></section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
