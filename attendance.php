<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Attendance</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Total Attendance</h1>
    <?php
    // Enable error reporting
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "attendance";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        echo "Database connection successful.<br>";
    }

    // SQL query to select data from 'totalattendance' table
    $sql = "SELECT `course code`, `course title`, `total classes`, `percentage` FROM totalattendance";
    $result = $conn->query($sql);

    if ($result === false) {
        die("Error executing query: " . $conn->error);
    } elseif ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Course Code</th><th>Course Title</th><th>Total Classes</th><th>Percentage</th></tr>";
        
        // Fetch and display data in table rows
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["course code"] . "</td>";
            echo "<td>" . $row["course title"] . "</td>";
            echo "<td>" . $row["total classes"] . "</td>";
            echo "<td>" . $row["percentage"] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "0 results";
    }

    $conn->close();
    ?>
</body>
</html>