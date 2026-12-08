<?php
if(isset($_POST["submit"])){
    setcookie("username",$_POST['username'],time()+3600);
    setcookie("password",$_POST["password"],time()+3600);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Login </h1>
<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="password" required>
<button type="submit" name="submit">Login</button>
</form>
<div>
 <?php
if (isset($_COOKIE['username'])) {
    echo"YOur Cookies is ".$_COOKIE["username"];
}else{
    echo"your Cookie error";
}


?>
</div>
</body>
</html>