<?php
session_start();
if (!isset($_GET['work_id'])) {
    die("ไม่พบข้อมูลงาน");
}

$work_id = (int)$_GET['work_id'];

include("./connect.php");


// อัปเดตข้อมูล
if (isset($_POST['update'])) {
    $work_name     = $_POST['work_name'];
    $work_date = $_POST['work_date'];
    $work_detail    = $_POST['work_detail'];
    $work_status = $_POST['work_status'];

    $sql = "UPDATE work 
            SET work_name=?, work_date=?, work_detail=? ,work_status=?
            WHERE work_id=?";
    $stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $work_name, $work_date, $work_detail, $work_status, $work_id);    if ($stmt->execute()) {
        echo "<script>
            alert('อัปเดตข้อมูลสำเร็จ');
            window.location='work.php';
        </script>";
        exit;
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล";
    }
}

// ดึงข้อมูลเดิม
$stmt = $conn->prepare("SELECT * FROM work WHERE work_id = ?");
$stmt->bind_param("i", $work_id);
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
    <title>แก้ไขงาน</title>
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
    <h4 class="text-success">แก้ไขงาน</h4>
    <a href="view.php" class="btn btn-secondary">ย้อนกลับ</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post">

      <div class="mb-3">
          <label class="form-label">ชื่องาน</label>
          <input type="text" name="work_name" class="form-control"
                 value="<?= htmlspecialchars($user['work_name']); ?>" required>
      </div>

      <div class="mb-3">
          <label class="form-label">วันที่</label>
          <input type="date" name="work_date" class="form-control"
                 value="<?= htmlspecialchars($user['work_date']); ?>" required>
      </div>

      <div class="mb-3">
          <label class="form-label">รายละเอียด</label>
          <textarea name="work_detail" class="form-control" required><?= htmlspecialchars($user['work_detail']); ?></textarea>
      </div>

      <div class="mb-3">
          <label class="form-label">สถานะ</label>
          <select name="work_status" class="form-select" required>
              <option value="รอดำเนินการ" <?= $user['work_status'] == 'รอดำเนินการ' ? 'selected' : ''; ?>>รอดำเนินการ</option>
              <option value="กำลังดำเนินการ" <?= $user['work_status'] == 'กำลังดำเนินการ' ? 'selected' : ''; ?>>กำลังดำเนินการ</option>
            <option value="เสร็จสิ้น" <?= $user['work_status'] == 'เสร็จสิ้น' ? 'selected' : ''; ?>>เสร็จสิ้น</option>

            </select>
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