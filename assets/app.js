const staticDemo=window.location.pathname.endsWith('index.html');

if('IntersectionObserver' in window){
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{
    if(entry.isIntersecting){entry.target.classList.add('show');observer.unobserve(entry.target)}
  }),{threshold:.12});
  document.querySelectorAll('.reveal').forEach(element=>observer.observe(element));
}else document.querySelectorAll('.reveal').forEach(element=>element.classList.add('show'));

function demoToast(message){
  let toast=document.querySelector('.demo-toast');
  if(!toast){
    toast=document.createElement('div');toast.className='demo-toast';
    toast.style.cssText='position:fixed;left:50%;bottom:28px;transform:translateX(-50%);background:#11211e;color:#fff;padding:13px 18px;border-radius:5px;font:13px Arial;z-index:50;box-shadow:0 8px 24px #0003';
    document.body.appendChild(toast);
  }
  toast.textContent=message;toast.hidden=false;
  clearTimeout(window.demoToastTimer);
  window.demoToastTimer=setTimeout(()=>toast.hidden=true,3200);
}

document.querySelectorAll('.button').forEach(button=>button.addEventListener('click',event=>{
  const box=button.getBoundingClientRect(),ripple=document.createElement('span'),size=Math.max(box.width,box.height);
  ripple.style.cssText=`position:absolute;border-radius:50%;pointer-events:none;width:${size}px;height:${size}px;left:${event.clientX-box.left-size/2}px;top:${event.clientY-box.top-size/2}px;background:#fff8`;
  button.style.position='relative';button.style.overflow='hidden';button.appendChild(ripple);
  ripple.animate([{transform:'scale(0)',opacity:1},{transform:'scale(4)',opacity:0}],{duration:550,easing:'linear'});
  setTimeout(()=>ripple.remove(),600);
}));

const productSlugs={'Cửa nhôm Xingfa Luxury':'cua-nhom-xingfa-luxury','Vách kính văn phòng':'vach-kinh-van-phong','Cabin phòng tắm kính':'cabin-phong-tam-kinh','Lan can kính hiện đại':'lan-can-kinh-hien-dai','Mái kính cường lực':'mai-kinh-cuong-luc','Cửa lưới chống muỗi xếp':'cua-luoi-chong-muoi-xep','Kính màu ốp bếp':'kinh-mau-op-bep','Tủ bếp cánh kính khung nhôm':'tu-bep-canh-kinh-khung-nhom','Lan can kính âm sàn':'lan-can-kinh-am-san','Lan can kính trụ inox':'lan-can-kinh-tru-inox','Phòng tắm kính vát góc':'phong-tam-kinh-vat-goc','Phòng tắm kính vuông 90×90':'phong-tam-kinh-vuong-90x90','Vách kính cường lực 10mm':'vach-kinh-cuong-luc-10mm','Cửa kính cường lực thủy lực':'cua-kinh-cuong-luc-thuy-luc','Cửa nhôm Xingfa lùa 4 cánh':'cua-nhom-xingfa-lua-4-canh','Cửa nhôm Xingfa mở quay 2 cánh':'cua-nhom-xingfa-mo-quay-2-canh'};
document.querySelectorAll('.products .product-card').forEach(card=>{
  const title=card.querySelector('h3')?.textContent.trim(),slug=productSlugs[title];
  if(!slug)return;
  card.style.cursor='pointer';
  card.addEventListener('click',event=>{
    if(event.target.closest('a')&&event.target.closest('a').getAttribute('href')!=='#lien-he')return;
    if(staticDemo){document.querySelector('#lien-he')?.scrollIntoView({behavior:'smooth'});demoToast('Bản demo: vui lòng để lại thông tin để nhận tư vấn.');return}
    window.location.href='product.php?slug='+encodeURIComponent(slug);
  });
});
