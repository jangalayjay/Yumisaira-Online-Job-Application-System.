<?php
include 'db.php';
$jobs = $conn->query("SELECT * FROM jobs WHERE status='open'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Yumisaira Pharmacy | Careers</title>
  <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>

  <!-- Header -->
  <!-- ================= NAVIGATION BAR ================= -->
<header class="navbar">
    <div class="container nav-flex">

        <!-- Left side: logo + brand -->
        <div class="nav-left">
            <img src="assets/logo.jpg" class="nav-logo" alt="Logo">
            <div class="brand">
                <h1>Yumisaira Pharmacy</h1>
                <p class="tagline">We care for your health</p>
            </div>
        </div>

        <!-- Right side: links -->
        <nav class="nav-right">
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#benefits">Benefits</a>
            <a href="#testimonials">Stories</a>
            <a href="#jobs">Jobs</a>
            
            <!-- Admin Login -->
            <a href="admin_login.php" class="btn-admin">Admin Login</a>
        </nav>

        <!-- Mobile menu icon -->
        <div class="mobile-menu-icon" onclick="toggleMenu()">&#9776;</div>
    </div>
</header>

<script>
function toggleMenu() {
    document.querySelector(".nav-right").classList.toggle("show-menu");
}
</script>
  



  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="container">
      <h2>Join Our Team</h2>
      <p>We’re looking for caring professionals to support our community. Apply for our available positions today!</p>
      <a href="#jobs" class="btn btn-hero">See Job Openings</a>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="about-section">
    <div class="container">
      <h2>About Yumisaira Pharmacy</h2>
      <p>
        At Yumisaira Pharmacy, we are dedicated to promoting health and well-being in our community.
        With a strong team and supportive work environment, we value every employee’s contribution to making a difference.
        Join us to grow professionally and make a meaningful impact.
      </p>
    </div>
  </section>

  <!-- Benefits Section -->
  <section id="benefits" class="benefits-section">
  <div class="container">
    <h2>Why Work With Us?</h2>
    <div class="benefits-grid">
      <div class="benefit-card">
        <h3>Competitive Salary</h3>
        <p>We offer fair and competitive compensation for all roles.</p>
      </div>
      <div class="benefit-card">
        <h3>Health & Wellness</h3>
        <p>Employee health programs and pharmacy discounts keep you at your best.</p>
      </div>
      <div class="benefit-card">
        <h3>Growth Opportunities</h3>
        <p>Ongoing training and promotion from within to build your career.</p>
      </div>
      <div class="benefit-card">
        <h3>Supportive Environment</h3>
        <p>Friendly colleagues and leadership foster teamwork and respect.</p>
      </div>
      <div class="benefit-card">
        <h3>Work-Life Balance</h3>
        <p>We respect your personal time with flexible schedules.</p>
      </div>
      <div class="benefit-card">
        <h3>Community Impact</h3>
        <p>Be part of a team that truly improves local health.</p>
      </div>
    </div>
  </div>
</section>


  <!-- Testimonials Section -->
  <section id="testimonials" class="testimonials-section">
    <div class="container">
      <h2>What Our Team Says</h2>
      <div class="testimonial-card">
        <p>“Working at Yumisaira Pharmacy has allowed me to grow professionally while making a real difference in people’s lives.”</p>
        <strong>- Maria L., Pharmacist</strong>
      </div>
      <div class="testimonial-card">
        <p>“Great work environment and supportive management. I feel valued every day.”</p>
        <strong>- John D., Cashier</strong>
      </div>
    </div>
  </section>

  <!-- Job Listings -->
  <section id="jobs" class="jobs-section">
    <div class="container">
      <h2>Current Openings</h2>
      <div class="jobs-grid">
        <?php foreach ($jobs as $job): ?>
        <div class="job-card">
          <h3><?= htmlspecialchars($job['title']); ?></h3>
          <p><?= htmlspecialchars($job['description']); ?></p>
          <p><strong>Location:</strong> <?= htmlspecialchars($job['location']); ?></p>
          <p><strong>Type:</strong> <?= htmlspecialchars($job['employment_type']); ?></p>
          <a href="apply.php?job_id=<?= $job['id']; ?>" class="btn btn-apply">Apply Now</a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p>📍 Public Mall Poblacion | ☎ 09123456789 | ✉ yumisaira@email.com</p>
      <p>&copy; <?= date("Y"); ?> Yumisaira Pharmacy. All Rights Reserved.</p>
    </div>
  </footer>

</body>
</html>