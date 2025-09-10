<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'admin') {
    echo "Unauthorized access. Admins only.";
    exit();
}


$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$dob = $_POST['birthday'];
$role = 'therapist'; 

$check_stmt = $conn->prepare("SELECT * FROM user WHERE Email = ? OR Username = ?");
$check_stmt->bind_param("ss", $email, $username);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    echo '<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="refresh" content="3;url=therapist_register.html">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ERROR</title>
        <style>
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background: #ffe6e6;
                margin: 0;
            }
            .error-box {
                border: 2px solid black;
                background: #ffcccc;
                padding: 20px;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="error-box"> 
            <h1>ERROR</h1>
            <p>Email or username already exists</p>
            <p>Redirecting to registration form in 3 seconds</p>
        </div>
    </body>
    </html>';
    exit();
}

$protected_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO user (Email, Username, Password, DOB, Role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $email, $username, $protected_password, $dob, $role);

if ($stmt->execute()) {
   echo '<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=admin_dashboard.html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration success</title>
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
        <h1>Registration Successful!</h1>
        <p>A therapist has been record. The therapist account has been created successfully.</p>
        <p>You will be automatically redirected to the dashboard shortly.</p>
        <div class="redirect-message">Redirecting in 3 seconds...</div>
    </div>
    </body>
    </html>';
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>
