<?php
include("db_connection.php");
if($conn->connect_error) die("connection_failled ".$conn->connect_error);

$result=$conn->query("SELECT id, first_name, last_name, email, reg_date FROM students ORDER BY id");
echo"<table border='1' cellpadding='6' >";
echo"<tr><th>ID</th><th>First name</th><th>Last name</th><th>Email</th><th>Registration date</th></tr>";

while($row=$result->fetch_assoc()){
 echo"<tr>";
 echo"<td>".$row["id"]."</td>";
 echo"<td>".$row["first_name"]."</td>";
 echo"<td>".$row["last_name"]."</td>";
 echo"<td>".$row["email"]."</td>";
 echo"<td>".$row["reg_date"]."</td>";
 echo"</tr>";
}
echo"</table>";
$conn->close();