<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register - SportSphere</title>
  <link rel="icon" href="Uploads/images/logo.png" type="image/png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
  <style>
    .password-container {
      position: relative;
    }
    .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      background: none;
      border: none;
      color: #6c757d;
    }
  </style>
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

  <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
    <h3 class="text-center mb-4">Register to SportSphere</h3>

    <!-- Show error message -->
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Register form -->
    <form action="auth/register.php" method="POST" onsubmit="return validateLogin()">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">email</label>
        <input type="email" name="email" id="email" class="form-control" required />
      </div>

      <div class="mb-3 password-container">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" required />
      </div>

      <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" onclick="togglePassword()" id="showPassword">
        <label class="form-check-label" for="showPassword">Show Password</label>
      </div>
      <br>
      <button style="background-color: #212529; color: white;" type="submit" class="btn w-100">Register</button> 
    </form>

    <p class="text-center mt-3 mb-0">
      Already have an account? <a href="login.php" style="color: darkgrey;">Login here</a>
    </p>

  </div>

  <script>
  function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = (pass.type === "password") ? "text" : "password";
  }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
