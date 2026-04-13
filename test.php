<?php

    include("config/validation.php");

    $valid = new validation();

    if (isset($_POST["submit"])) {
        
        $name  = $_POST['name'];
        $email = $_POST["email"];
        $phone = $_POST['phone'];
        $subject = $_POST['text'];
        $pass = $_POST['pass'];

        $valid->checkName($name);

        $valid->checkEmail($email);

        $valid->checkNumber($phone);

        $valid->checkLengthNumber($phone);

        $valid->checkText($subject);

        $valid->checkPass($pass);
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test</title>
</head>
<body>
    
<form enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
    Name: <input type="text" name="name"><br>
    E-mail: <input type="text" name="email"><br>
    Tel: <input type="tel" name="phone"><br>
    password : <input type="password" name="pass" id=""><br>
    Text:  <textarea rows="5" name="text"></textarea><br>
    <input name="submit" type="submit">
</form>
</body>
</html>