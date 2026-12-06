<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
require_storefront_schema();
$pdo=db();$settings=store_settings();
$q=trim((string)($_GET['q']??''));$category=(int)($_GET['category']??0);
$sort=(string)($_GET['sort']??'featured');$sorts=['featured'=>'p.is_featured DESC,p.name ASC','price_low'=>'p.sell_price ASC,p.name ASC','price_high'=>'p.sell_price DESC,p.name ASC','newest'=>'p.created_at DESC'];
if(!isset($sorts[$sort]))$sort='featured';
$page=max(1,(int)($_GET['page']??1));$limit=24;$offset=($page-1)*$limit;
$where=['p.is_active=1'];$params=[];
if($q!==''){$where[]='(p.name LIKE ? OR p.code LIKE ? OR p.description LIKE ?)';$term='%'.$q.'%';array_push($params,$term,$term,$term);}
if($category>0){$where[]='p.category_id=?';$params[]=$category;}
$whereSql=implode(' AND ',$where);
$count=$pdo->prepare("SELECT COUNT(*) FROM products p WHERE $whereSql");$count->execute($params);$total=(int)$count->fetchColumn();
$list=$pdo->prepare("SELECT p.id,p.code,p.name,p.description,p.image_url,p.unit,p.sell_price,p.stock,p.is_featured,c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE $whereSql ORDER BY {$sorts[$sort]} LIMIT $limit OFFSET $offset");$list->execute($params);$products=$list->fetchAll();
$categories=$pdo->query('SELECT DISTINCT c.id,c.name FROM categories c JOIN products p ON p.category_id=c.id WHERE p.is_active=1 ORDER BY c.name')->fetchAll();
$pages=max(1,(int)ceil($total/$limit));$orderNumber=flash('order_number');
page_title('Belanja');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="shop-announcement"><span aria-hidden="true">✦</span><?=e($settings['store_announcement']??'Selamat datang di toko kami')?><span aria-hidden="true">✦</span></section>
<section class="shop-hero">
  <div class="shop-hero-copy"><p class="eyebrow"><span class="shop-live-dot"></span> TOKO RESMI · <?=e($settings['store_name']??APP_NAME)?></p><h1><?=e($settings['store_hero_title']??'Belanja pilihan terbaik, langsung dari toko kami')?></h1><p><?=nl2br(e($settings['store_hero_text']??'Temukan produk favorit Anda dengan mudah dan nyaman.'))?></p><a class="shop-hero-cta" href="#produk">Mulai jelajahi <span aria-hidden="true">→</span></a><div class="shop-trust-row"><span>✓ Produk pilihan toko</span><span>✓ Checkout aman</span><span>✓ Pesanan mudah dilacak</span></div></div>
  <div class="shop-hero-art" aria-hidden="true"><div class="hero-product-card"><span class="hero-product-icon">✿</span><small>PILIHAN HARI INI</small><strong>Temukan<br>favoritmu.</strong><span class="hero-product-spark">✦</span></div><i class="hero-orbit hero-orbit-one"></i><i class="hero-orbit hero-orbit-two"></i><span class="hero-float-tag">Belanja nyaman ♡</span></div>
</section>
<?php if($orderNumber):?><section class="alert success shop-order-success"><strong>Pesanan berhasil dibuat!</strong> Nomor pesanan Anda <strong><?=e($orderNumber)?></strong>. Owner toko akan menghubungi Anda untuk konfirmasi.</section><?php endif;?>
<section class="shop-discovery" aria-label="Jelajahi kategori">
 <div class="shop-discovery-heading"><div><p class="eyebrow">TEMUKAN YANG KAMU CARI</p><h2>Jelajahi kategori</h2></div><a href="#produk">Lihat semua produk <span aria-hidden="true">→</span></a></div>
 <div class="shop-category-list">
  <a class="shop-category-chip <?=$category===0?'is-active':''?>" href="<?=url('shop.php'.($q!==''?'?'.http_build_query(['q'=>$q]):''))?>"><span class="category-icon">✦</span><span>Semua</span></a>
  <?php foreach($categories as $index=>$c):?><a class="shop-category-chip <?=$category===(int)$c['id']?'is-active':''?>" href="<?=url('shop.php?'.http_build_query(['category'=>$c['id'],'q'=>$q,'sort'=>$sort]))?>"><span class="category-icon"><?=['✿','◇','☼','❋','♡','✧'][$index%6]?></span><span><?=e($c['name'])?></span></a><?php endforeach;?>
 </div>
</section>
<section id="produk" class="shop-layout shop-catalog-only">
  <div class="shop-catalog">
    <div class="shop-section-heading"><div><p class="eyebrow"><?=($q!==''||$category>0)?'HASIL PENCARIAN':'PILIHAN TOKO'?></p><h2><?=($q!==''||$category>0)?'Produk yang cocok':'Rekomendasi untukmu'?></h2><p class="muted"><?=number_format($total)?> produk ditemukan</p></div></div>
    <form class="shop-filters" method="get">
      <?php if($q!==''):?><input type="hidden" name="q" value="<?=e($q)?>"><?php endif;?>
      <label><span class="sr-only">Kategori</span><select name="category" onchange="this.form.submit()"><option value="0">Semua kategori</option><?php foreach($categories as $c):?><option value="<?=$c['id']?>" <?=$category===(int)$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select></label>
      <label><span class="sr-only">Urutkan produk</span><select name="sort" onchange="this.form.submit()"><option value="featured" <?=$sort==='featured'?'selected':''?>>Pilihan toko</option><option value="price_low" <?=$sort==='price_low'?'selected':''?>>Harga terendah</option><option value="price_high" <?=$sort==='price_high'?'selected':''?>>Harga tertinggi</option><option value="newest" <?=$sort==='newest'?'selected':''?>>Terbaru</option></select></label>
    </form>
    <div class="shop-products">
      <?php if(!$products):?><div class="glass card shop-empty"><strong>Produk belum ditemukan</strong><p class="muted">Coba kata kunci atau kategori lain.</p></div><?php else:foreach($products as $p):?>
      <article class="glass product-card" data-product-id="<?=$p['id']?>" data-stock="<?=e($p['stock'])?>">
        <div class="product-photo"><button class="product-detail-trigger product-photo-trigger" type="button" aria-label="Lihat detail <?=e($p['name'])?>" data-product-detail><?php if($p['image_url']):?><img src="<?=e($p['image_url'])?>" alt="" loading="lazy" referrerpolicy="no-referrer"><?php else:?><span><?=e(mb_strtoupper(mb_substr($p['name'],0,1)))?></span><?php endif;?></button><?php if((int)$p['is_featured']):?><span class="product-badge">Pilihan toko</span><?php endif;?><button class="product-favorite" type="button" aria-label="Simpan <?=e($p['name'])?> ke favorit" aria-pressed="false" data-favorite="<?=$p['id']?>">♡</button></div>
        <div class="product-info"><small class="product-category"><?=e($p['category']??'Produk toko')?></small><h3><button class="product-detail-trigger product-title-trigger" type="button" data-product-detail><?=e($p['name'])?></button></h3><?php if($p['description']):?><p class="product-description"><?=e($p['description'])?></p><?php endif;?><div class="product-price"><?=money($p['sell_price'])?><small> / <?=e($p['unit'])?></small></div><div class="product-stock"><?=((float)$p['stock']>0)?'<span aria-hidden="true">●</span> Stok tersedia':'Stok habis'?></div><div class="product-action-row"><button class="btn btn-soft add-to-cart add-to-cart-icon" type="button" aria-label="Tambah <?=e($p['name'])?> ke keranjang" title="Tambah ke keranjang" data-id="<?=$p['id']?>" data-name="<?=e($p['name'])?>" data-price="<?=e($p['sell_price'])?>" data-stock="<?=e($p['stock'])?>" <?=$p['stock']<=0?'disabled':''?>><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L21 8H6"/><circle cx="10" cy="20" r="1.2"/><circle cx="18" cy="20" r="1.2"/></svg></button><button class="btn btn-primary buy-now" type="button" data-id="<?=$p['id']?>" data-name="<?=e($p['name'])?>" data-price="<?=e($p['sell_price'])?>" data-stock="<?=e($p['stock'])?>" data-cart-url="<?=e(url('cart.php'))?>" <?=$p['stock']<=0?'disabled':''?>>Pesan sekarang</button></div></div>
      </article>
      <?php endforeach;endif;?>
    </div>
    <?php if($pages>1):?><nav class="shop-pagination" aria-label="Halaman produk"><?php if($page>1):?><a class="btn btn-soft" href="<?=url('shop.php?'.http_build_query(['q'=>$q,'category'=>$category,'sort'=>$sort,'page'=>$page-1]))?>">← Sebelumnya</a><?php endif;?><span>Halaman <?=$page?> dari <?=$pages?></span><?php if($page<$pages):?><a class="btn btn-soft" href="<?=url('shop.php?'.http_build_query(['q'=>$q,'category'=>$category,'sort'=>$sort,'page'=>$page+1]))?>">Berikutnya →</a><?php endif;?></nav><?php endif;?>
  </div>
</section>
<?php require dirname(__DIR__).'/app/views/product_detail_modal.php';?>
<script src="<?=url('assets/js/shop.js?v='.filemtime(__DIR__.'/assets/js/shop.js'))?>"></script>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
