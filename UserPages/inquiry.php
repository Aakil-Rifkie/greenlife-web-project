<?php
include("../connection.php");
session_start();

$therapists = $conn->query("SELECT Uid, Username FROM user WHERE Role = 'therapist'");

$adminResult = $conn->query("SELECT Uid, Username FROM user WHERE Role = 'admin' LIMIT 1");
$admin = $adminResult->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inquiry Form</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <header class="header">
        <nav class="nav-container">
            <div class="logo">GreenLife Wellness</div>  
                <ul class="nav-menu">
                    <li><a href="../index.php">Home Page</a></li>
                    <li><a href="inquiry.php">Inquiries</a></li>
                    <li><a href="appointment.php">Appointment</a></li>
                    <li><a href="view_replies.php">Replies</a></li>
                    <li><a href="../about.html">About</a></li>
                </ul>
        </nav>
    </header>


    <div class="inquiry-container">
        <div class="form-container">
            <form id="inquiryForm" action="submit_inquiry.php" method="POST">
                <h1>💬 Submit Your Inquiry</h1>
                <p>We're here to help you with all your wellness questions</p>

                <div class="form-section">
                    <h2 class="section-title">Contact Information</h2>

                    <div class="form-group">
                        <label for="fullName">Full Name <span class="required">*</span></label>
                        <input type="text" id="fullName" name="fullName" value="<?= htmlspecialchars($_SESSION['username']) ?>" readonly required>
                    </div>

                    <div class="form-group">
                        <label for="formEmail">Email Address <span class="required">*</span></label>
                        <input type="email" id="formEmail" name="formEmail" value="<?= htmlspecialchars($_SESSION['email']) ?>" readonly required> 
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>

                    <div class="form-group">
                        <label for="preferredContact">Who to send the message to<span class="required">*</span></label>
                        <select id="preferredContact" name="preferredContact" required>
                        <option value="" disabled selected>Select a recipient</option>
                            

                            <?php if ($admin): ?>
                                <option value="<?= $admin['Uid'] ?>">Admin - <?= htmlspecialchars($admin['Username']) ?></option>
                            <?php endif; ?>

                            <?php while($row = $therapists->fetch_assoc()): ?>
                                <option value="<?= $row['Uid'] ?>">Therapist - <?= htmlspecialchars($row['Username']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inquiryMessage">Your inquiry<span class="required">*</span></label>
                        <textarea id="inquiryMessage" name="inquiryMessage" rows="4" placeholder="Type your message" required></textarea>
                    </div>
                    <button id="inquiry-submit" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
