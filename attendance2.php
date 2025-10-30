<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Default username for MySQL
$password = ""; // Default password for MySQL
$dbname = "attendance"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from totalattendance1 table
$sql = "SELECT course code, course title, total classes, percentage FROM totalattendance1";
$result = $conn->query($sql);

?>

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
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Total Attendance</h2>

<table>
    <tr>
        <th>course Code</th>
        <th>course Title</th>
        <th>Total Classes</th>
        <th>Percentage</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["course code"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["course title"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["total classes"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["percentage"]) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No records found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>