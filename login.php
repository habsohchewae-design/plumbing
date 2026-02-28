<?php
session_start();
include("./connect.php");

if(isset($_SESSION["user_email"])){
    header("Location: ./");
    exit();
}
?>


<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rainbow Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(-45deg, 
        #ff9a9e, 
        #fad0c4, 
        #fbc2eb, 
        #a6c1ee, 
        #84fab0, 
        #8fd3f4);
    background-size: 400% 400%;
    animation: rainbowBG 12s ease infinite;
}

@keyframes rainbowBG{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.login-box{
    width:350px;
    padding:40px;
    border-radius:25px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align:center;
    color:#000;
}

.login-box h2{
    margin-bottom:10px;
    font-weight:600;
}

.login-box p{
    font-size:14px;
    margin-bottom:30px;
}

.input-box{
    position:relative;
    margin-bottom:20px;
}

.input-box input{
    width:100%;
    padding:12px 15px;
    border-radius:30px;
    border:none;
    outline:none;
    background: rgba(3, 3, 3, 0.3);
    color:#000;
    font-size:14px;
}

.input-box input::placeholder{
    color:#000;
}

.login-btn{
    width:100%;
    padding:12px;
    border-radius:30px;
    border:none;
    cursor:pointer;
    font-weight:600;
    background: linear-gradient(45deg,#ff9a9e,#a18cd1,#84fab0);
    color: #000;;
    transition:0.3s;
}

.login-btn:hover{
    transform:scale(1.05);
}

.extra{
    margin-top:15px;
    font-size:13px;
}

.extra a{
    color:#000;
    text-decoration:none;
    font-weight:500;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Welcome Back!</h2>
    <p>Please enter your login details</p>

    <form form method="POST">
        <div class="input-box">
            <input type="text" name="user_email" placeholder="User Email" required>
        </div>

        <div class="input-box">
            <input type="password" name="user_password" placeholder="Password" required>
        </div>

        <button type="submit" name="submit" class="login-btn">LOGIN</button>
    </form>

    <div class="extra">
        Don't have an account? <a href="#">Sign Up</a>
        <br>
        <a href="pages/admin/login.php" style="font-weight:600;"> <!--ลิงค์เข้าสู่ระบบแอดมิน-->
            Admin login</a>
        <br>
    </div>
</div>

    <?php
             if(isset($_POST["submit"])){

    $user_email = $_POST["user_email"];
    $user_password = $_POST["user_password"];

    $sql = "SELECT * FROM users WHERE user_email = ? AND user_password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user_email, $user_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $row = $result->fetch_assoc();

        $_SESSION["user_id"] = $row["user_id"];
        $_SESSION["user_email"] = $row["user_email"];

        echo "<script>
                alert('Login Successfully');
                window.location.href='./';
              </script>";

    }else{

        echo "<script>
                alert('Login Fail T___T');
                window.location.href='./login.php';
              </script>";

    }
}
?>
  </div>

</form>

</body>
</html>