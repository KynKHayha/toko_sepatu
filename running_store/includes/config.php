<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST',    'localhost');
define('DB_USER',    'root');   
define('DB_PASS',    '');       
define('DB_NAME',    'running_store');
define('SITE_NAME',  'SpeedKicks');
define('SITE_URL', 'http://localhost/running_store');

define('UPLOAD_DIR', realpath(__DIR__ . '/../') . '/uploads/products/');
define('UPLOAD_URL', SITE_URL . '/uploads/products/');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ── DB ── */
function db(): mysqli {
    static $c = null;
    if (!$c) {
        $c = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $c->set_charset('utf8mb4');
        if ($c->connect_error) {
            die('<div style="font:600 15px sans-serif;padding:60px;text-align:center;color:#c00">
                ❌ DB Error: '.$c->connect_error.'<br><br>
                Pastikan Laragon running dan database <b>running_store</b> sudah diimport.</div>');
        }
    }
    return $c;
}

/* ── FORMAT ── */
function rp(float $n): string { return 'Rp '.number_format($n,0,',','.'); }
function date_id(string $d): string { return date('d M Y', strtotime($d)); }
function sanitize(string $s): string { return htmlspecialchars(strip_tags(trim($s))); }
function slug(string $t): string {
    $t = strtolower(trim($t));
    $t = preg_replace('/[^a-z0-9\s-]/','',$t);
    return preg_replace('/[\s-]+/','-',$t);
}

/* ── CART (session) ── */
function cart(): array  { return $_SESSION['cart'] ?? []; }
function cart_count(): int { return array_sum(array_column(cart(),'qty')); }
function cart_total(): float {
    return array_reduce(cart(), fn($s,$i) => $s + (float)($i['price']*$i['qty']), 0);
}
function cart_add(array $item): void {
    $key = $item['id'].'_'.$item['size'].'_'.$item['color'];
    if (isset($_SESSION['cart'][$key])) $_SESSION['cart'][$key]['qty'] += $item['qty'];
    else $_SESSION['cart'][$key] = $item;
}
function cart_remove(string $key): void { unset($_SESSION['cart'][$key]); }
function cart_clear(): void { $_SESSION['cart'] = []; }

/* ── ORDER ── */
function order_number(): string { return 'SKK-'.date('Ymd').'-'.strtoupper(substr(uniqid(),-5)); }

/* ── FLASH ── */
function flash(string $msg, string $type='success'): void {
    $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type];
}
function flash_show(): string {
    if (!isset($_SESSION['flash'])) return '';
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    $col = $f['type']==='success' ? '#16a34a' : '#dc2626';
    $ico = $f['type']==='success' ? '✅' : '❌';
    return "<div style='background:{$col}15;border:1px solid {$col}40;color:{$col};
            padding:14px 20px;border-radius:12px;margin-bottom:20px;font-weight:600;font-size:.9rem'>
            {$ico} {$f['msg']}</div>";
}

/* ── ADMIN AUTH ── */
function admin_guard(): void {
    // 4. Pastikan pemanggilan SITE_URL konsisten
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . SITE_URL . '/admin/login.php'); 
        exit;
    }
}

/* ── UPLOAD IMAGE ── */
function upload_image(array $file): string|false {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,['jpg','jpeg','png','webp'])) return false;
    if ($file['size'] > 3*1024*1024) return false;
    
    // 5. Pastikan folder uploads tersedia
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }
    
    $name = uniqid('prod_',true).'.'.$ext;
    if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR.$name)) {
        return $name;
    }
    return false;
}

/* ── PRODUCT IMAGE HTML ── */
function prod_img(string $img='', string $alt='', string $cls='', string $style=''):string {
    $emojis=['👟','🥾','👞','🩴'];
    if ($img && file_exists(UPLOAD_DIR.$img)) {
        return "<img src='".UPLOAD_URL.$img."' alt='".sanitize($alt)."' class='$cls' style='$style'>";
    }
    $e = $emojis[crc32($alt)%count($emojis)];
    return "<div class='$cls' style='$style;display:flex;align-items:center;justify-content:center;
            background:linear-gradient(135deg,#f8f8f8,#ebebeb);font-size:4rem;'>$e</div>";
}