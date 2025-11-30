<?php
include 'db.php';
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Handle job status toggle
if(isset($_GET['toggle_job'], $_GET['action'])) {
    $job_id = $_GET['toggle_job'];
    $action = $_GET['action'] === 'open' ? 'open' : 'closed';
    $conn->query("UPDATE jobs SET status='$action' WHERE id='$job_id'");
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch data
$jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
$applicants = $conn->query("
    SELECT a.*, j.title AS job_title 
    FROM applicants a 
    LEFT JOIN jobs j ON a.job_id = j.id 
    ORDER BY a.id DESC
");

$open_jobs = $conn->query("SELECT COUNT(*) AS c FROM jobs WHERE status='open'")->fetch_assoc()['c'];
$closed_jobs = $conn->query("SELECT COUNT(*) AS c FROM jobs WHERE status='closed'")->fetch_assoc()['c'];
$total_applicants = $conn->query("SELECT COUNT(*) AS c FROM applicants")->fetch_assoc()['c'];
$pending_applicants = $conn->query("SELECT COUNT(*) AS c FROM applicants WHERE status='pending'")->fetch_assoc()['c'];
$responded_applicants = $conn->query("SELECT COUNT(*) AS c FROM applicants WHERE status='responded'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Yumisaira Pharmacy</title>
<link rel="stylesheet" href="assets/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f8;
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg,#ff66a3,#ff3385);
    color: white;
    position: fixed;
    top:0;
    left:0;
    display: flex;
    flex-direction: column;
}
.sidebar h2 { text-align:center; margin:30px 0; font-size:1.8rem; }
.sidebar a {
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: white;
    margin: 5px 10px;
    border-radius: 8px;
    transition: 0.3s;
}
.sidebar a i { width: 20px; font-size: 1.1rem; }
.sidebar a:hover { background: rgba(255,255,255,0.25); }

/* Main Content */
.main { margin-left: 260px; padding: 30px; width: calc(100% - 260px); }

.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
    gap: 20px;
    margin-bottom: 40px;
}
.stat-card {
    background:white;
    padding:20px;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}
.stat-card i { font-size:2rem; color:#ff3385; }
.stat-card .stat-info h3 { margin:0; font-size:1.6rem; color:#ff3385; }
.stat-card .stat-info p { margin:0; font-weight:bold; }

.section-title { color:#ff3385; margin:20px 0; font-size:1.6rem; }
.grid-box { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; }

/* Updated applicant/job cards */
.card {
    background: white;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 15px;
    min-width: 280px;
}

.card h3 {
    margin-top: 0;
    color: #d6005c;
    font-weight: 700;
    font-size: 1.3rem;
}

.card p {
    margin: 4px 0;
    font-size: 0.95rem;
    line-height: 1.3;
}

/* Status badge positioned inside flow */
.status-badge {
    position: static;
    display: inline-block;
    margin-bottom: 10px;
    font-size: 0.85rem;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: bold;
    color: white;
}

.status-pending {
    background: #b4b416ff; /* Olive/Yellow */
}

.status-responded {
    background: #00cc66; /* Green */
}

/* Buttons container for neat layout */
.card .btn-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

/* Buttons style */
.card .btn-tech {
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 0.9rem;
    min-width: 110px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    text-decoration: none;
    color: white;
    transition: background-color 0.3s ease;
    display: inline-block;
    margin-top: 0;
}

.card .btn-tech:hover {
    filter: brightness(1.1);
}

/* Chart container */
.chart-container { 
    display:flex; 
    gap:20px; 
    flex-wrap:wrap; 
    margin-bottom:30px; 
}
.chart-container canvas {
    background:white;
    padding:15px;
    border-radius:12px;
    flex:1;
    min-width:300px;
    height:410px !important;
}

/* Responsive adjustment */
@media (max-width: 650px) {
    .grid-box {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    }
}

/* Sidebar links hover effect preserved */
.sidebar a:hover { background: rgba(255,255,255,0.25); }



</style>
</head>
<body>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const dashboardLink = document.querySelector('a[href="admin_dashboard.php"]');
    if (dashboardLink) {
        dashboardLink.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "auto" });
        });
    }
});
</script>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php"><i class="fa fa-home"></i>Dashboard</a>
    <a href="#jobs-section"><i class="fa fa-briefcase"></i>Jobs</a>
    <a href="#applicants-section"><i class="fa fa-users"></i>Applicants</a>
    <a href="admin_add_job.php"><i class="fa fa-plus"></i>Add Job</a>
    <a href="admin_logout.php"><i class="fa fa-sign-out-alt"></i>Logout</a>
</div>

<div class="main">
    <h1>Welcome Yumisaira</h1>

    <div class="stats-row">
        <div class="stat-card"><i class="fa fa-briefcase"></i><div class="stat-info"><h3><?= $open_jobs ?></h3><p>Open Jobs</p></div></div>
        <div class="stat-card"><i class="fa fa-times-circle"></i><div class="stat-info"><h3><?= $closed_jobs ?></h3><p>Closed Jobs</p></div></div>
        <div class="stat-card"><i class="fa fa-users"></i><div class="stat-info"><h3><?= $total_applicants ?></h3><p>Total Applicants</p></div></div>
    </div>

    <div class="chart-container">
        <canvas id="jobsChart"></canvas>
        <canvas id="appChart"></canvas>
    </div>

    <!-- JOBS LIST -->
    <h2 class="section-title" id="jobs-section">Jobs</h2>
    <div class="grid-box">
        <?php while($job = $jobs->fetch_assoc()): ?>
        <div class="card">
            <h3><?= htmlspecialchars($job['title']) ?></h3>
            <p><strong>Location:</strong> <?= $job['location'] ?></p>
            <p><strong>Type:</strong> <?= $job['employment_type'] ?></p>
            <p><strong>Status:</strong> <?= strtoupper($job['status']) ?></p>

            <?php if($job['status']=='open'): ?>
                <a href="?toggle_job=<?= $job['id'] ?>&action=closed" class="btn-tech">Close</a>
            <?php else: ?>
                <a href="?toggle_job=<?= $job['id'] ?>&action=open" class="btn-tech reopen">Reopen</a>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- APPLICANTS LIST (FIXED, NO SKIPPING) -->
<h2 class="section-title" id="applicants-section">Applicants</h2>
<div class="grid-box">
    <?php while($app = $applicants->fetch_assoc()): ?>
    <div class="card">
        <h3><?= htmlspecialchars($app['fullname']) ?></h3>
        <p><strong>Email:</strong> <?= $app['email'] ?></p>
        <p><strong>Phone:</strong> <?= $app['phone'] ?></p>
        <p><strong>Applied For:</strong> <?= $app['job_title'] ?></p>

      <!-- STATUS TEXT -->
<p>
    <strong>Status:</strong> 
    <span style="color: <?= $app['status'] == 'pending' ? '#FFA500' : '#00cc66' ?>; font-weight: bold;">
        <?= ucfirst($app['status']) ?>
    </span>
</p>

        <div class="btn-row">
            <?php if (!empty($app['resume'])): ?>
                <a href="assets/uploads/<?= htmlspecialchars($app['resume']) ?>" 
                   class="btn-tech" target="_blank" style="background:#6c5ce7;">
                    View Resume
                </a>
            <?php endif; ?>

            <?php if (!empty($app['cover_letter'])): ?>
                <a href="view_cover_letter.php?applicant_id=<?= $app['id'] ?>" 
                   class="btn-tech" target="_blank" style="background:#6C757D;">
                    View Cover Letter
                </a>
            <?php endif; ?>

            <?php if($app['status']=='pending'): ?>
                <a href="respond_applicant.php?applicant_id=<?= $app['id'] ?>" class="btn-tech" style="background:#ff3385;">Respond</a>
            <?php else: ?>
                <a href="followup_applicant.php?applicant_id=<?= $app['id'] ?>" class="btn-tech" style="background:#007bff;">Follow Up</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>


</div>

<script>
new Chart(document.getElementById('jobsChart'), {
    type: 'pie',
    data: {
        labels: ['Open Jobs','Closed Jobs'],
        datasets: [{ data: [<?= $open_jobs ?>,<?= $closed_jobs ?>], backgroundColor:['#ff66a3','#ffb3d9'] }]
    }
});

new Chart(document.getElementById('appChart'), {
    type: 'bar',
    data: {
        labels:['Pending','Responded'],
        datasets:[{ data:[<?= $pending_applicants ?>,<?= $responded_applicants ?>], backgroundColor:['#ff3385','#00cc66'] }]
    },
    options:{ scales:{ y:{ beginAtZero:true } } }
});
</script>

<script>
// Save scroll position
window.addEventListener("beforeunload", () => {
    localStorage.setItem("scrollpos", window.scrollY);
});

// Restore scroll position
window.addEventListener("load", () => {
    const scrollpos = localStorage.getItem("scrollpos");
    if (scrollpos) window.scrollTo(0, scrollpos);
});
</script>

</body>
</html>
