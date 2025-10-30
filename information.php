<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registeration";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$usern = $_POST['username']??'';
$pass = $_POST['password']??'';
$name = $_POST['name']??'';
$usn= $_POST['usn']??'';
$semester = $_POST['semester']??'';
$section = $_POST['section']??'';
$program = $_POST['program']??'';
$sslcmarks = $_POST['sslcmarks']??'';
$pucmarks = $_POST['pucmarks']??'';
$dateofbirth = $_POST['dateofbirth']??'';
$bloodgroup = $_POST['bloodgroup']??'';
$examrank = $_POST['examrank']??'';
$examscore = $_POST['examscore']??'';
$fathername = $_POST['fathersname']??'';
$fathermobilenumber = $_POST['fathermobilenumber']??'';
$mothername = $_POST['mothername']??'';
$mothermobilenumber = $_POST['mothermobilenumber']??'';

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO rinfo( username, password,name,usn, semester, section, program, sslcmarks, pucmarks, dateofbirth, bloodgroup, examrank, examscore, fathersname, fathermobilenumber, mothername, mothermobilenumber) VALUES (?,?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssissiiisiisisi",$usern,$pass, $name, $usn, $semester, $section, $program, $sslcmarks, $pucmarks, $dateofbirth, $bloodgroup, $examrank, $examscore, $fathername, $fathermobilenumber, $mothername, $mothermobilenumber);

if ($stmt->execute()) {
    echo "New records created successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
