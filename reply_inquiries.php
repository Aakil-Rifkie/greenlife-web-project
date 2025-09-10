<?php
session_start();
include ("connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    if (!isset($_SESSION['userID'])) {
    echo "Access denied";
    exit();
    } 

$inquiryID = intval($_POST['inquiryID']);
$repliedBy = $_SESSION['userID'];
$replyText = trim($_POST['replyText']);
$repliedAt = date('Y-m-d H:i:s');   

$stmt = $conn->prepare("INSERT INTO replies(Inquiry_ID, Replied_By, Reply_Text, Replied_At) VALUES (?, ?, ?, ?)");
$stmt-> bind_param("iiss", $inquiryID, $repliedBy, $replyText, $repliedAt);

if ($stmt->execute()) {
    $update = $conn->prepare("UPDATE inquiries SET Is_Replied = 1 WHERE InqID = ?");
    $update->bind_param("i", $inquiryID);
    $update->execute();

    echo '<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=view_inquiries.php">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reply success</title>
    <style>
    body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .message-box {
            border: 2px solid #4CAF50;
            padding: 20px;
            text-align: center;
        }
    </style>
    </head>
    <body>
    <div class="success-container">
        <h1>Inquiry Successful!</h1>
        <p>Thank you for sending a reply. Your reply has been sent successfully.</p>
        <p>You will be automatically redirected to your inbox shortly.</p>
        <div class="redirect-message">Redirecting in 3 seconds...</div>
    </div>
    </body>
    </html>';
    exit();
    } else {
        echo "Error submitting inquiry reply: " . $stmt->error;
    }

    $stmt->close();

}
?>
