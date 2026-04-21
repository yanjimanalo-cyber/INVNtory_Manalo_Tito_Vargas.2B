<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) { 
  header("Location: login.php"); 
  exit; 
}

$page_title = "Developers";
include 'head.php';
?>

<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>The <em>Team</em></h2>
      <p>The developers behind INVNtory.</p>
    </div>
  </div>

  <div class="dev-grid">
    <div class="dev-card">
      <div class="dev-avatar">S1</div>
      <div class="dev-name">Student 1</div>
      <div class="dev-role">Full Stack Developer</div>
    </div>
    <div class="dev-card">
      <div class="dev-avatar">S2</div>
      <div class="dev-name">Student 2</div>
      <div class="dev-role">Backend Developer</div>
    </div>
    <div class="dev-card">
      <div class="dev-avatar">S3</div>
      <div class="dev-name">Student 3</div>
      <div class="dev-role">UI / Frontend</div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>