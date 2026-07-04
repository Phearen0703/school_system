<?php
$page = "student";

include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/header.php");
$student = "SELECT students.id, students.name, students.years, students.gpa, faculties.name AS facultie_name
FROM students
JOIN faculties ON faculties.id = students.fac_id";

$result = $conn->query($student);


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

        <div id="page-students" class="page-content">
            <div class="page-header">
                <h1 class="page-title">គ្រប់គ្រងសិស្ស</h1>
                <a href="<?php echo $url."/students/create.php" ?>" class="btn-admin"><i class="fa-solid fa-plus"></i> បន្ថែមសិស្សថ្មី</a>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">បញ្ជីសិស្សទាំងអស់</h2>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ល.រ</th>
                                <th>ឈ្មោះ</th>
                                <th>មហាវិទ្យាល័យ</th>
                                <th>ឆ្នាំសិក្សា</th>
                                <th>GPA</th>
                                <th>សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            if ($result->num_rows>0){
                                while($row = $result->fetch_assoc()){?>

                            <tr>
                                <th><?php echo $i++ ?></th>
                                <th><?php echo $row['name'] ?></th>
                                <th><?php echo $row['facultie_name'] ?></th>
                                <th><?php echo $row['years'] ?></th>
                                <th><?php echo $row['gpa'] ?></th>
                                <th>
                                    <a href="<?php echo $url. "students/edit.php?id=".$row['id'] ?>" class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="<?php echo $url. "students/actions/delete.php?id=".$row['id'] ?>" class="action-btn" title="Delete" style="color: #ef4444;"><i class="fa-solid fa-trash"></i></a>
                                </th>
                            </tr>

                            <?php
                                }
                            }
                            ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
</main>




<?php include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/footer.php"); ?>