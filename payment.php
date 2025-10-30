<?php
// Database configuration
$host = "localhost";
$dbname = "onlinepayment";
$username = "root";
$password = "";

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch the data
    $stmt = $pdo->query("SELECT * FROM payment");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    die();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Details</title>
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
    </style>
</head>
<body>
    <h1>Payment Details</h1>
    <table>
        <thead>
            <tr>
                <th>sno</th>
                <th>academicyear</th>
                <th>branch</th>
                <th>paymenttype</th>
                <th>demandamount</th>
                <th>paidamount</th>
                <th>balancedue</th>
                <th>duedate</th>
                <th>nooftaxes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['sno']); ?></td>
                    <td><?php echo htmlspecialchars($row['academicyear']); ?></td>
                    <td><?php echo htmlspecialchars($row['branch']); ?></td>
                    <td><?php echo htmlspecialchars($row['paymenttype']); ?></td>
                    <td><?php echo htmlspecialchars($row['demandamount']); ?></td>
                    <td><?php echo htmlspecialchars($row['paidamount']); ?></td>
                    <td><?php echo htmlspecialchars($row['balancedue']); ?></td>
                    <td><?php echo htmlspecialchars($row['duedate']); ?></td>
                    <td><?php echo htmlspecialchars($row['nooftaxes']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>