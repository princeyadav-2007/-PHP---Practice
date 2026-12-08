<?php
$conn = new mysqli('localhost','root','','training_db',3307);
$stmt = $conn->prepare("INSERT INTO users (username, address, email) VALUES (?,?,?)");
$stmt->bind_param("sss", $username, $address, $email);

$username="webapp_user";
$address = "k block jahangir puri";
$email = "webuser@gamil.com";
$stmt->execute();

$username="app_user";
$address = "b block jahangir puri";
$email = "webusr@gamil.com";
$stmt->execute();

$username="web_user";
$address = "c block jahangir puri";
$email = "user@gamil.com";
$stmt->execute();

echo $stmt-> affected_rows ."record insert successfully";
$stmt->close();
$conn->close();
?>