<?php
include($_SERVER['DOCUMENT_ROOT']."/school_system/admin/config.php");

if(isset($_POST['login'])){
    
    $email =  $_POST['email'];
    $password = $_POST['password'];

    $getpassword = $conn->query("SELECT password FROM users WHERE email = '$email'");

    if($getpassword ->num_rows > 0){
        $user = $getpassword->fetch_assoc(); 
        
        if(password_verify($password, $user['password'])){
            $_SESSION['email'] = $email;
            header("location: $url");
            exit(); 
        } else {
            echo "Email or password does not match.";
        }
    } else {
        echo "No account found with this email.";
    }
}

?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ចូលប្រព័ន្ធគ្រប់គ្រង | Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

            <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">ចូលប្រព័ន្ធ</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-muted);">
            <a href="index.html" style="color: var(--primary);"><i class="fa-solid fa-arrow-left"></i> ត្រឡប់ទៅទំព័រដើមវិញ</a>
        </div>
    </div>

</body>
</html>
