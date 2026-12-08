<?php
mysqli_report(MYSQLI_REPORT_OFF);          // keep control over errors
$conn = @mysqli_connect('localhost', 'root', 'wrong_password', 'training_db',3307);

if (mysqli_connect_errno()) {
    echo "Cannot reach database. Error code: " . mysqli_connect_errno() . "\n";
    echo "Reason: " . mysqli_connect_error() . "\n";
    exit(1);
}
echo "Connection is alive.\n";
?>