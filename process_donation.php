<?php
// process_donation.php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['name'];
    $b_g    = $_POST['b_g'];
    $phone  = $_POST['phone'];
    $gender = $_POST['gender'];

    // donations টেবিলে ইনসার্ট
    $stmt = $conn->prepare("
      INSERT INTO donations (name, blood_group, phone, gender)
      VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssss", $name, $b_g, $phone, $gender);
    $stmt->execute();
    $stmt->close();

    // unit +1 করার লজিক (optional)
    $upd = $conn->prepare("
      UPDATE blood_units SET units = units + 1 WHERE blood_group = ?
    ");
    $upd->bind_param("s", $b_g);
    $upd->execute();
    $upd->close();

    header("Location: available.php");
    exit;
}