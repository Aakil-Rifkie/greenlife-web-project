<?php
session_start();
include ("../connection.php");

if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'admin') {
    echo "Unauthorized access. Admins only.";
    exit();
}

$result = $conn->query("SELECT Uid, Email, Username, DOB, Role FROM user ORDER BY Uid");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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
                    <li><a href="admin_dashboard.html">Back to dashboard</a></li>
                </ul>
        </nav>
    </header>
    <h1 style="text-align:center;">User Management</h2>
    <table class = "user-table">
        <thead>
            <tr>
                <th>Uid</th>
                <th>Email</th>
                <th>Username</th>
                <th>DOB</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody class = "user-content">
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['Uid']) ?></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['Username']) ?></td>
                <td><?= htmlspecialchars($row['DOB']) ?></td>
                <td><?= htmlspecialchars($row['Role']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
<?php
$conn->close();
?>