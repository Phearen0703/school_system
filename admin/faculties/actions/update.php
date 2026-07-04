<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if(isset($_POST['save'], $_POST['id'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $description = $_POST['description'];

    $sql = "UPDATE faculties set name = '$name', brand = '$brand', description = '$description' WHERE id = '$id'";
    $result = $conn->query($sql);
    if($result == true){
        header("location:$url/faculties/");
    }else{
        echo "No update";
    }
}


?>