<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) { 
  header("Location: login.php"); 
  exit; 
}

$success = '';

if(isset($_POST['add'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql   = "INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)";
    $stmt  = $conn->prepare($sql);

    if($stmt){
        $stmt->bind_param("sss", $name, $email, $phone);

        if($stmt->execute()) { 
            $success = "Customer added successfully!"; 
        } else { 
            $error = $stmt->error; 
        }

    } else {
        $error = $conn->error;
    }
}

$result = $conn->query("SELECT * FROM customers ORDER BY id DESC");

$page_title = "Customers";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>Customer <em>Directory</em></h2>
      <p>Manage all registered customers and their contact details.</p>
    </div>
  </div>

  <?php if($success): ?>
    <div class="alert alert-success">✔ <?= $success ?></div>
  <?php endif; ?>

  <?php if(isset($error)): ?>
    <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- Add Customer Form -->
  <div class="card" style="margin-bottom:32px;">
    <div class="card-header"><h3>Add New Customer</h3></div>
    <div class="card-body">
      <form method="POST">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Customer name" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="email@example.com">
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="+63 9XX XXX XXXX">
          </div>
        </div>
        <button type="submit" name="add" class="btn btn-accent">＋ Add Customer</button>
      </form>
    </div>
  </div>

  <!-- Customer Table -->
  <div class="card">
    <div class="card-header">
      <h3>All Customers</h3>
      <span class="badge badge-warm">
        <?= $result ? $result->num_rows : 0 ?> records
      </span>
    </div>

    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr>
        </thead>
        <tbody>

          <?php if(!$result || $result->num_rows === 0): ?>
          <tr>
            <td colspan="4">
              <div class="empty-state">
                <span class="empty-state-icon">👥</span>
                <h3>No customers yet</h3>
                <p>Add your first customer above.</p>
              </div>
            </td>
          </tr>

          <?php else: ?>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td class="td-id">#<?= $row['id'] ?></td>
            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
          </tr>
          <?php endwhile; ?>
          <?php endif; ?>

        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>