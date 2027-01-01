<?php
error_reporting(E_ALL | E_STRICT);
ini_set("display_errors","on");

if (isset($_POST['search'])){
    $query= "SELECT * FROM employee WHERE lname LIKE '%" . $_POST['search'] . "%';";
    $conn = new mysqli("localhost", "root","mysql337570","ddii");
    $results = $conn -> query($query) -> fetch_all(MYSQLI_ASSOC);

    $html='';
    foreach($results as $result){
        $html .= '<tr><td>' . $result['fname'] . '</td><td>' . $result['lname'] . '</td><td>' . $result['email'] . '</td></tr>';
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab5 : Cracking MySql/MariDB Password</title>
</head>
<body>
    <h1>Find employee</h1>
    
    <form action="lab5.php" method="post">
        <input style="width: 800px; height: 50px;" type="text" name="search" />
        <input type="submit" value="search" />
    </form>
    <table>
        <?php if(isset($html)) {print($html);}?>
    </table>
    <h2>Vulnerable Query</h2>
    <blockquote>
        <span style="color:navy">SELECT </span>* <span style="color:navy">FROM</span> employee <span style="color:navy">WHERE</span> lname <span style="color:navy">LIKE</span> '%" . <span style="color:maroon">$_POST['search']</span> . "%';
    </blockquote>
</body>
</html>