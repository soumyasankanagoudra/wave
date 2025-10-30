<?php
// Database credentials
$servername = "localhost";
$username = "root"; // replace with your database username
$password = ""; // replace with your database password
$dbname = "calendar"; // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to select all data from the semester2 table
$sql = "SELECT * FROM `semester2`";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Semester 2 Schedule</title>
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
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Semester 2 Schedule</h2>

<table>
    <tr>
        <th>Week</th>
        <th>Mon</th>
        <th>Tue</th>
        <th>Wed</th>
        <th>Thur</th>
        <th>Fri</th>
        <th>Sat</th>
        <th>Sun</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["week"] . "</td>";
            echo "<td>" . $row["mon"] . "</td>";
            echo "<td>" . $row["tue"] . "</td>";
            echo "<td>" . $row["wed"] . "</td>";
            echo "<td>" . $row["thur"] . "</td>";
            echo "<td>" . $row["fri"] . "</td>";
            echo "<td>" . $row["sat"] . "</td>";
            echo "<td>" . $row["sun"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No data found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>
