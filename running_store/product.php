<?php
require_once 'includes/header.php';
$db=db();
$slug=sanitize($_GET['slug']??'');
if(!$slug){header('Location:'.SITE_URL.'/products.php');exit;}

$st=$db->prepare("SELECT p.*,c.name cat_name,c.slug cat_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.slug=? LIMIT 1");
$st->bind_param('s',$slug);$st->execute();$p=$st->get_result()->fetch_assoc();
if(!$p){header('Location:'.SITE_URL.'/products.php');exit;}

$pageTitle=$p['name'];
$disc=$p['discount_price']&&$p['discount_price']<$p['price'];
$dp=$disc?$p['discount_price']:$p['price'];
$pct=$disc?round((1-$p['discount_price']/$p['price'])*100):0;
$sizes=array_map('trim',explode(',',$p['sizes']));
$colors=array_map('trim',explode(',',$p['colors']));

// Related
$related=$db->prepare("SELECT * FROM products WHERE category_id=? AND id!=? ORDER BY rating DESC LIMIT 4");
$related->bind_param('ii',$p['category_id'],$p['id']);$related->execute();$relProd=$related->get_result();

function stars($r){return str_repeat('★',round($r)).str_repeat('☆',5-round($r));}
$em=['👟','🥾','👞','🩴'];$e=$em[($p['id']-1)%4];
?>

<!-- Breadcrumb -->
<div class="container mt-4 mb-2">
  <nav style="font-size:.82rem;color:#aaa">
    <a href="<?=SITE_URL?>/index.php" style="color:#aaa;text-decoration:none">Home</a> /
    <a href="<?=SITE_URL?>/products.php" style="color:#aaa;text-decoration:none">Produk</a>
    <?php if($p['cat_name']):?> / <a href="<?=SITE_URL?>/products.php?cat=<?=$p['cat_slug']?>" style="color:#aaa;text-decoration:none"><?=sanitize($p['cat_name'])?></a><?php endif;?>
    / <span style="color:#333"><?=sanitize($p['name'])?></span>
  </nav>
</div>

<div class="container py-4">
 <div class="row g-5">

  <!-- ═══ IMAGE ═══ -->
  <div class="col-lg-5">
   <div style="background:linear-gradient(135deg,#f8f8f8,#efefef);border-radius:24px;padding:60px 40px;
               display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;min-height:420px">
    <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:radial-gradient(circle,rgba(232,0,45,.08),transparent);border-radius:50%"></div>
    <?php if($p['image']&&file_exists(UPLOAD_DIR.$p['image'])):?>
    <img src="<?=UPLOAD_URL.htmlspecialchars($p['image'])?>" alt="<?=sanitize($p['name'])?>"
         style="max-width:100%;max-height:340px;object-fit:contain;position:relative">
    <?php else:?>
    <div style="font-size:10rem;line-height:1;filter:drop-shadow(0 20px 60px rgba(0,0,0,.15));position:relative"><?=$e?></div>
    <?php endif;?>
    <!-- Badges -->
    <div class="position-absolute top-0 start-0 p-3 d-flex gap-2 flex-column">
      <?php if($p['is_new']):?><span class="badge-new">New</span><?php endif;?>
      <?php if($disc):?><span class="badge-sale">-<?=$pct?>% OFF</span><?php endif;?>
      <?php if($p['is_featured']):?><span class="badge-feat">⭐ Best</span><?php endif;?>
    </div>
   </div>
  </div>

  <!-- ═══ INFO ═══ -->
  <div class="col-lg-7">
    <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--red);margin-bottom:6px"><?=sanitize($p['brand'])?> <?=sanitize($p['cat_name']??'')?></div>
    <h1 style="font-weight:900;font-size:clamp(1.6rem,3vw,2.3rem);line-height:1.2;margin-bottom:12px"><?=sanitize($p['name'])?></h1>

    <div class="d-flex align-items-center gap-3 mb-4">
      <div class="stars" style="font-size:1rem"><?=stars($p['rating'])?></div>
      <span style="font-size:.85rem;color:#888"><?=number_format($p['rating'],1)?> (<?=$p['review_count']?> ulasan)</span>
      <span style="color:#888">·</span>
      <span style="font-size:.85rem;color:<?=$p['stock']>0?'#16a34a':'#dc2626';?>;font-weight:700">
        <?=$p['stock']>0?"✓ Stok tersedia ({$p['stock']})":"✗ Stok habis"?>
      </span>
    </div>

    <!-- Price -->
    <div class="mb-4 p-4" style="background:#f8f8f8;border-radius:16px">
      <?php if($disc):?>
      <div style="color:#aaa;text-decoration:line-through;font-size:1rem"><?=rp($p['price'])?></div>
      <div style="font-size:2rem;font-weight:900;color:var(--red)"><?=rp($dp)?></div>
      <div style="color:#16a34a;font-size:.85rem;font-weight:700">Hemat <?=rp($p['price']-$dp)?> (<?=$pct?>% off)</div>
      <?php else:?>
      <div style="font-size:2rem;font-weight:900;color:#111"><?=rp($dp)?></div>
      <?php endif;?>
    </div>

    <!-- Description -->
    <p style="color:#555;line-height:1.85;margin-bottom:24px;font-size:.93rem"><?=sanitize($p['description'])?></p>

    <!-- Specs -->
    <?php if($p['weight']):?>
    <div class="d-flex gap-4 mb-4 flex-wrap">
      <div style="background:#f5f5f5;border-radius:12px;padding:12px 18px;text-align:center">
        <div style="font-size:.7rem;color:#888;text-transform:uppercase;letter-spacing:.8px">Berat</div>
        <div style="font-weight:800;font-size:1rem"><?=$p['weight']?>g</div>
      </div>
      <div style="background:#f5f5f5;border-radius:12px;padding:12px 18px;text-align:center">
        <div style="font-size:.7rem;color:#888;text-transform:uppercase;letter-spacing:.8px">Rating</div>
        <div style="font-weight:800;font-size:1rem"><?=number_format($p['rating'],1)?>/5</div>
      </div>
      <div style="background:#f5f5f5;border-radius:12px;padding:12px 18px;text-align:center">
        <div style="font-size:.7rem;color:#888;text-transform:uppercase;letter-spacing:.8px">Reviews</div>
        <div style="font-weight:800;font-size:1rem"><?=$p['review_count']?></div>
      </div>
    </div>
    <?php endif;?>

    <!-- Size picker -->
    <div class="mb-4">
      <div style="font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:.8px;margin-bottom:10px">
        Pilih Ukuran <span id="sz-display" style="color:var(--red);font-size:1rem"></span>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <?php foreach($sizes as $sz):?>
        <button onclick="selSize(this,'<?=$sz?>')" class="size-pick"
                style="padding:10px 16px;border:2px solid #e0e0e0;border-radius:10px;background:#fff;
                       font-weight:700;font-size:.88rem;cursor:pointer;transition:.2s"><?=$sz?></button>
        <?php endforeach;?>
      </div>
    </div>

    <!-- Color picker -->
    <div class="mb-4">
      <div style="font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:.8px;margin-bottom:10px">
        Warna <span id="col-display" style="color:var(--red)"></span>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <?php foreach($colors as $cl):?>
        <button onclick="selColor(this,'<?=htmlspecialchars($cl)?>')" class="color-pick"
                style="padding:9px 16px;border:2px solid #e0e0e0;border-radius:10px;background:#fff;
                       font-weight:600;font-size:.84rem;cursor:pointer;transition:.2s"><?=$cl?></button>
        <?php endforeach;?>
      </div>
    </div>

    <!-- Qty + Cart -->
    <div class="d-flex gap-3 mb-4 flex-wrap">
      <div class="d-flex align-items-center" style="border:2px solid #e0e0e0;border-radius:12px;overflow:hidden">
        <button onclick="changeQty(-1)" style="width:44px;height:48px;border:none;background:#fff;font-size:1.2rem;font-weight:700;cursor:pointer">−</button>
        <input type="number" id="qty" value="1" min="1" max="<?=$p['stock']?>"
               style="width:60px;height:48px;border:none;text-align:center;font-weight:800;font-size:1rem;outline:none">
        <button onclick="changeQty(1)" style="width:44px;height:48px;border:none;background:#fff;font-size:1.2rem;font-weight:700;cursor:pointer">+</button>
      </div>
      <?php if($p['stock']>0):?>
      <button onclick="doAddCart(<?=$p['id']?>)" class="btn-sk" style="flex:1;font-size:1rem;padding:14px 28px;justify-content:center">
        <i class="fas fa-bag-shopping"></i> Tambah ke Keranjang
      </button>
      <a href="<?=SITE_URL?>/cart.php" class="btn-sk-outline" style="padding:14px 20px;font-size:1rem">
        <i class="fas fa-bolt"></i>
      </a>
      <?php else:?>
      <button class="btn-sk" disabled style="flex:1;background:#ddd;cursor:not-allowed;color:#aaa">Stok Habis</button>
      <?php endif;?>
    </div>

    <!-- Trust badges -->
    <div class="d-flex gap-3 flex-wrap" style="font-size:.78rem;color:#888">
      <?php foreach(['🛡️ Original 100%','🚀 Free Ongkir >500rb','🔄 30hr Return','💳 Cicilan 0%'] as $b):?>
      <span style="display:flex;align-items:center;gap:4px"><?=$b?></span>
      <?php endforeach;?>
    </div>
  </div>
 </div>

 <!-- ═══ RELATED ═══ -->
 <div class="mt-5 pt-3">
  <h3 style="font-weight:900;font-size:1.6rem;margin-bottom:28px">Produk <span style="color:var(--red)">Terkait</span></h3>
  <div class="row g-4">
  <?php while($r=$relProd->fetch_assoc()):
    $rd=$r['discount_price']&&$r['discount_price']<$r['price'];
    $rp=$rd?$r['discount_price']:$r['price'];
    $e=$em[($r['id']-1)%4];
  ?>
  <div class="col-6 col-md-3">
   <div class="pcard">
    <div class="pcard-img">
      <?php if($r['image']&&file_exists(UPLOAD_DIR.$r['image'])):?>
      <img src="<?=UPLOAD_URL.htmlspecialchars($r['image'])?>" alt="<?=sanitize($r['name'])?>">
      <?php else:?><div class="pcard-emoji"><?=$e?></div><?php endif;?>
      <?php if($r['is_new']):?><div class="position-absolute top-0 start-0 p-2"><span class="badge-new">New</span></div><?php endif;?>
      <a href="<?=SITE_URL?>/product.php?slug=<?=$r['slug']?>" class="position-absolute w-100 h-100" style="top:0;left:0"></a>
    </div>
    <div class="pcard-body">
      <div class="pcard-brand"><?=$r['brand']?></div>
      <a href="<?=SITE_URL?>/product.php?slug=<?=$r['slug']?>" class="pcard-name d-block mb-2"><?=sanitize($r['name'])?></a>
      <div class="price-now <?=$rd?'price-sale':''?>"><?=rp($rp)?></div>
    </div>
   </div>
  </div>
  <?php endwhile;?>
  </div>
 </div>
</div>

<script>
let selSz='',selCol='';
function selSize(btn,sz){
  document.querySelectorAll('.size-pick').forEach(b=>{b.style.borderColor='#e0e0e0';b.style.background='#fff';b.style.color='#333'});
  btn.style.borderColor='var(--red)';btn.style.background='var(--red)';btn.style.color='#fff';
  selSz=sz;document.getElementById('sz-display').textContent='– '+sz;
}
function selColor(btn,cl){
  document.querySelectorAll('.color-pick').forEach(b=>{b.style.borderColor='#e0e0e0';b.style.background='#fff';b.style.color='#333'});
  btn.style.borderColor='var(--red)';btn.style.background='var(--red)';btn.style.color='#fff';
  selCol=cl;document.getElementById('col-display').textContent='– '+cl;
}
function changeQty(d){
  const q=document.getElementById('qty');
  q.value=Math.max(1,Math.min(<?=$p['stock']?>,parseInt(q.value||1)+d));
}
function doAddCart(id){
  if(!selSz){showToast('⚠️ Pilih ukuran dulu!',false);return;}
  if(!selCol){showToast('⚠️ Pilih warna dulu!',false);return;}
  addToCart(id,selSz,selCol,document.getElementById('qty').value);
}
</script>
<?php require_once 'includes/footer.php';?>