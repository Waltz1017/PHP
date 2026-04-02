<?php 
$serverhost="localhost";
$username="root";
$password="";
try {
    $connect = new PDO("mysql:host=$serverhost;dbname=accounts", $username, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// echo"db is connected";
}
catch (PDOException $e) {
     echo $e->getMessage();
}
    //READS FROM THE DATABASE
    // $stmt = $connect->prepare("SELECT * FROM registeredaccounts WHERE Email=?");
    // $stmt->bind_param("s", $email);
    // $stmt->execute();
    // $result = $stmt->get_result();
    // $user = $result->fetch_assoc();

    // if($user && password_verify($password, $user['Password'])){
    //     $_SESSION['user'] = $user['Email'];
    //     header("Location: index.html");
    //     exit();
    // } else {
    //     echo "Invalid email or password";
    // }

?>

