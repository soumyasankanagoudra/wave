<?php
$servername = "localhost";
$username = "root"; // Default username for XAMPP
$password = ""; // Default password for XAMPP
$dbname = "vehicle"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data is set
if (isset($_POST['vehicle_type_1']) && isset($_POST['vehicletype2']) && isset($_POST['vehicletype3']) && isset($_POST['vehicletype4'])) {
    $vehicle_type_1 = $_POST['vehicletype1'];
    $vehicle_type_2 = $_POST['vehicletype2'];
    $vehicle_type_3 = $_POST['vehicletype3'];
    $vehicle_type_4 = $_POST['vehicletype4'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO type (`vehicletype1`, `vehicletype2`, `vehicletype3`, `vehicletype4`) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $vehicletype1, $vehicletype2, $vehicletype3, $vehicletype4);

    // Execute the statement
    if ($stmt->execute()) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Please fill in all fields";
}

$conn->close();
?>
