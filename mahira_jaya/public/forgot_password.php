<?php
require_once dirname(__DIR__).'/app/bootstrap.php';require_password_reset_schema();
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_post();$email=mb_strtolower(trim((string)($_POST['email']??'')));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190){flash('error','Masukkan alamat email yang valid.');go('forgot_password.php');}
 try{$mailSettings=mail_settings();}
 catch(RuntimeException $e){error_log('Password reset email configuration error: '.$e->getMessage());flash('error','Layanan email reset belum siap. Hubungi pemilik toko untuk mengatur SMTP.');go('forgot_password.php');}
 $ip=(string)($_SERVER['REMOTE_ADDR']??'unknown');
 try{
  $pdo=db();$pdo->beginTransaction();
  $rate=$pdo->prepare('SELECT COUNT(*) FROM password_reset_requests WHERE ip_address=? AND created_at>=DATE_SUB(NOW(),INTERVAL 15 MINUTE)');$rate->execute([$ip]);
  if((int)$rate->fetchColumn()>=5){$pdo->rollBack();flash('error','Terlalu banyak permintaan. Silakan tunggu 15 menit sebelum mencoba kembali.');go('forgot_password.php');}
  $request=$pdo->prepare('INSERT INTO password_reset_requests(ip_address) VALUES(?)');$request->execute([$ip]);
  $pdo->exec('DELETE FROM password_reset_requests WHERE created_at<DATE_SUB(NOW(),INTERVAL 1 DAY)');
  $accounts=[];$buyers=$pdo->prepare('SELECT id,full_name,email FROM buyer_accounts WHERE email=? AND is_active=1');$buyers->execute([$email]);foreach($buyers as $account)$accounts[]=['type'=>'buyer']+$account;
  $staff=$pdo->prepare('SELECT id,full_name,email FROM users WHERE email=? AND is_active=1');$staff->execute([$email]);foreach($staff as $account)$accounts[]=['type'=>'staff']+$account;
  $pdo->exec('DELETE FROM password_reset_tokens WHERE expires_at<NOW() OR used_at IS NOT NULL');
  $save=$pdo->prepare('INSERT INTO password_reset_tokens(account_type,account_id,email,token_hash,expires_at) VALUES(?,?,?,?,DATE_ADD(NOW(),INTERVAL 1 HOUR))');
  $links=[];$hashes=[];
  foreach($accounts as $account){
   $token=bin2hex(random_bytes(32));$hash=hash('sha256',$token);$save->execute([$account['type'],$account['id'],$email,$hash]);$hashes[]=$hash;
   $resetUrl=url_for_reset($mailSettings['app_url'],$token);
   $links[]=($account['type']==='buyer'?'Akun pembeli':'Akun owner/operator').' ('.(string)$account['full_name'].'): '.$resetUrl;
  }
  $pdo->commit();
  if($links){
   $body="Kami menerima permintaan untuk mengatur ulang kata sandi akun Mahira Jaya.\r\n\r\n".implode("\r\n",$links)."\r\n\r\nSetiap tautan hanya dapat digunakan sekali dan kedaluwarsa dalam 1 jam. Jika Anda tidak meminta perubahan kata sandi, abaikan email ini.";
   try{send_smtp_email($email,'Atur ulang kata sandi · Mahira Jaya',$body);}
   catch(Throwable $e){$remove=$pdo->prepare('DELETE FROM password_reset_tokens WHERE token_hash=? AND used_at IS NULL');foreach($hashes as $hash)$remove->execute([$hash]);error_log('Password reset email delivery error: '.$e->getMessage());flash('error','Email reset belum dapat dikirim. Coba lagi nanti atau hubungi pemilik toko.');go('forgot_password.php');}
  }
  flash('success','Jika email tersebut terdaftar pada akun aktif, tautan reset akan dikirim. Periksa kotak masuk dan folder spam.');
 }catch(Throwable $e){
  if(isset($pdo)&&$pdo instanceof PDO&&$pdo->inTransaction())$pdo->rollBack();
  error_log('Password reset request error: '.$e->getMessage());flash('error','Permintaan reset belum dapat diproses. Silakan coba kembali nanti.');
 }
 go('forgot_password.php');
}

function url_for_reset(string $configuredBase,string $token): string {
 if($configuredBase!==''){
  $parts=parse_url($configuredBase);
  if($parts===false||!in_array($parts['scheme']??'',['http','https'],true)||empty($parts['host'])||isset($parts['user'])||isset($parts['pass'])||isset($parts['query'])||isset($parts['fragment'])||isset($parts['port'])&&($parts['port']<1||$parts['port']>65535))throw new RuntimeException('MAHIRA_APP_URL tidak valid.');
  $base=rtrim($configuredBase,'/');
 }else{
  $host=(string)($_SERVER['HTTP_HOST']??'');
  if(!preg_match('/\A([a-zA-Z0-9.-]+|\[[0-9a-fA-F:]+\])(?::([0-9]{1,5}))?\z/',$host,$parts))throw new RuntimeException('Nama host pada tautan reset tidak valid.');
  $hostname=strtolower(trim($parts[1],'[]'));
  $isLocal=$hostname==='localhost'||preg_match('/\A[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\z/',$hostname)===1;
  if(filter_var($hostname,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4)){
   $ip=unpack('N',inet_pton($hostname))[1];$isLocal=$ip===2130706433||($ip>=167772160&&$ip<=184549375)||($ip>=2886729728&&$ip<=2887778303)||($ip>=3232235520&&$ip<=3232301055);
  }
  if(!$isLocal||isset($parts[2])&&((int)$parts[2]<1||(int)$parts[2]>65535))throw new RuntimeException('Host reset harus localhost atau jaringan lokal.');
  $scheme=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http';$base=$scheme.'://'.$host.rtrim(url(''),'/');
 }
 return $base.'/reset_password.php?token='.rawurlencode($token);
}

page_title('Lupa kata sandi');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="account-page account-page-reset">
 <div class="account-aside"><div class="account-orbit"><span>✦</span><i>↻</i><b>♡</b></div><p class="eyebrow">BANTUAN AKUN</p><h1>Kita bantu kamu masuk lagi.</h1><p>Masukkan email akun pembeli atau staf. Kami akan mengirim tautan reset yang aman dan hanya berlaku sebentar.</p><a class="account-back-link" href="<?=url('shop.php')?>">← Kembali ke toko</a></div>
 <div class="glass account-card"><div class="account-card-icon">↻</div><p class="eyebrow">RESET KATA SANDI</p><h2>Lupa kata sandi?</h2><p class="muted">Tautan reset berlaku satu jam dan hanya bisa digunakan sekali.</p>
  <form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label for="email">Email akun</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="190" value="<?=e($_POST['email']??'')?>" placeholder="nama@email.com"></div><button class="btn btn-primary account-submit">Kirim tautan reset <span aria-hidden="true">→</span></button></form>
  <p class="account-switch"><a href="<?=url('buyer_login.php')?>">Kembali ke halaman masuk</a></p>
 </div>
</section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
