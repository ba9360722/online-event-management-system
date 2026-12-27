<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT event_id, tickets FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();

    if ($booking) {
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE events SET total_seats = total_seats + ? WHERE id = ?");
        $stmt->bind_param("ii", $booking['tickets'], $booking['event_id']);
        $stmt->execute();
    }
}

header("Location: my_bookings.php");
exit();
?>