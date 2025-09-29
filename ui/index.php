<?php
require_once __DIR__ . '/../auth.php';
require_login();
require_once __DIR__ . '/../db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='delete'){
  $id = (int)($_POST['id'] ?? 0);
  if ($id>0){
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id=?");
    $stmt->execute([$id]);
    $msg = ($stmt->rowCount()>0) ? "ลบแล้ว (#$id)" : "ไม่พบข้อมูล (#$id)";
  }
}
$q = trim($_GET['q'] ?? '');
if ($q!==''){
  $like = "%$q%";
  $stmt = $pdo->prepare("
    SELECT * FROM employees
    WHERE emp_code LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ?
    ORDER BY id ASC
  ");
  $stmt->execute([$like,$like,$like,$like]);
} else {
  $stmt = $pdo->query("SELECT * FROM employees ORDER BY id ASC");
}
$rows = $stmt->fetchAll();
$me = current_user();
?><!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>HR — Employees</title>
  <link rel="stylesheet" href="/hr-system/assets/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div>
        <h1>พนักงาน</h1>
        <div class="subtitle">จัดการข้อมูลพนักงาน (CRUD)</div>
      </div>
      <div class="actions">
        <span class="badge">Logged in: <?php echo h($me['username']); ?></span>
        <a class="btn" href="/hr-system/logout.php">Logout</a>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="card mb-3" style="border-color:#d1fae5">
        <div class="subtitle" style="color:#065f46"><?php echo h($msg); ?></div>
      </div>
    <?php endif; ?>

    <div class="card">
      <form method="get" class="mb-3" style="display:flex; gap:8px; flex-wrap:wrap">
        <input type="text" name="q" placeholder="ค้นหา emp_code / name / email" value="<?php echo h($q); ?>" style="max-width:320px">
        <button class="btn" type="submit">Search</button>
        <a class="btn" href="index.php">Reset</a>
        <div style="flex:1"></div>
        <a class="btn btn-primary" href="add.php">+ Add Employee</a>
      </form>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Emp Code</th>
              <th>Name</th>
              <th>Email</th>
              <th>Position</th>
              <th>Salary</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
            <tr>
              <td><?php echo h($r['id']); ?></td>
              <td><?php echo h($r['emp_code']); ?></td>
              <td><?php echo h($r['first_name'].' '.$r['last_name']); ?></td>
              <td><?php echo h($r['email']); ?></td>
              <td><?php echo h($r['position']); ?></td>
              <td><?php echo number_format($r['salary'],2); ?></td>
              <td><span class="badge status <?php echo $r['status']==='active'?'':'gray'; ?>"><?php echo h($r['status']); ?></span></td>
              <td>
                <a class="btn" href="edit.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
                <form method="post" style="display:inline">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                  <button class="btn btn-danger" type="submit" onclick="return confirm('ลบ #<?php echo (int)$r['id']; ?> ?');">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if(!$rows): ?>
            <tr><td colspan="8" class="center" style="color:var(--muted)">— no data —</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
