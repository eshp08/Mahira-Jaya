(()=>{
  const storageKey='mahira-shop-cart';
  const itemsNode=document.getElementById('cartItems');
  const fieldsNode=document.getElementById('cartFields');
  const totalNode=document.getElementById('cartTotal');
  const countNode=document.getElementById('cartCount');
  const cartCountBadges=document.querySelectorAll('[data-cart-count]');
  const mobileTotalNode=document.getElementById('mobileCartTotal');
  const submitButton=document.getElementById('checkoutButton');
  let toastTimer;
  const formatPrice=value=>'Rp'+Math.round(value).toLocaleString('id-ID');
  const clearCartButton=document.getElementById('clearCart');
  let cart={};

  if(document.querySelector('.shop-order-success')){localStorage.removeItem(storageKey);}
  try{
    const saved=JSON.parse(document.querySelector('.shop-order-success')?'{}':(localStorage.getItem(storageKey)||'{}'));
    if(saved&&typeof saved==='object'&&!Array.isArray(saved)){
      Object.entries(saved).forEach(([id,item])=>{
        const quantity=Number(item?.quantity),price=Number(item?.price);
        if(/^\d+$/.test(id)&&Number.isFinite(quantity)&&quantity>0&&Number.isFinite(price)&&price>=0){
          cart[id]={name:String(item.name||'Produk'),price,quantity,stock:Number(item.stock)||0};
        }
      });
    }
  }catch(error){
    cart={};
  }

  function persist(){localStorage.setItem(storageKey,JSON.stringify(cart));}
  function showToast(message){
    let toast=document.getElementById('shopToast');
    if(!toast){toast=document.createElement('div');toast.id='shopToast';toast.className='shop-toast';toast.setAttribute('role','status');toast.setAttribute('aria-live','polite');document.body.append(toast);}
    toast.textContent=message;toast.classList.add('is-visible');clearTimeout(toastTimer);toastTimer=setTimeout(()=>toast.classList.remove('is-visible'),2200);
  }
  function render(){
    if(itemsNode)itemsNode.replaceChildren();
    if(fieldsNode)fieldsNode.replaceChildren();
    const entries=Object.entries(cart);let total=0,count=0;
    if(!entries.length&&itemsNode){
      const empty=document.createElement('p');empty.className='muted cart-empty';empty.textContent='Keranjang Anda masih kosong.';itemsNode.append(empty);
    }
    entries.forEach(([id,item])=>{
      const lineTotal=item.price*item.quantity;total+=lineTotal;count+=item.quantity;
      if(itemsNode){
      const row=document.createElement('div');row.className='cart-item';
      const info=document.createElement('div');info.className='cart-item-info';
      const name=document.createElement('strong');name.textContent=item.name;
      const price=document.createElement('small');price.textContent=formatPrice(item.price)+' / item';
      info.append(name,price);
      const controls=document.createElement('div');controls.className='cart-controls';
      const quantity=document.createElement('input');quantity.type='number';quantity.min='0.001';quantity.step='0.001';quantity.max=String(item.stock||100000);quantity.value=String(item.quantity);quantity.setAttribute('aria-label','Jumlah '+item.name);
      quantity.addEventListener('change',()=>{const value=Number(quantity.value);if(!Number.isFinite(value)||value<=0)delete cart[id];else cart[id].quantity=Math.min(value,item.stock||value);persist();render();});
      const remove=document.createElement('button');remove.type='button';remove.className='cart-remove';remove.textContent='Hapus';remove.addEventListener('click',()=>{delete cart[id];persist();render();});
      controls.append(quantity,remove);row.append(info,controls);itemsNode.append(row);
      }
      if(fieldsNode){
      const hiddenId=document.createElement('input');hiddenId.type='hidden';hiddenId.name='product_id[]';hiddenId.value=id;
      const hiddenQuantity=document.createElement('input');hiddenQuantity.type='hidden';hiddenQuantity.name='quantity[]';hiddenQuantity.value=String(item.quantity);
      fieldsNode.append(hiddenId,hiddenQuantity);
      }
    });
    if(totalNode)totalNode.textContent=formatPrice(total);
    if(countNode)countNode.textContent=String(count);
    cartCountBadges.forEach(node=>node.textContent=String(count));
    if(mobileTotalNode)mobileTotalNode.textContent=formatPrice(total);
    if(submitButton)submitButton.disabled=!entries.length;
  }

  function addProductToCart(button,quantity=1){
    const id=button.dataset.id,stock=Number(button.dataset.stock),price=Number(button.dataset.price);
    if(!Number.isFinite(quantity)||quantity<=0||!Number.isFinite(stock)||stock<=0)return false;
    if(!cart[id])cart[id]={name:button.dataset.name,price,quantity:0,stock};
    const previousQuantity=cart[id].quantity;
    cart[id].quantity=Math.min(previousQuantity+quantity,stock);
    if(cart[id].quantity===previousQuantity){showToast('Stok maksimal sudah di keranjang');return false;}
    persist();render();button.classList.remove('is-added');void button.offsetWidth;button.classList.add('is-added');showToast(cart[id].quantity>=stock?'Ditambahkan. Stok produk sudah maksimal di keranjang':'Ditambahkan ke keranjang');
    return true;
  }
  document.querySelectorAll('.add-to-cart').forEach(button=>button.addEventListener('click',()=>addProductToCart(button)));
  document.querySelectorAll('.buy-now').forEach(button=>button.addEventListener('click',()=>{
    addProductToCart(button);
    window.location.href=button.dataset.cartUrl;
  }));
  const productDialog=document.getElementById('productDetailDialog');
  const detailQuantity=document.getElementById('productDetailQuantity');
  const detailAddButton=document.getElementById('productDetailAdd');
  let activeProductButton=null;
  function updateQuantityControls(){
    if(!detailQuantity)return;
    const stock=Number(detailQuantity.max),minimum=Number(detailQuantity.min),current=Number(detailQuantity.value)||minimum;
    document.querySelector('[data-quantity-step="-1"]').disabled=current<=minimum;
    document.querySelector('[data-quantity-step="1"]').disabled=current>=stock;
  }
  function openProductDetail(trigger){
    if(!productDialog||typeof productDialog.showModal!=='function')return;
    const card=trigger.closest('.product-card');
    const productButton=card?.querySelector('.add-to-cart');
    if(!card||!productButton)return;
    activeProductButton=productButton;
    const name=card.querySelector('h3')?.textContent?.trim()||productButton.dataset.name||'Produk';
    const image=card.querySelector('.product-photo img');
    const placeholder=card.querySelector('.product-photo-trigger > span')?.textContent?.trim()||name.slice(0,1).toUpperCase();
    const description=card.querySelector('.product-description')?.textContent?.trim();
    const category=card.querySelector('.product-category')?.textContent?.trim();
    const unit=card.querySelector('.product-price small')?.textContent?.replace(/^\s*\/\s*/,'').trim()||'-';
    const stock=Number(productButton.dataset.stock)||0;
    const imageNode=document.getElementById('productDetailImage');
    imageNode.replaceChildren();
    if(image){
      const detailImage=document.createElement('img');detailImage.src=image.currentSrc||image.src;detailImage.alt=name;imageNode.append(detailImage);
    }else{
      const fallback=document.createElement('span');fallback.textContent=placeholder;imageNode.append(fallback);
    }
    document.getElementById('productDetailCategory').textContent=category||'Produk toko';
    document.getElementById('productDetailName').textContent=name;
    document.getElementById('productDetailPrice').textContent=card.querySelector('.product-price')?.childNodes[0]?.textContent?.trim()||'';
    document.getElementById('productDetailDescription').textContent=description||'Belum ada deskripsi untuk produk ini.';
    document.getElementById('productDetailUnit').textContent=unit;
    document.getElementById('productDetailStock').textContent=stock.toLocaleString('id-ID',{maximumFractionDigits:3})+' tersedia';
    detailQuantity.max=String(stock);
    detailQuantity.min=String(Math.min(1,stock));
    detailQuantity.step=stock<1?'0.001':'1';
    detailQuantity.value=detailQuantity.min;
    detailQuantity.disabled=stock<=0;
    detailAddButton.disabled=stock<=0;
    detailAddButton.textContent=stock>0?'Tambah ke keranjang':'Stok habis';
    updateQuantityControls();
    productDialog.showModal();
  }
  document.querySelectorAll('[data-product-detail]').forEach(trigger=>trigger.addEventListener('click',()=>openProductDetail(trigger)));
  document.querySelector('.product-detail-close')?.addEventListener('click',()=>productDialog?.close());
  productDialog?.addEventListener('cancel',event=>{event.preventDefault();productDialog.close();});
  productDialog?.addEventListener('click',event=>{if(event.target===productDialog)productDialog.close();});
  document.querySelectorAll('[data-quantity-step]').forEach(button=>button.addEventListener('click',()=>{
    if(!detailQuantity||detailQuantity.disabled)return;
    const stock=Number(detailQuantity.max),current=Number(detailQuantity.value)||1;
    const change=Number(button.dataset.quantityStep);
    const step=stock<1?0.001:1;
    const next=Math.max(Number(detailQuantity.min),Math.min(stock,current+change*step));
    detailQuantity.value=String(Math.round(next*1000)/1000);
    updateQuantityControls();
  }));
  detailQuantity?.addEventListener('change',()=>{
    const stock=Number(detailQuantity.max),minimum=Number(detailQuantity.min),value=Number(detailQuantity.value);
    detailQuantity.value=String(Math.round((!Number.isFinite(value)||value<minimum?minimum:Math.min(value,stock))*1000)/1000);
    updateQuantityControls();
  });
  detailAddButton?.addEventListener('click',()=>{
    if(activeProductButton&&addProductToCart(activeProductButton,Number(detailQuantity.value)))productDialog.close();
  });
  if(clearCartButton)clearCartButton.addEventListener('click',()=>{cart={};persist();render();});
  render();

  const favoriteKey='mahira-shop-favorites';let favorites=[];
  try{const saved=JSON.parse(localStorage.getItem(favoriteKey)||'[]');if(Array.isArray(saved))favorites=saved.filter(id=>/^\d+$/.test(String(id))).map(String);}catch(error){favorites=[];}
  function setFavoriteState(button,isFavorite){button.classList.toggle('is-favorite',isFavorite);button.setAttribute('aria-pressed',String(isFavorite));button.setAttribute('aria-label',(isFavorite?'Hapus ':'Simpan ')+(button.dataset.productName||'produk')+' '+(isFavorite?'dari':'ke')+' favorit');button.textContent=isFavorite?'♥':'♡';}
  const favoriteProducts=document.getElementById('favoriteProducts');
  const favoriteCount=document.getElementById('favoriteCount');
  const favoriteEmpty=document.getElementById('favoriteEmpty');
  function renderFavoriteProducts(){
    if(!favoriteProducts)return;
    let visibleCount=0;
    favoriteProducts.querySelectorAll('[data-product-id]').forEach(card=>{
      const visible=favorites.includes(String(card.dataset.productId));
      card.hidden=!visible;
      if(visible)visibleCount++;
    });
    if(favoriteCount)favoriteCount.textContent=String(visibleCount);
    if(favoriteEmpty)favoriteEmpty.hidden=visibleCount>0;
  }
  document.querySelectorAll('[data-favorite]').forEach(button=>{
    button.dataset.productName=button.closest('.product-card')?.querySelector('h3')?.textContent?.trim()||'produk';
    const id=String(button.dataset.favorite);setFavoriteState(button,favorites.includes(id));
    button.addEventListener('click',()=>{
      const exists=favorites.includes(id);favorites=exists?favorites.filter(item=>item!==id):[...favorites,id];
      localStorage.setItem(favoriteKey,JSON.stringify(favorites));setFavoriteState(button,!exists);renderFavoriteProducts();showToast(exists?'Dihapus dari favorit':'Disimpan ke favorit');
    });
  });
  renderFavoriteProducts();
})();
