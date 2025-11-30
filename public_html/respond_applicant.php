<?php
include 'db.php';
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Check if applicant_id is provided
if(!isset($_GET['applicant_id'])) {
    die("Applicant ID missing.");
}

$applicant_id = intval($_GET['applicant_id']);

// Fetch applicant info
$stmt = $conn->prepare("
    SELECT applicants.*, jobs.title AS job_title
    FROM applicants
    JOIN jobs ON applicants.job_id = jobs.id
    WHERE applicants.id = ?
");

$stmt->bind_param("i", $applicant_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    die("Applicant not found.");
}

$applicant = $result->fetch_assoc();

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Include PHPMailer send function
    include 'send_mail.php';
    $mail_status = sendEmailToApplicant($applicant['email'], $applicant['fullname'], $subject, $message);

    if($mail_status === true) {
        // Update applicant status to 'responded'
        $update = $conn->prepare("UPDATE applicants SET status='responded' WHERE id=?");
        $update->bind_param("i", $applicant_id);
        $update->execute();

        echo "<script>
                alert('Email sent successfully and applicant marked as responded!');
                window.location='admin_dashboard.php';
              </script>";
    } else {
        echo "<script>alert('Failed to send email: $mail_status');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Respond to <?= htmlspecialchars($applicant['fullname']) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="header">
    <div class="container">
        <h1>Respond to <?= htmlspecialchars($applicant['fullname']) ?></h1>
        <p class="tagline">Send an update regarding their job application</p>
    </div>
</header>

<section class="respond-section">
    <div class="container">
        <form method="POST" class="respond-form">
            <p><strong>Applicant Email:</strong> <?= htmlspecialchars($applicant['email']) ?></p>
           <p><strong>Job Applied:</strong> <?= htmlspecialchars($applicant['job_title']) ?></p>


            <input type="text" name="subject" placeholder="Email Subject" required>
            <textarea name="message" rows="6" placeholder="Type your message here..." required></textarea>

            <button type="submit" class="btn-send">Send Email</button>
        </form>

        <a href="admin_dashboard.php" class="btn-back" style="display:inline-block; margin-top:15px;">Back to Dashboard</a>
    </div>
</section>

<style>
/* Simple Pharmacy-themed design */
.header .container {
    text-align: center;
}

.respond-section .respond-form {
    background: #fff0f5;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(255,102,163,0.2);
    max-width: 500px;
    margin: 30px auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.respond-form input,
.respond-form textarea {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ffb6c1;
    font-size: 1rem;
}

.btn-send {
    background: #ff3385;
    color: #fff;
    border: none;
    padding: 12px;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-send:hover {
    background: #ff66a3;
}

.btn-back {
    background: #6a5cff;
    color: #fff;
    padding: 10px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s;
}

.btn-back:hover {
    background: #4e3acc;
}
</style>

</body>
</html>
