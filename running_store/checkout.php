<?php
require_once 'includes/config.php';

$cart = cart();
if(empty($cart)){ 
    header('Location: cart.php'); 
    exit; 
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name  = sanitize($_POST['name']??'');
    $email = sanitize($_POST['email']??'');
    $phone = sanitize($_POST['phone']??'');
    $addr  = sanitize($_POST['address']??'');
    $city  = sanitize($_POST['city']??'');
    $pay   = sanitize($_POST['payment']??'transfer');
    $notes = sanitize($_POST['notes']??'');

    if(!$name || !$email || !$addr || !$city){
        flash('Lengkapi semua field!', 'error');
        header('Location: checkout.php');
        exit;
    }

    $db    = db();
    $sub   = cart_total();
    $ship  = $sub >= 500000 ? 0 : 25000;
    $total = $sub + $ship;
    $onum  = order_number();

    // Simpan ke tabel orders
    $st = $db->prepare("INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, shipping_address, city, subtotal, shipping_cost, total, status, payment_method, notes) VALUES (?,?,?,?,?,?,?,?,?,'pending',?,?)");
    $st->bind_param('ssssssdddss', $onum, $name, $email, $phone, $addr, $city, $sub, $ship, $total, $pay, $notes);
    $st->execute();
    $oid = $db->insert_id;

    $ist = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, brand, size, color, price, quantity, subtotal) VALUES (?,?,?,?,?,?,?,?,?)");

    foreach($cart as $item){
        $pid  = (int)$item['id'];
        $pn   = $item['name']; 
        $pb   = $item['brand']??'';
        $ps   = $item['size']; 
        $pc   = $item['color'];
        $pp   = (float)$item['price']; 
        $pq   = (int)$item['qty'];
        $psub = (float)($item['price'] * $item['qty']);
        
        $ist->bind_param('iissssdid', $oid, $pid, $pn, $pb, $ps, $pc, $pp, $pq, $psub);
        $ist->execute();
    }

    cart_clear();
    $_SESSION['last_order'] = ['number'=>$onum, 'total'=>$total, 'name'=>$name, 'pay'=>$pay];
    header('Location: order_succes.php');
    exit;
}

$pageTitle = 'Checkout';
require_once 'includes/header.php';
$sub = cart_total(); 
$ship = $sub >= 500000 ? 0 : 25000; 
$total = $sub + $ship;
?>

<div class="container py-5" style="max-width:1100px">
<h2 style="font-weight:900;font-size:2rem;margin-bottom:30px">🔒 Checkout</h2>

<?=flash_show()?>

<div class="row g-4">
 <!-- Form -->
 <div class="col-lg-7">
  <form method="POST">
   <div style="background:#fff;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.07);margin-bottom:20px">
    <h5 style="font-weight:800;margin-bottom:20px">📋 Data Pengiriman</h5>
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label fw-bold" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px">Nama Lengkap *</label>
        <input type="text" name="name" class="form-control" placeholder="Nama penerima" required style="border-radius:12px;border:2px solid #eee;padding:13px 16px;font-weight:600">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px">Email *</label>
        <input type="email" name="email" class="form-control" placeholder="email@kamu.com" required style="border-radius:12px;border:2px solid #eee;padding:13px 16px;font-weight:600">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px">No. HP *</label>
        <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx" required style="border-radius:12px;border:2px solid #eee;padding:13px 16px;font-weight:600">
      </div>
      <div class="col-12">
        <label class="form-label fw-bold" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px">Alamat Lengkap *</label>
        <textarea name="address" class="form-control" rows="3" placeholder="Jl. ... No. ... RT/RW ... Kel. ..." required style="border-radius:12px;border:2px solid #eee;padding:13px 16px;font-weight:600"></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px">Kota *</label>
        <input type="text" name="city" class="form-control" placeholder="Jakarta" required style="border-radius:12px;border:2px solid #eee;padding:13px 16px;font-weight:600">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px">Catatan</label>
        <input type="text" name="notes" class="form-control" placeholder="Catatan untuk kurir..." style="border-radius:12px;border:2px solid #eee;padding:13px 16px;font-weight:600">
      </div>
    </div>
   </div>

   <!-- Payment -->
   <div style="background:#fff;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.07);margin-bottom:20px">
    <h5 style="font-weight:800;margin-bottom:20px">💳 Metode Pembayaran</h5>
    <div class="d-flex flex-column gap-2">
      <?php foreach(['transfer'=>'🏦 Transfer Bank','gopay'=>'💚 GoPay','ovo'=>'💜 OVO','dana'=>'💙 DANA','qris'=>'📱 QRIS'] as $val=>$label):?>
      <label style="display:flex;align-items:center;gap:14px;padding:14px 18px;border:2px solid #eee;border-radius:14px;cursor:pointer;transition:.2s" onmouseover="this.style.borderColor='var(--red)'" onmouseout="if(!this.querySelector('input').checked)this.style.borderColor='#eee'">
        <input type="radio" name="payment" value="<?=$val?>" <?=$val=='transfer'?'checked':''?> style="accent-color:var(--red);width:18px;height:18px" onchange="document.querySelectorAll('form label').forEach(l=>l.style.borderColor='#eee');this.parentElement.style.borderColor='var(--red)'">
        <span style="font-weight:700"><?=$label?></span>
      </label>
      <?php endforeach;?>
    </div>
   </div>

   <button type="submit" class="btn-sk w-100 justify-content-center" style="font-size:1.05rem;padding:16px">
     <i class="fas fa-lock fa-sm"></i> Buat Pesanan Sekarang
   </button>
  </form>
 </div>

 <!-- Summary -->
 <div class="col-lg-5">
  <div style="background:#fff;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.07);position:sticky;top:90px">
   <h5 style="font-weight:800;margin-bottom:20px">🛒 Pesananmu (<?=count($cart)?>)</h5>
   <?php foreach($cart as $item):?>
   <div style="display:flex;gap:14px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #f5f5f5">
     <div style="width:58px;height:58px;background:#f5f5f5;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;flex-shrink:0">
       <?php $em=['👟','🥾','👞','🩴'];
       if(!empty($item['image'])&&file_exists(UPLOAD_DIR.$item['image'])):?>
       <img src="<?=UPLOAD_URL.htmlspecialchars($item['image'])?>" style="width:58px;height:58px;object-fit:cover;border-radius:12px">
       <?php else:echo $em[$item['id']%4];endif;?>
     </div>
     <div style="flex:1">
       <div style="font-weight:700;font-size:.88rem;line-height:1.3"><?=sanitize($item['name'])?></div>
       <div style="font-size:.75rem;color:#aaa">Uk: <?=$item['size']?> · <?=$item['color']?> · ×<?=$item['qty']?></div>
       <div style="font-weight:800;color:var(--red);font-size:.9rem"><?=rp($item['price']*$item['qty'])?></div>
     </div>
   </div>
   <?php endforeach;?>
   <div class="d-flex justify-content-between mb-1" style="font-size:.88rem;color:#666">
     <span>Subtotal</span><span style="font-weight:700"><?=rp($sub)?></span>
   </div>
   <div class="d-flex justify-content-between mb-3" style="font-size:.88rem;color:#666">
     <span>Ongkir</span>
     <span style="font-weight:700;color:<?=$ship==0?'#16a34a':'#111'?>"><?=$ship==0?'GRATIS':rp($ship)?></span>
   </div>
   <hr>
   <div class="d-flex justify-content-between">
     <span style="font-weight:800;font-size:1rem">Total</span>
     <span style="font-weight:900;font-size:1.4rem;color:var(--red)"><?=rp($total)?></span>
   </div>
  </div>
 </div>
</div>
</div>
<?php require_once 'includes/footer.php'; ?>