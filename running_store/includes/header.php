<?php require_once __DIR__.'/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= ($pageTitle??'')? sanitize($pageTitle).' – ':'' ?><?= SITE_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
:root{
  --red:#E8002D;--red2:#b5001f;--dark:#0a0a0a;--mid:#1c1c1e;
  --accent:#FF6330;--gold:#f0b429;
  --card-r:18px;--ease:cubic-bezier(.25,.8,.25,1);
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Plus Jakarta Sans',sans-serif;color:#111;background:#fff;overflow-x:hidden}
.bebas{font-family:'Bebas Neue',sans-serif;letter-spacing:2px}

/* ─── ANNOUNCEMENT ─── */
.ann{background:var(--dark);color:#eee;font-size:.78rem;text-align:center;padding:9px;
     letter-spacing:.6px;overflow:hidden;white-space:nowrap}
.ann-inner{display:inline-flex;gap:60px;animation:marquee 30s linear infinite}
@keyframes marquee{0%{transform:translateX(100vw)}100%{transform:translateX(-100%)}}

/* ─── NAV ─── */
.navbar-sk{background:#fff;box-shadow:0 2px 20px rgba(0,0,0,.07);
           position:sticky;top:0;z-index:1000;transition:.3s}
.navbar-sk.scrolled{box-shadow:0 4px 30px rgba(0,0,0,.13)}
.brand{font-family:'Bebas Neue',sans-serif;font-size:2rem;letter-spacing:3px;text-decoration:none}
.brand span:first-child{color:var(--red)}
.brand span:last-child{color:#111}
.nav-link{font-weight:600;font-size:.83rem;letter-spacing:.6px;text-transform:uppercase;
          color:#333!important;padding:8px 14px!important;border-radius:8px;transition:.2s}
.nav-link:hover,.nav-link.active{color:var(--red)!important;background:rgba(232,0,45,.07)}
.cart-btn{position:relative;color:#222;font-size:1.1rem;text-decoration:none;transition:.2s}
.cart-btn:hover{color:var(--red)}
.cart-dot{position:absolute;top:-7px;right:-7px;background:var(--red);color:#fff;
           border-radius:50%;width:18px;height:18px;font-size:.65rem;font-weight:800;
           display:flex;align-items:center;justify-content:center}
.btn-sk{background:var(--red);color:#fff!important;border:none;padding:10px 22px;
        border-radius:10px;font-weight:700;font-size:.83rem;letter-spacing:.5px;
        text-transform:uppercase;transition:.3s;text-decoration:none;display:inline-flex;
        align-items:center;gap:7px;cursor:pointer;white-space:nowrap}
.btn-sk:hover{background:var(--red2);transform:translateY(-2px);
              box-shadow:0 8px 24px rgba(232,0,45,.32)}
.btn-sk-outline{background:transparent;color:var(--red)!important;border:2px solid var(--red);
                padding:9px 22px;border-radius:10px;font-weight:700;font-size:.83rem;
                letter-spacing:.5px;text-transform:uppercase;transition:.3s;
                text-decoration:none;display:inline-flex;align-items:center;gap:7px}
.btn-sk-outline:hover{background:var(--red);color:#fff!important}

/* ─── PRODUCT CARD ─── */
.pcard{border:none;border-radius:var(--card-r);overflow:hidden;
       box-shadow:0 4px 18px rgba(0,0,0,.07);transition:all .35s var(--ease);
       background:#fff;height:100%;display:flex;flex-direction:column}
.pcard:hover{transform:translateY(-8px);box-shadow:0 16px 48px rgba(232,0,45,.14)}
.pcard-img{position:relative;height:220px;overflow:hidden;
            background:linear-gradient(135deg,#f5f5f5,#ebebeb);
            display:flex;align-items:center;justify-content:center}
.pcard-img img{width:100%;height:100%;object-fit:cover;transition:.4s}
.pcard:hover .pcard-img img{transform:scale(1.07)}
.pcard-emoji{font-size:5.5rem;line-height:1;filter:drop-shadow(0 6px 12px rgba(0,0,0,.12))}
.pcard-body{padding:16px;flex:1;display:flex;flex-direction:column}
.pcard-brand{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#888}
.pcard-name{font-weight:800;font-size:.92rem;line-height:1.35;color:#111;
             text-decoration:none;transition:.2s}
.pcard-name:hover{color:var(--red)}
.stars{color:var(--gold);font-size:.75rem}
.price-old{text-decoration:line-through;color:#bbb;font-size:.8rem}
.price-now{font-size:1.18rem;font-weight:800;color:#111}
.price-sale{color:var(--red)}
.badge-new{background:var(--accent);color:#fff;font-size:.65rem;font-weight:700;
            padding:3px 9px;border-radius:20px;text-transform:uppercase;letter-spacing:.8px}
.badge-sale{background:var(--red);color:#fff;font-size:.65rem;font-weight:700;
             padding:3px 9px;border-radius:20px;text-transform:uppercase;letter-spacing:.8px}
.badge-feat{background:var(--gold);color:#333;font-size:.65rem;font-weight:700;
             padding:3px 9px;border-radius:20px;letter-spacing:.5px}
.btn-cart{background:var(--dark);color:#fff;border:none;padding:11px;border-radius:11px;
           font-weight:700;font-size:.82rem;width:100%;transition:.3s;cursor:pointer;
           display:flex;align-items:center;justify-content:center;gap:8px;margin-top:auto}
.btn-cart:hover{background:var(--red);transform:translateY(-2px)}

/* ─── SECTION ─── */
.sec-label{font-size:.72rem;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;
            color:var(--red);margin-bottom:8px}
.sec-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.2rem,5vw,3.2rem);
            letter-spacing:1.5px;color:#111;line-height:1}
.sec-title span{color:var(--red)}

/* ─── FOOTER ─── */
footer{background:var(--dark);color:#aaa}
footer a{color:#888;text-decoration:none;transition:.2s}
footer a:hover{color:var(--red)}
.footer-brand{font-family:'Bebas Neue',sans-serif;font-size:2.5rem;letter-spacing:3px}

/* ─── UTILS ─── */
.tag{display:inline-flex;align-items:center;gap:5px;padding:7px 16px;border:2px solid #e0e0e0;
     border-radius:30px;font-weight:600;font-size:.82rem;color:#555;text-decoration:none;
     transition:.2s;white-space:nowrap}
.tag:hover,.tag.active{border-color:var(--red);background:var(--red);color:#fff!important}
#backTop{position:fixed;bottom:28px;right:28px;background:var(--red);color:#fff;
          width:46px;height:46px;border-radius:50%;border:none;display:none;
          align-items:center;justify-content:center;font-size:1rem;cursor:pointer;
          box-shadow:0 6px 24px rgba(232,0,45,.38);transition:.3s;z-index:999}
#backTop:hover{transform:translateY(-4px)}
.toast-box{z-index:9999}

/* ─── RESPONSIVE ─── */
@media(max-width:768px){
  .pcard-img{height:180px}
  .pcard-emoji{font-size:4rem}
}
</style>
</head>
<body>

<!-- Announcement bar -->
<div class="ann">
  <span class="ann-inner">
    <?php for($i=0;$i<3;$i++): ?>
    <span>🚀 FREE ONGKIR min. Rp 500.000</span>
    <span>|</span>
    <span>💳 Cicilan 0% semua bank</span>
    <span>|</span>
    <span>🔄 30 Hari Easy Return</span>
    <span>|</span>
    <span>⭐ 100% Produk Original</span>
    <span>|</span>
    <?php endfor; ?>
  </span>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-sk">
 <div class="container">
  <a href="<?=SITE_URL?>/index.php" class="brand me-4">
    <span>SPEED</span><span>KICKS</span>
  </a>
  <div class="d-flex align-items-center gap-3 d-lg-none">
    <a href="<?=SITE_URL?>/cart.php" class="cart-btn">
      <i class="fas fa-bag-shopping"></i>
      <?php if(($cc=cart_count())>0):?><span class="cart-dot"><?=$cc?></span><?php endif;?>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
  <div class="collapse navbar-collapse" id="nav">
    <ul class="navbar-nav mx-auto gap-1">
      <li class="nav-item"><a class="nav-link <?=basename($_SERVER['PHP_SELF'])=='index.php'?'active':''?>" href="<?=SITE_URL?>/index.php">Home</a></li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle <?=basename($_SERVER['PHP_SELF'])=='products.php'?'active':''?>" href="#" data-bs-toggle="dropdown">Produk</a>
        <ul class="dropdown-menu shadow border-0 rounded-3 py-2">
          <li><a class="dropdown-item py-2 px-3 fw-semibold" href="<?=SITE_URL?>/products.php">🔍 Semua Produk</a></li>
          <li><hr class="dropdown-divider mx-3 my-1"></li>
          <?php $cats=db()->query("SELECT * FROM categories ORDER BY name");
          while($c=$cats->fetch_assoc()):?>
          <li><a class="dropdown-item py-2 px-3" href="<?=SITE_URL?>/products.php?cat=<?=$c['slug']?>"><?=$c['icon']?> <?=$c['name']?></a></li>
          <?php endwhile;?>
        </ul>
      </li>
      <li class="nav-item"><a class="nav-link <?=basename($_SERVER['PHP_SELF'])=='about.php'?'active':''?>" href="<?=SITE_URL?>/about.php">Tentang</a></li>
      <li class="nav-item"><a class="nav-link <?=basename($_SERVER['PHP_SELF'])=='contact.php'?'active':''?>" href="<?=SITE_URL?>/contact.php">Kontak</a></li>
    </ul>
    <div class="d-flex align-items-center gap-3">
      <a href="<?=SITE_URL?>/cart.php" class="cart-btn d-none d-lg-block position-relative">
        <i class="fas fa-bag-shopping fa-lg"></i>
        <?php if(($cc=cart_count())>0):?><span class="cart-dot"><?=$cc?></span><?php endif;?>
      </a>
      <a href="<?=SITE_URL?>/admin/login.php" class="btn-sk-outline d-none d-lg-inline-flex">
  <i class="fas fa-lock fa-sm"></i> Admin
</a>
      <a href="<?=SITE_URL?>/cart.php" class="btn-sk d-none d-lg-inline-flex">
        <i class="fas fa-bag-shopping fa-sm"></i> Keranjang
      </a>
    </div>
  </div>
 </div>
</nav>

<!-- Toast -->
<div class="toast-box position-fixed top-0 end-0 p-3">
  <div id="sk-toast" class="toast align-items-center text-white border-0" role="alert" style="border-radius:14px;min-width:260px">
    <div class="d-flex"><div class="toast-body fw-semibold" id="sk-toast-msg"></div>
    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
  </div>
</div>