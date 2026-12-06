(()=>{
  const root=document.documentElement;
  const themeButtons=[...document.querySelectorAll('.theme-toggle')];
  const navigation=document.querySelector('.nav');
  const moreButton=document.getElementById('navMoreToggle');
  const moreMenu=document.getElementById('navMoreMenu');
  const mobileNavigation=window.matchMedia('(max-width: 600px)');
  const cartCountBadges=document.querySelectorAll('[data-cart-count]');

  if(cartCountBadges.length){
    let cartCount=0;
    try{
      const saved=JSON.parse(localStorage.getItem('mahira-shop-cart')||'{}');
      if(saved&&typeof saved==='object'&&!Array.isArray(saved)){
        cartCount=Object.values(saved).reduce((total,item)=>{
          const quantity=Number(item?.quantity);
          return total+(Number.isFinite(quantity)&&quantity>0?quantity:0);
        },0);
      }
    }catch(error){
      cartCount=0;
    }
    cartCountBadges.forEach(badge=>badge.textContent=cartCount>99?'99+':String(cartCount));
  }

  function setTheme(theme){
    root.dataset.theme=theme;
    localStorage.setItem('mahira-theme',theme);
    themeButtons.forEach(button=>{
      const label=button.querySelector('.theme-label');
      if(label)label.textContent=theme==='dark'?'Terang':'Gelap';
      button.setAttribute('aria-label',theme==='dark'?'Ganti ke tema terang':'Ganti ke tema gelap');
    });
  }

  setTheme(localStorage.getItem('mahira-theme')||'light');
  themeButtons.forEach(button=>button.addEventListener('click',()=>setTheme(root.dataset.theme==='dark'?'light':'dark')));

  const idrNumberFormat=new Intl.NumberFormat('id-ID',{maximumFractionDigits:2});
  function parseIdrInput(value){
    const text=value.trim().replace(/^Rp\s*/i,'');
    let normalized;
    if(/^\d{1,3}(?:\.\d{3})+(?:,\d{1,2})?$/.test(text))normalized=text.replace(/\./g,'').replace(',','.');
    else if(/^\d+(?:[,.]\d{1,2})?$/.test(text))normalized=text.replace(',','.');
    else return null;
    const amount=Number(normalized);
    return Number.isFinite(amount)&&amount>=0&&amount<=999999999999.99?amount:null;
  }
  document.querySelectorAll('[data-idr-input]').forEach(input=>{
    input.addEventListener('focus',()=>{
      const amount=parseIdrInput(input.value);
      if(amount!==null)input.value=amount.toLocaleString('id-ID',{useGrouping:false,maximumFractionDigits:2});
    });
    input.addEventListener('blur',()=>{
      const amount=parseIdrInput(input.value);
      if(amount!==null)input.value=idrNumberFormat.format(amount);
    });
  });

  function positionMoreMenu(){
    if(!moreButton||!moreMenu||moreMenu.hidden)return;
    const buttonRect=moreButton.getBoundingClientRect();
    const menuRect=moreMenu.getBoundingClientRect();
    const gap=10;
    if(mobileNavigation.matches){
      const navRect=navigation.getBoundingClientRect();
      moreMenu.style.top=`${Math.max(12,navRect.top-menuRect.height-gap)}px`;
      moreMenu.style.left=`${Math.max(12,Math.min(buttonRect.right-menuRect.width,innerWidth-menuRect.width-12))}px`;
    }else{
      moreMenu.style.top=`${Math.min(buttonRect.bottom+gap,innerHeight-menuRect.height-12)}px`;
      moreMenu.style.left=`${Math.max(12,Math.min(buttonRect.right-menuRect.width,innerWidth-menuRect.width-12))}px`;
    }
  }

  function closeMoreMenu(returnFocus=false){
    if(!moreButton||!moreMenu)return;
    moreMenu.hidden=true;
    moreButton.setAttribute('aria-expanded','false');
    moreButton.setAttribute('aria-label','Buka menu lainnya');
    if(returnFocus)moreButton.focus();
  }

  moreButton?.addEventListener('click',()=>{
    if(!moreMenu)return;
    if(!moreMenu.hidden){
      closeMoreMenu();
      return;
    }
    moreMenu.hidden=false;
    moreButton.setAttribute('aria-expanded','true');
    moreButton.setAttribute('aria-label','Tutup menu lainnya');
    positionMoreMenu();
  });

  document.addEventListener('click',event=>{
    if(moreMenu&&!moreMenu.hidden&&!moreMenu.contains(event.target)&&!moreButton?.contains(event.target))closeMoreMenu();
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape'&&moreMenu&&!moreMenu.hidden)closeMoreMenu(true);
  });
  window.addEventListener('resize',positionMoreMenu);
  window.addEventListener('scroll',positionMoreMenu,true);
  mobileNavigation.addEventListener?.('change',()=>closeMoreMenu());

  document.querySelectorAll('[data-confirm]').forEach(element=>element.addEventListener('click',event=>{
    if(!confirm(element.dataset.confirm))event.preventDefault();
  }));

  const productImageInput=document.getElementById('productImage');
  const productImagePreview=document.getElementById('productImagePreview');
  if(productImageInput&&productImagePreview){
    let previewUrl=null;
    productImageInput.addEventListener('change',()=>{
      if(previewUrl)URL.revokeObjectURL(previewUrl);
      productImagePreview.replaceChildren();
      const file=productImageInput.files?.[0];
      if(!file){productImagePreview.hidden=true;return;}
      previewUrl=URL.createObjectURL(file);
      const image=document.createElement('img');image.src=previewUrl;image.alt='Pratinjau foto produk';
      const label=document.createElement('span');label.textContent='Pratinjau foto baru';
      productImagePreview.append(image,label);productImagePreview.hidden=false;
    });
  }

  const profilePhotoInput=document.getElementById('profilePhoto');
  const profilePhotoPreview=document.getElementById('profilePhotoPreview');
  const profilePhotoFilename=document.getElementById('profilePhotoFilename');
  if(profilePhotoInput&&profilePhotoPreview){
    let previewUrl=null;
    profilePhotoInput.addEventListener('change',()=>{
      if(previewUrl)URL.revokeObjectURL(previewUrl);
      const file=profilePhotoInput.files?.[0];
      if(!file){if(profilePhotoFilename)profilePhotoFilename.textContent='Belum ada foto baru dipilih.';return;}
      previewUrl=URL.createObjectURL(file);
      const image=document.createElement('img');image.src=previewUrl;image.alt='Pratinjau foto profil';
      profilePhotoPreview.replaceChildren(image);
      if(profilePhotoFilename)profilePhotoFilename.textContent=file.name;
    });
  }

  const eyeOpen='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
  const eyeClosed='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.5 10.5 0 0 0 4-.8"/></svg>';
  document.querySelectorAll('input[type="password"]').forEach((input,index)=>{
    const wrapper=document.createElement('span');wrapper.className='password-control';
    const button=document.createElement('button');button.type='button';button.className='password-toggle';button.setAttribute('aria-label','Tampilkan kata sandi');button.setAttribute('aria-pressed','false');button.setAttribute('aria-controls',input.id||`password-field-${index}`);input.id=input.id||`password-field-${index}`;
    button.innerHTML=eyeOpen;input.parentNode.insertBefore(wrapper,input);wrapper.append(input,button);
    button.addEventListener('click',()=>{
      const visible=input.type==='password';input.type=visible?'text':'password';button.innerHTML=visible?eyeClosed:eyeOpen;button.setAttribute('aria-pressed',String(visible));button.setAttribute('aria-label',visible?'Sembunyikan kata sandi':'Tampilkan kata sandi');
    });
  });
})();