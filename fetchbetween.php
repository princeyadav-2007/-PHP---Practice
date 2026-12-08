<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect('localhost', 'root', '', 'training_db',3307);

$stmt = $conn->prepare(
    "SELECT id, username, age
       FROM users
      WHERE age BETWEEN ? AND ?
      ORDER BY age ASC
      LIMIT ?"
);
$minAge = 18;
$maxAge = 30;
$limit  = 5;
$stmt->bind_param("iii", $minAge, $maxAge, $limit);
$stmt->execute();

$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    echo $row['id'] . " | " . $row['username'] . " | " . $row['age'] . "\n";
}
?>