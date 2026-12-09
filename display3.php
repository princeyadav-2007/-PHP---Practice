<?php
include("db_connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* Delete student */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: students.php");
    exit();
}

/* Search */
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search != "") {

    $stmt = $conn->prepare(
        "SELECT id, first_name, last_name, email
         FROM students
         WHERE first_name LIKE ?
         OR last_name LIKE ?
         OR email LIKE ?
         ORDER BY id DESC"
    );

    $like = "%" . $search . "%";

    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT id, first_name, last_name, email
         FROM students
         ORDER BY id DESC"
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Students Management</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #333;
            margin-bottom: 25px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .search-box {
            display: flex;
            flex: 1;
            max-width: 500px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 7px 0 0 7px;
            outline: none;
            font-size: 15px;
        }

        .search-box input:focus {
            border-color: #4f46e5;
        }

        .search-btn {
            border: none;
            background: #4f46e5;
            color: white;
            padding: 0 20px;
            border-radius: 0 7px 7px 0;
            cursor: pointer;
        }

        .add-btn {
            background: #16a34a;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .add-btn:hover {
            background: #15803d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 8px;
        }

        thead {
            background: #4f46e5;
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #eee;
            color: #444;
        }

        tbody tr:hover {
            background: #f8f8ff;
        }

        .id {
            font-weight: bold;
            color: #4f46e5;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .edit-btn,
        .delete-btn {
            padding: 7px 12px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .edit-btn {
            background: #2563eb;
        }

        .edit-btn:hover {
            background: #1d4ed8;
        }

        .delete-btn {
            background: #dc2626;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .no-data {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }

            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                max-width: none;
            }

            table {
                font-size: 13px;
            }

            th,
            td {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Student Management</h1>

    <div class="top-bar">

        <!-- Search -->
        <form method="GET" class="search-box">

            <input
                type="text"
                name="search"
                placeholder="Search student..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit" class="search-btn">
                Search
            </button>

        </form>

        <!-- Add Student -->
        <a href="add_student.php" class="add-btn">
            + Add Student
        </a>

    </div>

    <!-- Student Table -->
    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <td class="id">
                        <?php echo htmlspecialchars($row["id"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["first_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["last_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["email"]); ?>
                    </td>

                    <td>

                        <div class="actions">

                            <a
                                href="edit_student.php?id=<?php echo $row['id']; ?>"
                                class="edit-btn"
                            >
                                Edit
                            </a>

                            <a
                                href="students.php?delete=<?php echo $row['id']; ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this student?');"
                            >
                                Delete
                            </a>

                        </div>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="5" class="no-data">
                    No students found.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>

<?php
$conn->close();
?>
