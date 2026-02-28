<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("./connect.php");

// ดึงจำนวนงานแยกตามสถานะ
$sql = "SELECT work_status, COUNT(*) as total 
        FROM work 
        GROUP BY work_status";

$result = $conn->query($sql);

// เก็บข้อมูลใส่ array
$statusData = [];
while($row = $result->fetch_assoc()){
    $statusData[] = $row;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard งาน</title>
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

<nav class="navbar">
    <span class="navbar-brand">Dashboard สถานะงาน</span>
</nav>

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

</body>
</html>