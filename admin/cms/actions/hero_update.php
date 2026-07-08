<?php 
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if (isset($_POST['update'])) {
    $hero_title = $_POST['hero_title'];
    $hero_subtitle = $_POST['hero_subtitle'];
    $id = $_POST['id'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        
        $file = $_FILES['image'];
        $fileName = $_FILES['image']['name'];
        $fileTmpName = $_FILES['image']['tmp_name'];
        $fileSize = $_FILES['image']['size'];
        $fileError = $_FILES['image']['error'];

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowedExtensions)) {
            if ($fileError === 0) {
                if ($fileSize < 5000000) {
                    $fileNameNew = uniqid('', true) . "." . $fileExt;
                    
                    $uploadDirectory = '../../assets/image/';
                    if (!is_dir($uploadDirectory)) {
                        mkdir($uploadDirectory, 0755, true);
                    }
                    
                    $fileDestination = $uploadDirectory . $fileNameNew;

                    if (move_uploaded_file($fileTmpName, $fileDestination)) {
                        
                        $stmt = $conn->prepare("UPDATE hero_section SET hero_title = ?, hero_subtitle = ?, image = ? WHERE id = ?");
                        $stmt->bind_param("sssi", $hero_title, $hero_subtitle, $fileNameNew, $id);
                        
                        if ($stmt->execute()) {
                            header("location: $url/cms");
                            exit();
                        } else {
                            echo "Update Failed (With Image)";
                        }
                        $stmt->close();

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
        $stmt = $conn->prepare("UPDATE hero_section SET hero_title = ?, hero_subtitle = ? WHERE id = ?");
        $stmt->bind_param("ssi", $hero_title, $hero_subtitle, $id);
        
        if ($stmt->execute()) {
            header("location: $url/cms");
            exit();
        } else {
            echo "Update Failed (Text Only)";
        }
        $stmt->close();
    }
} else {
    echo "Invalid request method.";
}
?>