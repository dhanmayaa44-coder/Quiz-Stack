<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Quiz System</title>
    <link rel="shortcut icon" type="image/png" href="image/logo.png" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Poppins:wght@600&display=swap" rel="stylesheet">

    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('image/book.png') center/cover no-repeat fixed;
            position: relative;
            overflow: hidden;
        }

        /* Overlay for subtle dark effect */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .intro {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 50px 40px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            animation: fadeSlide 1.2s ease forwards;
        }

        h1 {
            font-size: 2.5rem;
            color: #fff;
            margin-bottom: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h2 {
            margin-top: 30px;
            font-weight: 400;
            font-size: 1.2rem;
            color: #fff;
        }

        .btn {
            display: inline-block;
            margin: 10px 15px;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border: 2px solid #fff;
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
        }

        .btn:hover {
            background: #fff;
            color: #333;
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        /* Animations */
        @keyframes fadeSlide {
            0% { opacity: 0; transform: translateY(-30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media(max-width: 500px){
            h1 { font-size: 2rem; }
            h2 { font-size: 1rem; }
            .btn { padding: 10px 20px; font-size: 0.9rem; }
        }
    </style>
</head>
<body>
    <div class="intro">
        <h1>Online Quiz System</h1>
        <a href="login.php" class="btn">Login</a>
        <a href="register.php" class="btn">Register</a>
        <h2>Good Luck!</h2>
    </div>
</body>
</html>
