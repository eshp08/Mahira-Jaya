<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
require_storefront_schema();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Metode tidak diizinkan.');}
require_post();require_customer();
$customer=current_customer();$pdo=db();
$name=trim((string)($_POST['customer_name']??''));$phone=trim((string)($_POST['customer_phone']??''));$address=trim((string)($_POST['delivery_address']??''));$note=trim((string)($_POST['customer_note']??''));$method=(string)($_POST['payment_method']??'cod');
$ids=$_POST['product_id']??[];$quantities=$_POST['quantity']??[];
$phoneDigits=preg_replace('/\D+/','',$phone);
if($name===''||mb_strlen($name)>120||!preg_match('/^[0-9+()\-\s]{8,30}$/',$phone)||strlen($phoneDigits)<8||strlen($phoneDigits)>15||$address===''||mb_strlen($address)>2000||mb_strlen($note)>1000||!in_array($method,['cod','transfer','qris'],true)){
 flash('error','Periksa kembali nama, nomor telepon, alamat, catatan, dan metode pembayaran.');go('cart.php');
}
if(!is_array($ids)||!is_array($quantities)||count($ids)<1||count($ids)>30){flash('error','Keranjang kosong atau jumlah jenis barang melewati batas.');go('cart.php');}
$items=[];
foreach($ids as $i=>$id){$productId=filter_var($id,FILTER_VALIDATE_INT);$quantity=filter_var($quantities[$i]??null,FILTER_VALIDATE_FLOAT);if($productId===false||$productId<1||$quantity===false||!is_finite((float)$quantity)||$quantity<=0||$quantity>100000||round((float)$quantity,3)!==(float)$quantity){flash('error','Jumlah barang harus lebih dari nol dan maksimal tiga angka desimal.');go('cart.php');}$items[$productId]=($items[$productId]??0)+(float)$quantity;}
ksort($items,SORT_NUMERIC);
try{
 $pdo->beginTransaction();$details=[];$total=0;$get=$pdo->prepare('SELECT id,name,buy_price,sell_price,stock,is_active FROM products WHERE id=? FOR UPDATE');
 foreach($items as $id=>$quantity){$get->execute([$id]);$product=$get->fetch();if(!$product||(int)$product['is_active']!==1)throw new RuntimeException('Salah satu produk tidak tersedia lagi.');if((float)$product['stock']<$quantity)throw new RuntimeException('Stok '.$product['name'].' tidak cukup. Stok tersedia: '.qty($product['stock']));$subtotal=round($quantity*(float)$product['sell_price'],2);$total+=$subtotal;$details[]=['product'=>$product,'quantity'=>$quantity,'subtotal'=>$subtotal];}
 $orderNo='WEB-'.date('Ymd-His').'-'.strtoupper(bin2hex(random_bytes(3)));
 $insert=$pdo->prepare('INSERT INTO store_orders(customer_id,order_no,customer_name,customer_phone,delivery_address,customer_note,payment_method,total) VALUES(?,?,?,?,?,?,?,?)');$insert->execute([$customer['id'],$orderNo,$name,$phone,$address,$note?:null,$method,$total]);$orderId=(int)$pdo->lastInsertId();
 $detailInsert=$pdo->prepare('INSERT INTO store_order_details(order_id,product_id,product_name,quantity,unit_price,cost_price,subtotal) VALUES(?,?,?,?,?,?,?)');
 $stockUpdate=$pdo->prepare('UPDATE products SET stock=stock-? WHERE id=? AND stock>=?');
 $movement=$pdo->prepare("INSERT INTO stock_movements(product_id,user_id,movement_type,quantity_change,stock_before,stock_after,reference_type,reference_id,reason) VALUES(?,NULL,'order',?,?,?,?,?,'Pesanan toko publik')");
 foreach($details as $item){$product=$item['product'];$quantity=$item['quantity'];$detailInsert->execute([$orderId,$product['id'],$product['name'],$quantity,$product['sell_price'],$product['buy_price'],$item['subtotal']]);$stockUpdate->execute([$quantity,$product['id'],$quantity]);if($stockUpdate->rowCount()!==1)throw new RuntimeException('Stok berubah saat pemesanan. Silakan coba kembali.');$movement->execute([$product['id'],-$quantity,$product['stock'],$product['stock']-$quantity,'store_order',$orderId]);}
 audit('create','store_order',$orderId,['order_no'=>$orderNo,'total'=>$total]);$pdo->commit();flash('order_number',$orderNo);go('shop.php');
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($e instanceof RuntimeException){flash('error',$e->getMessage());}else{error_log('Public order error: '.$e->getMessage());flash('error','Pesanan tidak dapat disimpan saat ini. Silakan coba kembali.');}go('cart.php');}
