<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) { 
  header("Location: login.php"); 
  exit; 
}
function getCount($conn, $table){
    $result = $conn->query("SELECT COUNT(*) AS c FROM $table");
    if($result){
        $row = $result->fetch_assoc();
        return $row['c'] ?? 0;
    }
    return 0;
}

// Counts (SAFE NA)
$prod_count  = getCount($conn, 'products');
$cust_count  = getCount($conn, 'customers');
$order_count = getCount($conn, 'orders');
$user_count  = getCount($conn, 'users');

$page_title = "Dashboard";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">

  <!-- Hero -->
  <div class="hero">
    <span class="hero-label">Welcome back</span>
    <h1>Hello, <em><?= htmlspecialchars($_SESSION['username']) ?></em> 👋</h1>
    <p>Your inventory is live. Here's a quick overview of what's happening today.</p>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <span class="stat-icon">📦</span>
      <div class="stat-value"><?= $prod_count ?></div>
      <div class="stat-label">Total Products</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">👥</span>
      <div class="stat-value"><?= $cust_count ?></div>
      <div class="stat-label">Customers</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🛒</span>
      <div class="stat-value"><?= $order_count ?></div>
      <div class="stat-label">Orders Placed</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🧑‍💼</span>
      <div class="stat-value"><?= $user_count ?></div>
      <div class="stat-label">Staff Accounts</div>
    </div>
  </div>

  <!-- Navigation Cards -->
  <div class="action-grid">
    <a href="index.php" class="action-card">
      <div class="action-card-icon">📦</div>
      <div class="action-card-title">Products</div>
      <div class="action-card-desc">View, add, edit and remove inventory items.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="customers.php" class="action-card">
      <div class="action-card-icon">👥</div>
      <div class="action-card-title">Customers</div>
      <div class="action-card-desc">Manage your customer directory and contact info.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="orders.php" class="action-card">
      <div class="action-card-icon">🛒</div>
      <div class="action-card-title">Orders</div>
      <div class="action-card-desc">Place new orders linking customers to products.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="reports.php" class="action-card">
      <div class="action-card-icon">📊</div>
      <div class="action-card-title">Reports</div>
      <div class="action-card-desc">Full transaction history with customer and staff details.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="about.php" class="action-card">
      <div class="action-card-icon">ℹ️</div>
      <div class="action-card-title">About</div>
      <div class="action-card-desc">Learn about this system and its technologies.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="developers.php" class="action-card">
      <div class="action-card-icon">👨‍💻</div>
      <div class="action-card-title">Dev Team</div>
      <div class="action-card-desc">Meet the team behind this project.</div>
      <span class="action-card-arrow">↗</span>
    </a>
  </div>

</div>

<?php include 'footer.php'; ?>