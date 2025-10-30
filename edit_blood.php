<?php
// edit_blood.php
session_start();

// 🔐 শুধু সুপার অ্যাডমিনই এই পেজে ঢুকতে পারবে


require 'db_connect.php';

// 🩸 ব্লাড ইউনিট ডেটা ডাটাবেস থেকে নিয়ে আসা
$res = $conn->query("SELECT blood_group, units FROM blood_units");
$unitsData = [];
while ($r = $res->fetch_assoc()) {
    $unitsData[$r['blood_group']] = $r['units'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blood Unit Edit</title>
<style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 40px;
    }

    .form-container {
      max-width: 600px;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin: auto;
    }

    h2 {
      text-align: center;
      color: #d32f2f;
      margin-bottom: 20px;
    }

    .form-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .form-row label {
      flex: 1;
      font-weight: bold;
      color: #333;
    }

    .form-row input[type="number"] {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
      text-align: right;
    }

    button {
      margin-top: 20px;
      padding: 10px;
      width: 100%;
      background-color: #d32f2f;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: #b71c1c;
    }

    .success {
      color: green;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Edit Blood Units</h2>
    <form id="bloodEditForm" action="update_blood.php" method="POST">
      <!-- Left: Blood Group | Right: Editable Unit -->
      <div class="form-row">
        <label for="Aplus">A+</label>
        <input type="number" id="Aplus" name="units[A+]" value="12" min="0" required>
      </div>

      <div class="form-row">
        <label for="Aminus">A-</label>
        <input type="number" id="Aminus" name="units[A-]" value="5" min="0" required>
      </div>

      <div class="form-row">
        <label for="Bplus">B+</label>
        <input type="number" id="Bplus" name="units[B+]" value="8" min="0" required>
      </div>

      <div class="form-row">
        <label for="Bminus">B-</label>
        <input type="number" id="Bminus" name="units[B-]" value="3" min="0" required>
      </div>

      <div class="form-row">
        <label for="ABplus">AB+</label>
        <input type="number" id="ABplus" name="units[AB+]" value="4" min="0" required>
      </div>

      <div class="form-row">
        <label for="ABminus">AB-</label>
        <input type="number" id="ABminus" name="units[AB-]" value="1" min="0" required>
      </div>

      <div class="form-row">
        <label for="Oplus">O+</label>
        <input type="number" id="Oplus" name="units[O+]" value="15" min="0" required>
      </div>

      <div class="form-row">
        <label for="Ominus">O-</label>
        <input type="number" id="Ominus" name="units[O-]" value="7" min="0" required>
      </div>

      <button type="submit">Save Changes</button>
    </form>
    <div id="message" class="success"></div>
  </div>

  <script>
    // Optional: Client-side confirmation
    document.getElementById('bloodEditForm').addEventListener('submit', function(e) {
      document.getElementById('message').textContent = "Submitting changes...";
    });
  </script>
</body>
</html>



<!--
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Blood Units</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 40px;
    }

    .form-container {
      max-width: 600px;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin: auto;
    }

    h2 {
      text-align: center;
      color: #d32f2f;
      margin-bottom: 20px;
    }

    .form-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .form-row label {
      flex: 1;
      font-weight: bold;
      color: #333;
    }

    .form-row input[type="number"] {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
      text-align: right;
    }

    button {
      margin-top: 20px;
      padding: 10px;
      width: 100%;
      background-color: #d32f2f;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: #b71c1c;
    }

    .success {
      color: green;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Edit Blood Units</h2>
    <form id="bloodEditForm" action="update_blood.php" method="POST">
      <!- Left: Blood Group | Right: Editable Unit ->
      <div class="form-row">
        <label for="Aplus">A+</label>
        <input type="number" id="Aplus" name="units[A+]" value="12" min="0" required>
      </div>

      <div class="form-row">
        <label for="Aminus">A-</label>
        <input type="number" id="Aminus" name="units[A-]" value="5" min="0" required>
      </div>

      <div class="form-row">
        <label for="Bplus">B+</label>
        <input type="number" id="Bplus" name="units[B+]" value="8" min="0" required>
      </div>

      <div class="form-row">
        <label for="Bminus">B-</label>
        <input type="number" id="Bminus" name="units[B-]" value="3" min="0" required>
      </div>

      <div class="form-row">
        <label for="ABplus">AB+</label>
        <input type="number" id="ABplus" name="units[AB+]" value="4" min="0" required>
      </div>

      <div class="form-row">
        <label for="ABminus">AB-</label>
        <input type="number" id="ABminus" name="units[AB-]" value="1" min="0" required>
      </div>

      <div class="form-row">
        <label for="Oplus">O+</label>
        <input type="number" id="Oplus" name="units[O+]" value="15" min="0" required>
      </div>

      <div class="form-row">
        <label for="Ominus">O-</label>
        <input type="number" id="Ominus" name="units[O-]" value="7" min="0" required>
      </div>

      <button type="submit">Save Changes</button>
    </form>
    <div id="message" class="success"></div>
  </div>

  <script>
    // Optional: Client-side confirmation
    document.getElementById('bloodEditForm').addEventListener('submit', function(e) {
      document.getElementById('message').textContent = "Submitting changes...";
    });
  </script>

</body>
</html>
-->