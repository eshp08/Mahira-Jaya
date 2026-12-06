</main>
<footer class="footer">
 <div class="footer-inner">
   <span class="footer-branding"><?=e($settings['store_footer'] ?? $storeName)?></span>
   <?php if($publicPage):
    $footerAddress=trim((string)($settings['store_address']??''));
    $footerHours=trim((string)($settings['store_hours']??''));
    $footerPhone=trim((string)($settings['store_phone']??''));
    $footerPhoneDigits=preg_replace('/\D+/','',$footerPhone);
   ?>
   <div class="footer-store-info" aria-label="Informasi toko">
     <div class="footer-store-item"><strong>Alamat</strong><span><?=e($footerAddress!==''?$footerAddress:'Belum diatur')?></span></div>
     <div class="footer-store-item"><strong>Jam buka</strong><span><?=e($footerHours!==''?$footerHours:'Belum diatur')?></span></div>
     <div class="footer-store-item"><strong>WhatsApp</strong>
       <?php if($footerPhone!==''&&strlen($footerPhoneDigits)>=8&&strlen($footerPhoneDigits)<=15):?>
       <a href="https://wa.me/<?=e($footerPhoneDigits)?>?text=<?=rawurlencode('Halo, saya ingin bertanya tentang pesanan.')?>" target="_blank" rel="noopener noreferrer"><?=e($footerPhone)?> <span aria-hidden="true">↗</span></a>
       <?php else:?>
       <span><?=e($footerPhone!==''?$footerPhone:'Belum diatur')?></span>
       <?php endif;?>
     </div>
   </div>
   <?php endif;?>
   <?php if(!$user||$publicPage):?>
   <div class="footer-actions">
     <?php if(!$user||$publicPage):?>
     <button class="footer-theme-toggle theme-toggle" type="button" aria-label="Ganti tema">
       <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42"/><circle cx="12" cy="12" r="4"/></svg>
       <span class="theme-label">Gelap</span>
     </button>
     <?php endif;?>
     <?php if($publicPage):?>
     <a class="staff-login-link" href="<?=url('login.php')?>">Masuk staf toko</a>
     <?php endif;?>
   </div>
   <?php endif;?>
 </div>
</footer>
<script src="<?=url('assets/js/app.js?v='.filemtime(dirname(__DIR__,2).'/public/assets/js/app.js'))?>"></script></body></html>