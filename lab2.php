<?php
    $logged_in=false;
    error_reporting(E_ALL | E_STRICT);
    ini_set("display_errors","on");
    if(isset($_POST['email']) && isset($_POST['password'])){
       $query = "SELECT * FROM employee WHERE email='" . $_POST['email'] . "' and password= '" . $_POST['password'] ."'" ; 
       $conn = new mysqli("localhost","webapp","!@#SqLP@55","ddii") ;
       $results = $conn -> query($query);
       if($results){
        $user = $results -> fetch_array(MYSQLI_ASSOC);
        if (is_array($user) && !empty($user['fname'])){
            $logged_in=TRUE;
            print('Welcome,' . $user['fname'] . ' ' . $user['lname']);
        }

        else {
            print("Login attempt failed check you credentials again") ;   
        }

       }
       else{
        print("Error ocurred check you credentials again");
       }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 2: Simple Authenticaton Bypass</title>
</head>
<body>
    <?php if (!$logged_in) {?>    
    <h1>Please Log in</h1>
    
    <form action="lab2.php" method="POST">
        Email: <br>
        <input type="email" name="email" placeholder="E-posta" required /> <br>
        Password: <br>
        <input type="password" name="password" placeholder="Şifre" required /> <br>
    <button type="submit">Log in </button> <br>
</form>
<?php } ?>
</body>
</html>