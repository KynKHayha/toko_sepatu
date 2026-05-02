<?php
$pageTitle='Keranjang';
require_once 'includes/header.php';
$cart=cart();
?>
<div class="container py-5">
<h2 style="font-weight:900;font-size:2rem;margin-bottom:30px">🛒 Keranjang Belanja</h2>

<?php if(empty($cart)):?>
<div style="text-align:center;padding:80px 20px">
  <div style="font-size:5rem;margin-bottom:20px">🛒</div>
  <h3 style="color:#555;margin-bottom:12px">Keranjang Kamu Kosong</h3>
  <p style="color:#aaa;margin-bottom:28px">Yuk mulai belanja sepatu lari impianmu!</p>
  <a href="products.php" class="btn-sk" style="padding:15px 36px;font-size:1rem">
    <i class="fas fa-shoe-prints"></i> Mulai Belanja
  </a>
</div>
<?php else:?>
<div class="row g-4">
 <!-- Items -->
 <div class="col-lg-8">
  <div id="cart-items">
  <?php foreach($cart as $key=>$item):?>
  <div class="cart-row" id="row-<?=htmlspecialchars($key)?>"
       style="background:#fff;border-radius:18px;padding:20px;margin-bottom:16px;box-shadow:0 4px 16px rgba(0,0,0,.06);display:flex;gap:20px;align-items:center;flex-wrap:wrap">
    <!-- Image -->
    <div style="width:90px;height:90px;background:linear-gradient(135deg,#f5f5f5,#eee);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:2.8rem;flex-shrink:0">
      <?php
      $em=['👟','🥾','👞','🩴'];
      if(!empty($item['image'])&&file_exists(UPLOAD_DIR.$item['image'])):?>
      <img src="<?=UPLOAD_URL.htmlspecialchars($item['image'])?>" style="width:90px;height:90px;object-fit:cover;border-radius:14px">
      <?php else: echo $em[$item['id']%4]; endif;?>
    </div>
    <!-- Info -->
    <div style="flex:1;min-width:160px">
      <div style="font-size:.72rem;color:#888;font-weight:700;text-transform:uppercase;letter-spacing:1px"><?=sanitize($item['brand']??'')?></div>
      <div style="font-weight:800;font-size:.95rem;margin-bottom:4px"><?=sanitize($item['name'])?></div>
      <div style="font-size:.8rem;color:#aaa">Ukuran: <strong style="color:#333"><?=sanitize($item['size'])?></strong>
        · Warna: <strong style="color:#333"><?=sanitize($item['color'])?></strong></div>
      <div style="color:var(--red);font-weight:800;font-size:1rem;margin-top:6px"><?=rp($item['price'])?></div>
    </div>
    <!-- Qty -->
    <div class="d-flex align-items-center gap-2">
      <div style="display:flex;align-items:center;border:2px solid #eee;border-radius:10px;overflow:hidden">
        <button onclick="updateQty('<?=htmlspecialchars($key)?>',-1)" style="width:38px;height:38px;border:none;background:#fff;font-size:1.1rem;font-weight:700;cursor:pointer">−</button>
        <input type="number" id="q-<?=htmlspecialchars($key)?>" value="<?=$item['qty']?>" min="1" max="20" onchange="setQty('<?=htmlspecialchars($key)?>',this.value)"
               style="width:50px;height:38px;border:none;text-align:center;font-weight:800;font-size:.9rem;outline:none">
        <button onclick="updateQty('<?=htmlspecialchars($key)?>',1)" style="width:38px;height:38px;border:none;background:#fff;font-size:1.1rem;font-weight:700;cursor:pointer">+</button>
      </div>
    </div>
    <!-- Subtotal -->
    <div style="min-width:110px;text-align:right">
      <div style="font-size:.72rem;color:#aaa">Subtotal</div>
      <div id="sub-<?=htmlspecialchars($key)?>" style="font-weight:900;font-size:1.1rem;color:#111"><?=rp($item['price']*$item['qty'])?></div>
    </div>
    <!-- Delete -->
    <button onclick="removeItem('<?=htmlspecialchars($key)?>')"
            style="width:38px;height:38px;border:none;background:#fff0f0;color:var(--red);border-radius:10px;font-size:.9rem;cursor:pointer;transition:.2s;flex-shrink:0"
            onmouseover="this.style.background='var(--red)';this.style.color='#fff'"
            onmouseout="this.style.background='#fff0f0';this.style.color='var(--red)'">
      <i class="fas fa-trash-can"></i>
    </button>
  </div>
  <?php endforeach;?>
  </div>
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
    <a href="products.php" style="color:var(--red);text-decoration:none;font-weight:600;font-size:.88rem">
      ← Lanjut Belanja
    </a>
    <button onclick="clearCart()" style="background:#fff0f0;color:var(--red);border:none;padding:10px 20px;border-radius:10px;font-weight:700;font-size:.85rem;cursor:pointer">
      🗑️ Kosongkan Keranjang
    </button>
  </div>
 </div>

 <!-- Summary -->
 <div class="col-lg-4">
  <div style="background:#fff;border-radius:20px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,.07);position:sticky;top:90px">
   <h5 style="font-weight:900;margin-bottom:20px">Ringkasan Pesanan</h5>
   <div class="d-flex justify-content-between mb-2" style="font-size:.9rem">
     <span style="color:#666">Subtotal (<?=cart_count()?>  item)</span>
     <span id="summary-total" style="font-weight:700"><?=rp(cart_total())?></span>
   </div>
   <div class="d-flex justify-content-between mb-2" style="font-size:.9rem">
     <span style="color:#666">Ongkos Kirim</span>
     <span style="color:<?=cart_total()>=500000?'#16a34a':'#111'?>;font-weight:700"><?=cart_total()>=500000?'GRATIS':rp(25000)?></span>
   </div>
   <hr>
   <div class="d-flex justify-content-between mb-4">
     <span style="font-weight:800">Total</span>
     <span id="grand-total" style="font-weight:900;font-size:1.3rem;color:var(--red)">
       <?=rp(cart_total()>=500000?cart_total():cart_total()+25000)?>
     </span>
   </div>

   <!-- Coupon -->
   <div class="d-flex gap-2 mb-4">
     <input type="text" id="coupon" placeholder="Kode promo..." style="flex:1;padding:11px 14px;border:2px solid #eee;border-radius:10px;font-size:.84rem;outline:none">
     <button onclick="applyCoupon()" style="background:#111;color:#fff;border:none;padding:11px 16px;border-radius:10px;font-weight:700;font-size:.82rem;cursor:pointer">Pakai</button>
   </div>

   <a href="checkout.php" class="btn-sk w-100 justify-content-center" style="font-size:1rem;padding:15px">
     <i class="fas fa-lock fa-sm"></i> Checkout Sekarang
   </a>

   <!-- Payment icons -->
   <div class="mt-4 text-center" style="color:#ccc;font-size:.75rem">
     <div class="mb-2">Metode Pembayaran Tersedia</div>
     <div style="font-size:.8rem;font-weight:600;color:#aaa">Transfer Bank · GoPay · OVO · DANA · QRIS</div>
   </div>
  </div>
 </div>
</div>
<?php endif;?>
</div>

<script>
function updateQty(key,d){
  const inp=document.getElementById('q-'+key);
  const nv=Math.max(1,parseInt(inp.value)+d);
  inp.value=nv;setQty(key,nv);
}
function setQty(key,qty){
  const fd=new FormData();fd.append('action','update');fd.append('key',key);fd.append('qty',qty);
  fetch('<?=SITE_URL?>/cart-action.php',{method:'POST',body:fd}).then(r=>r.json()).then(d=>{
    if(d.ok){
      document.getElementById('sub-'+key).textContent=d.sub;
      document.getElementById('summary-total').textContent=d.total_fmt;
      document.getElementById('grand-total').textContent=d.total_fmt;
      document.querySelectorAll('.cart-dot').forEach(el=>el.textContent=d.count);
    }
  });
}
function removeItem(key){
  if(!confirm('Hapus item ini?'))return;
  const fd=new FormData();fd.append('action','remove');fd.append('key',key);
  fetch('<?=SITE_URL?>/cart-action.php',{method:'POST',body:fd}).then(r=>r.json()).then(d=>{
    if(d.ok){
      document.getElementById('row-'+key)?.remove();
      document.querySelectorAll('.cart-dot').forEach(el=>el.textContent=d.count);
      if(d.count==0)location.reload();
    }
  });
}
function clearCart(){
  if(!confirm('Kosongkan keranjang?'))return;
  const fd=new FormData();fd.append('action','clear');
  fetch('<?=SITE_URL?>/cart-action.php',{method:'POST',body:fd}).then(()=>location.reload());
}
function applyCoupon(){showToast('Kode promo tidak tersedia saat ini',false);}
</script>
<?php require_once 'includes/footer.php';?>