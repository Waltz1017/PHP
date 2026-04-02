<?php 
include("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['firstName'] ?? null;
    $email     = $_POST['email'] ?? null;
    $password  = $_POST['password'] ?? null;

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $connect->prepare("INSERT INTO regaccount (firstName, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$firstName, $email, $hashedPassword]);

        if ($stmt->execute()) {
            echo "<script>
            alert('Account created successfully!');
            window.location.href = 'LogIn.php';
            </script>";
            
        } else {
            $errorInfo = $stmt->errorInfo();
            echo "<script>
            alert('Error: " . $errorInfo[2] . "');
            window.location.href = 'signIn.php';
            </script>";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <style>
            .border {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .signIn {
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
    </style>
</head>
<body>
    <div class="border">
        <form action="signup.php" class="signIn" method="POST">
            <h3>Sign Up</h3>
            <input type="text" class="firstName" name="firstName" placeholder="Enter your First Name" required>
            <input type="email" class="email" name="email" placeholder="Enter your Email" required>
            <input type="password" class="password" name="password" placeholder="Enter your Password" required>
            <button type="submit" class="submit">Sign Up</button>
        </form>
    </div>
    
</body>
</html>