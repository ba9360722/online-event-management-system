<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    // Mudhalla andha event-oda bookings delete
    $stmt = $conn->prepare("DELETE FROM bookings WHERE event_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Apram event delete
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: events.php");
exit();
?>