<?php
$pageTitle='Home';
require_once 'includes/header.php';
$db=db();

// Data
$featured = $db->query("SELECT * FROM products WHERE is_featured=1 ORDER BY rating DESC LIMIT 8");
$newArrivals=$db->query("SELECT * FROM products WHERE is_new=1 ORDER BY created_at DESC LIMIT 4");
$sales=$db->query("SELECT * FROM products WHERE discount_price IS NOT NULL ORDER BY (price-discount_price) DESC LIMIT 4");
$cats=$db->query("SELECT c.*,COUNT(p.id) cnt FROM categories c LEFT JOIN products p ON c.id=p.category_id GROUP BY c.id");
$total_prod=$db->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'];
$total_orders=$db->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$total_brands=$db->query("SELECT COUNT(DISTINCT brand) c FROM products")->fetch_assoc()['c'];

function stars($r){return str_repeat('★',round($r)).str_repeat('☆',5-round($r));}

function pcard($p,$delay=0){
  $disc=$p['discount_price']&&$p['discount_price']<$p['price'];
  $pct=$disc?round((1-$p['discount_price']/$p['price'])*100):0;
  $em=['👟','🥾','👞','🩴'];$e=$em[($p['id']-1)%4];
  $dp=$disc?$p['discount_price']:$p['price'];
  $surl=SITE_URL;
  echo "<div class='col-6 col-md-4 col-lg-3' data-aos='fade-up' data-aos-delay='$delay'>";
  echo "<div class='pcard'><div class='pcard-img'>";
  if($p['image']&&file_exists(UPLOAD_DIR.$p['image']))
    echo "<img src='".UPLOAD_URL.htmlspecialchars($p['image'])."' alt='{$p['name']}'>";
  else echo "<div class='pcard-emoji'>$e</div>";
  echo "<div class='position-absolute top-0 start-0 p-2 d-flex gap-1 flex-wrap'>";
  if($p['is_new']) echo "<span class='badge-new'>New</span>";
  if($disc) echo "<span class='badge-sale'>-{$pct}%</span>";
  if($p['is_featured']) echo "<span class='badge-feat'>⭐ Best</span>";
  echo "</div>";
  echo "<a href='{$surl}/product.php?slug={$p['slug']}' class='position-absolute inset-0 w-100 h-100' style='top:0;left:0'></a>";
  echo "</div><div class='pcard-body'>";
  echo "<div class='pcard-brand'>{$p['brand']}</div>";
  echo "<a href='{$surl}/product.php?slug={$p['slug']}' class='pcard-name d-block mb-1'>{$p['name']}</a>";
  echo "<div class='stars mb-2'>".stars($p['rating'])." <span style='color:#999;font-size:.72rem'>({$p['review_count']})</span></div>";
  echo "<div class='d-flex justify-content-between align-items-end mb-3'><div>";
  if($disc) echo "<div class='price-old'>".rp($p['price'])."</div>";
  echo "<div class='price-now ".($disc?'price-sale':'')."'>".rp($dp)."</div></div>";
  echo "<small style='color:#aaa;font-size:.72rem'>".($p['stock']>0?"Stok {$p['stock']}":"<span style='color:#e00'>Habis</span>")."</small></div>";
  if($p['stock']>0)
    echo "<button class='btn-cart' onclick=\"pickSize({$p['id']},'{$p['sizes']}','{$p['colors']}')\"><i class='fas fa-bag-shopping'></i> Tambah ke Keranjang</button>";
  else
    echo "<button class='btn-cart' disabled style='background:#ddd;cursor:not-allowed;color:#aaa'>Stok Habis</button>";
  echo "</div></div></div>";
}
?>

<!-- ═══ HERO ═══ -->
<section style="min-height:92vh;background:linear-gradient(125deg,#0a0a0a 0%,#1a0005 55%,#2a0008 100%);
                display:flex;align-items:center;position:relative;overflow:hidden">
  <!-- bg blobs -->
  <div style="position:absolute;top:-80px;right:-80px;width:600px;height:600px;
              background:radial-gradient(circle,rgba(232,0,45,.18) 0%,transparent 65%);
              border-radius:50%;animation:blob 8s ease-in-out infinite"></div>
  <div style="position:absolute;bottom:-100px;left:-50px;width:450px;height:450px;
              background:radial-gradient(circle,rgba(255,99,48,.1) 0%,transparent 70%);
              border-radius:50%;animation:blob 6s ease-in-out infinite 2s"></div>
  <!-- grid lines -->
  <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),
              linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);
              background-size:60px 60px"></div>
  <style>
  @keyframes blob{0%,100%{transform:scale(1) rotate(0deg)}50%{transform:scale(1.15) rotate(15deg)}}
  @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-22px)}}
  @keyframes fadeSlideL{from{opacity:0;transform:translateX(-50px)}to{opacity:1;transform:none}}
  @keyframes fadeSlideR{from{opacity:0;transform:translateX(50px)}to{opacity:1;transform:none}}
  .h-left{animation:fadeSlideL .9s ease forwards}
  .h-right{animation:fadeSlideR .9s ease .35s forwards;opacity:0}
  .floating{animation:float 3.5s ease-in-out infinite}
  </style>

  <div class="container position-relative" style="padding:80px 0">
   <div class="row align-items-center">
    <!-- Text -->
    <div class="col-lg-6 h-left">
      <div class="mb-3" style="display:inline-flex;align-items:center;gap:8px;
           background:rgba(232,0,45,.15);border:1px solid rgba(232,0,45,.35);
           border-radius:30px;padding:7px 18px">
        <span style="display:inline-block;width:7px;height:7px;background:var(--red);border-radius:50%;animation:blob 1s ease-in-out infinite"></span>
        <span style="color:#ff8080;font-size:.75rem;font-weight:700;letter-spacing:2px;text-transform:uppercase">Toko Sepatu Lari #1</span>
      </div>
      <h1 class="bebas" style="font-size:clamp(4.5rem,11vw,9rem);line-height:.88;color:#fff;margin-bottom:28px">
        RUN<br><span style="color:var(--red)">FASTER</span><br>GO<br>FURTHER
      </h1>
      <p style="color:#aaa;font-size:1rem;line-height:1.85;max-width:440px;margin-bottom:36px">
        Koleksi sepatu lari premium dari <strong style="color:#fff">Nike, Adidas, ASICS, Brooks, Hoka</strong> dan lebih banyak lagi — semuanya ada di SpeedKicks, authentic & terpercaya.
      </p>
      <div class="d-flex gap-3 flex-wrap">
        <a href="products.php" class="btn-sk" style="font-size:.95rem;padding:15px 32px">
          <i class="fas fa-shoe-prints"></i> Shop Now
        </a>
        <a href="products.php?sale=1" style="display:inline-flex;align-items:center;gap:8px;color:#eee;
              font-weight:700;padding:15px 24px;border:2px solid rgba(255,255,255,.15);
              border-radius:10px;text-decoration:none;transition:.3s"
           onmouseover="this.style.borderColor='rgba(255,255,255,.5)'"
           onmouseout="this.style.borderColor='rgba(255,255,255,.15)'">
          🔥 Flash Sale <i class="fas fa-arrow-right"></i>
        </a>
      </div>
      <!-- stats -->
      <div class="d-flex gap-4 mt-5 flex-wrap">
        <?php foreach([[$total_prod.'+','Produk'],[$total_brands.'+','Brand'],[max($total_orders,500).'+','Pelanggan'],['4.9★','Rating']] as $s):?>
        <div>
          <div class="bebas" style="font-size:2.8rem;color:var(--red);line-height:1"><?=$s[0]?></div>
          <div style="color:#555;font-size:.72rem;text-transform:uppercase;letter-spacing:1px"><?=$s[1]?></div>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <!-- Visual -->
    <div class="col-lg-6 text-center h-right d-none d-lg-block">
      <div class="floating" style="font-size:14rem;line-height:1;filter:drop-shadow(0 30px 80px rgba(232,0,45,.4))">👟</div>
      <div style="position:absolute;top:15%;right:8%;background:#fff;border-radius:18px;padding:16px 20px;
                  box-shadow:0 12px 50px rgba(0,0,0,.3);animation:float 2.8s ease-in-out infinite">
        <div style="font-size:.65rem;color:#888;font-weight:700;text-transform:uppercase;letter-spacing:1px">Best Seller</div>
        <div style="font-weight:800;font-size:.9rem;color:#111">Nike Vaporfly 3</div>
        <div style="color:var(--red);font-weight:800;font-size:.95rem"><?=rp(3199000)?></div>
      </div>
      <div style="position:absolute;bottom:18%;left:5%;background:#fff;border-radius:18px;padding:16px 20px;
                  box-shadow:0 12px 50px rgba(0,0,0,.3);animation:float 3.2s ease-in-out infinite .6s">
        <div style="color:var(--gold);font-size:1rem">★★★★★</div>
        <div style="font-size:.82rem;font-weight:600;color:#333">1,000+ Reviews</div>
      </div>
    </div>
   </div>
  </div>
</section>

<!-- ═══ BRANDS MARQUEE ═══ -->
<div style="background:#f3f3f3;border-bottom:1px solid #e8e8e8;overflow:hidden;padding:18px 0">
  <div style="display:flex;gap:64px;animation:marquee 25s linear infinite;white-space:nowrap">
    <?php for($i=0;$i<3;$i++): foreach(['NIKE','ADIDAS','ASICS','NEW BALANCE','HOKA','BROOKS','SALOMON','SAUCONY','PUMA','MIZUNO'] as $b):?>
    <span class="bebas" style="font-size:1.5rem;letter-spacing:2px;color:#ccc;cursor:default;flex-shrink:0;transition:.2s"
          onmouseover="this.style.color='var(--red)'" onmouseout="this.style.color='#ccc'"><?=$b?></span>
    <?php endforeach;endfor;?>
  </div>
</div>
<style>@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-33.33%)}}</style>

<!-- ═══ CATEGORIES ═══ -->
<section class="py-5">
 <div class="container">
  <div class="text-center mb-5" data-aos="fade-up">
    <div class="sec-label">Jelajahi Koleksi</div>
    <h2 class="sec-title">KATEGORI <span>PRODUK</span></h2>
  </div>
  <?php
  $palette=['#E8002D','#FF6330','#2563EB','#059669','#7C3AED'];
  $ci=0; $cats=db()->query("SELECT c.*,COUNT(p.id) cnt FROM categories c LEFT JOIN products p ON c.id=p.category_id GROUP BY c.id");
  echo "<div class='row g-3'>";
  while($c=$cats->fetch_assoc()){
    $col=$palette[$ci%count($palette)]; $dl=$ci*80;
    echo "<div class='col-6 col-md-4 col-lg' data-aos='fade-up' data-aos-delay='$dl'>
      <a href='products.php?cat={$c['slug']}' class='text-decoration-none'>
       <div style='border:2px solid {$col}20;border-radius:18px;padding:28px 16px;text-align:center;background:{$col}08;transition:.3s'
            onmouseover=\"this.style.background='{$col}18';this.style.borderColor='{$col}';this.style.transform='translateY(-6px)'\"
            onmouseout=\"this.style.background='{$col}08';this.style.borderColor='{$col}20';this.style.transform='none'\">
        <div style='font-size:2.6rem;margin-bottom:12px'>{$c['icon']}</div>
        <div style='font-weight:800;color:#111;margin-bottom:4px;font-size:.92rem'>{$c['name']}</div>
        <div style='color:{$col};font-size:.78rem;font-weight:700'>{$c['cnt']} Produk</div>
       </div></a></div>"; $ci++;
  }
  echo "</div>";
  ?>
 </div>
</section>

<!-- ═══ FEATURED PRODUCTS ═══ -->
<section class="py-5" style="background:#f8f8f8">
 <div class="container">
  <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
    <div data-aos="fade-right"><div class="sec-label">Pilihan Terbaik</div><h2 class="sec-title mb-0">PRODUK <span>UNGGULAN</span></h2></div>
    <a href="products.php?featured=1" class="btn-sk-outline" data-aos="fade-left">Lihat Semua <i class="fas fa-arrow-right"></i></a>
  </div>
  <div class="row g-4">
    <?php $i=0;while($p=$featured->fetch_assoc()){pcard($p,$i*60);$i++;} ?>
  </div>
 </div>
</section>

<!-- ═══ PROMO BANNERS ═══ -->
<section class="py-5">
 <div class="container">
  <div class="row g-4">
   <div class="col-md-6" data-aos="fade-right">
    <div style="background:linear-gradient(135deg,#E8002D,#ff6b35);border-radius:22px;padding:44px;
                color:#fff;position:relative;overflow:hidden;min-height:190px;display:flex;flex-direction:column;justify-content:center">
     <div style="position:absolute;right:-30px;bottom:-30px;font-size:9rem;opacity:.12;line-height:1">🔥</div>
     <div style="font-size:.72rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;opacity:.8;margin-bottom:8px">Flash Sale</div>
     <h3 class="bebas" style="font-size:2.6rem;margin-bottom:8px">DISKON SAMPAI 30%</h3>
     <p style="opacity:.85;margin-bottom:20px;font-size:.9rem">Koleksi sepatu road running pilihan</p>
     <a href="products.php?sale=1" style="display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.2);
        color:#fff;text-decoration:none;font-weight:700;font-size:.82rem;padding:11px 22px;border-radius:10px;width:fit-content;transition:.2s"
        onmouseover="this.style.background='rgba(255,255,255,.35)'" onmouseout="this.style.background='rgba(255,255,255,.2)'">
       Shop Sale <i class="fas fa-arrow-right"></i></a>
    </div>
   </div>
   <div class="col-md-6" data-aos="fade-left">
    <div style="background:linear-gradient(135deg,#111,#2a2a2a);border-radius:22px;padding:44px;
                color:#fff;position:relative;overflow:hidden;min-height:190px;display:flex;flex-direction:column;justify-content:center">
     <div style="position:absolute;right:-30px;bottom:-30px;font-size:9rem;opacity:.08;line-height:1">✨</div>
     <div style="font-size:.72rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--red);margin-bottom:8px">New Arrivals</div>
     <h3 class="bebas" style="font-size:2.6rem;margin-bottom:8px">KOLEKSI TERBARU</h3>
     <p style="color:#aaa;margin-bottom:20px;font-size:.9rem">Sepatu trail & road running 2024/2025</p>
     <a href="products.php?new=1" style="display:inline-flex;align-items:center;gap:7px;background:rgba(232,0,45,.25);
        color:#fff;text-decoration:none;font-weight:700;font-size:.82rem;padding:11px 22px;border-radius:10px;width:fit-content;transition:.2s"
        onmouseover="this.style.background='var(--red)'" onmouseout="this.style.background='rgba(232,0,45,.25)'">
       Lihat Baru <i class="fas fa-arrow-right"></i></a>
    </div>
   </div>
  </div>
 </div>
</section>

<!-- ═══ NEW ARRIVALS ═══ -->
<section class="py-5" style="background:#f8f8f8">
 <div class="container">
  <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
    <div data-aos="fade-right"><div class="sec-label" style="color:var(--accent)">Just Arrived</div><h2 class="sec-title mb-0">PRODUK <span>TERBARU</span></h2></div>
    <a href="products.php?new=1" class="btn-sk-outline" data-aos="fade-left">Lihat Semua <i class="fas fa-arrow-right"></i></a>
  </div>
  <div class="row g-4"><?php $i=0;while($p=$newArrivals->fetch_assoc()){pcard($p,$i*70);$i++;}?></div>
 </div>
</section>

<!-- ═══ WHY US ═══ -->
<section class="py-5" style="background:#0a0a0a">
 <div class="container">
  <div class="text-center mb-5" data-aos="fade-up">
    <div class="sec-label">Keunggulan Kami</div>
    <h2 class="sec-title" style="color:#fff">KENAPA <span>SPEEDKICKS?</span></h2>
  </div>
  <div class="row g-4">
  <?php foreach([
    ['🏅','Produk Original','100% garansi keaslian dengan bukti pembelian resmi distributor.'],
    ['🚀','Pengiriman Cepat','Same-day packing. Pengiriman ke seluruh Indonesia dengan berbagai kurir.'],
    ['💬','Expert Support','Tim ahli lari siap membantu via WhatsApp 24/7.'],
    ['🔄','Easy Return','30 hari garansi pengembalian produk yang tidak sesuai.'],
    ['💳','Cicilan 0%','Tersedia untuk semua bank dengan pembelian min. Rp 1 juta.'],
    ['🏃','Komunitas Runner','Event, tips, dan diskusi eksklusif untuk komunitas SpeedKicks.'],
  ] as $i=>[$ic,$ti,$de]):?>
  <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="<?=$i*80?>">
   <div style="background:#111;border-radius:18px;padding:28px;height:100%;border:1px solid #1f1f1f;transition:.3s"
        onmouseover="this.style.borderColor='var(--red)';this.style.background='#1b0003'"
        onmouseout="this.style.borderColor='#1f1f1f';this.style.background='#111'">
    <div style="font-size:2.4rem;margin-bottom:14px"><?=$ic?></div>
    <h5 style="color:#fff;font-weight:800;margin-bottom:8px"><?=$ti?></h5>
    <p style="color:#555;font-size:.86rem;line-height:1.75;margin:0"><?=$de?></p>
   </div>
  </div>
  <?php endforeach;?>
  </div>
 </div>
</section>

<?php require_once 'includes/footer.php';?>