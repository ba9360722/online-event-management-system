<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$back = (isset($_POST['back']) && $_POST['back'] == 'wishlist') ? 'wishlist.php' : 'events.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['event_id'])) {
    $user_id = $_SESSION['user_id'];
    $event_id = (int)$_POST['event_id'];

    $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND event_id = ?");
    $stmt->bind_param("ii", $user_id, $event_id);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;

    if ($exists) {
        // Already irukku, so remove
        $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND event_id = ?");
        $stmt->bind_param("ii", $user_id, $event_id);
        $stmt->execute();
    } else {
        // Approved event-ah mattum save pannalam
        $stmt = $conn->prepare("SELECT id FROM events WHERE id = ? AND status = 'approved'");
        $stmt->bind_param("i", $event_id);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $stmt = $conn->prepare("INSERT INTO wishlist (user_id, event_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $user_id, $event_id);
            $stmt->execute();
        }
    }
}

header("Location: " . $back);
exit();
?>