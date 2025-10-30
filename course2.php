<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details 2</title>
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
    <h1>Course Details 2</h1>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "course1";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query to select data from 'details2' table
    $sql = "SELECT `course code`, `course title`, `credits`, `regtype` FROM details2";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Course Code</th><th>Course Title</th><th>Credits</th><th>Reg Type</th></tr>";
        
        // Fetch and display data in table rows
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["course code"] . "</td>";
            echo "<td>" . $row["course title"] . "</td>";
            echo "<td>" . $row["credits"] . "</td>";
            echo "<td>" . $row["regtype"] . "</td>";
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