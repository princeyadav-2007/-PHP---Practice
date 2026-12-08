<?php
$conn= mysqli_connect('localhost','root','','training_db', 3307);
if(!$conn) {
    echo "connection failed: " . mysqli_connect_error();

}else{
    echo"connected successfully. Server version: ".mysqli_get_server_info($conn);
}