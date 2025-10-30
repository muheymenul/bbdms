<?php
session_start();
require 'db_connect.php';

if (!empty($_POST['units']) && is_array($_POST['units'])) {
    foreach ($_POST['units'] as $group => $newUnits) {
        $stmt = $conn->prepare("UPDATE blood_units SET units = ? WHERE blood_group = ?");
        $stmt->bind_param("is", $newUnits, $group);
        if (!$stmt->execute()) {
            echo "Error updating $group: " . $stmt->error;
        }
        $stmt->close();
    }

    $_SESSION['success'] = "Blood units updated successfully!";
}

header("Location: available html.php");
exit;