


      <?php
session_start();
include 'db_connect.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST["signup"])) {
    $name     = $_POST["name"];
    $blood    = $_POST["blood_group"];
    $phone    = $_POST["phone"];
    $email    = $_POST["email"];
    $address  = $_POST["address"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $gender   = $_POST["gender"];

    $sql = "INSERT INTO donors (name, blood_group, phone, email, address, password, gender)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $name, $blood, $phone, $email, $address, $password, $gender);
    if ($stmt->execute()) {
      $_SESSION['donor'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
      ];
      header("Location: deshboard.php");
      exit;
    } else {
      $message = "❌ Signup failed. Try again.";
    }
    $stmt->close();
  }

  if (isset($_POST["login"])) {
    $loginId = $_POST["loginId"];
    $loginPassword = $_POST["loginPassword"];

    $sql = "SELECT * FROM donors WHERE phone=? OR email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $loginId, $loginId);
    $stmt->execute();
    $result = $stmt->get_result();
    $donor = $result->fetch_assoc();
    $stmt->close();

    if ($donor && password_verify($loginPassword, $donor['password'])) {
      $_SESSION['donor'] = [
        'name' => $donor['name'],
        'email' => $donor['email'],
        'phone' => $donor['phone']
      ];
      header("Location: deshboard.php");
      exit;
    } else {
      $message = "❌ Invalid credentials.";
    }
  }

  if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: deshboard.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup & Login Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 400px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    .form-group {
      display: flex;
      align-items: center;
      margin-top: 15px;
    }
    .form-group label {
      width: 120px;
      font-weight: bold;
    }
    .form-group input,
    .form-group select {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .gender-options {
      display: flex;
      gap: 15px;
      margin-left: 0px;
      margin-top: 0;
    }
    .navbar {
      position: absolute;
      top: 20px;
      left: 20px;
      display: flex;
      gap: 10px;
      font-size: 16px;
    }
    .navbar a {
      text-decoration: none;
      color: #d32f2f;
      font-weight: bold;
      padding: 8px 12px;
      border: 2px solid #d32f2f;
      border-radius: 4px;
      transition: background-color 0.3s, color 0.3s;
    }
    .navbar a:hover {
      background-color: #d32f2f;
      color: white;
    }
    button {
      margin-top: 20px;
      padding: 10px;
      width: 100%;
      background-color: #1976d2;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background-color: #0d47a1;
    }
    .toggle-link {
      text-align: center;
      margin-top: 15px;
      font-size: 0.9em;
    }
    .toggle-link a {
      color: #1976d2;
      text-decoration: none;
      cursor: pointer;
    }
    .message {
      text-align: center;
      margin-top: 10px;
      font-size: 0.9em;
      color: #d32f2f;
    }

    /* User Panel */
    #userPanel {
      position: fixed;
      top: 0;
      right: -300px;
      width: 300px;
      height: 100%;
      background: #fff;
      box-shadow: -2px 0 8px rgba(0,0,0,0.2);
      padding: 20px;
      transition: right 0.3s ease;
      z-index: 999;
    }
    #userPanel h3 {
      color: #d32f2f;
      margin-bottom: 20px;
    }
    #userPanel p {
      margin: 10px 0;
      font-size: 16px;
    }
    #userPanel form {
      position: absolute;
      bottom: 20px;
      width: 100%;
    }
    #userPanel button[type="submit"] {
      width: 100%;
      padding: 10px;
      background: #555;
      color: #fff;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }
    #userPanel button[type="submit"]:hover {
      background: #333;
    }
    #closePanel {
      position: absolute;
      top: 10px;
      right: 10px;
      background: transparent;
      border: none;
      font-size: 24px;
      color: #d32f2f;
      cursor: pointer;
    }
    #closePanel:hover {
      color: #000;
    }
  </style>
</head>
<body>

<nav class="navbar">
  <a href="#" onclick="history.back(); return false;">Back</a>
  <a href="dashboard.php">Home</a>
  <?php if (isset($_SESSION['donor'])): ?>
    <button onclick="toggleUserPanel()" style="background:#d32f2f;color:white;border:none;padding:8px 12px;border-radius:4px;">User</button>
  <?php else: ?>
    <a href="log in or sign up (all).php">Login</a>
  <?php endif; ?>
</nav>

<?php if (isset($_SESSION['donor'])): ?>
<div id="userPanel">
  <button id="closePanel" onclick="closeUserPanel()">×</button>
  <h3>👤 Donor Info</h3>
  <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['donor']['name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['donor']['email']) ?></p>
  <p><strong>Phone:</strong> <?= htmlspecialchars($_SESSION['donor']['phone']) ?></p>
  <form method="POST" action="log in or sign up (all).php">
    <button type="submit" name="logout">Logout</button>
  </form>
</div>
<?php endif; ?>

<div class="container">
  <div class="message"><?= $message ?></div>

  <!-- Signup Form -->
  <div id="signupForm">
    <h2>Sign up</h2>
    <form method="POST">
      <div class="form-group"><label for="name">Name:</label><input type="text" name="name" required></div>
      <div class="form-group"><label for="blood_group">Blood Group:</label>
        <select name="blood_group" required>
          <option value="O+">O+</option>
          <option value="O-">O-</option>
          <option value="A+">A+</option>
          <option value="A-">A-</option>
          <option value="B+">B+</option>
          <option value="B-">B-</option>
          <option value="AB+">AB+</option>
          <option value="AB-">AB-</option>
        </select>
      </div>
      <div class="form-group"><label for="phone">Phone:</label><input type="tel" name="phone" required></div>
      <div class="form-group"><label for="email">Email:</label><input type="email" name="email" required></div>
      <div class="form-group"><label for="address">Address:</label><input type="text" name="address" required></div>
      <div class="form-group"><label for="password">Password:</label><input type="password" name="password" required></div>
      <div class="form-group"><label>Gender:</label>
        <div class="gender-options">
          <input type="radio" name="gender" value="Male" required> Male
          <input type="radio" name="gender" value="Female"> Female
          <input type="radio" name="gender" value="Other"> Other
        </div>
      </div>
      <button type="submit" name="signup">Sign Up</button>
    </form>
    <div class="toggle-link">
      Already have an account? <a onclick="toggleForm()">Login</a>
    </div>
  </div>

  <!-- Login Form -->
  <div id="loginForm" style="display: none;">
    <h2>Login</h2>
    <form method="POST">
      <div class="form-group"><label for="loginId">Phone or Email:</label><input type="text" name="loginId" required></div>
      <div class="form-group"><label for="loginPassword">Password:</label><input type="password" name="loginPassword" required></div>
      <button type="submit" name="login">Login</button>
    </form>
    <div class="toggle-link">
      Don't have an account? <a onclick="toggleForm()">Sign up</a>
    </div>
  </div>
</div>

<script>
  let isPanelOpen = false;

  function toggleForm() {
    const signup = document.getElementById('signupForm');
    const login = document.getElementById('loginForm');
    signup.style.display = signup.style.display === 'none' ? 'block' : 'none';
    login.style.display = login.style.display === 'none' ? 'block' : 'none';
  }

  function toggleUserPanel() {
    const panel = document.getElementById('userPanel');
    if (!isPanelOpen) {
      panel.style.right = '0px';
      isPanelOpen = true;
    } else {
      panel.style.right = '-300px';
      isPanelOpen = false;
    }
  }

  function closeUserPanel() {
    const panel = document.getElementById('userPanel');
    panel.style.right = '-300px';
    isPanelOpen = false;
  }
</script>
<script>
  let isPanelOpen = false;

  function toggleForm() {
    const signup = document.getElementById('signupForm');
    const login = document.getElementById('loginForm');
    signup.style.display = signup.style.display === 'none' ? 'block' : 'none';
    login.style.display = login.style.display === 'none' ? 'block' : 'none';
  }

  function toggleUserPanel() {
    const panel = document.getElementById('userPanel');
    if (!isPanelOpen) {
      panel.style.right = '0px';
      isPanelOpen = true;
    } else {
      panel.style.right = '-300px';
      isPanelOpen = false;
    }
  }

  function closeUserPanel() {
    const panel = document.getElementById('userPanel');
    panel.style.right = '-300px';
    isPanelOpen = false;
  }
</script>
</body>
</html>