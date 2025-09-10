<?php
include("../connection.php");
session_start();

$therapists = $conn->query("SELECT Uid, Username FROM user WHERE Role = 'therapist'");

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
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="inquiry.php">Inquiries</a></li>
                    <li><a href="appointment.php">Appointment</a></li>
                    <li><a href="view_replies.php">Replies</a></li>
                    <li><a href="../about.html">About</a></li>
                </ul>
        </nav>
    </header>

     <div class="inquiry-container">

        <div class="form-container">
            <form id="inquiryForm" action="book_appointment.php" method="post">
                <h1>Book an appointment</h1>
                <p>Fill in the information below to book an appointment with a therapist</p>

                <div class="form-section">
                    <h2 class="section-title">Appointment Details</h2>

                        <div class="form-group">
                            <label for="fullName">Full Name <span class="required">*</span></label>
                            <input type="text" id="fullName" name="fullName" value="<?= htmlspecialchars($_SESSION['username']) ?>" readonly required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="formEmail" name="formEmail" value="<?= htmlspecialchars($_SESSION['email']) ?>" readonly required>
                        </div>


                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>

                        
                        <div class="form-group">
                            <label for="preferredTherapist">Select your therapist<span class="required">*</span></label>
                            <select id="preferredTherapist" name="preferredTherapist" required>
                                <option value="" disabled selected>Pick a therapist</option>
                                <?php while($row = $therapists->fetch_assoc()): ?>
                                <option value="<?= $row['Uid'] ?>">Therapist - <?= htmlspecialchars($row['Username']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="timeSlot">Select your time slot<span class="required">*</span></label>
                            <select id="timeSlot" name="timeSlot" required>
                                <option value="" disabled selected>Pick an available time</option>
                                <option value="time1">09:30</option>
                                <option value="time2">11:00</option>
                                <option value="time3">12:30</option>
                                <option value="time4">1:45</option>
                                <option value="time5">15:30</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="bookedFor">Select your appointment date<span class="required">*</span></label>
                            <input type="date" id="bookedFor" name="bookedFor" placeholder="Enter your appointment date">
                        </div>

                        <button id="inquiry-submit">Submit</button>
                </div>

</body>
</html>