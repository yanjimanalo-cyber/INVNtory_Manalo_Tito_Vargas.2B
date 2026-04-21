<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) { 
  header("Location: login.php"); 
  exit; 
}

$success = '';

if(isset($_POST['order'])) {

    $customer_id = intval($_POST['customer_id']);
    $product_id  = intval($_POST['product_id']);
    $qty         = intval($_POST['quantity']);
    $user_id     = intval($_SESSION['user_id']);
    
    $stmt = $conn->prepare("
        INSERT INTO orders (customer_id, product_id, user_id, quantity) 
        VALUES (?, ?, ?, ?)
    ");

    if($stmt){
        $stmt->bind_param("iiii", $customer_id, $product_id, $user_id, $qty);

        if($stmt->execute()){
            $success = "Order placed successfully!";
        } else {
            $error = "Failed to place order.";
        }

    } else {
        $error = "Database error.";
    }
}

$customers = $conn->query("SELECT * FROM customers ORDER BY name");
$products  = $conn->query("SELECT * FROM products ORDER BY name");

$page_title = "Orders";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>Place an <em>Order</em></h2>
      <p>Link a customer to a product and log the transaction.</p>
    </div>
    <a href="reports.php" class="btn btn-outline">📊 View Reports</a>
  </div>

  <?php if($success): ?>
    <div class="alert alert-success">✔ <?= $success ?></div>
  <?php endif; ?>

  <?php if(isset($error)): ?>
    <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="form-card">
    <form method="POST">

      <div class="form-group">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-control" required>
          <option value="">— Select customer —</option>

          <?php if($customers): ?>
            <?php while($c = $customers->fetch_assoc()): ?>
              <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['name']) ?>
              </option>
            <?php endwhile; ?>
          <?php endif; ?>

        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Product</label>
        <select name="product_id" class="form-control" required>
          <option value="">— Select product —</option>

          <?php if($products): ?>
            <?php while($p = $products->fetch_assoc()): ?>
              <option value="<?= $p['id'] ?>">
                <?= htmlspecialchars($p['name']) ?> (Stock: <?= $p['quantity'] ?>)
              </option>
            <?php endwhile; ?>
          <?php endif; ?>

        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" required>
      </div>

      <div class="btn-group" style="margin-top:8px;">
        <button type="submit" name="order" class="btn btn-accent">
          Place Order →
        </button>
        <a href="reports.php" class="btn btn-ghost">View All Orders</a>
      </div>

    </form>
  </div>
</div>

<?php include 'footer.php'; ?>