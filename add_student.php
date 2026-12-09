<?php
include("db_connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];

    $stmt = $conn->prepare(
        "INSERT INTO students (first_name, last_name, email)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $first_name, $last_name, $email);

    if ($stmt->execute()) {
        header("Location: display3.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Student</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 40px;
            background: #f4f6f9;
        }

        .form-box {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.10);
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #444;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .buttons {
            display: flex;
            gap: 10px;
        }

        button {
            background: #16a34a;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #15803d;
        }

        .cancel {
            background: #6b7280;
            color: white;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
        }

        .cancel:hover {
            background: #4b5563;
        }
    </style>
</head>

<body>

<div class="form-box">

    <h2>Add Student</h2>

    <form method="POST">

        <label>First Name</label>
        <input
            type="text"
            name="first_name"
            placeholder="Enter first name"
            required
        >

        <label>Last Name</label>
        <input
            type="text"
            name="last_name"
            placeholder="Enter last name"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            placeholder="Enter email"
            required
        >

        <div class="buttons">

            <button type="submit">
                Add Student
            </button>

            <a href="students.php" class="cancel">
                Cancel
            </a>

        </div>

    </form>

</div>

</body>
</html>