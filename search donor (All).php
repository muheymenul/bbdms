<?php
session_start();
include 'db_connect.php';

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM donors WHERE blood_group LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%$search%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donor List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    .container {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #d32f2f;
    }
    input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      padding: 8px 16px;
      background-color: #1976d2;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      margin-bottom: 20px;
    }
    button:hover {
      background-color: #0d47a1;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    .navbar {
      margin-bottom: 20px;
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
  </style>
</head>
<body>

<nav class="navbar">
  <a href="#" onclick="history.back(); return false;">Back</a>
  <a href="deshboard.php">Home</a>
</nav>

<div class="container">
  <h2>Donor List</h2>
  <form method="GET">
    <input type="text" name="search" placeholder="Search by blood group (e.g. A+, B-, O+)" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
  </form>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Blood Group</th>
        <th>Phone</th>
        <th>Address</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['blood_group']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" style="text-align:center;">No donors found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>