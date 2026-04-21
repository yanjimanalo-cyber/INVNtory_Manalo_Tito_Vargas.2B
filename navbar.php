<?php
$current = basename($_SERVER['PHP_SELF']);

function nav_active($file) {
    global $current;
    return $current === $file ? 'active' : '';
}
?>

<nav class="navbar">
  <a href="dashboard.php" class="logo">INVN<span>tory</span></a>

  <ul class="nav-links">
    <li><a class="<?= nav_active('dashboard.php') ?>" href="dashboard.php">🏠 Dashboard</a></li>
    <li><a class="<?= nav_active('index.php') ?>" href="index.php">📦 Products</a></li>
    <li><a class="<?= nav_active('customers.php') ?>" href="customers.php">👥 Customers</a></li>
    <li><a class="<?= nav_active('orders.php') ?>" href="orders.php">🛒 Orders</a></li>
    <li><a class="<?= nav_active('reports.php') ?>" href="reports.php">📊 Reports</a></li>
    <li><a class="<?= nav_active('about.php') ?>" href="about.php">ℹ️ About</a></li>
    <li><a class="<?= nav_active('developers.php') ?>" href="developers.php">👨‍💻 Team</a></li>
    <li class="logout"><a href="logout.php">⬡ Logout</a></li>
  </ul>
</nav>