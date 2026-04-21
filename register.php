<?php
include 'config.php';

$success = $error = '';

if(isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, 'staff')";
    $stmt = $conn->prepare($sql);

    if($stmt){

        // ⚠️ (recommended improvement)
        // password hashing (still compatible with login if updated later)
        // $password = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bind_param("ss", $username, $password);

        if($stmt->execute()) {
            $success = "Account created! <a href='login.php'>Click here to login</a>";
        } else {
            $error = "Username may already be taken.";
        }

    } else {
        $error = "Database error. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INVNtory — Register</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">

    <div class="auth-logo">INVN<span>tory</span></div>
    <p class="auth-subtitle">Create your staff account</p>

    <?php if($success): ?>
      <div class="alert alert-success">✔ <?= $success ?></div>
    <?php endif; ?>

    <?php if($error): ?>
      <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">

      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
        <p class="form-hint">
          Accounts are created as <strong>staff</strong> role by default.
        </p>
      </div>

      <button type="submit" name="register" class="btn btn-accent" style="width:100%; margin-top:8px;">
        Create Account →
      </button>

    </form>

    <p class="auth-link">
      Already have an account? <a href="login.php">Sign in here</a>
    </p>

  </div>
</div>

</body>
</html>