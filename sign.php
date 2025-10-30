<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "password";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$usern = $_POST['username']??'';
$pass = $_POST['password']??'';


// Prepare and bind
$stmt = $conn->prepare("INSERT INTO signup2( username, password,name,usn, semester, section, program, sslcmarks, pucmarks, dateofbirth, bloodgroup, examrank, examscore, fathersname, fathermobilenumber, mothername, mothermobilenumber) VALUES (?,?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssissiiisiisisi",$usern,$pass, $name, $usn, $semester, $section, $program, $sslcmarks, $pucmarks, $dateofbirth, $bloodgroup, $examrank, $examscore, $fathername, $fathermobilenumber, $mothername, $mothermobilenumber);

if ($stmt->execute()) {
    echo "New records created successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
