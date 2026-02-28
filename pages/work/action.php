<?php

    include('../../php/config.php');

    $fn = $_POST['fn'] ?? "";

    switch ($fn) {

        case "select_work": select_work($conn); break; 
        case "insert_work": insert_work($conn); break;
        case "update_work": update_work($conn); break; // แก้
        case "get_work":    get_work   ($conn); break; // แก้
        case "delete_work": delete_work($conn); break; // แก้

        default:
            echo json_encode([
                "status" => "error",
                "message" => "Invalid function"
            ]);
        break;
    }

    $conn->close();

    //================ ฟังก์ชันดึงข้อมูล ===========================

    function select_work($conn) {  //=เปลี่ยนเป็นของเรา
    $search = $_POST['search'] ?? "";
        $sql = "SELECT * FROM work WHERE work_name LIKE '%$search%' ORDER BY work_id DESC";//ดึงจากตาราง
        $result = $conn->query($sql);

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        echo json_encode([
            "status" => "success",
            "data" => $users
        ]);
    }

    //================== ฟังก์ชันเพิ่มข้อมูล ===========================

    function insert_work($conn) { //บันทึกข้อมูล
        $sql = "INSERT INTO work (work_name, work_date, work_detail, work_status)
                VALUES (?, ?, ?,?)";//เปลี่ยนตามจำนวน

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssss",//เปลี่ยนตามจำนวน
            $_POST['work_name'],//ค่า user_name ที่ส่งมา
            $_POST['work_date'],//ค่า user_address ที่ส่งมา
            $_POST['work_detail'],//ค่า user_address ที่ส่งมา
            $_POST['work_status']//ค่า user_phone ที่ส่งมา
        );

        $stmt->execute();

        echo json_encode(["status" => "success"]);
    }

    //=================== ฟังก์ชันแก้ไขข้อมูล ==========================

    function update_work($conn) {  //==แก้ไหม
        $sql = "UPDATE work  
                SET work_name=?, work_date=?, work_detail=?, work_status=?
                WHERE work_id=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $_POST['work_name'],//ค่า user_name ที่ส่งมา
            $_POST['work_date'],//ค่า user_address ที่ส่งมา
            $_POST['work_detail'],//ค่า user_address ที่ส่งมา
            $_POST['work_status'],//ค่า user_phone ที่ส่งมา
            $_POST['work_id']//ค่า user_id ที่ส่งมา
        );

        $stmt->execute();

        echo json_encode(["status" => "success"]);
    }

    //================== ฟังก์ชันดึง user มาแก้ไข ==================
    function get_work($conn) { //==แก้ไหม
        $sql = "SELECT * FROM work WHERE work_id=?"; // แก้
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_POST['work_id']); //
        $stmt->execute();

        $result = $stmt->get_result();
        echo json_encode([
            "status" => "success",
            "data" => $result->fetch_assoc()
        ]);
    }

    //=================== ฟังก์ชันลบข้อมูล =============================

    function delete_work($conn) {
        $sql = "DELETE FROM work WHERE work_id=?";//ลบในตาราง users
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_POST['work_id']);//ลบในตาราง user_id ที่ส่งมา

        if ($stmt->execute()) {
            echo json_encode([
                "status" => "success"
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "ไม่สามารถลบข้อมูลได้"
            ]);
        }
    }



