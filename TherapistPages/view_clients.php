<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'therapist') {
    echo "Unauthorized access";
    exit();
}

$therapistID = $_SESSION['userID'];

$stmt = $conn->prepare("
    SELECT 
        inquirer_name,
        inquirer_email,
        inquirer_phone,
        booked_for,
        time_slot
    FROM appointments
    WHERE therapist_id = ?
    ORDER BY booked_for DESC, time_slot ASC
");
$stmt->bind_param("s", $therapistID);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Clients</title>
    <link rel="stylesheet" href="../style.css"> 
    <style>
        body {
            background-color: #f9f9fc;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color:rgba(244, 247, 250, 0);
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

    </style>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <div class="logo">GreenLife Wellness</div>  
                <ul class="nav-menu">
                    <li><a href="therapist_dashboard.php">Back to dashboard</a></li>
                </ul>
        </nav>
    </header>

<h1>Clients of <?= htmlspecialchars($_SESSION['username']) ?></h1>
<?php if ($result->num_rows > 0): ?>
    <table class="client-table">
        <thead>
            <tr>
                <th>Client Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Appointment Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['inquirer_name']) ?></td>
                    <td><?= htmlspecialchars($row['inquirer_email']) ?></td>
                    <td><?= htmlspecialchars($row['inquirer_phone']) ?></td>
                    <td><?= htmlspecialchars($row['booked_for']) ?></td>
                    <td><?= htmlspecialchars($row['time_slot']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="no-data">No clients have booked appointments with you yet.</p>
<?php endif; ?>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
