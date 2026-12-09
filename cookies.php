<?php
setcookie("username","Chandu",time() + 3600);
print_r($_COOKIE["username"]);
echo"<br>";
echo"your cookies  is".$_COOKIE["username"];
echo"<br>";
if(isset($_COOKIE)){
    echo"Your Cookies is".$_COOKIE["username"];
}else{
    echo"Cookie is not set";

}