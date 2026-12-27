<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    $stmt = $conn->prepare("UPDATE events SET is_featured = 1 - is_featured WHERE id = ? AND status = 'approved'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: events.php");
exit();
?>