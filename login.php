<?php
session_start();
require_once "db.php";

$error = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please enter both username and password.";
    } else {
        $sql  = "SELECT id, name, username, password_hash FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($row = mysqli_fetch_assoc($result)) {
                // Check password
                if (password_verify($password, $row["password_hash"])) {
                    // Set session data
                    $_SESSION["user_id"]  = $row["id"];
                    $_SESSION["name"]     = $row["name"];
                    $_SESSION["username"] = $row["username"];

                    // Redirect to main planner page
                    header("Location: planner.php");
                    exit;
                } else {
                    $error = "Invalid username or password.";
                }
            } else {
                $error = "Invalid username or password.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error = "Something went wrong. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - MyTM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <h1>MyTM</h1>
        <p>Welcome, please log in to access your planner</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="auth-error">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="post" action="login.php" class="auth-form">
        <label class="field">
          <span>Username</span>
          <input type="text" name="username" required />
        </label>

        <label class="field">
          <span>Password</span>
          <input type="password" name="password" required />
        </label>

        <div class="auth-actions">
          <button type="submit" class="btn-primary">Log In</button>
        </div>
      </form>

      <div class="auth-footer">
        Don’t have an account?
        <a href="register.php">Sign Up</a>
      </div>
    </div>
  </div>
</body>
</html>
