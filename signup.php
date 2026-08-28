<?php
session_start();
include("exam1.php"); // Database connection

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $fullName = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Basic validation
    if ($fullName && $email && $phone && $course && $password) {
        $stmt = $conn->prepare("INSERT INTO students (full_name, email, phone, course, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullName, $email, $phone, $course, $password);

        if ($stmt->execute()) {
            // Redirect to login with success message
            header("Location: login.php?registered=1");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill out all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Student Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      color: #333;
    }

    .form-section {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .signup-form {
      width: 100%;
      max-width: 450px;
      background-color: #fff;
      padding: 35px;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .signup-form h2 {
      text-align: center;
      margin-bottom: 10px;
      font-size: 1.8rem;
      color: #333;
    }

    .signup-form p {
      text-align: center;
      font-size: 0.95rem;
      color: #777;
      margin-bottom: 25px;
    }

    .signup-form input[type="text"],
    .signup-form input[type="email"],
    .signup-form input[type="password"] {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
    }

    .signup-form button {
      width: 100%;
      background-color: #6a11cb;
      color: #fff;
      padding: 12px 15px;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .signup-form button:hover {
      background-color: #5313ad;
    }

    .signup-form .form-footer {
      margin-top: 15px;
      text-align: center;
      font-size: 0.9rem;
    }

    .signup-form .form-footer a {
      color: #6a11cb;
      text-decoration: none;
    }

    .signup-form .form-footer a:hover {
      text-decoration: underline;
    }

    .message {
      background-color: #d1e7dd;
      color: #0f5132;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      text-align: center;
      font-size: 0.95rem;
    }

    .error {
      background-color: #f8d7da;
      color: #842029;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      text-align: center;
      font-size: 0.95rem;
    }

    footer {
      text-align: center;
      background-color: #1f1f1f;
      color: white;
      padding: 16px;
      position: fixed;
      width: 100%;
      bottom: 0;
    }

    @media (max-height: 700px) {
      footer {
        position: static;
        margin-top: 30px;
      }
    }
  </style>
</head>
<body>

  <!-- Signup Form Section -->
  <main class="form-section">
    <form method="POST" class="signup-form">
      <h2>Register</h2>
      <p>Create your student profile below</p>

      <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="text" name="phone" placeholder="Phone Number" required>
      <input type="text" name="course" placeholder="Course Name" required>
      <input type="password" name="password" placeholder="Create Password" required>

      <button type="submit" name="signup">Sign Up</button>

      <div class="form-footer">
        Already have an account? <a href="login.php">Login</a>
      </div>
    </form>
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; <?= date("Y"); ?> Student Portal. All rights reserved.</p>
  </footer>

</body>
</html>
