<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $delete = "DELETE FROM course WHERE id = '$id'";
    $result = $conn->query($delete);
    if($result == true){
        header("location:$url/courses/index.php");
    }else{
        echo "Delete Error";
    }
}



?>