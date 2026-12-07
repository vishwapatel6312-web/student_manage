<?php
// include: Brings all variables and connections from config.php into this file
include "config.php";

// Variable to store feedback messages for the user
$message = "";

// USER-DEFINED FUNCTION: Cleans user input to prevent extra spaces or broken HTML
function clean_input($data)
{
    $data = trim($data);             // Removes extra spaces from start and end
    $data = stripslashes($data);     // Removes backslashes (\)
    $data = htmlspecialchars($data); // Converts special characters to safe HTML
    return $data;                    // Sends the cleaned value back
}

// $_SERVER["REQUEST_METHOD"]: Checks if the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // $_POST: Superglobal array that collects form data sent with method="POST"
    // Calling our custom clean_input() function on each form field
    $name = clean_input($_POST['name']);
    $age = clean_input($_POST['age']);
    $department = clean_input($_POST['department']);

    // Simple validation check to ensure no field is empty
    if (!empty($name) && !empty($age) && !empty($department)) {

        // SQL DML QUERY: Inserts values into your exact table columns (ID is auto-incremented)
        $sql = "INSERT INTO student_data (Name, Age, Department) VALUES ('$name', '$age', '$department')";

        // mysqli_query(): Executes the SQL query against the database connection
        if (mysqli_query($conn, $sql)) {
            $message = "<p style='color: green;'>Student added successfully!</p>";
        } else {
            $message = "<p style='color: red;'>Database Error: " . mysqli_error($conn) . "</p>";
        }
    } else {
        $message = "<p style='color: orange;'>Please fill in all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .form-box {
            max-width: 400px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin: 8px 0 16px 0;
            box-sizing: border-box;
        }

        button {
            padding: 10px 15px;
            background: #0044FF;
            color: white;
            border: none;
            cursor: pointer;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #0044FF;
        }
    </style>
</head>

<body>

    <div class="form-box">
        <h2>Add New Student</h2>

        <!-- echo: Outputs the feedback message variable -->
        <?php echo $message; ?>

        <!-- method="POST" sends data securely in the background; action="" submits to this same page -->
        <form method="POST" action="">
            <label>Full Name:</label>
            <input type="text" name="name" placeholder="Enter student name" required>

            <label>Age:</label>
            <input type="number" name="age" placeholder="Enter age" required>

            <label>Department:</label>
            <select name="department" required>
                <option value="">-- Select Department --</option>
                <option value="Information Technology">Information Technology</option>
                <option value="Computer Engineering">Computer Engineering</option>
                <option value="Cybersecurity">Cybersecurity</option>
                <option value="AI & Data Science">AI & Data Science</option>
            </select>

            <button type="submit">Save Student</button>
        </form>

        <a href="index.php">&larr; View All Students</a>
    </div>

</body>

</html>