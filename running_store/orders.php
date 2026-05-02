<?php
$pageTitle='Cek Pesanan';
require_once 'includes/header.php';
$db=db();
$order=null;$items=[];
if(!empty($_GET['number'])){
  $num=sanitize($_GET['number']);
  $st=$db->prepare("SELECT * FROM orders WHERE order_number=? LIMIT 1");
  $st->bind_param('s',$num);$st->execute();
  $order=$st->get_result()->fetch_assoc();
  if($order){
    $ist=$db->prepare("SELECT * FROM order_items WHERE order_id=?");
    $ist->bind_param('i',$order['id']);$ist->execute();
    $items=$ist->get_result()->fetch_all(MYSQLI_ASSOC);
  }
}
$statusMap=['pending'=>['⏳','Menunggu Konfirmasi','#f59e0b'],'processing'=>['⚙️','Diproses','#3b82f6'],'shipped'=>['🚚','Dikirim','#8b5cf6'],'delivered'=>['✅','Terkirim','#16a34a'],'cancelled'=>['❌','Dibatalkan','#ef4444']];
?>
<div class="container py-5" style="max-width:800px">
<h2 style="font-weight:900;margin-bottom:30px">📦 Cek Pesanan</h2>

<form method="GET" class="mb-5">
  <div style="display:flex;gap:0;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.08)">
    <input type="text" name="number" value="<?=sanitize($_GET['number']??'')?>" placeholder="Masukkan Nomor Pesanan (contoh: SKK-20240101-XXXXX)"
           style="flex:1;padding:16px 22px;border:2px solid #eee;border-radius:14px 0 0 14px;border-right:none;font-size:.95rem;font-weight:600;outline:none">
    <button type="submit" class="btn-sk" style="border-radius:0 14px 14px 0;padding:16px 28px;font-size:.95rem">
      <i class="fas fa-search"></i> Cari
    </button>
  </div>
</form>

<?php if(isset($_GET['number'])&&!$order):?>
<div style="text-align:center;padding:60px;background:#fff;border-radius:20px;box-shadow:0 4px 16px rgba(0,0,0,.06)">
  <div style="font-size:3.5rem;margin-bottom:16px">😕</div>
  <h4 style="color:#555">Nomor pesanan tidak ditemukan</h4>
  <p style="color:#aaa">Pastikan nomor pesanan sudah benar</p>
</div>
<?php elseif($order):
  $st=$statusMap[$order['status']]??['❓','Unknown','#aaa'];
?>
<div style="background:#fff;border-radius:22px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,.07)">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
      <div style="font-size:.72rem;color:#aaa;text-transform:uppercase;letter-spacing:1px">Nomor Pesanan</div>
      <div class="bebas" style="font-size:1.6rem;letter-spacing:2px;color:var(--red)"><?=sanitize($order['order_number'])?></div>
      <div style="font-size:.82rem;color:#aaa">Tanggal: <?=date_id($order['created_at'])?></div>
    </div>
    <div style="background:<?=$st[2]?>18;color:<?=$st[2]?>;border:1.5px solid <?=$st[2]?>40;padding:10px 18px;border-radius:30px;font-weight:700;font-size:.9rem">
      <?=$st[0]?> <?=$st[1]?>
    </div>
  </div>

  <!-- Progress bar -->
  <?php
  $steps=['pending','processing','shipped','delivered'];
  $ci=array_search($order['status'],$steps);if($ci===false)$ci=-1;
  ?>
  <div class="mb-4" style="background:#f8f8f8;border-radius:16px;padding:20px">
    <div style="display:flex;justify-content:space-between;position:relative">
      <div style="position:absolute;top:16px;left:16px;right:16px;height:3px;background:#e5e7eb;z-index:0"></div>
      <div style="position:absolute;top:16px;left:16px;height:3px;background:var(--red);z-index:1;width:<?=max(0,min(100,($ci/(count($steps)-1))*100))?>%"></div>
      <?php foreach($steps as $si=>$s):
        $done=$si<=$ci;
        $sc=$statusMap[$s];
      ?>
      <div style="text-align:center;flex:1;position:relative;z-index:2">
        <div style="width:36px;height:36px;border-radius:50%;background:<?=$done?'var(--red)':'#e5e7eb'?>;
                    color:<?=$done?'#fff':'#aaa'?>;display:flex;align-items:center;justify-content:center;
                    font-size:1rem;margin:0 auto 8px;box-shadow:<?=$done?'0 4px 12px rgba(232,0,45,.3)':'none'?>"><?=$sc[0]?></div>
        <div style="font-size:.7rem;font-weight:700;color:<?=$done?'#111':'#bbb'?>"><?=$sc[1]?></div>
      </div>
      <?php endforeach;?>
    </div>
  </div>

  <!-- Items -->
  <h6 style="font-weight:800;margin-bottom:14px">Produk Dipesan</h6>
  <?php foreach($items as $it):?>
  <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #f5f5f5;flex-wrap:wrap;gap:8px">
    <div>
      <div style="font-weight:700;font-size:.9rem"><?=sanitize($it['product_name'])?></div>
      <div style="font-size:.78rem;color:#aaa"><?=$it['brand']?> · Uk: <?=$it['size']?> · <?=$it['color']?> · ×<?=$it['quantity']?></div>
    </div>
    <div style="font-weight:800;color:var(--red)"><?=rp($it['subtotal'])?></div>
  </div>
  <?php endforeach;?>

  <!-- Summary -->
  <div class="mt-4">
    <div class="d-flex justify-content-between mb-1 text-muted" style="font-size:.88rem"><span>Subtotal</span><span><?=rp($order['subtotal'])?></span></div>
    <div class="d-flex justify-content-between mb-2 text-muted" style="font-size:.88rem"><span>Ongkir</span><span><?=$order['shipping_cost']>0?rp($order['shipping_cost']):'GRATIS'?></span></div>
    <hr>
    <div class="d-flex justify-content-between"><span style="font-weight:800">Total</span><span style="font-weight:900;font-size:1.2rem;color:var(--red)"><?=rp($order['total'])?></span></div>
  </div>

  <!-- Customer info -->
  <div style="background:#f8f8f8;border-radius:14px;padding:18px;margin-top:20px">
    <h6 style="font-weight:800;margin-bottom:12px;font-size:.88rem;text-transform:uppercase;letter-spacing:.8px;color:#888">Info Pengiriman</h6>
    <div style="font-size:.88rem;line-height:1.9">
      <strong><?=sanitize($order['customer_name'])?></strong><br>
      <?=sanitize($order['customer_phone'])?><br>
      <?=sanitize($order['shipping_address'])?>, <?=sanitize($order['city'])?>
    </div>
  </div>
</div>
<?php endif;?>
</div>
<?php require_once 'includes/footer.php';?>