<!-- หน้าส่วนประกอบของเว็บ/หน้าแถบของเว็บ -->
<nav class="navbar navbar-expand-sm navbar-dark navbar-custom"> 
    <div class="container-fluid">
        <a class="navbar-brand" href="javascript:void(0)">
            <!-- โลโก้ -->
            <img src="image/icon.png" height="50px">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php
                        if ($page == 'home') {
                            echo 'active';
                        } else {
                            echo '';
                        }
                    ?>" href="./">หน้าหลัก</a>  
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php
                        if($page == 'work'){
                            echo 'active';
                        } else {
                            echo '';
                            }
                    ?>"href="?page=work">บันทึกงาน</a>
                </li>
            </ul>
            <form class="d-flex" role="search" method="GET" action="index.php" >
                <input type="hidden" name="page" value="work">
        <input class="form-control me-2" name="search" type="search" placeholder="ค้นหางาน เช่น ภาษาไทย..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" aria-label="Search"/>
        <button class="btn btn-warning" type="submit">Search</button>
      </form>

        </div>
    </div>
</nav> 