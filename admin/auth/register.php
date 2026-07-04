<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $passwordhash = password_hash($password, PASSWORD_DEFAULT);
    
    $old = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if($old->num_rows>0){
        echo "Email already register.";
        exit;
    }else{
        $register = $conn->query("INSERT INTO users(name, email, password) VALUES ('$name','$email','$passwordhash')");
        if($register == true){
            header("location: $url/auth/login.php");
        }else{
            echo "can't register.";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>បង្កើតគណនី</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $url."assets/css/admin.css" ?>">
    <link rel="stylesheet" href="<?php echo $url."assets/css/style.css" ?>">
</head>
<body class="login-page">

    <div class="login-card animate-up">
        <div class="login-header">
            <a href="index.html" class="logo" style="justify-content: center; margin-bottom: 1rem;">
                <i class="fa-solid fa-graduation-cap"></i> GHU
            </a>
            <h2>ផ្ទាំងគ្រប់គ្រង (Admin)</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">សូមបញ្ចូលគណនីដើម្បីចូលទៅកាន់ប្រព័ន្ធ</p>
        </div>

        <form action="" method="POST" class="login-form">
            <div class="form-group">
                <label for="name">ឈ្មោះអ្នកប្រើប្រាស់</label>
                <input type="name" name="name" id="name" placeholder="បញ្ចូលឈ្មោះអ្នកប្រើប្រាស់" required>
            </div>
            <div class="form-group">
                <label for="email">អាសយដ្ឋានអ៊ីមែល (Email)</label>
                <input type="email" name="email" id="email" placeholder="admin@ghu.edu.kh" required>
            </div>
            
            <div class="form-group">
                <label for="password">ពាក្យសម្ងាត់ (Password)</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; font-size: 0.875rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; margin: 0; font-weight: 400; cursor: pointer;">
                    <input type="checkbox" style="width: auto;"> ចងចាំខ្ញុំ
                </label>
                <a href="#" style="color: var(--primary); font-weight: 500;">ភ្លេចពាក្យសម្ងាត់?</a>
            </div>

            <button type="submit" name = "save" class="btn btn-primary" style="width: 100%;">បង្កើតអ្នកប្រើប្រាស់</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-muted);">
            <a href="index.html" style="color: var(--primary);"><i class="fa-solid fa-arrow-left"></i> ត្រឡប់ទៅទំព័រដើមវិញ</a>
        </div>
    </div>

</body>
</html>
