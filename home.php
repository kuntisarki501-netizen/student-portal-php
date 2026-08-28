<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Portal - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    /* Reset and Base */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
      color: #333;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 40px;
      background-color: #1f1f1f;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: bold;
      color: #fff;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    .nav-links li a {
      color: #ccc;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-links li a:hover,
    .nav-links li a.active {
      color: #ffffff;
    }

    /* Hero Section */
    .hero-section {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: white;
      padding: 100px 20px;
      text-align: center;
    }

    .hero-content h1 {
      font-size: 3rem;
      margin-bottom: 15px;
    }

    .hero-content p {
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto 30px;
    }

    .hero-buttons {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      font-size: 1rem;
      transition: background-color 0.3s ease;
    }

    .btn.primary {
      background-color: #ffffff;
      color: #2575fc;
    }

    .btn.secondary {
      background-color: #292b2c;
      color: #fff;
    }

    .btn.primary:hover {
      background-color: #e3e3e3;
    }

    .btn.secondary:hover {
      background-color: #1b1d1f;
    }

    /* Footer */
    footer {
      background-color: #1f1f1f;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 0.95rem;
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <header>
    <nav class="navbar">
      <div class="logo">StudentPortal</div>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <main class="hero-section">
    <div class="hero-content">
      <h1>Welcome to the Student Portal</h1>
      <p>Manage your student profile, update personal info, and access your dashboard easily and securely.</p>
      <div class="hero-buttons">
        <a href="login.php" class="btn primary">Login</a>
        <a href="signup.php" class="btn secondary">Sign Up</a>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; <?php echo date("Y"); ?> Kunti Sarki. All Rights Reserved.</p>
  </footer>

</body>
</html>
