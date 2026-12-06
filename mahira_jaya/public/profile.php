<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
$staff=current_user();
$customer=$staff?null:current_customer();
if(!$staff&&!$customer){flash('error','Silakan masuk untuk mengelola profil.');go('buyer_login.php');}
$pdo=db();
$profileId=(int)($staff['id']??$customer['id']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_post();
 $name=trim((string)($_POST['full_name']??''));
 $email=mb_strtolower(trim((string)($_POST['email']??'')));
 $username=trim((string)($_POST['username']??''));
 $currentPassword=(string)($_POST['current_password']??'');
 $newPassword=(string)($_POST['new_password']??'');
 $confirmPassword=(string)($_POST['confirm_password']??'');
 if($name===''||mb_strlen($name)>120||($staff&&(!preg_match('/^[A-Za-z0-9_.-]{4,60}$/',$username)))||(!$staff&&(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190))||($staff&&$email!==''&&(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190))||($newPassword!==''&&(strlen($newPassword)<5||strlen($newPassword)>4096||$newPassword!==$confirmPassword||$currentPassword===''))){
  flash('error','Periksa nama, username, email, dan kata sandi. Kata sandi baru minimal 5 karakter dan perlu dikonfirmasi.');
  go('profile.php');
 }
 $newPhotoUrl=null;
 try{
  if($staff){
   $lookup=$pdo->prepare('SELECT password_hash,profile_photo_url FROM users WHERE id=? AND is_active=1');
   $lookup->execute([$profileId]);$account=$lookup->fetch();
  }else{
   $lookup=$pdo->prepare('SELECT password_hash,profile_photo_url FROM buyer_accounts WHERE id=? AND is_active=1');
   $lookup->execute([$profileId]);$account=$lookup->fetch();
  }
  if(!$account){http_response_code(403);exit('Akun tidak aktif atau tidak ditemukan.');}
  if($newPassword!==''&&!password_verify($currentPassword,$account['password_hash'])){
   flash('error','Kata sandi saat ini tidak sesuai.');go('profile.php');
  }
  $removePhoto=isset($_POST['remove_profile_photo']);
  $profileUpload=$_FILES['profile_photo']??[];
  if(!is_array($profileUpload)){flash('error','Data foto tidak valid. Pilih ulang foto profil.');go('profile.php');}
  if(($profileUpload['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
   $newPhotoUrl=store_profile_image($profileUpload);
  }
  $photoUrl=$newPhotoUrl??($removePhoto?null:$account['profile_photo_url']);
  $pdo->beginTransaction();
  $resetTokensAvailable=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='password_reset_tokens'")->fetchColumn()===1;
  if($staff){
   $values=[$name,$username,$email!==''?$email:null];
   $sql='UPDATE users SET full_name=?,username=?,email=?,profile_photo_url=?';
   array_splice($values,3,0,[$photoUrl]);
   if($newPassword!==''){$sql.=',password_hash=?';$values[]=password_hash($newPassword,PASSWORD_DEFAULT);}
   $sql.=' WHERE id=?';$values[]=$profileId;
   $update=$pdo->prepare($sql);$update->execute($values);
   if($resetTokensAvailable){$invalidate=$pdo->prepare("UPDATE password_reset_tokens SET used_at=NOW() WHERE account_type='staff' AND account_id=? AND used_at IS NULL");$invalidate->execute([$profileId]);}
   audit('update','user',$profileId,['profile_updated'=>true,'password_updated'=>$newPassword!=='']);
  }else{
   $values=[$name,$email];
   $sql='UPDATE buyer_accounts SET full_name=?,email=?,profile_photo_url=?';
   array_splice($values,2,0,[$photoUrl]);
   if($newPassword!==''){$sql.=',password_hash=?';$values[]=password_hash($newPassword,PASSWORD_DEFAULT);}
   $sql.=' WHERE id=?';$values[]=$profileId;
   $update=$pdo->prepare($sql);$update->execute($values);
   if($resetTokensAvailable){$invalidate=$pdo->prepare("UPDATE password_reset_tokens SET used_at=NOW() WHERE account_type='buyer' AND account_id=? AND used_at IS NULL");$invalidate->execute([$profileId]);}
  }
  $pdo->commit();
  if($staff){$_SESSION['user']['full_name']=$name;$_SESSION['user']['username']=$username;$_SESSION['user']['profile_photo_url']=$photoUrl;}
  else{$_SESSION['customer']['full_name']=$name;$_SESSION['customer']['email']=$email;$_SESSION['customer']['profile_photo_url']=$photoUrl;}
  if($account['profile_photo_url']!==$photoUrl)delete_profile_image($account['profile_photo_url']);
  flash('success','Profil berhasil diperbarui.');
  go('profile.php');
 }catch(PDOException $error){
  if($newPhotoUrl!==null)delete_profile_image($newPhotoUrl);
  if($pdo->inTransaction())$pdo->rollBack();
  if((string)$error->getCode()==='23000'){flash('error','Username atau email tersebut sudah digunakan akun lain.');go('profile.php');}
  error_log('Profile update error: '.$error->getMessage());
  flash('error','Profil belum berhasil diperbarui. Silakan coba kembali.');
  go('profile.php');
 }catch(RuntimeException $error){
  if($newPhotoUrl!==null)delete_profile_image($newPhotoUrl);
  if($pdo->inTransaction())$pdo->rollBack();
  flash('error',$error->getMessage());
  go('profile.php');
 }
}
if($staff){
 $query=$pdo->prepare('SELECT full_name,username,email,role,profile_photo_url FROM users WHERE id=? AND is_active=1');$query->execute([$profileId]);$profile=$query->fetch();
}else{
 $query=$pdo->prepare('SELECT full_name,email,profile_photo_url FROM buyer_accounts WHERE id=? AND is_active=1');$query->execute([$profileId]);$profile=$query->fetch();
}
if(!$profile){http_response_code(403);exit('Akun tidak aktif atau tidak ditemukan.');}
page_title('Profil saya');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="orders-hero profile-hero"><div><p class="eyebrow">PENGATURAN AKUN · <?=e($staff?strtoupper($profile['role']):'PEMBELI')?></p><h1>Profil saya<span class="hero-sparkle">✦</span></h1><p>Perbarui informasi akun dan jaga kata sandi tetap aman.</p></div></section>
<section class="glass card profile-card">
 <form method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
  <div class="profile-photo-editor">
   <div class="profile-photo-preview" id="profilePhotoPreview"><?php if(!empty($profile['profile_photo_url'])):?><img src="<?=e($profile['profile_photo_url'])?>" alt="Foto profil saat ini"><?php else:?><span><?=e(mb_strtoupper(mb_substr((string)$profile['full_name'],0,1)))?></span><?php endif;?></div>
   <div class="profile-photo-controls"><div><strong>Foto profil</strong><p class="note">JPG, PNG, atau WebP, maksimal 5 MB.</p></div><label class="btn btn-soft profile-photo-select" for="profilePhoto">Pilih foto</label><input class="sr-only" id="profilePhoto" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp"><span class="profile-photo-filename" id="profilePhotoFilename">Belum ada foto baru dipilih.</span><?php if(!empty($profile['profile_photo_url'])):?><label class="profile-photo-remove"><input type="checkbox" name="remove_profile_photo" value="1"> Hapus foto profil saat ini</label><?php endif;?></div>
  </div>
  <div class="form-grid">
   <div class="field"><label for="profileName">Nama lengkap</label><input id="profileName" name="full_name" autocomplete="name" maxlength="120" required value="<?=e($profile['full_name'])?>"></div>
   <?php if($staff):?><div class="field"><label for="profileUsername">Username</label><input id="profileUsername" name="username" autocomplete="username" minlength="4" maxlength="60" pattern="[A-Za-z0-9_.\-]{4,60}" required value="<?=e($profile['username'])?>"><span class="note">4–60 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.</span></div><?php endif;?>
   <div class="field"><label for="profileEmail"><?=($staff?'Email pemulihan':'Email')?></label><input id="profileEmail" name="email" type="email" autocomplete="email" maxlength="190" <?=$staff?'':'required'?> value="<?=e($profile['email']??'')?>"><?php if($staff):?><span class="note">Boleh dikosongkan; email dipakai untuk pemulihan kata sandi.</span><?php endif;?></div>
  </div>
  <hr class="profile-divider">
  <h2>Ubah kata sandi <small>(opsional)</small></h2>
  <p class="muted">Isi bagian ini hanya jika ingin mengganti kata sandi. Minimal 5 karakter.</p>
  <div class="form-grid">
   <div class="field"><label for="currentPassword">Kata sandi saat ini</label><input id="currentPassword" name="current_password" type="password" autocomplete="current-password"></div>
   <div class="field"><label for="newPassword">Kata sandi baru</label><input id="newPassword" name="new_password" type="password" autocomplete="new-password" minlength="5"></div>
   <div class="field"><label for="confirmPassword">Ulangi kata sandi baru</label><input id="confirmPassword" name="confirm_password" type="password" autocomplete="new-password" minlength="5"></div>
  </div>
  <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan perubahan</button><?php if($customer):?><a class="btn btn-soft" href="<?=url('buyer_orders.php')?>">Pesanan saya</a><?php endif;?></div>
 </form>
</section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
