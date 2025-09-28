<?php
require_once __DIR__ . '/../auth.php';
require_login();
require_once __DIR__ . '/../db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $emp_code   = trim($_POST['emp_code'] ?? '');
  $first_name = trim($_POST['first_name'] ?? '');
  $last_name  = trim($_POST['last_name'] ?? '');
  $email      = trim($_POST['email'] ?? '');
  $phone      = trim($_POST['phone'] ?? '');
  $position   = trim($_POST['position'] ?? '');
  $salary     = $_POST['salary'] !== '' ? (float)$_POST['salary'] : 0;
  $hired_date = $_POST['hired_date'] ?? null;
  $status     = $_POST['status'] ?? 'active';

  if ($emp_code==='' || $first_name==='' || $last_name==='' || $email===''){
    $error = "กรอก * ให้ครบ";
  } else {
    try {
      $stmt = $pdo->prepare("
        INSERT INTO employees(emp_code,first_name,last_name,email,phone,position,salary,hired_date,status)
        VALUES(?,?,?,?,?,?,?,?,?)
      ");
      $stmt->execute([$emp_code,$first_name,$last_name,$email,$phone,$position,$salary,$hired_date,$status]);
      header("Location: /hr-system/ui/index.php");
      exit;
    } catch (Throwable $e) {
      $error = $e->getMessage();
    }
  }
}
?><!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Add Employee</title>
  <link rel="stylesheet" href="/hr-system/assets/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div>
        <h1>เพิ่มพนักงาน</h1>
        <div class="subtitle">บันทึกข้อมูลพนักงานใหม่</div>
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
            <input type="text" name="emp_code" required>
          </div>
          <div class="field">
            <label>First Name *</label>
            <input type="text" name="first_name" required>
          </div>
          <div class="field">
            <label>Last Name *</label>
            <input type="text" name="last_name" required>
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Email *</label>
            <input type="email" name="email" required>
          </div>
          <div class="field">
            <label>Phone</label>
            <input type="text" name="phone">
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Position</label>
            <input type="text" name="position">
          </div>
          <div class="field">
            <label>Salary</label>
            <input type="number" step="0.01" name="salary">
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Hired Date</label>
            <input type="date" name="hired_date">
          </div>
          <div class="field">
            <label>Status</label>
            <select name="status">
              <option value="active" selected>active</option>
              <option value="inactive">inactive</option>
            </select>
          </div>
        </div>

        <div class="mt-3">
          <button class="btn btn-primary" type="submit">Create</button>
          <a class="btn" href="index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
