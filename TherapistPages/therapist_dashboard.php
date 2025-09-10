<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['userID'])) {
  echo "Access denied";
  exit();
}

$userID = $_SESSION['userID'];

$stmt = $conn->prepare("SELECT Username FROM user WHERE Uid = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$stmt->bind_result($username);
$stmt->fetch();
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Document</title>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <div class="logo">GreenLife Wellness</div>  
                <ul class="nav-menu">
                    <li><a href="../login.html">Back to login</a></li>
                    <li><a href="../logout.php" id="logout-button" class="home-loginBTN">Logout</a></li>
                </ul>
        </nav>
    </header>
    
    <div class="therapist-dashboard">
  <div class="therapist-header">
    <h2>Therapist Dashboard</h2>
    <p>Welcome Dr. <?= htmlspecialchars($username) ?></p>
  </div>
  <div class="therapist-content">
    <div class="therapist-cards">
      <div class="therapist-card">
        <h3>Appointments</h3>
        <a href="view_appointments.php">View Schedule</a>
      </div>
      <div class="therapist-card">
        <h3>New Inquiries</h3>
        <a href="../view_inquiries.php">Check Inbox</a>
      </div>
      <div class="therapist-card">
        <h3>Client Profiles</h3>
        <a href="view_clients.php">Access Profiles</a>
      </div>
    </div>
   
</div>
</body>
</html>