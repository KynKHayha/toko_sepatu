<?php
require_once 'includes/config.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $id    = (int)($_POST['id'] ?? 0);
    $size  = sanitize($_POST['size'] ?? '');
    $color = sanitize($_POST['color'] ?? '');
    $qty   = max(1, (int)($_POST['qty'] ?? 1));

    if (!$id) { echo json_encode(['ok'=>false,'msg'=>'ID produk tidak valid']); exit; }

    $db = db();
    $st = $db->prepare("SELECT id,name,brand,price,discount_price,stock,image FROM products WHERE id=? LIMIT 1");
    $st->bind_param('i', $id); $st->execute();
    $p = $st->get_result()->fetch_assoc();
    if (!$p) { echo json_encode(['ok'=>false,'msg'=>'Produk tidak ditemukan']); exit; }
    if ($p['stock'] < 1) { echo json_encode(['ok'=>false,'msg'=>'Stok habis']); exit; }

    $price = $p['discount_price'] && $p['discount_price'] < $p['price'] ? $p['discount_price'] : $p['price'];
    cart_add(['id'=>$id,'name'=>$p['name'],'brand'=>$p['brand'],'price'=>$price,'size'=>$size,'color'=>$color,'qty'=>$qty,'image'=>$p['image']??'']);
    echo json_encode(['ok'=>true,'msg'=>$p['name'].' berhasil ditambahkan!','count'=>cart_count()]);
}

elseif ($action === 'remove') {
    $key = $_POST['key'] ?? '';
    cart_remove($key);
    echo json_encode(['ok'=>true,'total'=>cart_total(),'count'=>cart_count(),'total_fmt'=>rp(cart_total())]);
}

elseif ($action === 'update') {
    $key = $_POST['key'] ?? '';
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['qty'] = $qty;
    }
    $item = $_SESSION['cart'][$key] ?? null;
    $sub  = $item ? rp($item['price'] * $item['qty']) : 'Rp 0';
    echo json_encode(['ok'=>true,'total'=>cart_total(),'count'=>cart_count(),'total_fmt'=>rp(cart_total()),'sub'=>$sub]);
}

elseif ($action === 'clear') {
    cart_clear();
    echo json_encode(['ok'=>true]);
}