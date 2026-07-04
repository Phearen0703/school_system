<?php 
session_start();

$url = "http://localhost/school_system/admin/";


$DBservername = "localhost";
$DBusername = "root";
$DBpassword = "";
$DBname = "istcDB";

$conn = new mysqli($DBservername,$DBusername, $DBpassword, $DBname);
if($conn->connect_error){
    exit("Connection Erro".$conn->connect_error);
}
?>