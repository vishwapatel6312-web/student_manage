<?php
// Connect to the database
include "config.php";

// SQL DML QUERY: Selects all columns (*) from the student_data table
$sql = "SELECT * FROM student_data ORDER BY ID ASC";

// Execute the query and store the result set in a variable
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            max-width: 700px;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        .btn {
            padding: 8px 14px;
            background: #0044FF;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <h2>Student Directory</h2>
    <a href="add.php" class="btn">+ Add New Student</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Department</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // mysqli_num_rows(): Counts how many rows were returned by the SELECT query
            if (mysqli_num_rows($result) > 0) {

                // WHILE LOOP + mysqli_fetch_assoc(): Fetches one row at a time as an associative array
                // Keys match your exact column names: 'ID', 'Name', 'Age', 'Department'
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['age'] . "</td>";
                    echo "<td>" . $row['department'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No students found. Click '+ Add New Student' to insert data.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>

</html>