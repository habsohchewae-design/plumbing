<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("./connect.php");

/* ===== เพิ่มข้อมูล ===== */
if(isset($_POST["submit"])){
    $user_name = $_POST["user_name"];
    $user_lastname = $_POST["user_lastname"];
    $user_email = $_POST["user_email"];
    $user_password = $_POST["user_password"];

    $sql ="INSERT INTO users(
            user_name,
            user_lastname,
            user_password,
            user_email
        ) VALUES(
            '$user_name',
            '$user_lastname',
            '$user_password',
            '$user_email'
        )";

    $conn->query($sql);
    header("Location: view.php");
    exit();
}

/* ===== ดึงข้อมูล ===== */
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>จัดการผู้ใช้</h4>
    <div>
        <button class="btn btn-success" id="btnAdd">เพิ่มผู้ใช้ระบบ</button>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<!-- ตาราง -->
<div class="card">
<div class="card-body">
<table class="table table-striped table-hover">
<thead class="table-dark">
<tr>
    <th>ชื่อ-สกุล</th>
    <th>อีเมล</th>
    <th>รหัสผ่าน</th>
    <th>จัดการ</th>
</tr>
</thead>
<tbody>

<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['user_name']); ?> <?= htmlspecialchars($row['user_lastname']); ?></td>
            <td><?= htmlspecialchars($row['user_email']); ?></td>
            <td><?= htmlspecialchars($row['user_password']); ?></td>
            <td>
                <button class="btn btn-sm btn-warning">แก้ไข</button>
                                 <a href="delete_user.php?id=<?= $row['id']; ?>" 
                                   class="btn btn-outline-danger btn-sm" title="ลบ"
                                   onclick="return confirm('ยืนยันการลบผู้ใช้?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4" class="text-center">ไม่มีข้อมูล</td>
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









dashbord user


<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("./connect.php");

// นับจำนวนผู้ใช้ทั้งหมด
$sql_total = "SELECT COUNT(*) AS total_users FROM users";
$result_total = $conn->query($sql_total);
$total_users = $result_total->fetch_assoc()['total_users'];

// นับจำนวนอีเมล (กันกรณีซ้ำ)
$sql_email = "SELECT COUNT(DISTINCT user_email) AS total_email FROM users";
$result_email = $conn->query($sql_email);
$total_email = $result_email->fetch_assoc()['total_email'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(to right, #eaf6ff, #f6fbff);
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar */
.navbar{
    background: #dff3ff;
    padding: 15px 40px;
    box-shadow: 0 4px 15px rgba(0,119,182,0.1);
}

.navbar-brand{
    color: #0077b6 !important;
    font-weight: bold;
}

/* Dashboard Card */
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

<nav class="navbar">
    <span class="navbar-brand">MySystem Dashboard</span>
</nav>

<div class="container mt-5">
    <div class="row g-4">

        <!-- จำนวนผู้ใช้ทั้งหมด -->
        <div class="col-md-6">
            <div class="dashboard-card">
                <div class="number"><?php echo $total_users; ?></div>
                <div class="label">ผู้ใช้ทั้งหมดในระบบ</div>
            </div>
        </div>

        <!-- จำนวนอีเมล -->
        <div class="col-md-6">
            <div class="dashboard-card">
                <div class="number"><?php echo $total_email; ?></div>
                <div class="label">อีเมลที่ลงทะเบียน</div>
            </div>
        </div>

    </div>
</div>

</body>
</html>