<?php
require_once __DIR__ . '/auth.php';
global $MOCK_USER;

$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  if ($u===$MOCK_USER['username'] && $p===$MOCK_USER['password']){
    $_SESSION['user'] = ['username'=>$u, 'role'=>$MOCK_USER['role']];
    header("Location: /hr-system/ui/index.php");
    exit;
  }
  $error = "Invalid credentials";
}
?><!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link rel="stylesheet" href="/hr-system/assets/style.css">
</head>
<body>
  <div class="container">
    <div class="card" style="max-width:720px; margin:0 auto">
      <div class="header">
        <h1>เข้าสู่ระบบ</h1>
        <div class="subtitle">ต้องการทราบรหัสผ่านติดต่อ Admin</div>
      </div>

      <?php if($error): ?>
        <div class="subtitle" style="color:#9b1c1c; margin-bottom:12px"><?php echo h($error); ?></div>
      <?php endif; ?>

      <form method="post" class="mt-3">
        <div class="field">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary" type="submit">Login</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
