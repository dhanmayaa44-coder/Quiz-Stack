<?php
include_once 'database.php';
session_start();

if(isset($_SESSION["email"])) {
    session_destroy();
}

$login_error = '';

if(isset($_POST['submit'])) {    
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $result = mysqli_query($con,"SELECT email FROM admin WHERE email = '$email' AND password = '$password'") or die('Error');
    $count = mysqli_num_rows($result);

    if($count == 1) {
        session_start();
        $_SESSION["name"] = 'Admin';
        $_SESSION["key"] ='admin';
        $_SESSION["email"] = $email;
        header("location:dashboard.php?q=0");
        exit();
    } else {
        $login_error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Online Quiz System</title>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="scripts/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="scripts/ionicons/css/ionicons.min.css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
/* ---------- Body & Background ---------- */
body {
    margin: 0;
    font-family: 'Roboto', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    background: linear-gradient(-45deg, #00c6ff, #0072ff, #00f2ff, #00c6ff);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* ---------- Particle Background ---------- */
#particles-js {
    position: absolute;
    width: 100%;
    height: 100%;
    z-index: 0;
}

/* ---------- Login Container ---------- */
.login-container {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 400px;
    background: rgba(255,255,255,0.95);
    padding: 50px 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    text-align: center;
    animation: slideFadeIn 1s ease forwards;
}

@keyframes slideFadeIn {
    0% { opacity: 0; transform: translateY(50px); }
    100% { opacity: 1; transform: translateY(0); }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-10px); }
    40%, 80% { transform: translateX(10px); }
}
.login-container.shake {
    animation: shake 0.5s;
}

.login-container h4 {
    font-weight: 700;
    margin-bottom: 25px;
    color: #333;
}

/* ---------- Form Elements ---------- */
.form-group {
    margin-bottom: 25px;
    position: relative;
}
.form-group input {
    width: 100%;
    padding: 15px 15px 15px 45px;
    border-radius: 50px;
    border: 1px solid #ccc;
    transition: all 0.3s;
}
.form-group input:focus {
    border-color: #0072ff;
    box-shadow: 0 0 15px rgba(0,114,255,0.3);
    outline: none;
}

/* Center Icon inside Input */
.input-icon {
    position: absolute;
    top: 50%;
    left: 5%;
    transform: translate(-50%, -50%);
    font-size: 20px;
    color: #0072ff;
}

/* Show/Hide Password */
.show-password {
    position: absolute;
    top: 50%;
    right: 15px;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 14px;
    color: #0072ff;
}

/* Button Styles */
.btn-primary {
    background: linear-gradient(to right, #00c6ff, #0072ff);
    border: none;
    border-radius: 50px;
    font-weight: 600;
    padding: 15px;
    width: 100%;
    transition: all 0.3s;
}
.btn-primary:hover {
    background: linear-gradient(to right, #0072ff, #00c6ff);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Forgot password */
.forgot-pass {
    font-size: 0.85rem;
    color: #0072ff;
    text-decoration: none;
}
.forgot-pass:hover {
    text-decoration: underline;
}

/* Error Message */
.error-message {
    color: #ff4d4d;
    margin-bottom: 15px;
    font-weight: 500;
    animation: fadeIn 0.5s;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Responsive */
@media(max-width: 500px) {
    .login-container { padding: 40px 20px; }
}
</style>
</head>
<body>

<!-- Particle Background -->
<div id="particles-js"></div>

<div class="login-container <?php if($login_error != '') echo 'shake'; ?>">
    <h4>Admin Login</h4>
    <?php if($login_error != ''): ?>
        <div class="error-message"><?php echo $login_error; ?></div>
    <?php endif; ?>
    <form method="post" action="admin.php">
        <div class="form-group">
            <i class="ion-ios-email-outline input-icon"></i>
            <input type="email" name="email" class="form-control" required placeholder="Email">
        </div>

        <div class="form-group">
            <i class="ion-ios-locked-outline input-icon"></i>
            <input type="password" name="password" class="form-control" id="password" required placeholder="Password">
            <span class="show-password" onclick="togglePassword()">Show</span>
        </div>

        <div class="form-group mt-3">
            <button type="submit" name="submit" class="btn btn-primary btn-block">Login</button>
        </div>
    </form>
</div>

<script src="js/jquery.js"></script>
<script src="scripts/bootstrap/bootstrap.min.js"></script>
<!-- Particle JS -->
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
particlesJS("particles-js", {
  "particles": {
    "number": {"value": 60, "density": {"enable": true, "value_area": 800}},
    "color": {"value": "#ffffff"},
    "shape": {"type": "circle"},
    "opacity": {"value": 0.3},
    "size": {"value": 3},
    "line_linked": {"enable": true, "distance": 150, "color": "#ffffff", "opacity": 0.2, "width": 1},
    "move": {"enable": true, "speed": 2}
  },
  "interactivity": {
    "events": {"onhover": {"enable": true, "mode": "repulse"}}
  },
  "retina_detect": true
});

function togglePassword() {
    const password = document.getElementById('password');
    const toggle = document.querySelector('.show-password');
    if(password.type === 'password') {
        password.type = 'text';
        toggle.textContent = 'Hide';
    } else {
        password.type = 'password';
        toggle.textContent = 'Show';
    }
}

const container = document.querySelector('.login-container');
container.addEventListener('animationend', () => { container.classList.remove('shake'); });
</script>
</body>
</html>
