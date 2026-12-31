<?php
session_start();
$_SESSION["userid"]= 1;

error_reporting(E_ALL | E_STRICT);
ini_set("display_errors","on");

$query = "SELECT * FROM employee WHERE id = " . $_SESSION["userid"];
$conn = new mysqli("localhost","webapp","!@#SqLP@55","ddii");
$results = $conn -> query($query);
if ($results){
    $user = $results -> fetch_array(MYSQLI_ASSOC);
    $_SESSION["fname"] = $user["fname"];
    $_SESSION["lname"] = $user["lname"];
    $_SESSION["email"] = $user["email"];
    
    
}   
$conn -> close();
if (isset($_POST["email"])){
    $query = "UPDATE employee SET email = '" . $_POST["email"] . "' WHERE id =" . $_SESSION["userid"] . ";";
    $conn = new mysqli("localhost","webapp","!@#SqLP@55","ddii");
    $results = $conn -> query($query);
    if($results){
        $_SESSION["email"] = $_POST["email"];
        print '<br /> Email Adress updated!:'; 
    }
    $conn -> close();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 3: Data exfiltration using SQLi in an update statement</title>
</head>
<body>
    <?php 
        if (isset($_SESSION['email'])){
            print 'Welcome' . $_SESSION["fname"] . ' ' . $_SESSION["lname"];
            print '<br /> Your current email adress: ' . $_SESSION["email"];
        }
    ?>
    <h1>Update your email adress</h1>
    <form action="lab3.php" method="POST">
        Email Adress: <br>
        <input style="width:800px; height:50px;" type="email" name="email" placeholder="E-posta" required /> <br>
        
        <button type="submit">Update </button> <br>
    </form>
    
</body>
</html>