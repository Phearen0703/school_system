<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $lecturer = $_POST['lecturer'];
    $fac_id = $_POST['faculties'];

    $sql = "INSERT INTO course(name, lecturer_name, fac_id) VALUES('$name','$lecturer','$fac_id')";
    $result = $conn->query($sql);
    if($result==true){
        header("location:$url/courses/index.php");
    }else{
        echo "Insert false";
    }
}

?>