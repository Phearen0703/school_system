<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
if(isset($_POST['save'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $fac_id = $_POST['faculties'];
    $year = $_POST['year'];
    $gpa = $_POST['gpa'];

    $update = $conn->query("UPDATE students SET name = '$name', years ='$year', fac_id = '$fac_id', gpa = '$gpa' WHERE id = '$id'");
    if($update==true){
        header("location:$url/students");
    }else{
        echo "No update";
    }

}

?>