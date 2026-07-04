<?php
$page = "course";
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/layouts/header.php");

$sql = "SELECT course.id, course.name, course.lecturer_name, faculties.name AS facultie_name
    FROM course
    INNER JOIN faculties ON faculties.id = course.fac_id";
$result = $conn->query($sql);

?>


                <h1 class="page-title">គ្រប់គ្រងវគ្គសិក្សា</h1>
                <a href="<?php echo $url."courses/create.php" ?>" class="btn-admin"><i class="fa-solid fa-plus"></i> បន្ថែមវគ្គសិក្សា</a>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">បញ្ជីវគ្គសិក្សាទាំងអស់</h2>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ល.រ</th>
                                <th>ឈ្មោះវគ្គសិក្សា</th>
                                <th>មហាវិទ្យាល័យ</th>
                                <th>សាស្ត្រាចារ្យ</th>
                                <th>សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $i = 1;
                        if($result->num_rows>0){
                            while($row = $result->fetch_assoc()){?>

                            <tr>
                                <th><?php echo $i++ ?></th>
                                <th><?php echo $row['name'] ?></th>
                                <th><?php echo $row['facultie_name'] ?></th>
                                <th><?php echo $row['lecturer_name'] ?></th>
                                <th>
                                    <a href="<?php echo $url . "courses/edit.php?id=".$row['id'] ?>" class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="<?php echo $url . "courses/actions/delete.php?id=".$row['id'] ?>" class="action-btn" title="Delete" style="color: #ef4444;"><i class="fa-solid fa-trash"></i></a>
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