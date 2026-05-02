<button id="backTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-arrow-up"></i></button>

<footer class="pt-5 pb-4 mt-5">
 <div class="container">
  <div class="row g-4 pb-5" style="border-bottom:1px solid #1f1f1f">
   <div class="col-lg-4">
    <div class="footer-brand mb-3">
      <span style="color:var(--red)">SPEED</span><span style="color:#fff">KICKS</span>
    </div>
    <p style="font-size:.88rem;line-height:1.85;color:#666;max-width:300px">
      Toko sepatu lari terpercaya dengan koleksi terlengkap dari brand ternama dunia. Temukan sepatu yang tepat untuk setiap langkah larimu.
    </p>
    <div class="d-flex gap-2 mt-4">
      <?php foreach(['fab fa-instagram'=>'#','fab fa-tiktok'=>'#','fab fa-facebook'=>'#','fab fa-whatsapp'=>'#'] as $ico=>$href):?>
      <a href="<?=$href?>" style="width:38px;height:38px;background:#1a1a1a;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#888;transition:.2s"
         onmouseover="this.style.background='var(--red)';this.style.color='#fff'"
         onmouseout="this.style.background='#1a1a1a';this.style.color='#888'">
        <i class="<?=$ico?>"></i></a>
      <?php endforeach;?>
    </div>
   </div>
   <div class="col-6 col-lg-2">
    <h6 style="color:#fff;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:.78rem;margin-bottom:18px">Navigasi</h6>
    <ul class="list-unstyled" style="font-size:.88rem">
      <li class="mb-2"><a href="<?=SITE_URL?>/index.php">Home</a></li>
      <li class="mb-2"><a href="<?=SITE_URL?>/products.php">Semua Produk</a></li>
      <li class="mb-2"><a href="<?=SITE_URL?>/about.php">Tentang Kami</a></li>
      <li class="mb-2"><a href="<?=SITE_URL?>/contact.php">Kontak</a></li>
      <li class="mb-2"><a href="<?=SITE_URL?>/cart.php">Keranjang</a></li>
      <li class="mb-2"><a href="<?=SITE_URL?>/orders.php">Cek Pesanan</a></li>
    </ul>
   </div>
   <div class="col-6 col-lg-2">
    <h6 style="color:#fff;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:.78rem;margin-bottom:18px">Kategori</h6>
    <ul class="list-unstyled" style="font-size:.88rem">
      <?php $cats=db()->query("SELECT * FROM categories");
      while($c=$cats->fetch_assoc()):?>
      <li class="mb-2"><a href="<?=SITE_URL?>/products.php?cat=<?=$c['slug']?>"><?=$c['icon']?> <?=$c['name']?></a></li>
      <?php endwhile;?>
    </ul>
   </div>
   <div class="col-lg-4">
    <h6 style="color:#fff;font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:.78rem;margin-bottom:18px">Newsletter</h6>
    <p style="font-size:.85rem;color:#666;margin-bottom:14px">Daftar untuk promo & info produk terbaru!</p>
    <div class="d-flex mb-4">
      <input type="email" placeholder="Email kamu..." style="flex:1;background:#111;border:1px solid #2a2a2a;color:#eee;padding:11px 16px;border-radius:10px 0 0 10px;font-size:.85rem;outline:none">
      <button style="background:var(--red);color:#fff;border:none;padding:11px 16px;border-radius:0 10px 10px 0;cursor:pointer"><i class="fas fa-paper-plane"></i></button>
    </div>
    <div style="display:grid;gap:9px">
      <?php foreach(['🚚 Free ongkir min. Rp 500.000','🛡️ 100% Produk Original','🔄 30 Hari Easy Return','💬 Support 24/7 via WhatsApp'] as $f):?>
      <div style="font-size:.82rem;color:#666"><?=$f?></div>
      <?php endforeach;?>
    </div>
   </div>
  </div>
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 gap-2" style="font-size:.78rem;color:#444">
    <span>© <?=date('Y')?> SpeedKicks – Maroon Company. All rights reserved.</span>
    <span>Pembayaran: BCA · Mandiri · BNI · GoPay · OVO · DANA · QRIS</span>
  </div>
 </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({duration:650,once:true,offset:40});
window.addEventListener('scroll',()=>{
  document.getElementById('backTop').style.display=window.scrollY>320?'flex':'none';
  document.querySelector('.navbar-sk')?.classList.toggle('scrolled',window.scrollY>60);
});

/* ─ TOAST ─ */
function showToast(msg,ok=true){
  const t=document.getElementById('sk-toast');
  t.style.background=ok?'#16a34a':'#dc2626';
  document.getElementById('sk-toast-msg').textContent=msg;
  bootstrap.Toast.getOrCreateInstance(t,{delay:3000}).show();
}

/* ─ ADD TO CART ─ */
function addToCart(id,size,color,qty=1){
  const fd=new FormData();
  fd.append('action','add');fd.append('id',id);fd.append('size',size);fd.append('color',color);fd.append('qty',qty);
  fetch('<?=SITE_URL?>/cart_action.php',{method:'POST',body:fd})
    .then(r=>r.json()).then(d=>{
      if(d.ok){
        document.querySelectorAll('.cart-dot').forEach(el=>{ el.textContent=d.count; el.style.display='flex'; });
        showToast('✅ '+d.msg);
      } else showToast(d.msg,false);
    });
}

/* ─ PICK SIZE MODAL ─ */
function pickSize(id,sizes,colors){
  const sa=sizes.split(',');const ca=colors.split(',');
  let html=`<div style="padding:24px">
    <h5 style="font-family:'Bebas Neue';font-size:1.5rem;letter-spacing:1px;margin-bottom:18px">Pilih Ukuran & Warna</h5>
    <p style="font-size:.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Ukuran</p>
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px">`;
  sa.forEach(s=>{ html+=`<button onclick="selSz(this,'${s.trim()}')" data-sz="${s.trim()}"
    style="padding:9px 15px;border:2px solid #ddd;border-radius:9px;background:#fff;font-weight:700;cursor:pointer;transition:.2s">${s.trim()}</button>`; });
  html+=`</div>
    <p style="font-size:.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px">Warna</p>
    <select id="_color" style="width:100%;padding:11px;border:2px solid #ddd;border-radius:10px;font-size:.9rem;outline:none;margin-bottom:14px">`;
  ca.forEach(c=>{ html+=`<option>${c.trim()}</option>`; });
  html+=`</select>
    <input id="_qty" type="number" value="1" min="1" max="10" placeholder="Jumlah"
      style="width:100%;padding:11px;border:2px solid #ddd;border-radius:10px;font-size:.9rem;outline:none;margin-bottom:18px">
    <button onclick="doAdd(${id})" style="width:100%;background:var(--red);color:#fff;border:none;padding:14px;border-radius:12px;font-weight:800;font-size:1rem;cursor:pointer">
      🛒 Tambah ke Keranjang</button></div>`;
  document.getElementById('_modal-body').innerHTML=html;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('_modal')).show();
}
let _sz='';
function selSz(btn,s){
  document.querySelectorAll('[data-sz]').forEach(b=>{b.style.borderColor='#ddd';b.style.background='#fff';b.style.color='#333'});
  btn.style.borderColor='var(--red)';btn.style.background='var(--red)';btn.style.color='#fff';_sz=s;
}
function doAdd(id){
  if(!_sz){showToast('Pilih ukuran dulu!',false);return;}
  bootstrap.Modal.getInstance(document.getElementById('_modal')).hide();
  addToCart(id,_sz,document.getElementById('_color').value,document.getElementById('_qty').value);
  _sz='';
}
</script>

<!-- Size picker modal -->
<div class="modal fade" id="_modal" tabindex="-1">
 <div class="modal-dialog modal-dialog-centered" style="max-width:380px">
  <div class="modal-content border-0" style="border-radius:22px;overflow:hidden">
   <div class="modal-header border-0 pb-0">
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
   </div>
   <div id="_modal-body"></div>
  </div>
 </div>
</div>
</body></html>