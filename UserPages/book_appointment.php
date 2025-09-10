<?php
include("../connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = trim($_POST['fullName']);
    $email = trim($_POST['formEmail']);
    $phone = trim($_POST['phone']);
    $receiverID = intval($_POST['preferredTherapist']);
    $timeCode = $_POST['timeSlot'];
    $bookedFor = $_POST['bookedFor'];

$timemap = [
    'time1' => '09:30:00',
    'time2' => '11:00:00',
    'time3' => '12:30:00',
    'time4' => '13:45:00',
    'time5' => '15:30:00'
];

$timeSlot = $timemap[$timeCode] ?? null;

$stmt = $conn->prepare("INSERT INTO appointments(inquirer_name, 
inquirer_email, inquirer_phone, therapist_id, time_slot, booked_for) VALUES (?,?,?,?,?,?)");

$stmt-> bind_param("ssssss", $fullname, $email, $phone, $receiverID, $timeSlot, $bookedFor);

if ($stmt-> execute()){
    echo '<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=appointment.php">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment success</title>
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
        <p>Thank you for creating an appointment. Your appointment has been created successfully.</p>
        <p>You will be automatically redirected to the appointment page shortly.</p>
        <div class="redirect-message">Redirecting in 3 seconds...</div>
    </div>
    </body>
    </html>';
    exit();
    } else {
        echo "Error submitting appointment form: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid";
}
?>

