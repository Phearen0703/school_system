<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
$id = $_GET['id'];

$delete = $conn->query("DELETE FROM students WHERE id = '$id'");
if($delete==true){
    header("location:$url/students");
}else{
    echo "No delete";
}

?>