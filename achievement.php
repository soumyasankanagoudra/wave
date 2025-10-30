<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "achivement";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve data
$sql = "SELECT  `nss`, `culturalactivity`, `techachievements`, `sports`, `acdemicachievments` FROM track";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Achivement</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 15px;
            text-align: left;
        }
    </style>
</head>
<body>

<h2>Achievements</h2>

<table>
    <tr>
        <th>NSS</th>
        <th>Cultural Activity</th>
        <th>Technical Achievements</th>
        <th>Sports</th>
        <th>Academic Achievements</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["nss"]. "</td>
                    <td>" . $row["culturalactivity"]. "</td>
                    <td>" . $row["techachievements"]. "</td>
                    <td>" . $row["sports"]. "</td>
                    <td>" . $row["acdemicachievments"]. "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No data found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>