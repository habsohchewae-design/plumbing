<?php
$conn = new mysqli("localhost", "root", "root", "todolist");
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว");
}

// ตรวจสอบว่ามี id ส่งมาหรือไม่
if (isset($_GET['work_id'])) {

    $work_id = $_GET['work_id'];

    // Prepared Statement
    $stmt = $conn->prepare("DELETE FROM work WHERE work_id = ?");
    $stmt->bind_param("i", $work_id);

    if ($stmt->execute()) {
        echo "<script>
            alert('ลบข้อมูลสำเร็จ');
            window.location='work.php';
        </script>";
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล";
    }

} else {
    echo "ไม่พบข้อมูลที่ต้องการลบ";
}
?>
