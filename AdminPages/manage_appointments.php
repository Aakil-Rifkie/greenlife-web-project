<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'admin') {
echo "unauthorized access";
exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteID = intval($_POST['delete_id']);
    $deleteStmt = $conn->prepare("DELETE FROM appointments WHERE Appid = ?");
    $deleteStmt->bind_param("i", $deleteID);
    $deleteStmt->execute();
    $deleteStmt->close();
}


$stmt = $conn->prepare("SELECT Appid, inquirer_name, inquirer_email, inquirer_phone, time_slot, booked_for, therapist_id FROM appointments");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Appointments</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: rgba(244, 247, 250, 0);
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
                    <li><a href="admin_dashboard.html">Back to dashboard</a></li>
                </ul>
        </nav>
    </header>

    <h1 class="appointment-title">All Appointments</h1>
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
                    <th>Therapist ID</th>
                    <th>Action</th>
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
                        <td><?= $row['therapist_id'] ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                                <input type="hidden" name="delete_id" value="<?= $row['Appid'] ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;">No appointments found.</p>
    <?php endif; ?>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
