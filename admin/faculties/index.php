<?php
$page = "faculties";
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/header.php");
$sql = "SELECT id, name, brand, description FROM faculties";
$result = $conn->query($sql);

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
                <h1 class="page-title">គ្រប់គ្រងមហាវិទ្យាល័យ</h1>
                <a href="<?php echo $url."faculties/create.php" ?>" class="btn-admin"><i class="fa-solid fa-plus"></i> បន្ថែមមហាវិទ្យាល័យ</a>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">បញ្ជីមហាវិទ្យាល័យទាំងអស់</h2>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ល.រ</th>
                                <th>ឈ្មោះមហាវិទ្យាល័យ</th>
                                <th>សាខា</th>
                                <th>ពិពណ៌នា</th>
                                <th>សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            
                            if($result->num_rows > 0){
                                while($row = $result->fetch_assoc()){?>                        
                                <tr>
                                <th><?php echo $i += 1 ?></th>
                                <th><?php echo $row['name'] ?></th>
                                <th><?php echo $row['brand'] ?></th>
                                <th><?php echo $row['description'] ?></th>
                                <th>
                                    <a href="<?php echo $url . "faculties/edit.php?id=".$row['id'] ?>" class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="<?php echo $url . "faculties/actions/delete.php?id=".$row['id'] ?>" class="action-btn" title="Delete" style="color: #ef4444;"><i class="fa-solid fa-trash"></i></a>
                                </th>
                            </tr>   
                              <?php
                                }
                             }?>   
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
</main>

<?php include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/footer.php"); ?>