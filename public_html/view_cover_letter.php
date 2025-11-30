<?php
include 'db.php';
session_start();
if(!isset($_SESSION['admin'])) {
    die("Access denied");
}

if(!isset($_GET['applicant_id'])) {
    die("Invalid applicant");
}

$applicant_id = intval($_GET['applicant_id']);
$stmt = $conn->prepare("SELECT fullname, cover_letter FROM applicants WHERE id=?");
$stmt->bind_param("i", $applicant_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    die("Applicant not found");
}

$app = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cover Letter - <?= htmlspecialchars($app['fullname']) ?></title>
<style>
    body { font-family: Arial, sans-serif; padding: 40px; background: #fff0f5; color: #333; }
    .cover-letter { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
    h2 { color: #ff3385; }
    pre { white-space: pre-wrap; word-wrap: break-word; font-family: inherit; }
</style>
</head>
<body>
<div class="cover-letter">
    <h2>Cover Letter - <?= htmlspecialchars($app['fullname']) ?></h2>
    <pre><?= htmlspecialchars($app['cover_letter']) ?></pre>
</div>
</body>
</html>
