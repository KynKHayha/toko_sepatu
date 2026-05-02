<?php
$pageTitle='Pesanan Berhasil';
require_once 'includes/header.php';
$order=$_SESSION['last_order']??null;
if(!$order){header('Location:'.SITE_URL.'/index.php');exit;}
?>
<div class="container py-5" style="max-width:600px;text-align:center">
  <style>@keyframes popIn{0%{transform:scale(0);opacity:0}80%{transform:scale(1.15)}100%{transform:scale(1);opacity:1}}</style>
  <div style="background:#fff;border-radius:28px;padding:60px 40px;box-shadow:0 8px 40px rgba(0,0,0,.1)">
    <div style="font-size:5rem;animation:popIn .6s ease forwards;margin-bottom:20px">🎉</div>
    <h2 style="font-weight:900;color:#111;margin-bottom:8px">Pesanan Berhasil!</h2>
    <p style="color:#888;margin-bottom:28px">Terima kasih, <strong style="color:#111"><?=sanitize($order['name'])?></strong>! Pesananmu sudah kami terima.</p>

    <div style="background:#f8f8f8;border-radius:18px;padding:24px;margin-bottom:28px">
      <div style="font-size:.75rem;color:#aaa;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">Nomor Pesanan</div>
      <div style="font-family:'Bebas Neue',sans-serif;font-size:1.8rem;letter-spacing:2px;color:var(--red)"><?=sanitize($order['number'])?></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4" style="background:#f8f8f8;border-radius:14px;padding:16px 20px">
      <span style="color:#666;font-size:.9rem">Total Pembayaran</span>
      <span style="font-weight:900;font-size:1.3rem;color:#111"><?=rp($order['total'])?></span>
    </div>

    <?php if($order['pay']==='transfer'):?>
    <div style="background:#fffbeb;border:2px solid #fbbf24;border-radius:14px;padding:18px 20px;margin-bottom:24px;text-align:left">
      <div style="font-weight:800;margin-bottom:8px;color:#92400e">📋 Info Transfer</div>
      <div style="font-size:.88rem;color:#78350f;line-height:1.8">
        Bank BCA: <strong>1234-5678-90</strong> a/n Maroon Company<br>
        Bank Mandiri: <strong>987-654-321</strong> a/n Maroon Company<br>
        <small>Konfirmasi via WhatsApp setelah transfer</small>
      </div>
    </div>
    <?php endif;?>

    <a href="products.php" class="btn-sk w-100 justify-content-center mb-3" style="font-size:.95rem;padding:14px">
      <i class="fas fa-shoe-prints"></i> Lanjut Belanja
    </a>
    <a href="orders.php?number=<?=urlencode($order['number'])?>" style="display:block;color:var(--red);font-weight:700;font-size:.88rem;text-decoration:none">
      Cek Status Pesanan →
    </a>
  </div>
</div>
<?php unset($_SESSION['last_order']); require_once 'includes/footer.php';?>