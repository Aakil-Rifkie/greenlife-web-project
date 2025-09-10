<?php 
session_start();
include("../connection.php");

if (!isset($_SESSION['userID'])){
    echo "Please login to view your replies";
    exit();
}

$userID = $_SESSION['userID'];

$stmt = $conn->prepare("SELECT * FROM inquiries WHERE Sender_ID = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$inquiries = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Your Inquiry Replies</title>
    <link rel="stylesheet" href="../style.css">
</head>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9fafb;
    color: #333;
    margin: 20px auto;
    max-width: 900px;
    padding: 0 15px;
}

h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
}
</style>
<body>
    <header class="header">
        <nav class="nav-container">
            <div class="logo">GreenLife Wellness</div>  
                <ul class="nav-menu">
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="inquiry.php">Inquiries</a></li>
                    <li><a href="appointment.php">Appointment</a></li>
                    <li><a href="../about.html">About</a></li>
                </ul>
        </nav>
    </header>
    
<h2>Your Inquiries & Replies</h2>

<?php if ($inquiries->num_rows === 0):?>
    <p>You have not sent any inquiries yet. Redirecting to home page in 3 seconds.</p>
    <meta http-equiv="refresh" content="3;url=../index.php">
<?php else: ?>
    <?php while ($inquiry = $inquiries->fetch_assoc()): ?>
        <div class="inquiry-card">
            <h3>Inquiry</h3>
            <p class="inquiry-message"><?=htmlspecialchars($inquiry['Message']) ?></p>
            <p><small>Submitted at: <?=htmlspecialchars($inquiry['Submitted_at']) ?></p>

            <div class="replies">
                <h4>Replies</h4>
                <?php 
                $replyStmt = $conn->prepare("SELECT r.Reply_Text, r.Replied_At, u.Username FROM replies r JOIN user u ON 
                r.Replied_By = u.Uid WHERE r.Inquiry_ID = ? ORDER BY r.Replied_At DESC");
                $replyStmt->bind_param("i", $inquiry['InqID']);
                $replyStmt->execute();
                $replies = $replyStmt->get_result();

                if ($replies->num_rows === 0){
                    echo '<p class="no-replies">No replies yet.</p>';
                } else {
                    while ($reply = $replies->fetch_assoc()){
                        echo '<div class="reply">';
                        echo "<strong>" . htmlspecialchars($reply['Username']) . '</strong>';
                        echo '<span class="reply-time"> replied at ' . htmlspecialchars($reply['Replied_At']) . '</span>:';
                        echo '<div class="reply-text">' . nl2br(htmlspecialchars($reply['Reply_Text'])) . '</div>';
                        echo "</div>";
                    }
                }
                ?>
            </div>    
        </div>
    <?php endwhile; ?>
<?php endif; ?>
</body>
</html>

