<?php
$page = "courses";
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/header.php");

$id = $_GET['id'];

$sql = "SELECT id, name FROM faculties";
$result = $conn->query($sql);

$oldSQl = "SELECT course.id, course.name, course.lecturer_name,course.fac_id, faculties.name AS facultie_name
    FROM course
    INNER JOIN faculties ON faculties.id = course.fac_id WHERE  course.id = '$id'";
$oldData = $conn->query($oldSQl);

if($oldData->num_rows>0){
    $old = $oldData->fetch_assoc();
}
?>

<!-- Main Content -->
<main class="main-content">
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
            <div class="avatar">AD</div>
        </div>
    </header>

    <div class="dashboard-container">
        <div id="page-create-student" class="page-content">
            <div class="page-header">
                <h1 class="page-title">កែប្រែវគ្គសិក្សា</h1>
                <a href="<?php echo $url . "courses" ?>" class="btn-admin" style="background-color: #6b7280;"><i class="fa-solid fa-arrow-left"></i> ត្រឡប់ក្រោយ</a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">ព័ត៌មានវគ្គសិក្សា</h2>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <form action="actions/update.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $old['id'] ?>">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>ឈ្មោះ</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $old['name'] ?>" placeholder="បញ្ចូលឈ្មោះ">
                            </div>
                           
                            <div class="form-group">
                                <label>សាស្ត្រាចារ្យ</label>
                                <input type="text" name="lecturer" class="form-control" value="<?php echo $old['lecturer_name'] ?>" placeholder="បញ្ចូលឈ្មោះសាស្ត្រាចារ្យ">
                            </div>
                            
                            <div class="form-group">
                                <label>ជ្រើសរើសមហាវិទ្យាល័យ៖</label>
                                <select name="faculties" class="form-control" required>
                                    <!-- <option value="" disabled selected>សូមជ្រើសរើស...</option> -->
                                    <?php
                                    if($result->num_rows > 0){
                                        while($row = $result->fetch_assoc()){?>
                                       <option value="<?php echo $row['id'] ?>" <?php echo $old['fac_id'] == $row['id'] ?'selected':'' ?>><?php echo $row['name'] ?></option>
                                    <?php
                                        }
                                    }

                                    ?>
                                </select>
                            </div>

                        </div>
                        
                        <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
                            <button type="submit" name="save" class="btn-admin">
                                <i class="fa-solid fa-save"></i> រក្សាទុក
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>




<?php include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/footer.php"); ?>