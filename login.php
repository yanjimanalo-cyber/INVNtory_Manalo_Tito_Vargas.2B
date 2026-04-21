<?php
include 'config.php';

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($sql);

    if($stmt){

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result && $result->num_rows > 0) {

            $user = $result->fetch_assoc();

            if($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid password.";
            }

        } else {
            $error = "No account found with that username.";
        }

    } else {
        $error = "Database error.";
    }
}

$page_title = "Login";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INVNtory — Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">INVN<span>tory</span></div>
    <p class="auth-subtitle">Sign in to manage your inventory</p>

    <?php if(isset($error)): ?>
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
      </div>

      <button type="submit" name="login" class="btn btn-primary" style="width:100%; margin-top:8px;">
        Sign In →
      </button>
    </form>

    <p class="auth-link">
      No account yet? <a href="register.php">Create one here</a>
    </p>

  </div>
</div>

</body>
</html>