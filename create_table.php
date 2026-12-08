<?php
include ("db_connection.php");

$sql = "CREATE TABLE students3 (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(30) NOT NULL,
    last_name  VARCHAR(30) NOT NULL,
    email      VARCHAR(50),
    reg_date   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    die( "Table 'students' created successfully");
} else {
    echo "Error creating table: " . $conn->error;
};
$conn->close();
?>



<?php
include ("db_connection.php");
$sql = "CREATE TABLE prince (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
first_name VARCHAR(30) NOT NULL,
last_name VARCHAR(30) NULL NULL,
email VARCHAR(50),
reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP 
)";
if ($conn->query($sql)===TRUE) {
    echo"Table 'prince' created successfully";
}else{
    echo "Error creating table: ". $conn->error;
}
$conn->close();
?>

