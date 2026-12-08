<?php
$userInput = " ' ; DROP TABLE users; --";
$sql = "SELECT *FROM users WHERE username = '$userInput'";
echo $sql;