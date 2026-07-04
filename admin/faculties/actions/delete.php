<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM faculties WHERE id = '$id'";
    $result = $conn->query($sql);
    if($result == true){
        header("location:$url/faculties");
    }else{
        echo "Delete false";
    }
}

?>