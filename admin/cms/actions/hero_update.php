<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");
if(isset($_POST['update'])){
    $hero_title = $_POST['hero_title'];
    $hero_subtitle = $_POST['hero_subtitle'];
    $id = $_POST['id'];

    $file = $_FILES['image'];
    $fileName = $_FILES['image']['name'];
    $fileTmpName = $_FILES['image']['tmp_name'];
    $fileSize = $_FILES['image']['size'];
    $fileError = $_FILES['image']['error'];


     $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($fileExt, $allowedExtensions)) {
        if ($fileError === 0) {
            // Limit file size to 5MB
            if ($fileSize < 5000000) {
                // Generate a unique name to prevent overwriting existing files
                $fileNameNew = uniqid('', true) . "." . $fileExt;
                
                // Define the destination folder (ensure this folder exists)
                $uploadDirectory =  '../../assets/image/';
                if (!is_dir($uploadDirectory)) {
                    mkdir($uploadDirectory, 0755, true);
                }
                
                $fileDestination = $uploadDirectory . $fileNameNew;

                // Move the file from the temporary directory to the target directory
                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    echo "Image uploaded successfully! Path: " . $fileDestination;

                    $update = $conn->query("UPDATE hero_section SET hero_title = '$hero_title', hero_subtitle = '$hero_subtitle', image = '$fileNameNew' WHERE id = '$id'");
                    if($update==true){
                        header("location: $url/cms");
                        exit();
                    }else{
                        echo "Update Failse";
                    }
                } else {
                    echo "Failed to move uploaded file.";
                }
            } else {
                echo "Your file is too large. Maximum size is 5MB.";
                 }
        } else {
            echo "There was an error uploading your file. Error code: " . $fileError;
        }
    } else {
        echo "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
    }
} else {
    echo "Invalid request method.";
}



?>