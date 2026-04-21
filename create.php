<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) { 
  header("Location: login.php"); 
  exit; 
}

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $qty  = intval($_POST['quantity']); /

    $stmt = $conn->prepare("INSERT INTO products (name, description, quantity) VALUES (?, ?, ?)");

    if($stmt){
        $stmt->bind_param("ssi", $name, $desc, $qty);

        if($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = $stmt->error;
        }
    } else {
        $error = $conn->error;
    }
}

$page_title = "Add Product";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>Add <em>Product</em></h2>
      <p>Fill in the details below to add a new stock item.</p>
    </div>
    <a href="index.php" class="btn btn-outline">← Back to Products</a>
  </div>

  <?php if(isset($error)): ?>
    <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" placeholder="e.g. Wireless Mouse" required>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" placeholder="Brief product description..."></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Quantity in Stock</label>
        <input type="number" name="quantity" class="form-control" placeholder="0" min="0" required>
      </div>
      <div class="btn-group" style="margin-top:8px;">
        <button type="submit" name="submit" class="btn btn-accent">Save Product →</button>
        <a href="index.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>