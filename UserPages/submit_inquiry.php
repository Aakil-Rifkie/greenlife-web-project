<?php
session_start();
include("../connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

    $senderID = $_SESSION['userID'];
    $fullname = trim($_POST['fullName']);
    $email = trim($_POST['formEmail']);
    $phone = trim($_POST['phone']);
    $receiverID = intval($_POST['preferredContact']);
    $message = trim($_POST['inquiryMessage']);
    $submittedAt = date('Y-m-d H:i:s');



    $stmt = $conn->prepare("INSERT INTO inquiries (Full_name, Email, Phone, 
    Message, Receiver_ID, Submitted_at, Sender_ID) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt-> bind_param("sssssss", $fullname, $email, $phone, $message, $receiverID, $submittedAt, $senderID);

    if ($stmt-> execute()){
        echo '<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=inquiry.php">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiry success</title>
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
        <p>Thank you for creating an inquiry. Your inquiry has been created successfully.</p>
        <p>You will be automatically redirected to the inquiry page shortly.</p>
        <div class="redirect-message">Redirecting in 3 seconds...</div>
    </div>
    </body>
    </html>';
    exit();
    } else {
        echo "Error submitting inquiry form: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid";
}
?>