<?php
session_start();
include("../connection.php");


if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'therapist') {
    echo "unauthorized access";
    exit();
}

$therapistID = $_SESSION['userID'];

$stmt = $conn->prepare("SELECT Appid, inquirer_name, inquirer_email, inquirer_phone, time_slot, booked_for FROM appointments WHERE therapist_id = ?");
$stmt->bind_param("s", $therapistID);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Appointments</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color:rgba(244, 247, 250, 0);
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
            color: #333;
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
    
    <h1 class="appointment-title">Appointments for <?= htmlspecialchars($_SESSION['username']) ?></h1>

    <?php if ($result->num_rows > 0): ?>
        <table class="appointment-table">
            <thead>
                <tr>
                    <th>Appointment ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Time Slot</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody class="appointment-content">
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['Appid'] ?></td>
                        <td><?= htmlspecialchars($row['inquirer_name']) ?></td>
                        <td><?= htmlspecialchars($row['inquirer_email']) ?></td>
                        <td><?= htmlspecialchars($row['inquirer_phone']) ?></td>
                        <td><?= $row['time_slot'] ?></td>
                        <td><?= $row['booked_for'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;">No appointments booked yet.</p>
    <?php endif; ?>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
