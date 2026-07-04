<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
session_unset();
session_destroy();
header("location: $url/auth/login.php");

?>