<?php
session_start();
include 'db_connect.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["addAdmin"])) {
  $donorId = $_POST["donorId"];

  // Check if donor exists
  $check = $conn->prepare("SELECT * FROM donors WHERE id=?");
  $check->bind_param("i", $donorId);
  $check->execute();
  $donor = $check->get_result()->fetch_assoc();
  $check->close();

  if (!$donor) {
    $message = "❌ Donor not found.";
  } else {
    // Check if already admin
    $checkAdmin = $conn->prepare("SELECT * FROM admins WHERE donor_id=?");
    $checkAdmin->bind_param("i", $donorId);
    $checkAdmin->execute();
    $exists = $checkAdmin->get_result()->fetch_assoc();
    $checkAdmin->close();

    if ($exists) {
      $message = "❌ Already an admin.";
    } else {
      // Count current admins
      $count = $conn->query("SELECT COUNT(*) as total FROM admins")->fetch_assoc()['total'];
      $role = "admin " . ($count + 1);

      $insert = $conn->prepare("INSERT INTO admins (donor_id, role) VALUES (?, ?)");
      $insert->bind_param("is", $donorId, $role);
      $insert->execute();
      $insert->close();

      $message = "✅ Donor ID $donorId added as $role.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 40px;
    }
    .panel {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #d32f2f;
      margin-bottom: 20px;
    }
    .admin-info {
      background: #ffeaea;
      padding: 15px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 18px;
      color: #333;
      display: none;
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
    button, input[type="text"] {
      font-size: 16px;
    }
    #adminLoginBtn {
      display: block;
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      background: #1976d2;
      color: #fff;
    }
    #adminLoginBtn:hover {
      background: #0d47a1;
    }
    #logoutBtn {
      display: none;
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      background: #555;
      color: #fff;
    }
    #logoutBtn:hover {
      background: #333;
    }
    #adminControls {
      display: none;
    }
    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #444;
    }
    input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    #addAdminForm button {
      background: #388e3c;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    #addAdminForm button:hover {
      background: #2e7d32;
    }
    .message {
      margin-top: 20px;
      font-size: 16px;
      text-align: center;
      color: #d32f2f;
    }
  </style>
</head>
<body>

<nav class="navbar">
  <a href="#" onclick="history.back(); return false;">Back</a>
  <a href="deshboard.php">Home</a>
</nav>

<div class="panel">
  <h2>Admin Panel</h2>

  <button id="adminLoginBtn">Admin Login</button>
  <button id="logoutBtn">Logout</button>

  <div id="adminInfo" class="admin-info"></div>

  <div id="adminControls">
    <form id="addAdminForm" method="POST">
      <label for="donorId">Add Admin by Donor ID:</label>
      <input type="text" name="donorId" id="donorId" placeholder="Enter Donor ID" required>
      <button type="submit" name="addAdmin">Add Admin</button>
    </form>
    <div class="message"><?= $message ?? '' ?></div>
  </div>
</div>

<script>
  const loginBtn    = document.getElementById('adminLoginBtn');
  const logoutBtn   = document.getElementById('logoutBtn');
  const infoDiv     = document.getElementById('adminInfo');
  const controlsDiv = document.getElementById('adminControls');

  function render() {
    const role = sessionStorage.getItem('role');
    const name = sessionStorage.getItem('adminName');

    if (!role) {
      loginBtn.textContent = 'Admin Login';
      logoutBtn.style.display = 'none';
      infoDiv.style.display = 'none';
      controlsDiv.style.display = 'none';
    } else {
      loginBtn.textContent = 'Go to Dashboard';
      logoutBtn.style.display = 'block';
      infoDiv.style.display = 'block';
      infoDiv.innerHTML =
        `<strong>Name:</strong> ${name}<br>` +
        `<strong>Role:</strong> ${role}`;
      controlsDiv.style.display = role === 'superadmin' ? 'block' : 'none';
    }
  }

  loginBtn.addEventListener('click', () => {
    const role = sessionStorage.getItem('role');
    if (!role) {
      const entered = prompt('Enter Admin name/ID:');
      if (!entered) return;

      if (entered === 'Muheymenul') {
        sessionStorage.setItem('role', 'superadmin');
        sessionStorage.setItem('adminName', 'Muheymenul');
      } else {
        fetch('get_admins.php')
          .then(res => res.json())
          .then(admins => {
            const match = admins.find(a => a.name === entered || a.id === entered);
            if (match) {
              sessionStorage.setItem('role', match.role);
              sessionStorage.setItem('adminName', match.name);
              render();
            } else {
              alert('No such admin. Ask super-admin to add you.');
            }
          });
      }
    } else {
      window.location.href = 'admin_dashboard.html';
    }
  });

  logoutBtn.addEventListener('click', () => {
    sessionStorage.clear();
    render();
  });

  render();
</script>
</body>
</html>