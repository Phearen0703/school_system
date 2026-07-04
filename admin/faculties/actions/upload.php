<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $description = $_POST['description'];
$query = "INSERT INTO faculties(name, brand, description) VALUES('$name', '$brand', '$description')";
$result = $conn->query($query);
if($result==true){
    header("location: $url./faculties");
}else{
    echo "Insert false.";
}
}


?>