<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $fac_id = $_POST['faculties'];
    $year = $_POST['year'];
    $gpa = $_POST['gpa'];

    $INSERT = "INSERT INTO students(name, years, gpa, fac_id) VALUES ('$name','$year','$gpa','$fac_id')";
    $result = $conn->query($INSERT);
    if($result==true){
        header("location:$url/students/index.php");
    }else{
        echo "Insert false";
    }
}




?>