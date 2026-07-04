<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if(!isset($page)){
    $page = "dashoard";
}
if(!isset($_SESSION['email'])){
    header("location: $url/auth/login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $url . "assets/css/admin.css" ?>">
</head>
<body style="font-family: 'Kantumruy Pro', sans-serif;">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-graduation-cap"></i> រដ្ឋបាល GHU
        </div>
        <nav class="sidebar-nav">
            <a href="<?php echo $url ?>" class="nav-item <?php if($page == "dashoard"){echo "active";}else{echo "";} ?>" data-page="dashboard">
                <i class="fa-solid fa-chart-line"></i> ទំព័រដើម
            </a>
            <a href="<?php echo $url."students" ?>" class="nav-item <?php if($page == "student"){echo "active";}else{echo "";} ?>" data-page="students">
                <i class="fa-solid fa-users"></i> គ្រប់គ្រងសិស្ស
            </a>
            <a href="<?php echo $url."courses" ?>" class="nav-item <?php if($page == "course"){echo "active";}else{echo "";} ?>" data-page="courses">
                <i class="fa-solid fa-book"></i> វគ្គសិក្សា
            </a>
            <a href="<?php echo $url . "faculties" ?>" class="nav-item <?php if($page == "faculties"){echo "active";}else{echo "";} ?>" data-page="faculties">
                <i class="fa-solid fa-chalkboard-user"></i> មហាវិទ្យាល័យ
            </a>
            <a href="<?php echo $url ."cms/" ?>" class="nav-item <?php if($page == "cms"){echo "active";}else{echo "";} ?></a>" data-page="cms">
                <i class="fa-solid fa-desktop"></i> គ្រប់គ្រងវេបសាយ (CMS)
            </a>
            <a href="#" class="nav-item" data-page="settings">
                <i class="fa-solid fa-gear"></i> ការកំណត់
            </a>
            <a href="<?php echo $url . "auth/logout.php" ?>" class="nav-item" style="margin-top: auto; color: var(--danger);">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> ចាកចេញ
            </a>
        </nav>
    </aside>