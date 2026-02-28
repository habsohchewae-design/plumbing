<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("./connect.php");

if (!isset($_GET['user_id'])) {
    die("ไม่พบข้อมูลผู้ใช้");
}

$user_id = (int)$_GET['user_id'];

// อัปเดตข้อมูล
if (isset($_POST['update'])) {
    $user_name     = $_POST['user_name'];
    $user_lastname = $_POST['user_lastname'];
    $user_email    = $_POST['user_email'];

    $sql = "UPDATE users 
            SET user_name=?, user_lastname=?, user_email=?
            WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $user_name, $user_lastname, $user_email, $user_id);
    if ($stmt->execute()) {
        echo "<script>
            alert('อัปเดตข้อมูลสำเร็จ');
            window.location='view.php';
        </script>";
        exit;
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล";
    }
}

// ดึงข้อมูลเดิม
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("ไม่พบข้อมูลผู้ใช้");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #e8f5e9;
        }
        .card {
            border-color: #a5d6a7;
        }
        .text-success {
            color: #2e7d32 !important;
        }
        .btn-success {
            background-color: #66bb6a;
            border-color: #66bb6a;
        }
        .btn-success:hover {
            background-color: #81c784;
            border-color: #81c784;
        }
    </style>
</head>
<body class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-success">แก้ไขผู้ใช้</h4>
    <a href="view.php" class="btn btn-secondary">ย้อนกลับ</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post">

      <div class="mb-3">
          <label class="form-label">ชื่อ</label>
          <input type="text" name="user_name" class="form-control"
                 value="<?= htmlspecialchars($user['user_name']); ?>" required>
      </div>

      <div class="mb-3">
          <label class="form-label">นามสกุล</label>
          <input type="text" name="user_lastname" class="form-control"
                 value="<?= htmlspecialchars($user['user_lastname']); ?>" required>
      </div>

      <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="user_email" class="form-control"
                 value="<?= htmlspecialchars($user['user_email']); ?>" required>
      </div>

      <button type="submit" name="update" class="btn btn-success w-100">
          <i class="bi bi-check-circle me-1"></i> อัปเดตข้อมูล
      </button>

    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>