<?php
$title = $GLOBALS['page_title'] ?? APP_NAME;
$user = current_user();
$customer = current_customer();
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$publicPage = in_array($currentPage,['shop.php','cart.php','favorites.php','buyer_help.php','buyer_login.php','buyer_register.php','buyer_logout.php','buyer_orders.php','forgot_password.php','reset_password.php'],true)||(!$user&&in_array($currentPage,['index.php','profile.php'],true));
$settings = store_settings();
$storeName = $settings['store_name'] ?? APP_NAME;
$storeTagline = $settings['store_tagline'] ?? 'Operasional toko';
$accent = $settings['store_accent'] ?? '#4b78c8';
$menuConfiguration = store_menu_configuration();
$menuStyle = store_menu_style();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> · <?=e($storeName)?></title>
<style>:root,:root[data-theme=dark]{--accent:<?=e($accent)?>;--accent-strong:color-mix(in srgb, <?=e($accent)?> 78%, #15243b);--accent-soft:color-mix(in srgb, <?=e($accent)?> 14%, transparent)}</style>
<link rel="stylesheet" href="<?=url('assets/css/app.css?v='.filemtime(dirname(__DIR__,2).'/public/assets/css/app.css'))?>">
<script>document.documentElement.dataset.theme=localStorage.getItem('mahira-theme')||'light';</script>
</head>
<body class="<?=$publicPage?'public-store-page':''?>">
<header class="topbar glass <?=$currentPage==='shop.php'?'marketplace-topbar':''?> menu-style-<?=e($menuStyle)?>">
  <a class="brand" href="<?=url($publicPage||!$user?'shop.php':'index.php')?>">
    <span class="logo" aria-hidden="true"><img class="brand-mark-light" src="<?=url('assets/images/brand-light.jpg')?>" alt=""><img class="brand-mark-dark" src="<?=url('assets/images/brand-dark.jpg')?>" alt=""></span>
    <span class="brand-name"><strong><?=e($storeName)?></strong><small><?=e($storeTagline)?></small></span>
  </a>
  <?php if($currentPage==='shop.php'):?>
  <form class="marketplace-search" method="get" action="<?=url('shop.php')?>" role="search">
    <label class="sr-only" for="marketplaceSearch">Cari di <?=e($storeName)?></label>
    <input id="marketplaceSearch" type="search" name="q" value="<?=e($q??'')?>" placeholder="Cari produk, merek, dan lainnya...">
    <?php if(!empty($category)):?><input type="hidden" name="category" value="<?=e($category)?>"><?php endif;?>
    <?php if(!empty($sort)&&$sort!=='featured'):?><input type="hidden" name="sort" value="<?=e($sort)?>"><?php endif;?>
    <button type="submit" aria-label="Cari produk"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><span>Cari</span></button>
  </form>
  <?php endif;?>
  <div class="top-actions <?=$user&&!$publicPage?'top-actions-staff':''?>">
    <?php if(in_array($currentPage,['shop.php','cart.php'],true)&&!$customer&&($menuConfiguration['customer']['cart']['visible']??true)):?><a class="marketplace-cart-link" href="<?=url('cart.php')?>" aria-label="Buka halaman keranjang" <?=$currentPage==='cart.php'?'aria-current="page"':''?>> <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg><span><?=e($menuConfiguration['customer']['cart']['label'])?></span><b data-cart-count>0</b></a><?php endif;?>
    <?php if($user&&!$publicPage): ?>
      <a class="user-tag profile-user-tag" href="<?=url('profile.php')?>" aria-label="Buka profil akun staf">
        <span class="user-avatar"><?php if(!empty($user['profile_photo_url'])):?><img src="<?=e($user['profile_photo_url'])?>" alt=""><?php else:?><?=e(mb_strtoupper(mb_substr((string)$user['full_name'],0,1)))?><?php endif;?></span>
        <span class="user-details"><strong><?=e($user['full_name'])?></strong><small><?=e(strtoupper($user['role']))?></small></span>
      </a>
      <form method="post" action="<?=url('logout.php')?>" class="inline">
        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
        <button class="btn btn-logout" type="submit" aria-label="Keluar dari akun">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
          <span>Keluar</span>
        </button>
      </form>
    <?php elseif($customer): ?>
      <?php foreach($menuConfiguration['customer'] as $menuId=>$menu):if(!$menu['visible']||!in_array($menuId,['cart','favorites','orders'],true))continue;$definition=store_menu_definitions()['customer'][$menuId];?><a class="btn btn-soft menu-action-link customer-top-nav-link <?=$menuId==='cart'?'marketplace-cart-link':''?>" href="<?=url($definition['path'])?>" <?=$currentPage===$definition['path']?'aria-current="page"':''?>><?php if(in_array($menuId,['cart','favorites'],true)):?><svg viewBox="0 0 24 24" aria-hidden="true"><?= $definition['icon'] ?></svg><?php endif;?><span><?=e($menu['label'])?></span><?php if($menuId==='cart'):?><b data-cart-count>0</b><?php endif;?></a><?php endforeach;?>
      <a class="user-tag profile-user-tag customer-profile-photo-link" href="<?=url('profile.php')?>" aria-label="Buka profil pembeli"><span class="user-avatar"><?php if(!empty($customer['profile_photo_url'])):?><img src="<?=e($customer['profile_photo_url'])?>" alt=""><?php else:?><?=e(mb_strtoupper(mb_substr((string)$customer['full_name'],0,1)))?><?php endif;?></span></a>
      <form method="post" action="<?=url('buyer_logout.php')?>" class="inline"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="btn btn-soft btn-small" type="submit">Keluar</button></form>
    <?php elseif($user): ?>
      <a class="btn btn-soft marketplace-profile-link" href="<?=url('profile.php')?>" aria-label="Buka profil staf"><?php if(!empty($user['profile_photo_url'])):?><img src="<?=e($user['profile_photo_url'])?>" alt=""><?php else:?><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><?php endif;?><span>Profil</span></a>
      <a class="btn btn-soft" href="<?=url('index.php')?>">Panel operasional</a>
    <?php elseif($publicPage): ?>
      <?php if(in_array($currentPage,['shop.php','cart.php','buyer_login.php','buyer_register.php','buyer_logout.php','buyer_orders.php','forgot_password.php','reset_password.php'],true)):?>
        <a class="btn btn-soft" href="<?=url('buyer_login.php')?>">Masuk</a>
        <a class="btn btn-primary" href="<?=url('buyer_register.php')?>">Daftar</a>
      <?php endif;?>
    <?php endif; ?>
  </div>
</header>
<?php if($customer):
$customerMenuDefinitions=store_menu_definitions()['customer'];
$customerOverflowPaths=[];
foreach($menuConfiguration['customer'] as $menuId=>$menu){if($menu['visible']&&!empty($customerMenuDefinitions[$menuId]['overflow']))$customerOverflowPaths[]=$customerMenuDefinitions[$menuId]['path'];}
?>
<nav class="nav buyer-nav glass menu-style-<?=e($menuStyle)?>" aria-label="Navigasi pembeli">
  <?php foreach($menuConfiguration['customer'] as $menuId=>$menu):if(!$menu['visible']||!empty($customerMenuDefinitions[$menuId]['overflow']))continue;$definition=$customerMenuDefinitions[$menuId];?>
  <a class="nav-item customer-nav-item" href="<?=url($definition['path'])?>" <?=$currentPage===$definition['path']?'aria-current="page"':''?>>
    <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><?= $definition['icon'] ?></svg>
    <span><?=e($menu['label'])?></span>
    <?php if($menuId==='cart'):?><b class="customer-nav-count" data-cart-count>0</b><?php endif;?>
  </a>
  <?php endforeach;?>
  <?php if(array_filter($menuConfiguration['customer'],static fn(array $item,string $id): bool=>$item['visible']&&!empty($customerMenuDefinitions[$id]['overflow']),ARRAY_FILTER_USE_BOTH)):?>
  <button id="navMoreToggle" class="nav-item nav-more-toggle <?=in_array($currentPage,$customerOverflowPaths,true)?'has-current':''?>" type="button" aria-label="Buka menu lainnya" aria-expanded="false" aria-controls="navMoreMenu">
    <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></svg><span class="more-label">Lainnya</span>
  </button>
  <?php endif;?>
</nav>
<?php if(array_filter($menuConfiguration['customer'],static fn(array $item,string $id): bool=>$item['visible']&&!empty($customerMenuDefinitions[$id]['overflow']),ARRAY_FILTER_USE_BOTH)):?>
<div id="navMoreMenu" class="nav-popover buyer-nav-popover" aria-label="Menu pembeli lainnya" hidden>
  <?php foreach($menuConfiguration['customer'] as $menuId=>$menu):if(!$menu['visible']||empty($customerMenuDefinitions[$menuId]['overflow']))continue;$definition=$customerMenuDefinitions[$menuId];?>
  <a class="nav-mobile-only" href="<?=url($definition['path'])?>" <?=$currentPage===$definition['path']?'aria-current="page"':''?>><span><?=e($menu['label'])?></span><span aria-hidden="true">›</span></a>
  <?php endforeach;?>
  <button class="nav-mobile-only nav-popover-theme theme-toggle" type="button" data-theme-toggle aria-label="Ganti tema">
    <span>Tema</span><span class="theme-label">Gelap</span>
  </button>
</div>
<?php endif;?>
<?php endif;?>
<?php if($user&&!$publicPage):
$menuDefinitions=store_menu_definitions();
$primaryMenu=array_filter($menuConfiguration['primary'],static fn(array $item,string $id): bool=>$item['visible']&&(!isset($menuDefinitions['primary'][$id]['owner'])||$user['role']==='owner'),ARRAY_FILTER_USE_BOTH);
$moreMenu=array_filter($menuConfiguration['more'],static fn(array $item,string $id): bool=>$item['visible']&&(!isset($menuDefinitions['more'][$id]['owner'])||$user['role']==='owner'),ARRAY_FILTER_USE_BOTH);
$hasOverflow=(bool)array_filter($primaryMenu,static fn(array $item,string $id): bool=>!empty($menuDefinitions['primary'][$id]['overflow']),ARRAY_FILTER_USE_BOTH);
$morePagePaths=array_column(array_intersect_key($menuDefinitions['more'],$moreMenu),'path');
$overflowPagePaths=array_column(array_intersect_key($menuDefinitions['primary'],$primaryMenu),'path');
$menuPopupPagePaths=array_merge($morePagePaths,array_intersect($overflowPagePaths,array_column(array_filter($menuDefinitions['primary'],static fn(array $item): bool=>!empty($item['overflow'])),'path')));
?>
<nav class="nav glass <?=e($user['role'])?> menu-style-<?=e($menuStyle)?>" aria-label="Navigasi utama">
  <?php foreach($primaryMenu as $id=>$item):$definition=$menuDefinitions['primary'][$id];$classes=['nav-item'];if(in_array($id,['purchase','reports'],true))$classes[]='nav-optional';if(!empty($definition['overflow']))$classes[]='nav-desktop-only';if(in_array($id,['profile','shop'],true))$classes[]='nav-store-link';?><a class="<?=e(implode(' ',$classes))?>" href="<?=url($definition['path'])?>" <?=$currentPage===$definition['path']?'aria-current="page"':''?>><svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><?= $definition['icon'] ?></svg><span><?=e($item['label'])?></span><?php if(!empty($definition['external'])):?><span aria-hidden="true">↗</span><?php endif;?></a><?php endforeach;?>
  <?php if($hasOverflow||$moreMenu):?><button id="navMoreToggle" class="nav-item nav-more-toggle <?=in_array($currentPage,$menuPopupPagePaths,true)?'has-current':''?>" type="button" aria-label="Buka menu lainnya" aria-expanded="false" aria-controls="navMoreMenu">
    <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></svg><span class="more-label">Lainnya</span>
  </button><?php endif;?>
  <button id="themeToggle" class="nav-item nav-desktop-only nav-theme-toggle theme-toggle" type="button" aria-label="Ganti tema">
    <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42"/><circle cx="12" cy="12" r="4"/></svg>
    <span class="theme-label">Tema</span>
  </button>
</nav>
<div id="navMoreMenu" class="nav-popover" aria-label="Menu lainnya" hidden>
  <?php foreach($primaryMenu as $id=>$item):$definition=$menuDefinitions['primary'][$id];if(empty($definition['overflow']))continue;?><a class="nav-mobile-only" href="<?=url($definition['path'])?>" <?=$currentPage===$definition['path']?'aria-current="page"':''?>><span><?=e($item['label'])?></span><span aria-hidden="true"><?=!empty($definition['external'])?'↗':'›'?></span></a><?php endforeach;?>
  <button class="nav-mobile-only nav-popover-theme theme-toggle" type="button" data-theme-toggle aria-label="Ganti tema">
    <span>Tema</span><span class="theme-label">Gelap</span>
  </button>
  <?php foreach($moreMenu as $id=>$item):$definition=$menuDefinitions['more'][$id];if(!empty($definition['owner'])&&$user['role']!=='owner')continue;?><a class="nav-desktop-only" href="<?=url($definition['path'])?>" <?=$currentPage===$definition['path']?'aria-current="page"':''?>><span><?=e($item['label'])?></span><span aria-hidden="true">›</span></a><a class="nav-mobile-only" href="<?=url($definition['path'])?>" <?=$currentPage===$definition['path']?'aria-current="page"':''?>><span><?=e($item['label'])?></span><span aria-hidden="true">›</span></a><?php endforeach;?>
</div>
<?php endif; ?>
<main class="shell">
<?php foreach(['success','error'] as $flashType): if($flashMessage=flash($flashType)): ?><div class="alert <?=e($flashType)?>"><?=e($flashMessage)?></div><?php endif; endforeach; ?>
