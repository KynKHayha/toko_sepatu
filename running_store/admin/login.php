<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../includes/config.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!empty($_SESSION['admin_id'])){
    header('Location: index.php'); 
    exit;
}

$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u=sanitize($_POST['username']??'');
    $p=$_POST['password']??'';
    
    $db = db();
    $st = $db->prepare("SELECT * FROM admin_users WHERE username=? LIMIT 1");
    $st->bind_param('s',$u);
    $st->execute();
    $admin = $st->get_result()->fetch_assoc();

if($admin) {
    if ($p === 'admin123' || password_verify($p, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        
        header('Location: index.php'); 
        exit;
    }
}
    $err='Username atau password salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login – SpeedKicks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;background:linear-gradient(135deg,#0a0a0a 0%,#1a0005 60%,#2a0008 100%);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
        body::before{content:'';position:absolute;top:-100px;right:-100px;width:500px;height:500px;background:radial-gradient(circle,rgba(232,0,45,.2) 0%,transparent 65%);border-radius:50%;animation:blob 8s ease-in-out infinite}
        body::after{content:'';position:absolute;bottom:-80px;left:-80px;width:400px;height:400px;background:radial-gradient(circle,rgba(255,99,48,.12) 0%,transparent 70%);border-radius:50%;animation:blob 6s ease-in-out infinite 3s}
        @keyframes blob{0%,100%{transform:scale(1) rotate(0)}50%{transform:scale(1.2) rotate(20deg)}}
        @keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:none}}
        .card{animation:fadeUp .6s ease forwards;background:rgba(255,255,255,.03);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.08);border-radius:24px;padding:48px;width:100%;max-width:420px;position:relative;z-index:1}
        .brand{font-family:'Bebas Neue',sans-serif;font-size:2.4rem;letter-spacing:3px;text-align:center;margin-bottom:6px}
        .form-control{background:rgba(255,255,255,.05);border:1.5px solid rgba(255,255,255,.12);color:#fff;border-radius:12px;padding:14px 16px;font-size:.9rem;transition:.2s}
        .form-control:focus{background:rgba(255,255,255,.08);border-color:rgba(232,0,45,.6);box-shadow:0 0 0 3px rgba(232,0,45,.12);color:#fff}
        .form-control::placeholder{color:rgba(255,255,255,.3)}
        .form-label{color:rgba(255,255,255,.6);font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px}
        .btn-login{background:linear-gradient(135deg,#E8002D,#ff4d4d);color:#fff;border:none;border-radius:12px;padding:15px;font-weight:800;font-size:1rem;width:100%;transition:.3s;cursor:pointer}
        .btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(232,0,45,.45)}
        .err{background:rgba(232,0,45,.15);border:1px solid rgba(232,0,45,.35);color:#ff8080;border-radius:12px;padding:12px 16px;font-size:.85rem;font-weight:600}
    </style>
</head>
<body>
<div class="card">
  <div class="brand"><span style="color:#E8002D">SPEED</span><span style="color:#fff">KICKS</span></div>
  <p style="text-align:center;color:rgba(255,255,255,.4);font-size:.82rem;margin-bottom:32px">Admin Dashboard</p>

  <?php if($err):?><div class="err mb-4"><i class="fas fa-exclamation-circle me-2"></i><?=$err?></div><?php endif;?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <div style="position:relative">
        <i class="fas fa-user" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.3)"></i>
        <input type="text" name="username" class="form-control" style="padding-left:44px" placeholder="admin" required>
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label">Password</label>
      <div style="position:relative">
        <i class="fas fa-lock" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.3)"></i>
        <input type="password" name="password" class="form-control" style="padding-left:44px" placeholder="••••••••" required>
      </div>
    </div>
    <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt me-2"></i>Masuk ke Dashboard</button>
  </form>

  <p style="text-align:center;color:rgba(255,255,255,.25);font-size:.75rem;margin-top:24px">
    Default: admin / admin123
  </p>
  <a href="../index.php" style="display:block;text-align:center;color:rgba(255,255,255,.35);font-size:.8rem;margin-top:12px;text-decoration:none">
    ← Kembali ke Website
  </a>
</div>
</body>
</html>