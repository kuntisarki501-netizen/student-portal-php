<?php
// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("exam1.php"); // your DB connection file

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email && $password) {
        $stmt = $conn->prepare("SELECT id, full_name, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $full_name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                // Set session variables
                $_SESSION['id'] = $id;
                $_SESSION['name'] = $full_name;
                $_SESSION['email'] = $email;

                // Redirect to dashboard immediately
                header("Location: dashboards.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Email not found.";
        }

        $stmt->close();
    } else {
        $error = "Please enter both email and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Student Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <style>
    /* Reset & base */
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #4A90E2, #2575fc);
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-section {
      background: white;
      padding: 40px 35px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
      width: 100%;
      max-width: 420px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      font-weight: 700;
      color: #2575fc;
      font-size: 2rem;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 14px 18px;
      margin-bottom: 20px;
      border: 1.8px solid #ddd;
      border-radius: 10px;
      font-size: 1.05rem;
      transition: border-color 0.3s ease;
    }
    input[type="email"]:focus,
    input[type="password"]:focus {
      border-color: #2575fc;
      outline: none;
    }

    button {
      width: 100%;
      background-color: #2575fc;
      color: white;
      font-size: 1.1rem;
      padding: 14px 0;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-bottom: 18px;
    }
    button:hover {
      background-color: #1e60d6;
    }

    .error {
      background-color: #f8d7da;
      color: #842029;
      padding: 12px 10px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 1rem;
      text-align: center;
    }

    .register-prompt {
      font-size: 1rem;
      color: #555;
    }
    .register-prompt a {
      color: #2575fc;
      text-decoration: none;
      font-weight: 600;
      margin-left: 5px;
      transition: color 0.3s ease;
    }
    .register-prompt a:hover {
      color: #1e60d6;
      text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .form-section {
        padding: 30px 20px;
        max-width: 90vw;
      }
      h2 {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>

  <main class="form-section">
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <input type="email" name="email" placeholder="Email Address" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit" name="login">Login</button>
    </form>

    <div class="register-prompt">
      Don't have an account?
      <a href="signup.php">Register here</a>
    </div>
  </main>

</body>
</html>
