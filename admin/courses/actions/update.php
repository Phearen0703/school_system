<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
if(isset($_POST['save'])){
    $id = $_POST['id'];
    $fac_id = $_POST['faculties'];
    $name = $_POST['name'];
    $lecturer = $_POST['lecturer'];

    $sql = "UPDATE course SET name = '$name', lecturer_name = '$lecturer', fac_id = '$fac_id' WHERE id = '$id'";
    $result = $conn->query($sql);
    if($result == true){
        header("location:$url/courses");
    }else{
        echo "Update false";
    }
}

?>