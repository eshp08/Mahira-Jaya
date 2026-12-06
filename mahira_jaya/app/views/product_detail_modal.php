<dialog class="product-detail-dialog" id="productDetailDialog" aria-labelledby="productDetailName">
  <div class="product-detail-panel">
    <button class="product-detail-close" type="button" aria-label="Tutup detail produk">×</button>
    <div class="product-detail-image" id="productDetailImage"></div>
    <div class="product-detail-content">
      <small class="product-category" id="productDetailCategory"></small>
      <h2 id="productDetailName"></h2>
      <div class="product-detail-price" id="productDetailPrice"></div>
      <p class="product-detail-description" id="productDetailDescription"></p>
      <dl class="product-detail-facts">
        <div><dt>Ukuran / volume</dt><dd id="productDetailUnit"></dd></div>
        <div><dt>Sisa stok</dt><dd id="productDetailStock"></dd></div>
      </dl>
      <div class="product-detail-quantity">
        <span>Jumlah</span>
        <div class="quantity-stepper">
          <button type="button" data-quantity-step="-1" aria-label="Kurangi jumlah">−</button>
          <input id="productDetailQuantity" type="number" min="1" step="1" value="1" inputmode="numeric" aria-label="Jumlah produk">
          <button type="button" data-quantity-step="1" aria-label="Tambah jumlah">+</button>
        </div>
      </div>
      <button class="btn btn-primary product-detail-add" id="productDetailAdd" type="button">Tambah ke keranjang</button>
    </div>
  </div>
</dialog>
