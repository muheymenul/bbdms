<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BBDMS Dashboard</title>

  <style>
    /*======== Base Styles ========*/
    body {
      background-image: url("bbdms/banner211.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      margin: 0;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #df0f31;
      padding: 20px 40px;
    }

    .logo a {
      font-size: 40px;
      font-weight: bold;
      color: #ffffff;
      text-decoration: none;
    }

    /* Hamburger (hidden on desktop) */
    .hamburger {
      display: none;
      background: transparent;
      border: none;
      font-size: 28px;
      color: #fff;
      cursor: pointer;
    }

    .navbar {
      display: flex;
      align-items: center;
      gap: 30px;
    }

    .navbar a,
    .navbar button {
      font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
      text-decoration: none;
      color: #ffffff;
      font-size: 18px;
      padding: 8px 12px;
      background: none;
      border: none;
      cursor: pointer;
    }

    .navbar a:hover,
    .navbar button:hover {
      border-radius: 8px;
      background-color: #831313;
      color: #fffafb;
      transform: translateY(-4px);
    }

    .main-content {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 70vh;
    }

    .donate-btn {
      padding: 20px 40px;
      font-size: 24px;
      background-color: #dc3545;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .donate-btn:hover {
      background-color: #a71d2a;
    }

    /*======== User Panel ========*/
    #userPanel {
      position: fixed;
      top: 0;
      right: -400px;
      width: 300px;
      height: 95%;
      background: #fff;
      box-shadow: -2px 0 8px rgba(0,0,0,0.2);
      padding: 20px;
      transition: right 0.3s ease;
      z-index: 999;
    }

    #userPanel.open {
      right: 0;
    }

    .panel-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    #userPanel h3 {
      color: #d32f2f;
      margin: 0;
    }

    #userPanel p {
      margin: 10px 0;
      font-size: 16px;
    }

    /* Close-button styles */
    #closePanel {
      background: transparent;
      border: none;
      padding: 0;
      font-size: 24px;
      color: #d32f2f;
      cursor: pointer;
      line-height: 1;
    }

    #closePanel:hover {
      color: #000;
    }

    /* Logout-button styles */
    .logout-form {
      position: absolute;
      bottom: 20px;
      width: 100%;
    }

    .logout-form button {
      width: 40%;
      padding: 20px;
      background: #555;
      color: #fff;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    .logout-form button:hover {
      background: #333;
    }

    /*======== Responsive ========*/
    @media (max-width: 768px) {
      .hamburger {
        display: block;
      }

      .navbar {
        display: none;
        flex-direction: column;
        gap: 0.5em;
        background-color: #df0f31;
        width: 100%;
        padding: 0.5em 0;
      }

      .navbar.open {
        display: flex;
      }

      .header {
        flex-direction: column;
        align-items: flex-start;
      }

      .navbar a,
      .navbar button {
        font-size: 16px;
        padding: 0.5em 1em;
      }

      .main-content {
        padding: 1em;
        min-height: 60vh;
      }

      .donate-btn {
        font-size: 1.5em;
        padding: 1em 2em;
      }

      /* make panel full-width on mobile */
      #userPanel {
        width: 100%;
        right: -100%;
      }

      #userPanel.open {
        right: 0;
      }
    }
  </style>

</head>
<body>

  <!-- Header -->
  <header class="header">
    <div class="logo">
      <a href="index.html">BBDMS</a>
    </div>

    <!-- Mobile Hamburger -->
    <button id="hamburgerBtn" class="hamburger">&#9776;</button>

    <!-- Navbar -->
    <nav class="navbar">
      <a href="deshboard.php">Home</a>
      <a href="available html.php">Available Blood</a>
      <a href="search donor (All).php">Search Donor</a>
      <a href="admin.php">Admin</a>
      <?php if (isset($_SESSION['donor'])): ?>
        <button onclick="toggleUserPanel()">User</button>
      <?php else: ?>
        <a href="log in or sign up (all).php">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Main Content -->
  <main class="main-content">
    <button onclick="goTo('donate blood.php')" class="donate-btn">
      Donate Blood
    </button>
  </main>

  <!-- User Panel -->
  <?php if (isset($_SESSION['donor'])): ?>
  <div id="userPanel">
    <div class="panel-header">
      <h3>👤 Donor Info</h3>
      <button id="closePanel">×</button>
    </div>
    <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['donor']['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['donor']['email']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($_SESSION['donor']['phone']) ?></p>

    <form method="POST" action="log in or sign up (all).php" class="logout-form">
      <button type="submit" name="logout">Logout</button>
    </form>
  </div>
  <?php endif; ?>

  <!-- Scripts -->
  <script>
    // navigation
    document.getElementById('hamburgerBtn')
      .addEventListener('click', () => {
        document.querySelector('.navbar').classList.toggle('open');
      });

    // page redirect helper
    function goTo(page) {
      window.location.href = page;
    }

    // user-panel toggles
    function toggleUserPanel() {
      document.getElementById('userPanel').classList.toggle('open');
    }
    document.getElementById('closePanel')
      .addEventListener('click', toggleUserPanel);
  </script>

</body>
</html>