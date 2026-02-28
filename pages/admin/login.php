<?php
session_start();
include("../../connect.php");

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE admin_username='$username' AND admin_password='$password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['admin'] = $username;
        header("Location: view.php");
        exit();
    }else{
        echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title> <!-- ชื่อหน้าเว็บ-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #dbeafe, #e0f2fe);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card{
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.8);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            animation: fadeIn 1s ease-in-out;
        }

        .login-card h4{
            font-weight: 600;
            color: #1e3a8a;
        }

        .form-control{
            border-radius: 12px;
            transition: 0.3s;
        }

        .form-control:focus{
            box-shadow: 0 0 10px rgba(59,130,246,0.4);
            border-color: #3b82f6;
        }

        .btn-custom{
            border-radius: 12px;
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            border: none;
            transition: 0.3s;
            font-weight: 500;
        }

        .btn-custom:hover{
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,99,235,0.4);
        }

        .icon{
            font-size: 50px;
            color: #2563eb;
        }

        @keyframes fadeIn{
            from{ opacity: 0; transform: translateY(20px); }
            to{ opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="login-card p-4">
    <div class="text-center mb-3">
        <div class="icon">🔐</div>
        <h4>Welcome to Admin System</h4>
        <p class="text-muted small">กรุณาเข้าสู่ระบบเพื่อจัดการข้อมูล</p>
    </div>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button type="submit" name="login" class="btn btn-custom w-100">
            เข้าสู่ระบบ
        </button>
    </form>
</div>

</body>
</html>