<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "password"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: ". $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $user = $_POST['username']?? '';
    $pass = $_POST['password']?? '';

    // Hash password for security
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO signup2(username, password) VALUES (?,?)");
    $stmt->bind_param("ss", $user, $hashed_pass);

    // Execute the query
    if ($stmt->execute()) {
        echo "sign up successfully";
        // Redirect to next page after successful signup`
        header('Location:braches.html');
        exit;
    } else {
        echo "Error: ". $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>