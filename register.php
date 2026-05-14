<?php
include("database.php");
session_start();

if(isset($_POST['submit'])) {    
    $name = stripslashes($_POST['name']);
    $name = addslashes($name);

    $email = stripslashes($_POST['email']);
    $email = addslashes($email);

    $password = stripslashes($_POST['password']);
    $password = addslashes($password);

    $college = stripslashes($_POST['college']);
    $college = addslashes($college);

    $email_check = "SELECT email FROM user WHERE email='$email'";
    $result = mysqli_query($con, $email_check);

    if(mysqli_num_rows($result) > 0) {
        echo "<center><h3><script>alert('Sorry.. This email is already registered !!');</script></h3></center>";
        header("refresh:0;url=login.php");
    } else {
        $insert = "INSERT INTO user SET name='$name', email='$email', password='$password', college='$college'";
        if(mysqli_query($con, $insert)) {
            echo "<center><h3><script>alert('Congrats.. You have successfully registered !!');</script></h3></center>";
            header('location: welcome.php?q=1');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Online Quiz System</title>
<link rel="stylesheet" href="scripts/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="scripts/ionicons/css/ionicons.min.css">
<link rel="stylesheet" href="css/form.css">
<style>
    body {
        width: 100%;
        height: 100vh;
        background: url(image/book.png) no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Noto Sans', sans-serif;
    }
    .box-wrapper {
        max-width: 400px;
        width: 100%;
        animation: fadeIn 0.8s ease-in-out;
    }
    .box {
        background: rgba(255,255,255,0.95);
        border-radius: 12px;
        padding: 40px 30px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        transition: transform 0.3s ease;
    }
    .box:hover {
        transform: translateY(-5px);
    }
    .box h4 {
        font-weight: 700;
        margin-bottom: 15px;
        color: #333;
    }
    .box h5 {
        font-weight: 500;
        color: #555;
    }
    .form-group {
        position: relative;
        margin-bottom: 20px;
    }
    .form-group i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #007bff;
        font-size: 1.2em;
    }
    .form-control {
        padding-left: 40px;
        height: 45px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: border 0.3s;
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.5);
    }
    .btn-primary {
        background: #007bff;
        border: none;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        transition: background 0.3s, transform 0.2s;
    }
    .btn-primary:hover {
        background: #0056b3;
        transform: translateY(-2px);
    }
    .login-link {
        color: #007bff;
    }
    .login-link:hover {
        text-decoration: underline;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>
<section class="register first grey">
    <div class="container">
        <div class="box-wrapper">                
            <div class="box">
                <div class="box-body text-center">
                    <h5>Register to</h5>
                    <h4>Online Quiz System</h4>
                    <form method="post" action="register.php" enctype="multipart/form-data" class="mt-4">
                        <div class="form-group">
                            <i class="ion-person"></i>
                            <input type="text" name="name" class="form-control" placeholder="Enter your username" required>
                        </div>
                        <div class="form-group">
                            <i class="ion-ios-email-outline"></i>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <i class="ion-ios-locked-outline"></i>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                        <div class="form-group">
                            <i class="ion-university"></i>
                            <input type="text" name="college" class="form-control" placeholder="Enter your college name" required>
                        </div>
                        <div class="form-group mt-3">
                            <button class="btn btn-primary btn-block" name="submit">Register</button>
                        </div>
                        <div class="form-group text-center mt-3">
                            <span class="text-muted">Already have an account?</span> 
                            <a href="login.php" class="login-link">Login Here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="js/jquery.js"></script>
<script src="scripts/bootstrap/bootstrap.min.js"></script>
</body>
</html>
