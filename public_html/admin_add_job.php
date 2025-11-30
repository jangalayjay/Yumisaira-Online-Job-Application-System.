<?php
include 'db.php';
session_start();

if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $employment_type = $_POST['employment_type'];

    $conn->query("INSERT INTO jobs (title, description, location, employment_type) 
                  VALUES ('$title','$description','$location','$employment_type')");
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New Job</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* --- PINK THEME PROFESSIONAL STYLING --- */
        body {
            background: #fff0f5;
            margin: 0;
            font-family: "Poppins", sans-serif;
        }

        .admin-add-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .admin-add-card {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(255, 102, 163, 0.25);
            animation: fadeIn .4s ease;
            box-sizing: border-box;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .admin-add-card h2 {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            color: #ff3385;
            margin-bottom: 25px;
        }

        .admin-add-form input,
        .admin-add-form textarea,
        .admin-add-form select {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 2px solid #ffb6c1;
            border-radius: 12px;
            font-size: 15px;
            background: #fffafd;
            transition: 0.3s;
            box-sizing: border-box;
        }

        .admin-add-form input:focus,
        .admin-add-form textarea:focus,
        .admin-add-form select:focus {
            border-color: #ff3385;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(255, 102, 163, 0.2);
            outline: none;
        }

        .admin-add-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            background: #ff3385;
            border: none;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #e02571;
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: block;
            margin-top: 12px;
            text-align: center;
            padding: 11px;
            background: #ffe4eb;
            color: #ff3385;
            border-radius: 25px;
            font-size: 15px;
            text-decoration: none;
            transition: .2s;
        }

        .btn-secondary:hover {
            background: #ffcad8;
        }
    </style>
</head>
<body>

<div class="admin-add-container">
    <div class="admin-add-card">

        <h2>Add New Job</h2>

        <form method="POST" class="admin-add-form">
            
            <input type="text" name="title" placeholder="Job Title" required>

            <textarea name="description" placeholder="Job Description" rows="5" required></textarea>

            <input type="text" name="location" placeholder="Location" required>

            <select name="employment_type" required>
                <option value="" disabled selected>Select Employment Type</option>
                <option value="Full-time">Full-time</option>
                <option value="Part-time">Part-time</option>
                <option value="Temporary">Temporary</option>
                <option value="Intern">Intern</option>
            </select>

            <button type="submit" class="btn-primary">Add Job</button>
        </form>

        <a href="admin_dashboard.php" class="btn-secondary">Back to Dashboard</a>

    </div>
</div>

</body>
</html>

