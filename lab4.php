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
    
    print 'Welcome' . $user["fname"] . ' ' . $user["lname"];  
}  

$query = "UPDATE employee SET user_agent ='" . $_SERVER["HTTP_USER_AGENT"] . "' WHERE id = " . $_SESSION["userid"] .";";
$results = $conn -> query($query);
$conn -> close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blind update statement and in not so obvious places</title>
</head>
<body>
 <h2>Vulnerable Query</h2>
    <blockquote>
        <span style="color:navy; font-weight:bold;">UPDATE </span>employee <span style="color:navy; font-weight:bold;">SET </span>user_agent = <span style="color:maroon; font-weight:bold;">'" . $_SERVER['HTTP_USER_AGENT'] . "'</span> <span style="color:navy; font-weight:bold;">WHERE </span>id = <span style="color:maroon; font-weight:bold;">" . $_SERVER['userid'] . "</span>;
    </blockquote>   
</body>
</html>