<?php 

session_start();
include("connect.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. นับงานทั้งหมด
$sql_all = "SELECT * FROM work";
$result_all = $conn->query($sql_all);
$count_all = $result_all->num_rows;

// 2. นับเฉพาะ "รอดำเนินการ"
// งานทั้งหมด
$sql_all = "SELECT COUNT(*) as total FROM work";
$result_all = $conn->query($sql_all);
$row_all = $result_all->fetch_assoc();
$count_all = $row_all['total'];

// รอดำเนินการ
$sql_pending = "SELECT COUNT(*) as total FROM work WHERE work_status='รอดำเนินการ'";
$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();
$count_pending = $row_pending['total'];

// กำลังดำเนินการ
$sql_progress = "SELECT COUNT(*) as total FROM work WHERE work_status='กำลังดำเนินการ'";
$result_progress = $conn->query($sql_progress);
$row_progress = $result_progress->fetch_assoc();
$count_progress = $row_progress['total'];

// เสร็จสิ้น
$sql_done = "SELECT COUNT(*) as total FROM work WHERE work_status='เสร็จสิ้น'";
$result_done = $conn->query($sql_done);
$row_done = $result_done->fetch_assoc();
$count_done = $row_done['total'];

$result_all = $conn->query($sql_all);
if (!$result_all) {
    die("Query Error: " . $conn->error);
}
$count_all = $result_all->num_rows;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="master/style.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<title>Dashboard</title>
</head>
<body>
   <style>
body {
    background: linear-gradient(135deg, #0a0e27 0%, #1a1f4d 25%, #1f4d6d 50%, #1a1f4d 75%, #0a0e27 100%);
    background-attachment: fixed;
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    min-height: 100vh;
    margin: 0;
    font-family: 'Outfit', 'Sarabun', sans-serif;
}

@keyframes gradientShift {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.dashboard-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 2rem 0;
}

.dashboard-title {
    font-size: 2.5rem;
    color: #00d2ff;
    text-shadow: 0 0 20px rgba(0, 210, 255, 0.5);
    margin-bottom: 0.5rem;
    font-weight: 700;
}

.dashboard-subtitle {
    color: #cbd5e0;
    font-size: 1.1rem;
    letter-spacing: 0.5px;
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.card-wrapper {
    position: relative;
    width: 100%;
}

.stat-card {
    background: rgba(255, 248, 248, 0.08);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 25px;
    padding: 2.5rem 1.5rem;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #00d2ff, transparent);
    animation: shimmer 3s infinite;
}

.stat-card:hover {
    transform: translateY(-10px);
    border-color: rgba(0, 210, 255, 0.3);
    box-shadow: 0 20px 50px rgba(0, 210, 255, 0.2);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    display: inline-block;
    padding: 1rem;
    background: rgba(0, 210, 255, 0.1);
    border-radius: 15px;
    transition: all 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1) rotate(5deg);
    background: rgba(0, 210, 255, 0.2);
}

.stat-count {
    font-size: 3.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #00d2ff, #7fb4fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 1rem 0;
    font-family: 'Outfit', sans-serif;
}

.stat-label {
    color: #cbd5e0;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-weight: 600;
}

.stat-card.total .stat-count {
    background: linear-gradient(135deg, #00d2ff, #0099ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.stat-card.pending .stat-count {
    background: linear-gradient(135deg, #ffa500, #ffb84d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.stat-card.progress .stat-count {
    background: linear-gradient(135deg, #ff6b6b, #ff8787);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.stat-card.done .stat-count {
    background: linear-gradient(135deg, #51cf66, #69db7c);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.footer-action {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.btn-logout {
    background: linear-gradient(45deg, #ed5252, #f45c5c);
    border: none;
    color: white;
    font-weight: 700;
    padding: 0.8rem 2rem;
    border-radius: 50px;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(255, 107, 107, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-decoration: none;
    display: inline-block;
}

.btn-logout:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(255, 107, 107, 0.5);
    color: white;
}

.btn-logout:active {
    transform: translateY(-1px);
}

@keyframes shimmer {
    0% {
        left: -100%;
    }
    100% {
        left: 100%;
    }
}

.dashboard-container {
    max-width: 1200px;
    margin: 0 auto;
    backdrop-filter: blur(10px);
    background: rgba(10, 14, 39, 0.4);
    border-radius: 30px;
    padding: 3rem 2rem;
    border: 1px solid rgba(0, 210, 255, 0.1);
}

@media (max-width: 768px) {
    .dashboard-title {
        font-size: 1.8rem;
    }
    
    .stat-count {
        font-size: 2.5rem;
    }
    
    .stats-container {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
    }
    
    .stat-card {
        padding: 1.5rem 1rem;
    }
}
</style>


<div class="dashboard-container">
    <div class="dashboard-header">
        <h1 class="dashboard-title">📊 สถิติงาน</h1>
        <p class="dashboard-subtitle">ติดตามสถานะงานทั้งหมด</p>
    </div>

    <div class="stats-container">
    <div class="card-wrapper">
        <div class="stat-card total">
            <div class="stat-icon">📋</div>
            <div class="stat-count"><?php echo $count_all; ?></div>
            <div class="stat-label">งานทั้งหมด</div>
        </div>
    </div>

    <div class="card-wrapper">
        <div class="stat-card pending">
            <div class="stat-icon">⏳</div>
            <div class="stat-count"><?php echo $count_pending; ?></div>
            <div class="stat-label">รอดำเนินการ</div>
        </div>
    </div>

    <div class="card-wrapper">
        <div class="stat-card progress">
            <div class="stat-icon">⚙️</div>
            <div class="stat-count"><?php echo $count_progress; ?></div>
            <div class="stat-label">กำลังดำเนินการ</div>
        </div>
    </div>

    <div class="card-wrapper">
        <div class="stat-card done">
            <div class="stat-icon">✅</div>
            <div class="stat-count"><?php echo $count_done; ?></div>
            <div class="stat-label">เสร็จสิ้น</div>
        </div>
    </div>
    </div>

    <div class="footer-action">
        <a href="/todolist/logout.php" class="btn-logout">🚪 ออกจากระบบ</a>
    </div>
</div>
</body>
</html>
