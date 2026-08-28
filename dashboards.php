<?php
// Show all errors for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("exam1.php"); // Your DB connection

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Handle profile update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    // Handle profile picture upload if file is provided
    $profile_pic = null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
        $fileName = $_FILES['profile_pic']['name'];
        $fileSize = $_FILES['profile_pic']['size'];
        $fileType = $_FILES['profile_pic']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedExtensions)) {
            // Generate new file name to avoid overwriting
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = 'uploads/';
            $dest_path = $uploadFileDir . $newFileName;

            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $profile_pic = $newFileName;
            } else {
                $error = "There was an error uploading the file.";
            }
        } else {
            $error = "Upload failed. Allowed file types: " . implode(", ", $allowedExtensions);
        }
    }

    // Update database
    if (!isset($error)) {
        if ($profile_pic) {
            $updateSQL = "UPDATE students SET full_name = ?, phone = ?, course = ?, profile_pic = ? WHERE email = ?";
            $stmt = $conn->prepare($updateSQL);
            $stmt->bind_param("sssss", $full_name, $phone, $course, $profile_pic, $email);
        } else {
            $updateSQL = "UPDATE students SET full_name = ?, phone = ?, course = ? WHERE email = ?";
            $stmt = $conn->prepare($updateSQL);
            $stmt->bind_param("ssss", $full_name, $phone, $course, $email);
        }
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
        } else {
            $error = "Error updating profile: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch current user data
$query = "SELECT full_name, email, phone, course, profile_pic FROM students WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    // If user not found, log out
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard - StudentPortal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary: #4A90E2;
      --secondary: #f5f7fa;
      --text-dark: #2c3e50;
      --text-light: #6c757d;
      --white: #ffffff;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--secondary);
      color: var(--text-dark);
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: var(--white);
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.04);
    }

    .navbar .logo {
      font-size: 1.6rem;
      font-weight: bold;
      color: var(--primary);
    }

    .navbar ul {
      list-style: none;
      display: flex;
      gap: 25px;
      margin: 0;
      padding: 0;
    }

    .navbar ul li a {
      text-decoration: none;
      color: var(--text-dark);
      font-weight: 500;
      transition: color 0.3s;
    }

    .navbar ul li a:hover {
      color: var(--primary);
    }

    main.dashboard {
      max-width: 900px;
      margin: 40px auto;
      background: var(--white);
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
    }

    h1 {
      color: var(--primary);
      margin-bottom: 30px;
    }

    .profile-section {
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
    }

    .profile-image {
      flex: 0 0 150px;
      text-align: center;
    }

    .profile-image img {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid var(--primary);
      margin-bottom: 15px;
    }

    .profile-info {
      flex: 1;
    }

    .profile-info p {
      font-size: 1.1rem;
      margin: 8px 0;
    }

    form.update-form {
      margin-top: 40px;
      background: var(--secondary);
      padding: 25px;
      border-radius: 10px;
      box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
    }

    form.update-form h2 {
      margin-bottom: 20px;
      color: var(--primary);
    }

    form.update-form label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
    }

    form.update-form input[type="text"],
    form.update-form input[type="email"],
    form.update-form input[type="tel"],
    form.update-form select,
    form.update-form input[type="file"] {
      width: 100%;
      padding: 10px 15px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      box-sizing: border-box;
    }

    form.update-form button {
      background-color: var(--primary);
      color: var(--white);
      border: none;
      padding: 12px 20px;
      font-size: 1rem;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    form.update-form button:hover {
      background-color: #357ABD;
    }

    .message,
    .error {
      padding: 15px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 1rem;
      text-align: center;
    }

    .message {
      background-color: #d1e7dd;
      color: #0f5132;
    }

    .error {
      background-color: #f8d7da;
      color: #842029;
    }

    /* Responsive */
    @media (max-width: 700px) {
      .profile-section {
        flex-direction: column;
        align-items: center;
      }
      .profile-image, .profile-info {
        flex: none;
        width: 100%;
        text-align: center;
      }
      form.update-form {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<header class="navbar">
  <div class="logo">StudentPortal</div>
  <ul>
    <li><a href="dashboards.php">Dashboard</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</header>

<main class="dashboard">
  <h1>Hello, <?php echo htmlspecialchars($user['full_name'] ?: 'Student'); ?> 👋</h1>

  <?php if (isset($success)): ?>
    <div class="message"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <?php if (isset($error)): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <div class="profile-section">
    <div class="profile-image">
      <img 
        src="<?php 
          echo !empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic']) 
          ? 'uploads/' . htmlspecialchars($user['profile_pic']) 
          : 'default-avatar.png'; ?>" 
        alt="Profile Picture" 
      />
    </div>

    <div class="profile-info">
      <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
      <p><strong>Course:</strong> <?php echo htmlspecialchars($user['course']); ?></p>
    </div>
  </div>

  <form class="update-form" method="POST" enctype="multipart/form-data" novalidate>
    <h2>Update Profile</h2>

    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required />

    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" />

    <label for="course">Course</label>
    <input type="text" id="course" name="course" value="<?php echo htmlspecialchars($user['course']); ?>" />

    <label for="profile_pic">Profile Picture (jpg, png, gif)</label>
    <input type="file" id="profile_pic" name="profile_pic" accept=".jpg,.jpeg,.png,.gif" />

    <button type="submit" name="update_profile">Save Changes</button>
  </form>
</main>

</body>
</html>
