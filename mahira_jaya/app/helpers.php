<?php
declare(strict_types=1);
function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path=''): string { return BASE_URL . ($path ? '/'.ltrim($path,'/') : '/'); }
function go(string $path): never { header('Location: '.url($path)); exit; }
function csrf_token(): string { if(empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function csrf_check(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['_csrf']??'', (string)($_POST['csrf_token']??''))) { http_response_code(400); exit('Token keamanan tidak valid. Muat ulang halaman.'); } }
function flash(string $type, ?string $message=null): ?string { if($message!==null){$_SESSION['_flash'][$type]=$message;return null;} $m=$_SESSION['_flash'][$type]??null; unset($_SESSION['_flash'][$type]); return $m; }
function money($v): string { return 'Rp'.number_format((float)$v,0,',','.'); }
function parse_idr_input(string $value): float|false {
 $value=trim(preg_replace('/^Rp\s*/i','',trim($value))??'');
 if(preg_match('/\A\d{1,3}(?:\.\d{3})+(?:,\d{1,2})?\z/',$value)){
  $normalized=str_replace('.','',$value);
  $normalized=str_replace(',','.',$normalized);
 }elseif(preg_match('/\A\d+(?:[,.]\d{1,2})?\z/',$value)){
  $normalized=str_replace(',','.',$value);
 }else return false;
 $amount=(float)$normalized;
 return is_finite($amount)&&$amount<=999999999999.99?$amount:false;
}
function idr_input_value($value): string {
 $amount=(float)$value;
 $decimals=round($amount,2)===round($amount)?0:2;
 return number_format($amount,$decimals,',','.');
}
function qty($v): string { return rtrim(rtrim(number_format((float)$v,3,',','.'),'0'),','); }
function audit(string $action,string $entity,?int $id=null,array $details=[]): void {
 $u=current_user();
 $st=db()->prepare('INSERT INTO audit_logs(user_id,action,entity_type,entity_id,details,ip_address) VALUES(?,?,?,?,?,?)');
 $st->execute([$u['id']??null,$action,$entity,$id,json_encode($details,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),$_SERVER['REMOTE_ADDR']??null]);
}
function require_post(): void { if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Metode tidak diizinkan.');} csrf_check(); }
function store_product_image(array $file): ?string {
 if(($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return null;
 if(($file['error']??UPLOAD_ERR_OK)!==UPLOAD_ERR_OK)throw new RuntimeException('Foto gagal diunggah. Silakan pilih ulang gambar.');
 $temporary=(string)($file['tmp_name']??'');$size=(int)($file['size']??0);
 if($temporary===''||!is_uploaded_file($temporary)||$size<1||$size>5*1024*1024)throw new RuntimeException('Ukuran foto maksimal 5 MB.');
 $imageInfo=@getimagesize($temporary);$finfo=finfo_open(FILEINFO_MIME_TYPE);$mime=$finfo?finfo_file($finfo,$temporary):false;if($finfo)finfo_close($finfo);
 $extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 if(!$imageInfo||!isset($extensions[$mime])||($imageInfo['mime']??'')!==$mime||$imageInfo[0]<1||$imageInfo[1]<1||$imageInfo[0]>10000||$imageInfo[1]>10000||$imageInfo[0]*$imageInfo[1]>20000000)throw new RuntimeException('Format foto harus JPG, PNG, atau WebP yang valid (maksimal 20 megapiksel).');
 $directory=dirname(__DIR__).'/public/uploads/products';
 if(!is_dir($directory)&&!mkdir($directory,0755,true)&&!is_dir($directory))throw new RuntimeException('Folder penyimpanan foto tidak dapat disiapkan.');
 $filename=bin2hex(random_bytes(16)).'.'.$extensions[$mime];$destination=$directory.'/'.$filename;
 if(!move_uploaded_file($temporary,$destination))throw new RuntimeException('Foto gagal disimpan. Periksa izin folder upload.');
 return BASE_URL.'/uploads/products/'.$filename;
}
function delete_product_image(?string $imageUrl): void {
 $prefix=BASE_URL.'/uploads/products/';
 if($imageUrl===null||!str_starts_with($imageUrl,$prefix))return;
 $filename=substr($imageUrl,strlen($prefix));
 if(!preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/',$filename))return;
 $path=dirname(__DIR__).'/public/uploads/products/'.$filename;
 if(is_file($path)&&!unlink($path))error_log('Unable to remove replaced product image: '.$path);
}
function store_profile_image(array $file): string {
 if(($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)throw new RuntimeException('Pilih foto profil terlebih dahulu.');
 if(($file['error']??UPLOAD_ERR_OK)!==UPLOAD_ERR_OK)throw new RuntimeException('Foto gagal diunggah. Silakan pilih ulang gambar.');
 $temporary=(string)($file['tmp_name']??'');$size=(int)($file['size']??0);
 if($temporary===''||!is_uploaded_file($temporary)||$size<1||$size>5*1024*1024)throw new RuntimeException('Ukuran foto profil maksimal 5 MB.');
 $imageInfo=@getimagesize($temporary);$finfo=finfo_open(FILEINFO_MIME_TYPE);$mime=$finfo?finfo_file($finfo,$temporary):false;if($finfo)finfo_close($finfo);
 $extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 if(!$imageInfo||!isset($extensions[$mime])||($imageInfo['mime']??'')!==$mime||$imageInfo[0]<1||$imageInfo[1]<1||$imageInfo[0]>10000||$imageInfo[1]>10000||$imageInfo[0]*$imageInfo[1]>20000000)throw new RuntimeException('Foto profil harus berupa JPG, PNG, atau WebP yang valid (maksimal 20 megapiksel).');
 $directory=dirname(__DIR__).'/public/uploads/profiles';
 if(!is_dir($directory)&&!mkdir($directory,0755,true)&&!is_dir($directory))throw new RuntimeException('Folder penyimpanan foto profil tidak dapat disiapkan.');
 $filename=bin2hex(random_bytes(16)).'.'.$extensions[$mime];$destination=$directory.'/'.$filename;
 if(!move_uploaded_file($temporary,$destination))throw new RuntimeException('Foto profil gagal disimpan. Periksa izin folder upload.');
 return BASE_URL.'/uploads/profiles/'.$filename;
}
function delete_profile_image(?string $imageUrl): void {
 $prefix=BASE_URL.'/uploads/profiles/';
 if($imageUrl===null||!str_starts_with($imageUrl,$prefix))return;
 $filename=substr($imageUrl,strlen($prefix));
 if(!preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/',$filename))return;
 $path=dirname(__DIR__).'/public/uploads/profiles/'.$filename;
 if(is_file($path)&&!unlink($path))error_log('Unable to remove replaced profile image: '.$path);
}
function valid_date(string $d): bool { $x=DateTime::createFromFormat('Y-m-d',$d); return $x && $x->format('Y-m-d')===$d; }
function date_filters(): array {
 $from=(string)($_GET['from']??date('Y-m-01')); $to=(string)($_GET['to']??date('Y-m-d'));
 if(!valid_date($from))$from=date('Y-m-01'); if(!valid_date($to))$to=date('Y-m-d');
 return [$from,$to];
}
function page_title(string $title): void { $GLOBALS['page_title']=$title; }
function store_settings(): array {
 static $settings=null;
 if($settings===null){
  $settings=db()->query('SELECT setting_key,setting_value FROM app_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
 }
 return $settings;
}
function store_menu_definitions(): array {
 return [
  'primary'=>[
   'dashboard'=>['label'=>'Dashboard','path'=>'index.php','icon'=>'<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>'],
   'products'=>['label'=>'Barang','path'=>'products.php','icon'=>'<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>'],
   'sale'=>['label'=>'Penjualan','path'=>'sale.php','icon'=>'<path d="M12 5v14M5 12h14"/>'],
   'purchase'=>['label'=>'Kulakan','path'=>'purchase.php','icon'=>'<path d="M12 19V5m-7 7 7-7 7 7"/>','overflow'=>true],
   'stock'=>['label'=>'Persediaan','path'=>'stock.php','icon'=>'<path d="M4 6h16M4 12h16M4 18h16M7 4v4m10-4v4M7 10v4m10-4v4M7 16v4m10-4v4"/>'],
   'reports'=>['label'=>'Laporan','path'=>'reports.php','icon'=>'<path d="M4 19V5m0 14h17M8 15l4-4 3 2 5-6"/>','overflow'=>true],
   'profile'=>['label'=>'Profil','path'=>'profile.php','icon'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>','overflow'=>true],
   'shop'=>['label'=>'Toko publik','path'=>'shop.php','icon'=>'<path d="M3 10h18l-1.5-6h-15zM5 10v10h14V10M9 20v-6h6v6"/>','external'=>true,'overflow'=>true],
  ],
  'more'=>[
   'orders'=>['label'=>'Pesanan online','path'=>'orders.php','owner'=>true],
   'store_settings'=>['label'=>'Tampilan toko','path'=>'store_settings.php','owner'=>true],
   'users'=>['label'=>'Pengguna','path'=>'users.php','owner'=>true],
   'audit'=>['label'=>'Audit','path'=>'audit.php','owner'=>true],
  ],
  'customer'=>[
   'shop'=>['label'=>'Belanja','path'=>'shop.php','icon'=>'<path d="M3 10h18l-1.5-6h-15zM5 10v10h14V10M9 20v-6h6v6"/>'],
   'favorites'=>['label'=>'Favorit','path'=>'favorites.php','icon'=>'<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/>'],
   'cart'=>['label'=>'Keranjang','path'=>'cart.php','icon'=>'<path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>'],
   'orders'=>['label'=>'Pesanan','path'=>'buyer_orders.php','icon'=>'<path d="M7 4h13v17H7zM4 7v14h13M10 9h7m-7 4h7m-7 4h4"/>'],
   'help'=>['label'=>'Bantuan','path'=>'buyer_help.php','icon'=>'<circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.5 1.5c-1.2 1.3-2.1 1.7-2.1 3.5M12 17.5v.1"/>','overflow'=>true],
   'profile'=>['label'=>'Profil','path'=>'profile.php','icon'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>','overflow'=>true],
  ],
 ];
}
function store_menu_configuration(): array {
 $definitions=store_menu_definitions();
 $saved=json_decode((string)(store_settings()['store_menu_config']??''),true);
 if(!is_array($saved))$saved=[];
 $configuration=[];
 foreach($definitions as $group=>$items){
  $entries=[];
  foreach($items as $id=>$item){
   $value=is_array($saved[$group][$id]??null)?$saved[$group][$id]:[];
   $label=trim((string)($value['label']??$item['label']));
   $order=filter_var($value['order']??null,FILTER_VALIDATE_INT);
   $entries[$id]=[
    'label'=>$label!==''&&mb_strlen($label)<=32?$label:$item['label'],
    'visible'=>array_key_exists('visible',$value)?(bool)$value['visible']:true,
    'order'=>$order!==false&&$order!==null&&$order>=0&&$order<=99?$order:count($entries)*10,
   ];
  }
  uasort($entries,static fn(array $left,array $right): int=>$left['order']<=>$right['order']);
  $configuration[$group]=$entries;
 }
 return $configuration;
}
function store_menu_style(): string {
 $style=(string)(store_settings()['store_menu_style']??'standard');
 return in_array($style,['standard','pill','underline'],true)?$style:'standard';
}
function require_storefront_schema(): void {
 $tables=db()->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name IN ('store_orders','store_order_details','buyer_accounts')")->fetchColumn();
 $columns=db()->query("SELECT table_name,column_name,is_nullable,column_type FROM information_schema.columns WHERE table_schema=DATABASE() AND ((table_name='products' AND column_name IN ('description','image_url','is_featured')) OR (table_name='store_order_details' AND column_name='cost_price') OR (table_name='store_orders' AND column_name='customer_id') OR (table_name='stock_movements' AND column_name IN ('user_id','movement_type')) )")->fetchAll();
 $found=[];foreach($columns as $column)$found[$column['table_name'].'.'.$column['column_name']]=$column;
 $ready=(int)$tables===3&&count($found)===7&&($found['stock_movements.user_id']['is_nullable']??'')==='YES'&&str_contains($found['stock_movements.movement_type']['column_type']??'','order_cancel');
 if(!$ready){http_response_code(503);exit('Fitur akun dan toko publik belum aktif pada database ini. Backup database, lalu impor database/storefront_upgrade.sql dan database/buyer_accounts_upgrade.sql satu kali melalui phpMyAdmin. Petunjuk tersedia di README.md.');}
}
function require_password_reset_schema(): void {
 $tables=(int)db()->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name IN ('password_reset_tokens','password_reset_requests')")->fetchColumn();
 $staffEmail=(int)db()->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='email'")->fetchColumn();
 if($tables!==2||$staffEmail!==1){http_response_code(503);exit('Fitur lupa kata sandi belum aktif. Backup database, lalu impor database/password_reset_upgrade.sql satu kali melalui phpMyAdmin. Petunjuk tersedia di README.md.');}
}
