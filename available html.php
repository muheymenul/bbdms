<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Available Blood Units</title>
  <style>
    /* Base resets */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      margin-top: 20px;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #ffffff;
      color: #000000;
      padding: 20px;
    }

    .container {
      max-width: 960px;
      margin: 0 auto;
    }

    h1 {
      text-align: center;
      margin-bottom: 24px;
      color: #2c3e50;
    }

    /* Grid layout */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
      gap: 16px;
    }

    /* Card styling */
    .card {
      background-color: #e21f11;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
      padding: 16px;
      text-align: center;
      transition: transform 0.2s, background-color 0.2s;
    }

    .card:hover {
      transform: translateY(-4px);
      background-color: #b8362d;
    }

    .card .group {
      font-size: 2rem;
      margin-bottom: 10px;
      color: #ececec;
      font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }

    .card .units {
      font-size: 2rem;
      font-weight: bold;
      color: #000000;
      font-family: Cambria;
    }
  </style>
</head>
<body>
  <main class="container">
    <h1>Available Blood Units</h1>
    <section id="blood-grid" class="grid">
       // Cards are injected here by script
    </section>
  </main>

  <script>
    // Sample data: replace with AJAX/fetch call to your backend later
    const bloodData = {
      "A+": 12,
      "A-": 5,
      "B+": 8,
      "B-": 3,
      "AB+": 4,
      "AB-": 1,
      "O+": 15,
      "O-": 7
    };

    // Reference to the grid container
    const grid = document.getElementById('blood-grid');

    // Dynamically create a card for each blood group
    function renderBloodAvailability(data) {
      grid.innerHTML = '';  // Clear any existing cards

      Object.entries(data).forEach(([group, units]) => {
        const card = document.createElement('div');
        card.className = 'card';

        card.innerHTML = `
          <div class="group">${group}</div>
          <div class="units">${units} U</div>
        `;

        grid.appendChild(card);
      });
    }

    // Initial render
    renderBloodAvailability(bloodData);

    // For future admin updates, you might expose a function like:
    // function updateAvailability(group, newUnits) { ... }
  </script>
</body>
</html> -->


<?php
// available html.php
session_start();
require 'db_connect.php';

// ডাটাবেস থেকে ব্লাড ইউনিট নিয়ে আসা
$sql    = "SELECT blood_group, units FROM blood_units";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Available Blood Units</title>
  <style>
    /* Base resets */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      margin-top: 20px;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #ffffff;
      color: #000000;
      padding: 10px;
    }

    .container {
      max-width: 960px;
      margin: 0 auto;
    }

    h1 {
      text-align: center;
      margin-bottom: 24px;
      color: #2c3e50;
    }

    .edit-link {
      display: block;
      text-align: center;
      margin-bottom: 20px;
    }

    .edit-link a {
      background-color: #2c3e50;
      color: #fff;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
    }

    .edit-link a:hover {
      background-color: #1a252f;
    }

    /* Grid layout */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
      gap: 16px;
    }

    .navbar {
  position: absolute;
  top: -20px;
  left: 20px;
  display: flex;
  gap: 10px;
  background-color: transparent;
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


    /* Card styling */
    .card {
      background-color: #e21f11;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
      padding: 16px;
      text-align: center;
      transition: transform 0.2s, background-color 0.2s;
    }

    .card:hover {
      transform: translateY(-4px);
      background-color: #b8362d;
    }

    .card .group {
      font-size: 2rem;
      margin-bottom: 10px;
      color: #ececec;
      font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }

    .card .units {
      font-size: 2rem;
      font-weight: bold;
      color: #000000;
      font-family: Cambria;
    }
  </style>
</head>
<body>
  <nav class="navbar">
  <a href="#" onclick="history.back(); return false;">Back</a>
  <a href="deshboard.php">Home</a>
</nav>

  <main class="container">
    <h1>Available Blood Units</h1>

    <?php if (!empty($_SESSION['isSuperAdmin'])): ?>
      <!-- অ্যাডমিন হলে এডিট লিঙ্ক দেখাবে -->
      <div class="edit-link">
        <a href="edit_blood.php">Edit  unit</a> <!-- এখানে edit_blood.php লোড হবে -->
      </div>
    <?php endif; ?>

    <section class="grid">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
          <div class="group"><?= htmlspecialchars($row['blood_group']) ?></div>
          <div class="units"><?= htmlspecialchars($row['units']) ?> U</div>
        </div>
      <?php endwhile; ?>
    </section>
  </main>
</body>
</html>