<?php
require_once __DIR__ . '/../auth.php';
require_login();
require_once __DIR__ . '/../db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id<=0){ header("Location: /hr-system/ui/index.php"); exit; }

$error = '';
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id=?");
$stmt->execute([$id]);
$emp = $stmt->fetch();
if(!$emp){ header("Location: /hr-system/ui/index.php"); exit; }

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $emp_code   = trim($_POST['emp_code'] ?? $emp['emp_code']);
  $first_name = trim($_POST['first_name'] ?? $emp['first_name']);
  $last_name  = trim($_POST['last_name'] ?? $emp['last_name']);
  $email      = trim($_POST['email'] ?? $emp['email']);
  $phone      = trim($_POST['phone'] ?? $emp['phone']);
  $position   = trim($_POST['position'] ?? $emp['position']);
  $salary     = $_POST['salary'] !== '' ? (float)$_POST['salary'] : (float)$emp['salary'];
  $hired_date = $_POST['hired_date'] ?? $emp['hired_date'];
  $status     = $_POST['status'] ?? $emp['status'];

  if ($emp_code==='' || $first_name==='' || $last_name==='' || $email===''){
    $error = "กรอก * ให้ครบ";
  } else {
    try {
      $stmt2 = $pdo->prepare("
        UPDATE employees
        SET emp_code=?, first_name=?, last_name=?, email=?, phone=?, position=?, salary=?, hired_date=?, status=?
        WHERE id=?
      ");
      $stmt2->execute([$emp_code,$first_name,$last_name,$email,$phone,$position,$salary,$hired_date,$status,$id]);
      header("Location: /hr-system/ui/index.php");
      exit;
    } catch (Throwable $e) {
      $error = $e->getMessage();
    }
  }
}
$stmt->execute([$id]);
$emp = $stmt->fetch();
?><!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Edit Employee #<?php echo (int)$id; ?></title>
  <link rel="stylesheet" href="/hr-system/assets/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div>
        <h1>Edit Employee #<?php echo (int)$id; ?></h1>
        <div class="subtitle">ปรับปรุงข้อมูลพนักงาน</div>
      </div>
      <div class="actions">
        <a class="btn" href="index.php">← Back</a>
      </div>
    </div>

    <div class="card" style="max-width:820px">
      <?php if($error): ?>
        <div class="subtitle" style="color:#9b1c1c; margin-bottom:12px"><?php echo h($error); ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="row-3">
          <div class="field">
            <label>Emp Code *</label>
            <input type="text" name="emp_code" value="<?php echo h($emp['emp_code']); ?>" required>
          </div>
          <div class="field">
            <label>First Name *</label>
            <input type="text" name="first_name" value="<?php echo h($emp['first_name']); ?>" required>
          </div>
          <div class="field">
            <label>Last Name *</label>
            <input type="text" name="last_name" value="<?php echo h($emp['last_name']); ?>" required>
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Email *</label>
            <input type="email" name="email" value="<?php echo h($emp['email']); ?>" required>
          </div>
          <div class="field">
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo h($emp['phone']); ?>">
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Position</label>
            <input type="text" name="position" value="<?php echo h($emp['position']); ?>">
          </div>
          <div class="field">
            <label>Salary</label>
            <input type="number" step="0.01" name="salary" value="<?php echo h($emp['salary']); ?>">
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Hired Date</label>
            <input type="date" name="hired_date" value="<?php echo h($emp['hired_date']); ?>">
          </div>
          <div class="field">
            <label>Status</label>
            <select name="status">
              <option value="active"  <?php echo $emp['status']==='active'?'selected':''; ?>>active</option>
              <option value="inactive"<?php echo $emp['status']==='inactive'?'selected':''; ?>>inactive</option>
            </select>
          </div>
        </div>

        <div class="mt-3">
          <button class="btn btn-primary" type="submit">Update</button>
          <a class="btn" href="index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
