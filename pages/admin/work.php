<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("./connect.php");


/* ===== ดึงข้อมูล ===== */
$sql = "SELECT work_id, work_name, work_date, work_detail , work_status FROM work";
$result1 = $conn->query($sql);

?>

<?php

// ดึงจำนวนงานแยกตามสถานะ
$test = "SELECT work_status, COUNT(*) as total 
        FROM work 
        GROUP BY work_status";

$result2 = $conn->query($test);

// เก็บข้อมูลใส่ array
$statusData = [];
while($row = $result2->fetch_assoc()){
    $statusData[] = $row;
}
?>



<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Work</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar */
.navbar{
    background: #dff3ff; /* ฟ้าอ่อน */
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* โลโก้ */
.navbar .logo{
    font-size: 20px;
    font-weight: bold;
    color: #0077b6;
}

/* เมนู */
.navbar ul{
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.navbar ul li a{
    text-decoration: none;
    color: #0077b6;
    font-weight: 500;
    transition: 0.3s;
}

/* Hover */
.navbar ul li a:hover{
    color: white;
    background-color: #90e0ef;
    padding: 8px 12px;
    border-radius: 8px;
}
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #eaf6ff, #f6fbff);
}

/* Navbar */
.navbar{
    background: #dff3ff;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 15px rgba(0,119,182,0.1);
}

.navbar .logo{
    font-size: 22px;
    font-weight: bold;
    color: #0077b6;
}

.navbar ul{
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.navbar ul li a{
    text-decoration: none;
    color: #0077b6;
    font-weight: 500;
    transition: 0.3s;
}

.navbar ul li a:hover{
    color: white;
    background-color: #90e0ef;
    padding: 8px 14px;
    border-radius: 10px;
}

/* Card */
.card{
    margin: 40px auto;
    width: 90%;
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,119,182,0.08);
}

.card-body{
    padding: 30px;
}

/* ตาราง */
.table thead{
    background-color: #caf0f8;
}

.table thead th{
    color: #0077b6;
    font-weight: 600;
}

.table-hover tbody tr:hover{
    background-color: #f1fbff;
}

/* ปุ่ม */
.btn-primary{
    background-color: #48cae4;
    border: none;
}

.btn-primary:hover{
    background-color: #00b4d8;
}

.btn-outline-warning{
    border-color: #ffd166;
    color: #ffb703;
}

.btn-outline-danger{
    border-color: #ff6b6b;
    color: #ff6b6b;
}

.btn-outline-danger:hover{
    background-color: #ff6b6b;
    color: white;
}

/* Modal */
.modal-content{
    border-radius: 20px;
}

.modal-header{
    background-color: #e0f7ff;
    border-bottom: none;
}

.modal-title{
    color: #0077b6;
    font-weight: bold;
}
/* Card */
.dashboard-card{
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,119,182,0.08);
    padding: 30px;
    text-align: center;
    background: white;
    transition: 0.3s;
}

.dashboard-card:hover{
    transform: translateY(-5px);
}

.number{
    font-size: 40px;
    font-weight: bold;
    color: #0077b6;
}

.label{
    font-size: 18px;
    color: #6c757d;
}
</style>
</head>

<body>
<div class="navbar">
    <div class="logo">MySystem</div>
    <ul>
        <li><a href="./view.php">หน้าแรก</a></li>
        <li><a href="#" id="btnAdd">เพิ่มผู้ใช้ระบบ</a></li>
        <li><a href="./work.php">เเสดงงานทั้งหมด</a></li>
        <li><a href="logout.php">ออกจากระบบ</a></li>
    </ul>
</div>

<div class="text-center mt-4">
    <h2 style="color:#0077b6; font-weight:600;">
        ระบบจัดการงาน
    </h2>
    <p style="color:#6c757d;">
        จัดการข้อมูลงานในระบบ
    </p>
</div>



<div class="container mt-5">
    <div class="row g-4">

        <?php foreach($statusData as $data): ?>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="number"><?= $data['total']; ?></div>
                    <div class="label"><?= htmlspecialchars($data['work_status']); ?></div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>




<!-- ตาราง -->
<div class="card">
<div class="card-body">
<table class="table table-striped table-hover">
<thead class="table-dark">
<tr>
    <th>ชื่องาน</th>
    <th>วันที่</th>
    <th>รายละเอียด</th>
    <th>สถานะ</th>
    <th>จัดการ</th>

</tr>
</thead>
<tbody>

<?php if($result1->num_rows > 0): ?>
    <?php while($row = $result1->fetch_assoc()): ?>
        <tr>
            <td>
                <?= htmlspecialchars($row['work_name']); ?>
            </td>
            <td><?= htmlspecialchars($row['work_date']); ?></td>
            <td><?= htmlspecialchars($row['work_detail']); ?></td>
            <td><?= htmlspecialchars($row['work_status']); ?></td>
            <td>
                <a href="edit_work.php?work_id=<?= $row['work_id']; ?>" class="btn btn-outline-warning btn-sm me-1" title="แก้ไข">
                                    เเก้ไข
                                </a>                
                <a href="delete_work.php?work_id=<?= $row['work_id']; ?>"
   class="btn btn-outline-danger btn-sm"
   onclick="return confirm('ยืนยันการลบงาน?')">
   ลบ
</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="3" class="text-center">ไม่มีข้อมูล</td>
    </tr>
<?php endif; ?>

</tbody>
</table>
</div>
</div>

<!-- Modal -->
<div class="modal fade" id="adminModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">เพิ่มผู้ใช้</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form method="POST">
<div class="modal-body">

    <div class="mb-2">
        <label class="form-label">ชื่อ</label>
        <input type="text" name="user_name" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">สกุล</label>
        <input type="text" name="user_lastname" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">อีเมล</label>
        <input type="email" name="user_email" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">รหัสผ่าน</label>
        <input type="password" name="user_password" class="form-control" required>
    </div>

</div>

<div class="modal-footer">
    <button class="btn btn-primary" type="submit" name="submit">บันทึก</button>
    <button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
</div>
</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("btnAdd").addEventListener("click", function(){
    var myModal = new bootstrap.Modal(document.getElementById('adminModal'));
    myModal.show();
});
</script>

</body>
</html>




















