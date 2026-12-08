<?php
    session_start();

if(isset($_POST["submit"])){
        $_SESSION["email"]=$_POST["email"];
        $_SESSION["password"]=$_POST["password"];



}



?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
    Body{
        display: flex;
        color: red;
        justify-content: center;
        align-items: center;
            box-sizing: border-box;

    }
.form{
    height: 300px;
    width: 350px;
    background: pink;
    padding: 10px;
    border-radius: 10px;
    border: 2px solid red;
    margin-top: 200px; 
    transition: all .5s ease;
}
.form:hover{
    transform: translateY(-6px);

}
</style>

</head>
<body>
    <form method="post" class="form">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" name="email"class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
  </div>
  
  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
<div>
  <?php
  if(isset($_SESSION["email"]) && isset($_SESSION["password"])) {
    echo "Your session is created Sussessfully your email is ".$_SESSION["email"];
        echo "and Your password is ".$_SESSION["password"];

  } 
?>
</div>
</form>

</body>
</html>