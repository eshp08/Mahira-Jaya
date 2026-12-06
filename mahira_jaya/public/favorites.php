<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
require_storefront_schema();
require_customer();
$products=db()->query('SELECT p.id,p.name,p.description,p.image_url,p.unit,p.sell_price,p.stock,p.is_featured,c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 ORDER BY p.is_featured DESC,p.name ASC')->fetchAll();
page_title('Favorit saya');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="orders-hero favorites-hero"><div><p class="eyebrow">KOLEKSI PILIHAN ANDA</p><h1>Favorit saya <span class="hero-sparkle">♡</span></h1><p>Simpan produk yang Anda suka dan temukan lagi kapan saja.</p></div><a class="btn btn-primary" href="<?=url('shop.php')?>">Jelajahi produk <span aria-hidden="true">→</span></a></section>
<section class="favorites-content">
  <div class="favorites-heading"><h2>Produk tersimpan <span id="favoriteCount" class="cart-count">0</span></h2><p class="muted">Favorit tersimpan di perangkat ini.</p></div>
  <div id="favoriteProducts" class="shop-products favorites-products">
    <?php foreach($products as $product):?>
    <article class="glass product-card" data-product-id="<?=$product['id']?>" data-stock="<?=e($product['stock'])?>" hidden>
      <div class="product-photo"><button class="product-detail-trigger product-photo-trigger" type="button" aria-label="Lihat detail <?=e($product['name'])?>" data-product-detail><?php if($product['image_url']):?><img src="<?=e($product['image_url'])?>" alt="" loading="lazy" referrerpolicy="no-referrer"><?php else:?><span><?=e(mb_strtoupper(mb_substr($product['name'],0,1)))?></span><?php endif;?></button><?php if((int)$product['is_featured']):?><span class="product-badge">Pilihan toko</span><?php endif;?><button class="product-favorite" type="button" aria-label="Hapus <?=e($product['name'])?> dari favorit" aria-pressed="true" data-favorite="<?=$product['id']?>">♥</button></div>
      <div class="product-info"><small class="product-category"><?=e($product['category']??'Produk toko')?></small><h3><button class="product-detail-trigger product-title-trigger" type="button" data-product-detail><?=e($product['name'])?></button></h3><?php if($product['description']):?><p class="product-description"><?=e($product['description'])?></p><?php endif;?><div class="product-price"><?=money($product['sell_price'])?><small> / <?=e($product['unit'])?></small></div><div class="product-stock"><?=((float)$product['stock']>0)?'<span aria-hidden="true">●</span> Stok tersedia':'Stok habis'?></div><div class="product-action-row"><button class="btn btn-soft add-to-cart add-to-cart-icon" type="button" aria-label="Tambah <?=e($product['name'])?> ke keranjang" title="Tambah ke keranjang" data-id="<?=$product['id']?>" data-name="<?=e($product['name'])?>" data-price="<?=e($product['sell_price'])?>" data-stock="<?=e($product['stock'])?>" <?=$product['stock']<=0?'disabled':''?>><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L21 8H6"/><circle cx="10" cy="20" r="1.2"/><circle cx="18" cy="20" r="1.2"/></svg></button><button class="btn btn-primary buy-now" type="button" data-id="<?=$product['id']?>" data-name="<?=e($product['name'])?>" data-price="<?=e($product['sell_price'])?>" data-stock="<?=e($product['stock'])?>" data-cart-url="<?=e(url('cart.php'))?>" <?=$product['stock']<=0?'disabled':''?>>Pesan sekarang</button></div></div>
    </article>
    <?php endforeach;?>
    <div id="favoriteEmpty" class="glass card favorites-empty" hidden><div class="empty-order-icon">♡</div><h2>Belum ada produk favorit</h2><p class="muted">Tekan ikon hati pada produk untuk menyimpannya di sini.</p><a class="btn btn-primary" href="<?=url('shop.php')?>">Cari produk</a></div>
  </div>
</section>
<?php require dirname(__DIR__).'/app/views/product_detail_modal.php';?>
<script src="<?=url('assets/js/shop.js?v='.filemtime(__DIR__.'/assets/js/shop.js'))?>"></script>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
