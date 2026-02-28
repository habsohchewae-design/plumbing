<?php
// เชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "root", "todolist"); //รหัสผ่าน root ในฐานข้อมูล

$conn->set_charset("utf8");