<?php
$pageTitle='Produk';
require_once 'includes/header.php';
$db=db();

// Filters
$cat   = sanitize($_GET['cat']??'');
$brand = sanitize($_GET['brand']??'');
$search= sanitize($_GET['q']??'');
$sort  = sanitize($_GET['sort']??'');
$sale  = isset($_GET['sale']);
$new   = isset($_GET['new']);
$feat  = isset($_GET['featured']);
$page  = max(1,(int)($_GET['page']??1));
$per   = 12;

// Build query
$where=['1=1']; $params=[]; $types='';
if($cat){   $where[]='c.slug=?'; $params[]=$cat;   $types.='s';}
if($brand){ $where[]='p.brand=?';$params[]=$brand; $types.='s';}
if($search){$where[]='(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)';
            $like="%$search%"; $params[]=$like;$params[]=$like;$params[]=$like; $types.='sss';}
if($sale)   $where[]='p.discount_price IS NOT NULL';
if($new)    $where[]='p.is_new=1';
if($feat)   $where[]='p.is_featured=1';
$wstr=implode(' AND ',$where);

$orderBy=match($sort){
  'price_asc'  =>'COALESCE(p.discount_price,p.price) ASC',
  'price_desc' =>'COALESCE(p.discount_price,p.price) DESC',
  'rating'     =>'p.rating DESC',
  'newest'     =>'p.created_at DESC',
  default       =>'p.is_featured DESC,p.rating DESC'
};

// Count
$cntSql="SELECT COUNT(*) c FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE $wstr";
if($params){ $st=$db->prepare($cntSql); $st->bind_param($types,...$params); $st->execute(); $total=$st->get_result()->fetch_assoc()['c']; }
else $total=$db->query($cntSql)->fetch_assoc()['c'];
$pages=ceil($total/$per); $offset=($page-1)*$per;

// Products
$sql="SELECT p.*,c.name cat_name,c.slug cat_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE $wstr ORDER BY $orderBy LIMIT $per OFFSET $offset";
if($params){ $st=$db->prepare($sql); $st->bind_param($types,...$params); $st->execute(); $prods=$st->get_result(); }
else $prods=$db->query($sql);

// Filter data
$allCats=$db->query("SELECT c.*,COUNT(p.id) cnt FROM categories c LEFT JOIN products p ON c.id=p.category_id GROUP BY c.id ORDER BY c.name");
$allBrands=$db->query("SELECT DISTINCT brand,COUNT(*) cnt FROM products GROUP BY brand ORDER BY brand");

function stars($r){return str_repeat('★',round($r)).str_repeat('☆',5-round($r));}

function queryStr(array $overrides=[]): string {
  $p=array_merge(['cat','brand','q','sort','sale','new','featured'], array_keys($overrides));
  $base=[];
  foreach(['cat','brand','q','sort'] as $k) if(!isset($overrides[$k])&&!empty($_GET[$k])) $base[$k]=$_GET[$k];
  foreach(['sale','new','featured'] as $k) if(!isset($overrides[$k])&&isset($_GET[$k])) $base[$k]=1;
  foreach($overrides as $k=>$v) if($v!==null) $base[$k]=$v;
  return $base?'?'.http_build_query($base):'?';
}
?>

<div class="container-fluid py-5">
 <div class="row g-4">

  <!-- ═══ SIDEBAR ═══ -->
  <div class="col-lg-3 col-xl-2">
   <div style="background:#fff;border-radius:18px;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,.07);position:sticky;top:90px">
    <h5 style="font-weight:800;font-size:1rem;margin-bottom:20px">🔍 Filter Produk</h5>

    <!-- Search -->
    <form method="GET" class="mb-4">
      <?php if($cat):?><input type="hidden" name="cat" value="<?=sanitize($cat)?>">  <?php endif;?>
      <?php if($brand):?><input type="hidden" name="brand" value="<?=sanitize($brand)?>">  <?php endif;?>
      <div class="input-group">
        <input type="text" name="q" value="<?=sanitize($search)?>" placeholder="Cari produk..."
               style="border-radius:10px 0 0 10px;border:2px solid #eee;padding:10px 14px;font-size:.85rem;outline:none;border-right:none;flex:1">
        <button type="submit" style="border-radius:0 10px 10px 0;background:var(--red);color:#fff;border:none;padding:10px 14px;cursor:pointer"><i class="fas fa-search"></i></button>
      </div>
    </form>

    <!-- Kategori -->
    <div class="mb-4">
      <div style="font-weight:700;font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:#888;margin-bottom:10px">Kategori</div>
      <a href="products.php" style="display:flex;justify-content:space-between;padding:8px 12px;border-radius:9px;text-decoration:none;font-size:.86rem;font-weight:600;margin-bottom:4px;<?=!$cat?'background:var(--red);color:#fff':'color:#444'?>">
        <span>Semua</span><span><?=intval($db->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'])?></span>
      </a>
      <?php while($c=$allCats->fetch_assoc()):?>
      <a href="<?=queryStr(['cat'=>$c['slug'],'page'=>null])?>" style="display:flex;justify-content:space-between;padding:8px 12px;border-radius:9px;text-decoration:none;font-size:.86rem;font-weight:600;margin-bottom:4px;transition:.2s;<?=$cat==$c['slug']?'background:var(--red);color:#fff':'color:#444'?>"
         onmouseover="if(this.style.background!='var(--red)'){this.style.background='#f5f5f5'}"
         onmouseout="if(this.style.background!='var(--red)'){this.style.background=''}">
        <span><?=$c['icon']?> <?=$c['name']?></span><span style="font-size:.72rem"><?=$c['cnt']?></span>
      </a>
      <?php endwhile;?>
    </div>

    <!-- Brand -->
    <div class="mb-4">
      <div style="font-weight:700;font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:#888;margin-bottom:10px">Brand</div>
      <?php while($b=$allBrands->fetch_assoc()):?>
      <a href="<?=queryStr(['brand'=>$brand==$b['brand']?null:$b['brand'],'page'=>null])?>"
         style="display:flex;justify-content:space-between;align-items:center;padding:8px 12px;border-radius:9px;text-decoration:none;font-size:.85rem;font-weight:600;margin-bottom:3px;transition:.2s;<?=$brand==$b['brand']?'background:var(--red);color:#fff':'color:#444'?>"
         onmouseover="if(this.style.background!='var(--red)'){this.style.background='#f5f5f5'}"
         onmouseout="if(this.style.background!='var(--red)'){this.style.background=''}">
        <span><?=$b['brand']?></span><span style="font-size:.72rem"><?=$b['cnt']?></span>
      </a>
      <?php endwhile;?>
    </div>

    <!-- Quick filters -->
    <div>
      <div style="font-weight:700;font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:#888;margin-bottom:10px">Quick Filter</div>
      <a href="<?=queryStr(['sale'=>$sale?null:1,'page'=>null])?>" style="display:block;padding:9px 12px;border-radius:9px;text-decoration:none;font-size:.85rem;font-weight:600;margin-bottom:4px;transition:.2s;<?=$sale?'background:var(--red);color:#fff':'color:#444'?>">🔥 On Sale</a>
      <a href="<?=queryStr(['new'=>$new?null:1,'page'=>null])?>" style="display:block;padding:9px 12px;border-radius:9px;text-decoration:none;font-size:.85rem;font-weight:600;margin-bottom:4px;transition:.2s;<?=$new?'background:var(--red);color:#fff':'color:#444'?>">✨ New Arrivals</a>
      <a href="<?=queryStr(['featured'=>$feat?null:1,'page'=>null])?>" style="display:block;padding:9px 12px;border-radius:9px;text-decoration:none;font-size:.85rem;font-weight:600;transition:.2s;<?=$feat?'background:var(--red);color:#fff':'color:#444'?>">⭐ Best Sellers</a>
    </div>
   </div>
  </div>

  <!-- ═══ PRODUCT GRID ═══ -->
  <div class="col-lg-9 col-xl-10">
    <!-- Top bar -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 style="font-weight:800;margin-bottom:2px">
          <?=($cat||$brand||$search)?'Hasil Pencarian':'Semua Produk'?>
          <?php if($search):?> "<em><?=sanitize($search)?></em>"<?php endif;?>
        </h4>
        <p style="color:#888;font-size:.85rem;margin:0"><?=$total?> produk ditemukan</p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span style="font-size:.82rem;color:#888;white-space:nowrap">Urutkan:</span>
        <select onchange="location.href=this.value"
                style="padding:9px 14px;border:2px solid #eee;border-radius:10px;font-size:.82rem;font-weight:600;outline:none;cursor:pointer">
          <option value="<?=queryStr(['sort'=>null,'page'=>null])?>" <?=!$sort?'selected':''?>>Rekomendasi</option>
          <option value="<?=queryStr(['sort'=>'newest','page'=>null])?>" <?=$sort=='newest'?'selected':''?>>Terbaru</option>
          <option value="<?=queryStr(['sort'=>'price_asc','page'=>null])?>" <?=$sort=='price_asc'?'selected':''?>>Harga Terendah</option>
          <option value="<?=queryStr(['sort'=>'price_desc','page'=>null])?>" <?=$sort=='price_desc'?'selected':''?>>Harga Tertinggi</option>
          <option value="<?=queryStr(['sort'=>'rating','page'=>null])?>" <?=$sort=='rating'?'selected':''?>>Rating Tertinggi</option>
        </select>
      </div>
    </div>

    <?php if($total==0):?>
    <div style="text-align:center;padding:80px 20px;color:#aaa">
      <div style="font-size:4rem;margin-bottom:16px">😕</div>
      <h4 style="color:#555">Produk tidak ditemukan</h4>
      <p>Coba ubah filter atau kata kunci pencarian</p>
      <a href="products.php" class="btn-sk" style="margin-top:12px">Lihat Semua Produk</a>
    </div>
    <?php else:?>
    <div class="row g-4">
    <?php $i=0;while($p=$prods->fetch_assoc()):
      $disc=$p['discount_price']&&$p['discount_price']<$p['price'];
      $pct=$disc?round((1-$p['discount_price']/$p['price'])*100):0;
      $em=['👟','🥾','👞','🩴'];$e=$em[($p['id']-1)%4];
      $dp=$disc?$p['discount_price']:$p['price'];
    ?>
    <div class="col-6 col-md-4 col-xl-3" data-aos="fade-up" data-aos-delay="<?=$i%4*60?>">
     <div class="pcard">
      <div class="pcard-img">
        <?php if($p['image']&&file_exists(UPLOAD_DIR.$p['image'])):?>
        <img src="<?=UPLOAD_URL.htmlspecialchars($p['image'])?>" alt="<?=sanitize($p['name'])?>">
        <?php else:?><div class="pcard-emoji"><?=$e?></div><?php endif;?>
        <div class="position-absolute top-0 start-0 p-2 d-flex gap-1 flex-wrap">
          <?php if($p['is_new']):?><span class="badge-new">New</span><?php endif;?>
          <?php if($disc):?><span class="badge-sale">-<?=$pct?>%</span><?php endif;?>
          <?php if($p['is_featured']):?><span class="badge-feat">⭐ Best</span><?php endif;?>
        </div>
        <a href="<?=SITE_URL?>/product.php?slug=<?=$p['slug']?>" class="position-absolute w-100 h-100" style="top:0;left:0"></a>
      </div>
      <div class="pcard-body">
        <div class="pcard-brand"><?=$p['brand']?> <?php if($p['cat_name']):?><span style="color:#ccc">· <?=$p['cat_name']?></span><?php endif;?></div>
        <a href="<?=SITE_URL?>/product.php?slug=<?=$p['slug']?>" class="pcard-name d-block mb-1"><?=sanitize($p['name'])?></a>
        <div class="stars mb-2"><?=stars($p['rating'])?> <span style="color:#999;font-size:.72rem">(<?=$p['review_count']?>)</span></div>
        <div class="d-flex justify-content-between align-items-end mb-3">
          <div>
            <?php if($disc):?><div class="price-old"><?=rp($p['price'])?></div><?php endif;?>
            <div class="price-now <?=$disc?'price-sale':''?>"><?=rp($dp)?></div>
          </div>
          <small style="color:#bbb;font-size:.72rem"><?=$p['stock']>0?"Stok {$p['stock']}":"<span style='color:#e00'>Habis</span>"?></small>
        </div>
        <?php if($p['stock']>0):?>
        <button class="btn-cart" onclick="pickSize(<?=$p['id']?>,'<?=htmlspecialchars($p['sizes'])?>','<?=htmlspecialchars($p['colors'])?>')">
          <i class="fas fa-bag-shopping"></i> Tambah ke Keranjang
        </button>
        <?php else:?>
        <button class="btn-cart" disabled style="background:#eee;color:#aaa;cursor:not-allowed">Stok Habis</button>
        <?php endif;?>
      </div>
     </div>
    </div>
    <?php $i++;endwhile;?>
    </div>

    <!-- Pagination -->
    <?php if($pages>1):?>
    <div class="d-flex justify-content-center mt-5 gap-2 flex-wrap">
      <?php if($page>1):?>
      <a href="<?=queryStr(['page'=>$page-1])?>" style="padding:10px 18px;border:2px solid #eee;border-radius:10px;text-decoration:none;color:#333;font-weight:600;transition:.2s"
         onmouseover="this.style.borderColor='var(--red)'" onmouseout="this.style.borderColor='#eee'">← Prev</a>
      <?php endif;?>
      <?php for($i=max(1,$page-2);$i<=min($pages,$page+2);$i++):?>
      <a href="<?=queryStr(['page'=>$i])?>" style="padding:10px 18px;border-radius:10px;text-decoration:none;font-weight:700;<?=$i==$page?'background:var(--red);color:#fff;border:2px solid var(--red)':'border:2px solid #eee;color:#333'?>"><?=$i?></a>
      <?php endfor;?>
      <?php if($page<$pages):?>
      <a href="<?=queryStr(['page'=>$page+1])?>" style="padding:10px 18px;border:2px solid #eee;border-radius:10px;text-decoration:none;color:#333;font-weight:600;transition:.2s"
         onmouseover="this.style.borderColor='var(--red)'" onmouseout="this.style.borderColor='#eee'">Next →</a>
      <?php endif;?>
    </div>
    <?php endif;?>
    <?php endif;?>
  </div>
 </div>
</div>

<?php require_once 'includes/footer.php';?>