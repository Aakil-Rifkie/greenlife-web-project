<?php

session_start();
include("connection.php");

if (!isset($_SESSION['userID']) || !in_array($_SESSION['role'], ['therapist', 'admin'])) {
    echo "Access denied";
    exit();
} 

$userID = $_SESSION['userID'];
$role = $_SESSION['role'];

if ($role === 'admin') {
    $dashboardLink = 'AdminPages/admin_dashboard.html';
} elseif ($role === 'therapist') {
    $dashboardLink = 'TherapistPages/therapist_dashboard.php';
} else {
    $dashboardLink = '#'; 
}

$stmt = $conn->prepare("SELECT * FROM inquiries WHERE Receiver_ID = ? AND Is_Replied = 0");
$stmt->bind_param("i",$userID);
$stmt->execute();
$inquiries = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Your inquiries</title>
    <style>
    body {
        height: 100vh; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color:rgba(244, 247, 250, 0);
        margin: 0;
        padding: 0;
        color: #333;
    }
    
    .viewInq-header {
        margin-top: 20px;
        text-align: center;
    }

    </style>
</head>
<body>

    <header class="header">
    <nav class="nav-container">
        <div class="logo">GreenLife Wellness</div>  
        <ul class="nav-menu">
            <li><a href="<?= $dashboardLink ?>">Back to dashboard</a></li>
        </ul>
    </nav>
    </header>

    <h2 class="viewInq-header">Your inquiries</h2>

    <table class="inquiry-table">
    <tr class = "inquiry-header">
        <th>From</th>
        <th>Email</th>
        <th>Message</th>
        <th>Submitted</th>
        <th>Reply</th>
        <th>Action</th>
    </tr>
    
<?php while ($inquiry = $inquiries->fetch_assoc()): ?>
<tr>
    <form action="reply_inquiries.php" method="post">
        <input type="hidden" name="inquiryID" value="<?=$inquiry['InqID'] ?>">
        <td><?=htmlspecialchars($inquiry['Full_name']) ?></td>
        <td><?=htmlspecialchars($inquiry['Email']) ?></td>
        <td><?=htmlspecialchars($inquiry['Message']) ?></td>
        <td><?=htmlspecialchars($inquiry['Submitted_at']) ?></td>
        <td>
            <textarea name="replyText" id="reply-area" required>
            </textarea>

            <?php 
            $Rid=$inquiry['InqID']; 
            $replyStmt = $conn->prepare
            ("SELECT r.Reply_Text, r.Replied_At, u.Username FROM replies r 
            JOIN user u ON r.Replied_By = u.Uid WHERE r.Inquiry_ID = ? ORDER BY R.Replied_At DESC ");
            $replyStmt->bind_param("i", $Rid);
            $replyStmt->execute();
            $replies = $replyStmt->get_result();

            while ($reply = $replies->fetch_assoc()): ?>
                <div>
                    <?=htmlspecialchars($reply['Username']) ?>
                    <?=htmlspecialchars($reply['Reply_Text']) ?>
                    <?=$reply['Replied_At'] ?>
                </div>
            <?php endwhile; ?>
        </td>
        <td>
            <button type="submit">Send Reply</button>
        </td>
    </form>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>


    
        

    