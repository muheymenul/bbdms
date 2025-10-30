<?php
// view_donations.php
session_start();
if (empty($_SESSION['isAdmin'])) {
    header("Location: update_blood.php");
    exit;
}
require 'db_connect.php';

$date = $_GET['date'] ?? date('Y-m-d');

$stmt = $conn->prepare("
  SELECT name, blood_group, phone, email, gender, donation_date
  FROM donations
  WHERE DATE(donation_date) = ?
  ORDER BY donation_date DESC
");
$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donation Record</title>
</head>
<body>
  <h2>Donations on <?= htmlspecialchars($date) ?></h2>
  <form method="GET">
    <label>তারিখ:</label>
    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
    <button type="submit">Filter</button>
  </form>
  <table border="1" cellpadding="8">
    <tr>
      <th>Name</th>
      <th>Blood Group</th>
      <th>Phone</th>
      <th>Gender</th>
      <th>Donation Date</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['blood_group']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['gender']) ?></td>
        <td><?= htmlspecialchars($row['donation_date']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
<?php $stmt->close(); ?>