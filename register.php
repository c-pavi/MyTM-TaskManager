<?php
session_start();
require_once "db.php";

$name = "";
$username = "";
$error = "";
$success = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Basic validation
    if ($name === "" || $username === "" || $password === "") {
        $error = "Please fill in all fields.";
    } else {
        // Check if username already exists
        $sql  = "SELECT id FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error = "That username is already taken.";
            } else {
                // Insert new user with password hash
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insertSql  = "INSERT INTO users (name, username, password_hash) VALUES (?, ?, ?)";
                $insertStmt = mysqli_prepare($conn, $insertSql);
                if ($insertStmt) {
                    mysqli_stmt_bind_param($insertStmt, "sss", $name, $username, $hash);
                    if (mysqli_stmt_execute($insertStmt)) {
                        $success  = "Registration successful! You can now log in!";
                        // Optionally clear fields
                        $name     = "";
                        $username = "";
                    } else {
                        $error = "Something went wrong while saving your account.";
                    }
                    mysqli_stmt_close($insertStmt);
                } else {
                    $error = "Failed to prepare insert statement.";
                }
            }

            mysqli_stmt_close($stmt);
        } else {
            $error = "Failed to prepare username check.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - MyTM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Use the same stylesheet as the planner -->
    <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Create Your MyTM Account</h1>
        <p>Sign up to start using your planner</p>
      </div>

      <?php if ($error): ?>
        <div class="auth-error">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="auth-error" style="background:#ecfff2;border-color:#8bd7a3;color:#255c34;">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <form method="post" action="register.php" class="auth-form">
        <label class="field" for="name">
          <span>Preferred Name</span>
          <input
            type="text"
            id="name"
            name="name"
            value="<?php echo htmlspecialchars($name); ?>"
            required
          />
        </label>

        <label class="field" for="username">
          <span>Username</span>
          <input
            type="text"
            id="username"
            name="username"
            value="<?php echo htmlspecialchars($username); ?>"
            required
          />
        </label>

        <label class="field" for="password">
          <span>Password</span>
          <input
            type="password"
            id="password"
            name="password"
            required
          />
        </label>

        <div class="auth-actions">
          <button type="submit" class="btn-primary">Create Account</button>
        </div>
      </form>

      <div class="auth-footer">
        Already have an account?
        <a href="login.php">Log In</a>
      </div>
    </div>
  </div>
</body>
</html>
