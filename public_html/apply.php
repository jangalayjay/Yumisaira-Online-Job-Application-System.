<?php
include 'db.php';
session_start();
include 'send_mail.php'; 

if (!isset($_GET['job_id'])) {
    die("Invalid Job ID");
}

$job_id = intval($_GET['job_id']);

$stmt = $conn->prepare("SELECT * FROM jobs WHERE id=? AND status='open'");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Job not found or not open");
}

$job = $result->fetch_assoc();
$job_title = $job['title'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $cover_letter = $_POST['cover_letter'];

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        echo "<script>alert('Email must be a valid Gmail address');</script>";
    } 
    else if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {

        $resume_tmp = $_FILES['resume']['tmp_name'];
        $resume_ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['pdf', 'doc', 'docx'];

        if (!in_array($resume_ext, $allowed_ext)) {
            echo "<script>alert('Resume must be PDF or Word (.pdf, .doc, .docx)');</script>";
        } else {

            $clean_name = preg_replace('/\s+/', '', $fullname) . '.' . $resume_ext;

            $target_dir = "assets/uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $target = $target_dir . $clean_name;
            move_uploaded_file($resume_tmp, $target);

            $stmt2 = $conn->prepare("
                INSERT INTO applicants (job_id, fullname, email, phone, cover_letter, resume)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt2->bind_param("isssss", $job_id, $fullname, $email, $phone, $cover_letter, $clean_name);
            $stmt2->execute();

            $subject = "Application Received for $job_title";
            $message = "Hello $fullname,\n\nThank you for applying for $job_title at Yumisaira Pharmacy.\nWe have received your application and will review it soon.\n\nBest regards,\nYumisaira Pharmacy";
            sendEmailToApplicant($email, $fullname, $subject, $message);

            echo "<script>alert('Your application for $job_title has been submitted successfully! A confirmation email has been sent.'); 
                  window.location='index.php';</script>";
        }

    } else {
        echo "<script>alert('Please upload your resume');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply - <?= htmlspecialchars($job_title) ?></title>
    <link rel="stylesheet" href="assets/style.css">

    <style>
        /* ✨ Apply Page - Pink Theme Professional Design */

        body {
            margin: 0;
            background: #fff0f5;
            font-family: "Poppins", sans-serif;
        }

        header.header {
            background: #ff3385;
            padding: 40px 20px;
            text-align: center;
            color: white;
            box-shadow: 0 4px 20px rgba(255, 51, 133, 0.3);
        }

        header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }

        .tagline {
            margin-top: 8px;
            font-size: 15px;
            opacity: 0.9;
        }

        /* Apply Section */
        .apply-section {
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .apply-form {
            background: #ffffff;
            max-width: 520px;
            width: 100%;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(255, 102, 163, 0.25);
            animation: fadeIn .35s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .apply-form input,
.apply-form textarea,
.apply-form select,
.apply-form .form-group input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #ffb6c1;
    font-size: 1rem;
    background: #fffafd;
    margin-bottom: 15px;
    box-sizing: border-box; /* 🔥 THIS FIXES YOUR ISSUE */
}


        .apply-form input:focus,
        .apply-form textarea:focus,
        .apply-form select:focus {
            border-color: #ff3385;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(255, 102, 163, 0.25);
            outline: none;
        }

        .form-group label {
            font-weight: 600;
            color: #ff3385;
        }

        .form-group small {
            color: #777;
            font-size: 12px;
        }

        /* Submit Button (Your existing theme button) */
        .btn-apply {
            width: 100%;
            padding: 12px;
            background: #ff3385;
            color: white;
            border: none;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: 25px;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-apply:hover {
            background: #e02571;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

<header class="header">
    <h1>Apply for <?= htmlspecialchars($job_title) ?></h1>
    <p class="tagline">Join our team and make a difference!</p>
</header>

<section class="apply-section">
    <form method="POST" enctype="multipart/form-data" class="apply-form">
        
        <input type="text" name="fullname" placeholder="Full Name" required>

        <input type="email" 
               name="email" 
               placeholder="Gmail Address (example@gmail.com)" 
               required
               pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$"
               title="Please enter a valid Gmail address">

        <input type="text" name="phone" placeholder="Phone Number" required>

        <textarea name="cover_letter" placeholder="Cover Letter" rows="5" required></textarea>

        <div class="form-group">
            <label for="resume">Upload Your Resume</label>
            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
            <small>Accepted formats: PDF, DOC, DOCX</small>
        </div>

        <button type="submit" class="btn-apply">Submit Application</button>
    </form>
</section>

</body>
</html>
