<?php
$conn = new mysqli('localhost', 'root', '','php_course',3307);
$inset = $conn->prepare("INSERT INTO students (first_name,last_name,email)VALUES(?, ?, ?)");
$inset->bind_param("sss",$first, $last, $email);
$first = 'Rohit';
$last  = 'sharma';
$email = 'rohit.r@example.com';
$inset->execute();

$first = 'Prince';
$last = 'yadav';
$email = 'prince22434yadav@gmail.com';
$inset->execute();

$first = 'chandan';
$last = 'prajapati';
$email = 'chandan22434pra@gmail.com';
$inset->execute();

$first = 'Rahul';
$last = 'thakur';
$email = 'rahul22434thakur@gmail.com';
$inset->execute();

$first = 'Himanshu';
$last = 'pal';
$email = 'himanshu22434pal@gmail.com';
$inset->execute();
$first = 'Sushil';
$last = 'sharma';
$email = 'Sushil22434@gmail.com';
$inset->execute();
$first = 'Deepak';
$last = 'Rajak';
$email = 'deepak22434rak@gmail.com';
$inset->execute();

echo $inset->affected_rows . " records inserted successfully";
$inset->close();
$conn->close();
?>
