<?php
require_once '../includes/config.php';

if(empty($_SESSION['admin_id'])){
    header('Location: login.php'); 
    exit; 
}

$db = db();
$page = sanitize($_GET['page'] ?? 'dashboard');
$msg  = '';

if(isset($_GET['logout'])){ 
    session_destroy(); 
    header('Location: login.php'); 
    exit; 
}

if($page==='products' && isset($_GET['delete'])){
    $id=(int)$_GET['delete'];
    $row=$db->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();
    if($row && $row['image'] && file_exists(UPLOAD_DIR.$row['image'])) {
        unlink(UPLOAD_DIR.$row['image']);
    }
    $db->query("DELETE FROM products WHERE id=$id");
    header('Location: index.php?page=products&ok=deleted'); 
    exit;
}

// ─ UPDATE ORDER STATUS ─
if($page==='orders' && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])){
    $oid=(int)$_POST['order_id'];
    $st=sanitize($_POST['status']);
    $stm=$db->prepare("UPDATE orders SET status=? WHERE id=?");
    $stm->bind_param('si',$st,$oid); 
    $stm->execute();
    header('Location: index.php?page=orders&ok=updated'); 
    exit;
}

// ─ SAVE PRODUCT (add/edit) ─
if($page==='product_form' && $_SERVER['REQUEST_METHOD']==='POST'){
    $id       = (int)($_POST['id']??0);
    $name     = sanitize($_POST['name']??'');
    $sl       = slug($name);
    $brand    = sanitize($_POST['brand']??'');
    $cat      = (int)($_POST['category_id']??0);
    $price    = (float)($_POST['price']??0);
    $dPrice   = $_POST['discount_price'] !== '' ? (float)$_POST['discount_price'] : null;
    $stock    = (int)($_POST['stock']??0);
    $desc     = sanitize($_POST['description']??'');
    $sizes    = sanitize($_POST['sizes']??'');
    $colors   = sanitize($_POST['colors']??'');
    $weight   = (int)($_POST['weight']??0);
    $isNew    = isset($_POST['is_new'])?1:0;
    $isFeat   = isset($_POST['is_featured'])?1:0;
    $rating   = (float)($_POST['rating']??0);
    $reviews  = (int)($_POST['review_count']??0);

    $imgName = '';
    if(!empty($_FILES['image']['name'])){
        $imgName = upload_image($_FILES['image']);
    }

    if($id){
        // EDIT MODE[cite: 3]
        $old = $db->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();
        $finalImg = $imgName ?: ($old['image'] ?? '');
        if($imgName && !empty($old['image']) && file_exists(UPLOAD_DIR.$old['image'])) {
            unlink(UPLOAD_DIR.$old['image']);
        }

        $stm = $db->prepare("UPDATE products SET name=?, slug=?, brand=?, category_id=?, price=?, discount_price=?, stock=?, description=?, sizes=?, colors=?, weight=?, is_new=?, is_featured=?, rating=?, review_count=?, image=? WHERE id=?");
        $stm->bind_param('sssiddisssiiddssi', $name, $sl, $brand, $cat, $price, $dPrice, $stock, $desc, $sizes, $colors, $weight, $isNew, $isFeat, $rating, $reviews, $finalImg, $id);
        $stm->execute();
    } else {
        // ADD MODE[cite: 3]
        $stm = $db->prepare("INSERT INTO products(name, slug, brand, category_id, price, discount_price, stock, description, sizes, colors, weight, is_new, is_featured, rating, review_count, image) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stm->bind_param('sssiddisssiiddss', $name, $sl, $brand, $cat, $price, $dPrice, $stock, $desc, $sizes, $colors, $weight, $isNew, $isFeat, $rating, $reviews, $imgName);
        $stm->execute();
    }
    header('Location: index.php?page=products&ok=saved'); 
    exit;
}

// ─ SAVE CATEGORY ─[cite: 3]
if($page==='category_form' && $_SERVER['REQUEST_METHOD']==='POST'){
    $id   = (int)($_POST['id']??0);
    $name = sanitize($_POST['name']??'');
    $sl   = slug($name);
    $icon = sanitize($_POST['icon']??'👟');
    if($id){
        $stm=$db->prepare("UPDATE categories SET name=?,slug=?,icon=? WHERE id=?");
        $stm->bind_param('sssi',$name,$sl,$icon,$id); 
        $stm->execute();
    } else {
        $stm=$db->prepare("INSERT INTO categories(name,slug,icon) VALUES(?,?,?)");
        $stm->bind_param('sss',$name,$sl,$icon); 
        $stm->execute();
    }
    header('Location: index.php?page=categories&ok=saved'); 
    exit;
}

$stats=[
    'products'   => $db->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'],
    'orders'     => $db->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'],
    'revenue'    => $db->query("SELECT COALESCE(SUM(total),0) c FROM orders WHERE status!='cancelled'")->fetch_assoc()['c'],
    'pending'    => $db->query("SELECT COUNT(*) c FROM orders WHERE status='pending'")->fetch_assoc()['c'],
    'categories' => $db->query("SELECT COUNT(*) c FROM categories")->fetch_assoc()['c'],
];
$recentOrders = $db->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

// edit targets
$editProduct  = null;
$editCategory = null;
if($page==='product_form'  && isset($_GET['id'])) $editProduct  = $db->query("SELECT * FROM products   WHERE id=".(int)$_GET['id'])->fetch_assoc();
if($page==='category_form' && isset($_GET['id'])) $editCategory = $db->query("SELECT * FROM categories WHERE id=".(int)$_GET['id'])->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard – Maroon Company</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
:root{--red:#E8002D;--dark:#0d0d0d;--mid:#1a1a1a;--side:240px}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Plus Jakarta Sans',sans-serif;background:#f4f4f6;display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{width:var(--side);background:var(--dark);position:fixed;top:0;left:0;height:100vh;
         display:flex;flex-direction:column;z-index:100;overflow-y:auto}
.sb-brand{padding:28px 24px 20px;border-bottom:1px solid #1f1f1f}
.sb-brand .logo{font-family:'Bebas Neue';font-size:1.8rem;letter-spacing:3px}
.sb-brand .logo span:first-child{color:var(--red)}
.sb-brand .logo span:last-child{color:#fff}
.sb-brand small{color:#444;font-size:.7rem;text-transform:uppercase;letter-spacing:1px}
.sb-nav{padding:16px 0;flex:1}
.sb-label{padding:10px 24px 6px;font-size:.62rem;font-weight:700;text-transform:uppercase;
           letter-spacing:1.5px;color:#333}
.sb-link{display:flex;align-items:center;gap:12px;padding:11px 24px;color:#666;
          text-decoration:none;font-size:.85rem;font-weight:600;transition:.2s;border-left:3px solid transparent}
.sb-link:hover{color:#fff;background:rgba(255,255,255,.04)}
.sb-link.active{color:#fff;background:rgba(232,0,45,.12);border-left-color:var(--red)}
.sb-link i{width:18px;text-align:center;font-size:.9rem}
.sb-footer{padding:16px 24px;border-top:1px solid #1f1f1f}

/* MAIN */
.main{margin-left:var(--side);flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{background:#fff;padding:16px 28px;border-bottom:1px solid #eee;
         display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:50}
.topbar h4{font-weight:800;font-size:1.1rem;color:#111;margin:0}
.content{padding:28px;flex:1}

/* CARDS */
.stat-card{background:#fff;border-radius:16px;padding:22px 24px;
            box-shadow:0 2px 12px rgba(0,0,0,.06);transition:.2s;border:1px solid #f0f0f0}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.1)}
.stat-icon{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;
            justify-content:center;font-size:1.3rem}
.stat-val{font-family:'Bebas Neue';font-size:2.2rem;letter-spacing:1px;line-height:1.1}
.stat-label{font-size:.75rem;color:#aaa;font-weight:600;text-transform:uppercase;letter-spacing:.8px}

/* TABLE */
.sk-table{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06)}
.sk-table table{width:100%;border-collapse:collapse}
.sk-table th{background:#f8f8f8;padding:13px 16px;font-size:.75rem;font-weight:700;
              text-transform:uppercase;letter-spacing:.8px;color:#888;text-align:left;border-bottom:1px solid #eee}
.sk-table td{padding:13px 16px;border-bottom:1px solid #f5f5f5;font-size:.88rem;vertical-align:middle}
.sk-table tr:last-child td{border-bottom:none}
.sk-table tr:hover td{background:#fafafa}

/* BADGES */
.badge-status{padding:4px 12px;border-radius:20px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
.s-pending   {background:#fef3c7;color:#92400e}
.s-processing{background:#dbeafe;color:#1e40af}
.s-shipped   {background:#ede9fe;color:#5b21b6}
.s-delivered {background:#dcfce7;color:#14532d}
.s-cancelled {background:#fee2e2;color:#991b1b}

/* FORM */
.form-card{background:#fff;border-radius:18px;padding:28px;box-shadow:0 2px 16px rgba(0,0,0,.07)}
.form-control,.form-select{border:2px solid #eee;border-radius:10px;padding:11px 14px;
                             font-size:.88rem;font-weight:600;transition:.2s;outline:none}
.form-control:focus,.form-select:focus{border-color:var(--red);box-shadow:none}
label.form-label{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#888;margin-bottom:6px}

/* BUTTONS */
.btn-admin{background:var(--red);color:#fff;border:none;padding:10px 20px;border-radius:10px;
            font-weight:700;font-size:.83rem;cursor:pointer;transition:.2s;text-decoration:none;
            display:inline-flex;align-items:center;gap:7px}
.btn-admin:hover{background:#b5001f;color:#fff;transform:translateY(-1px)}
.btn-outline-admin{background:transparent;color:var(--red);border:2px solid var(--red);
                    padding:9px 18px;border-radius:10px;font-weight:700;font-size:.83rem;
                    cursor:pointer;transition:.2s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
.btn-outline-admin:hover{background:var(--red);color:#fff}
.btn-danger-sm{background:#fee2e2;color:#dc2626;border:none;padding:7px 12px;border-radius:8px;
                font-size:.78rem;font-weight:700;cursor:pointer;transition:.2s;text-decoration:none}
.btn-danger-sm:hover{background:#dc2626;color:#fff}
.btn-edit-sm{background:#f0f9ff;color:#0369a1;border:none;padding:7px 12px;border-radius:8px;
              font-size:.78rem;font-weight:700;cursor:pointer;transition:.2s;text-decoration:none}
.btn-edit-sm:hover{background:#0369a1;color:#fff}

.alert-ok{background:#dcfce7;color:#14532d;border:1px solid #bbf7d0;padding:12px 18px;
           border-radius:12px;font-weight:700;font-size:.88rem;margin-bottom:20px}
</style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
  <div class="sb-brand">
    <div class="logo"><span>MAROON</span><span>COMPANY</span></div>
    <small>Admin Panel</small>
  </div>
  <nav class="sb-nav">
    <div class="sb-label">Main</div>
    <a href="?page=dashboard" class="sb-link <?=$page==='dashboard'?'active':''?>"><i class="fas fa-gauge-high"></i> Dashboard</a>
    <a href="?page=products"  class="sb-link <?=in_array($page,['products','product_form'])?'active':''?>"><i class="fas fa-shoe-prints"></i> Produk</a>
    <a href="?page=categories" class="sb-link <?=in_array($page,['categories','category_form'])?'active':''?>"><i class="fas fa-tags"></i> Kategori</a>
    <a href="?page=orders"    class="sb-link <?=$page==='orders'?'active':''?>"><i class="fas fa-box"></i> Pesanan</a>
    <div class="sb-label" style="margin-top:12px">Site</div>
    <a href="<?=SITE_URL?>/index.php" target="_blank" class="sb-link"><i class="fas fa-globe"></i> Lihat Website</a>
  </nav>
  <div class="sb-footer">
    <a href="?logout=1" class="sb-link" style="color:#e00"><i class="fas fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<!-- ═══ MAIN ═══ -->
<div class="main">
  <div class="topbar">
    <h4>
      <?php $titles=['dashboard'=>'Dashboard','products'=>'Manajemen Produk','product_form'=>'Form Produk',
                     'categories'=>'Manajemen Kategori','category_form'=>'Form Kategori','orders'=>'Manajemen Pesanan'];
      echo $titles[$page]??'Admin'; ?>
    </h4>
    <div style="display:flex;align-items:center;gap:12px">
      <span style="font-size:.82rem;color:#888">👋 <?=sanitize($_SESSION['admin_name']??'Admin')?></span>
      <a href="?logout=1" style="background:#fee2e2;color:#dc2626;padding:8px 14px;border-radius:8px;font-size:.78rem;font-weight:700;text-decoration:none">Logout</a>
    </div>
  </div>

  <div class="content">
  <?php if(isset($_GET['ok'])):?>
  <div class="alert-ok">✅ <?=$_GET['ok']==='saved'?'Data berhasil disimpan!':($_GET['ok']==='deleted'?'Data berhasil dihapus!':'Status berhasil diupdate!')?></div>
  <?php endif;?>

<?php
if($page==='dashboard'):
?>
  <div class="row g-3 mb-4">
    <?php
    $cards=[
      ['Produk',     $stats['products'],   'fas fa-shoe-prints','#E8002D','#fee2e2'],
      ['Pesanan',    $stats['orders'],      'fas fa-box',        '#3b82f6','#dbeafe'],
      ['Pending',    $stats['pending'],     'fas fa-clock',      '#f59e0b','#fef3c7'],
      ['Kategori',   $stats['categories'], 'fas fa-tags',        '#8b5cf6','#ede9fe'],
    ];
    foreach($cards as $c):?>
    <div class="col-6 col-xl-3">
      <div class="stat-card d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:<?=$c[4]?>;color:<?=$c[3]?>"><i class="<?=$c[2]?>"></i></div>
        <div>
          <div class="stat-val" style="color:<?=$c[3]?>"><?=is_numeric($c[1])&&$c[1]>999?number_format($c[1]):$c[1]?></div>
          <div class="stat-label"><?=$c[0]?></div>
        </div>
      </div>
    </div>
    <?php endforeach;?>
    <div class="col-12 col-xl-4">
      <div class="stat-card d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#dcfce7;color:#16a34a"><i class="fas fa-money-bill"></i></div>
        <div>
          <div class="stat-val" style="color:#16a34a;font-size:1.5rem"><?=rp($stats['revenue'])?></div>
          <div class="stat-label">Total Revenue</div>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="font-weight:800;margin:0">Pesanan Terbaru</h5>
    <a href="?page=orders" class="btn-outline-admin" style="font-size:.78rem;padding:8px 14px">Lihat Semua</a>
  </div>
  <div class="sk-table">
    <table>
      <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
      <tbody>
      <?php while($o=$recentOrders->fetch_assoc()):?>
      <tr>
        <td><strong style="color:var(--red)"><?=sanitize($o['order_number'])?></strong></td>
        <td><?=sanitize($o['customer_name'])?></td>
        <td><strong><?=rp($o['total'])?></strong></td>
        <td><span class="badge-status s-<?=$o['status']?>"><?=$o['status']?></span></td>
        <td style="color:#aaa;font-size:.8rem"><?=date('d M Y H:i',strtotime($o['created_at']))?></td>
      </tr>
      <?php endwhile;?>
      </tbody>
    </table>
  </div>

<?php
elseif($page==='products'):
  $products=$db->query("SELECT p.*,c.name cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC");
?>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div style="color:#888;font-size:.88rem"><?=$stats['products']?> produk tersedia</div>
    <a href="?page=product_form" class="btn-admin"><i class="fas fa-plus"></i> Tambah Produk</a>
  </div>
  <div class="sk-table">
    <table>
      <thead><tr><th>Produk</th><th>Brand</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php while($p=$products->fetch_assoc()):
        $disc=$p['discount_price']&&$p['discount_price']<$p['price'];
        $em=['👟','🥾','👞','🩴'];$e=$em[($p['id']-1)%4];
      ?>
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:12px">
            <div style="width:44px;height:44px;background:#f5f5f5;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0">
              <?php if($p['image']&&file_exists(UPLOAD_DIR.$p['image'])):?>
              <img src="<?=UPLOAD_URL.htmlspecialchars($p['image'])?>" style="width:44px;height:44px;object-fit:cover;border-radius:10px">
              <?php else: echo $e; endif;?>
            </div>
            <div>
              <div style="font-weight:700;font-size:.88rem"><?=sanitize($p['name'])?></div>
              <div style="font-size:.72rem;color:#aaa"><?=$p['slug']?></div>
            </div>
          </div>
        </td>
        <td><span style="font-weight:700;font-size:.82rem"><?=$p['brand']?></span></td>
        <td style="color:#888;font-size:.82rem"><?=$p['cat_name']??'-'?></td>
        <td>
          <div style="font-weight:800;font-size:.9rem;color:<?=$disc?'var(--red)':'#111'?>"><?=rp($disc?$p['discount_price']:$p['price'])?></div>
          <?php if($disc):?><div style="text-decoration:line-through;color:#bbb;font-size:.75rem"><?=rp($p['price'])?></div><?php endif;?>
        </td>
        <td><span style="font-weight:700;color:<?=$p['stock']>0?'#16a34a':'#dc2626'?>"><?=$p['stock']?></span></td>
        <td>
          <?php if($p['is_new']):?><span style="background:#fff7ed;color:#c2410c;padding:2px 8px;border-radius:6px;font-size:.7rem;font-weight:700;margin-right:3px">New</span><?php endif;?>
          <?php if($p['is_featured']):?><span style="background:#fefce8;color:#854d0e;padding:2px 8px;border-radius:6px;font-size:.7rem;font-weight:700">⭐</span><?php endif;?>
        </td>
        <td>
          <div style="display:flex;gap:6px">
            <a href="?page=product_form&id=<?=$p['id']?>" class="btn-edit-sm"><i class="fas fa-pen"></i> Edit</a>
            <a href="?page=products&delete=<?=$p['id']?>" class="btn-danger-sm"
               onclick="return confirm('Hapus produk ini?')"><i class="fas fa-trash"></i></a>
          </div>
        </td>
      </tr>
      <?php endwhile;?>
      </tbody>
    </table>
  </div>

<?php
elseif($page==='product_form'):
  $cats=$db->query("SELECT * FROM categories ORDER BY name");
  $p=$editProduct??[];
?>
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="?page=products" style="color:#888;text-decoration:none;font-size:.88rem">← Kembali</a>
    <h5 style="margin:0;font-weight:800"><?=empty($p)?'Tambah Produk Baru':'Edit: '.sanitize($p['name']??'')?></h5>
  </div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=(int)($p['id']??0)?>">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="form-card mb-4">
          <h6 style="font-weight:800;margin-bottom:20px">Info Produk</h6>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Nama Produk *</label>
              <input type="text" name="name" class="form-control" value="<?=sanitize($p['name']??'')?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Brand *</label>
              <input type="text" name="brand" class="form-control" value="<?=sanitize($p['brand']??'')?>" placeholder="Nike, Adidas, dsb" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Kategori</label>
              <select name="category_id" class="form-select">
                <option value="">-- Pilih Kategori --</option>
                <?php while($c=$cats->fetch_assoc()):?>
                <option value="<?=$c['id']?>" <?=(($p['category_id']??0)==$c['id'])?'selected':''?>><?=$c['icon']?> <?=$c['name']?></option>
                <?php endwhile;?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="description" class="form-control" rows="4"><?=sanitize($p['description']??'')?></textarea>
            </div>
          </div>
        </div>

        <div class="form-card mb-4">
          <h6 style="font-weight:800;margin-bottom:20px">Harga & Stok</h6>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Harga Normal *</label>
              <input type="number" name="price" class="form-control" value="<?=$p['price']??''?>" required min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Harga Diskon</label>
              <input type="number" name="discount_price" class="form-control" value="<?=$p['discount_price']??''?>" min="0" placeholder="Kosongkan jika tidak">
            </div>
            <div class="col-md-4">
              <label class="form-label">Stok *</label>
              <input type="number" name="stock" class="form-control" value="<?=$p['stock']??0?>" required min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Berat (gram)</label>
              <input type="number" name="weight" class="form-control" value="<?=$p['weight']??0?>" min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Rating (0-5)</label>
              <input type="number" name="rating" class="form-control" value="<?=$p['rating']??4.5?>" min="0" max="5" step="0.1">
            </div>
            <div class="col-md-4">
              <label class="form-label">Jumlah Review</label>
              <input type="number" name="review_count" class="form-control" value="<?=$p['review_count']??0?>" min="0">
            </div>
          </div>
        </div>

        <div class="form-card">
          <h6 style="font-weight:800;margin-bottom:20px">Varian</h6>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Ukuran (pisahkan koma)</label>
              <input type="text" name="sizes" class="form-control" value="<?=sanitize($p['sizes']??'')?>" placeholder="39,40,41,42,43,44">
            </div>
            <div class="col-12">
              <label class="form-label">Warna (pisahkan koma)</label>
              <input type="text" name="colors" class="form-control" value="<?=sanitize($p['colors']??'')?>" placeholder="Hitam,Putih,Merah">
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="form-card mb-4">
          <h6 style="font-weight:800;margin-bottom:16px">Foto Produk</h6>
          <?php if(!empty($p['image'])&&file_exists(UPLOAD_DIR.$p['image'])):?>
          <img src="<?=UPLOAD_URL.htmlspecialchars($p['image'])?>" style="width:100%;border-radius:12px;margin-bottom:12px;max-height:200px;object-fit:cover">
          <?php endif;?>
          <input type="file" name="image" class="form-control" accept="image/*" style="font-size:.82rem">
          <small style="color:#aaa;font-size:.75rem;margin-top:6px;display:block">JPG/PNG/WEBP, maks 3MB</small>
        </div>

        <div class="form-card mb-4">
          <h6 style="font-weight:800;margin-bottom:16px">Status</h6>
          <div class="d-flex flex-column gap-3">
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:600;font-size:.88rem">
              <input type="checkbox" name="is_new" <?=!empty($p['is_new'])?'checked':''?> style="accent-color:var(--red);width:18px;height:18px">
              ✨ Produk Baru
            </label>
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:600;font-size:.88rem">
              <input type="checkbox" name="is_featured" <?=!empty($p['is_featured'])?'checked':''?> style="accent-color:var(--red);width:18px;height:18px">
              ⭐ Featured / Unggulan
            </label>
          </div>
        </div>

        <button type="submit" class="btn-admin w-100 justify-content-center" style="font-size:.95rem;padding:14px">
          <i class="fas fa-save"></i> Simpan Produk
        </button>
        <a href="?page=products" class="btn-outline-admin w-100 justify-content-center mt-2" style="font-size:.88rem;padding:12px">
          Batal
        </a>
      </div>
    </div>
  </form>

<?php
elseif($page==='categories'):
  $cats=$db->query("SELECT c.*,COUNT(p.id) cnt FROM categories c LEFT JOIN products p ON c.id=p.category_id GROUP BY c.id ORDER BY c.name");
?>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div style="color:#888;font-size:.88rem"><?=$stats['categories']?> kategori</div>
    <a href="?page=category_form" class="btn-admin"><i class="fas fa-plus"></i> Tambah Kategori</a>
  </div>
  <div class="sk-table">
    <table>
      <thead><tr><th>Icon</th><th>Nama</th><th>Slug</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php while($c=$cats->fetch_assoc()):?>
      <tr>
        <td style="font-size:1.8rem"><?=$c['icon']?></td>
        <td><strong><?=sanitize($c['name'])?></strong></td>
        <td><code style="background:#f5f5f5;padding:2px 8px;border-radius:6px;font-size:.78rem"><?=$c['slug']?></code></td>
        <td><span style="font-weight:700;color:#3b82f6"><?=$c['cnt']?> produk</span></td>
        <td>
          <div style="display:flex;gap:6px">
            <a href="?page=category_form&id=<?=$c['id']?>" class="btn-edit-sm"><i class="fas fa-pen"></i> Edit</a>
            <a href="?page=categories&delete=<?=$c['id']?>" class="btn-danger-sm"
               onclick="return confirm('Hapus kategori ini?')"><i class="fas fa-trash"></i></a>
          </div>
        </td>
      </tr>
      <?php endwhile;?>
      </tbody>
    </table>
  </div>

<?php
elseif($page==='category_form'):
  $c=$editCategory??[];
?>
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="?page=categories" style="color:#888;text-decoration:none;font-size:.88rem">← Kembali</a>
    <h5 style="margin:0;font-weight:800"><?=empty($c)?'Tambah Kategori':'Edit Kategori'?></h5>
  </div>
  <div class="form-card" style="max-width:480px">
    <form method="POST">
      <input type="hidden" name="id" value="<?=(int)($c['id']??0)?>">
      <div class="mb-3">
        <label class="form-label">Nama Kategori *</label>
        <input type="text" name="name" class="form-control" value="<?=sanitize($c['name']??'')?>" required>
      </div>
      <div class="mb-4">
        <label class="form-label">Icon Emoji</label>
        <input type="text" name="icon" class="form-control" value="<?=sanitize($c['icon']??'👟')?>" placeholder="👟">
        <small style="color:#aaa;font-size:.75rem">Paste emoji sesuai kategori</small>
      </div>
      <button type="submit" class="btn-admin w-100 justify-content-center" style="padding:13px">
        <i class="fas fa-save"></i> Simpan Kategori
      </button>
    </form>
  </div>

<?php
elseif($page==='orders'):
  $filterStatus = sanitize($_GET['status']??'');
  $where = $filterStatus ? "WHERE status='$filterStatus'" : '';
  $orders=$db->query("SELECT * FROM orders $where ORDER BY created_at DESC");
  $statusList=['','pending','processing','shipped','delivered','cancelled'];
?>
  <div class="d-flex gap-2 mb-4 flex-wrap">
    <?php foreach([''=>'Semua','pending'=>'⏳ Pending','processing'=>'⚙️ Diproses','shipped'=>'🚚 Dikirim','delivered'=>'✅ Selesai','cancelled'=>'❌ Batal'] as $v=>$label):?>
    <a href="?page=orders<?=$v?"&status=$v":''?>"
       style="padding:8px 16px;border-radius:20px;font-size:.8rem;font-weight:700;text-decoration:none;transition:.2s;
              <?=$filterStatus===$v?'background:var(--red);color:#fff':'background:#fff;color:#555;border:2px solid #eee'?>">
       <?=$label?>
    </a>
    <?php endforeach;?>
  </div>

  <div class="sk-table">
    <table>
      <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Tanggal</th><th>Update Status</th></tr></thead>
      <tbody>
      <?php while($o=$orders->fetch_assoc()):?>
      <tr>
        <td><strong style="color:var(--red);font-size:.82rem"><?=sanitize($o['order_number'])?></strong></td>
        <td>
          <div style="font-weight:700;font-size:.85rem"><?=sanitize($o['customer_name'])?></div>
          <div style="font-size:.75rem;color:#aaa"><?=sanitize($o['customer_email'])?></div>
        </td>
        <td><strong><?=rp($o['total'])?></strong></td>
        <td style="font-size:.8rem;text-transform:uppercase;font-weight:700;color:#666"><?=$o['payment_method']?></td>
        <td><span class="badge-status s-<?=$o['status']?>"><?=$o['status']?></span></td>
        <td style="color:#aaa;font-size:.78rem"><?=date('d M Y',strtotime($o['created_at']))?></td>
        <td>
          <form method="POST" style="display:flex;gap:6px;align-items:center">
            <input type="hidden" name="order_id" value="<?=$o['id']?>">
            <select name="status" class="form-select" style="padding:6px 10px;font-size:.78rem;width:130px">
              <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s):?>
              <option value="<?=$s?>" <?=$o['status']===$s?'selected':''?>><?=$s?></option>
              <?php endforeach;?>
            </select>
            <button type="submit" name="update_status" class="btn-admin" style="padding:6px 12px;font-size:.78rem">
              <i class="fas fa-check"></i>
            </button>
          </form>
        </td>
      </tr>
      <?php endwhile;?>
      </tbody>
    </table>
  </div>

<?php endif;?>

  </div><!-- /content -->
</div><!-- /main -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>