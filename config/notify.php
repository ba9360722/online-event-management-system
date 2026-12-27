<?php
function add_notification($conn, $user_id, $message, $link = '') {
    $message = mb_substr($message, 0, 500);
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $message, $link);
    $stmt->execute();
}