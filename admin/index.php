<?php
include("layouts/header.php");

$studentCount = $conn->query("SELECT COUNT(*) AS TOTAL FROM students")->fetch_assoc();
$facultieCount = $conn->query("SELECT COUNT(*) AS TOTAL FROM faculties")->fetch_assoc();
$courseCount = $conn->query("SELECT COUNT(*) AS TOTAL FROM course")->fetch_assoc();

?>

<!-- Main Content -->
<main class="main-content">
    <!-- Topbar -->
    <header class="topbar">
        <div class="search-bar">
            <i class="fa-solid fa-search text-gray-400"></i>
            <input type="text" placeholder="ស្វែងរកសិស្ស, វគ្គសិក្សា..." style="font-family: inherit;">
        </div>

        <div class="user-menu">
            <div class="icon-btn">
                <i class="fa-regular fa-bell"></i>
                <span class="badge">៣</span>
            </div>
            <div class="avatar">
                AD
            </div>
        </div>
    </header>

    <!-- Dashboard Pages -->
    <div class="dashboard-container">

        <!-- Dashboard Overview (Active by default) -->
        <div id="page-dashboard" class="page-content active">
            <div class="page-header">
                <h1 class="page-title">ទិដ្ឋភាពទូទៅនៃប្រព័ន្ធ</h1>
                <button class="btn-admin"><i class="fa-solid fa-download"></i> ទាញយករាយការណ៍</button>
            </div>

            <div class="overview-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h4>សិស្សសរុប</h4>
                        <div class="value"><?php echo $studentCount['TOTAL'] ?></div>
                        <div class="stat-trend trend-up">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>
                    </div>
                    <div class="stat-icon icon-blue">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h4>មហាវិទ្យាល័យសរុប</h4>
                        <div class="value"><?php echo $facultieCount['TOTAL'] ?></div>
                        <div class="stat-trend trend-up">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>
                    </div>
                    <div class="stat-icon icon-blue">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h4>វគ្គសិក្សា</h4>
                        <div class="value"><?php echo $courseCount['TOTAL'] ?></div>
                        <div class="stat-trend trend-up">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>
                    </div>
                    <div class="stat-icon icon-blue">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                </div>


            </div>
        </div>

    </div>
</main>
<?php include("layouts/footer.php") ?>