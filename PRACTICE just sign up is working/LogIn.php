<?php
include("connect.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    $stmt = $connect->prepare("SELECT id, password FROM regaccount WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        echo "<script>
        alert('Login successful!');
        window.location.href = 'index.html';
        </script>";
    } else {
        echo "<script>
        alert('Invalid email or password.');
        window.location.href = 'index.html';
        </script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <style>

        .border {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form {
            border: 2px solid black;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            margin: auto;
            padding: 10px;
            align-items: center;
            justify-content: center;
            width: 300px;
            gap: 15px;
        }

        .name {
            width: 300px;
            margin: auto;
            border-radius: 5px;
        }
        .password {
            width: 300px;
            margin: auto;
            border-radius: 5px;
        }
        .submit {
            width: 100px;
            margin: auto;
            border-radius: 5px;
        }
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="border">
        <form class="form" action="/login" method="POST"> 
            <input type="text" class="name" name="username" placeholder="Username or Email" required>
            <input type="password" class="password" name="password" placeholder="Password" required>
            <button type="submit" class="submit">Log In</button>
            <div class="remember-forgot">
                <label class="remember">Remember me <input type="checkbox"></label>
                <a class="forgot" href="">Forgot Password</a>
            </div>
            <p>Didn't have an account? <a href="signup.php">Register Here</a></p>
        </form>
    </div>
</body>
</html>