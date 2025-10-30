<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "backlog";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$studentname = $_POST['studentname']??'';
$studentid = $_POST['studentid']??'';
$selectsubject = $_POST['selectsubject']??'';
$paidamount= $_POST['paidamount']??'';


// Prepare and bind
$stmt = $conn->prepare("INSERT INTO fail( studentname, studentid,selectsubject,paidamount) VALUES (?, ?, ?, ?206 )");
$stmt->bind_param("sssi",$studentname,$studentid, $selectsubject, $paidamount);

if ($stmt->execute()) {
    echo "New records created successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
