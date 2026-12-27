<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['clear'])) {
    $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
}

$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 50");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
while ($n = $result->fetch_assoc()) {
    $items[] = $n;
}

// Paathaachu nu mark pannrom (list edutha apram)
$stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0");
$stmt->bind_param("i", $user_id);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>🔔 Notifications</h2>

    <?php if (count($items) == 0) { ?>
        <p>No notifications yet.</p>
    <?php } ?>

    <?php foreach ($items as $n) { ?>
        <div class="notif <?php echo $n['is_read'] ? '' : 'unread'; ?>">
            <?php echo htmlspecialchars($n['message']); ?>
            <?php if (!empty($n['link'])) { ?>
                <a href="<?php echo htmlspecialchars($n['link']); ?>">View</a>
            <?php } ?>
            <br><small><?php echo $n['created_at']; ?></small>
        </div>
    <?php } ?>

    <?php if (count($items) > 0) { ?>
        <form method="POST" onsubmit="return confirm('Clear all notifications?');">
            <button type="submit" name="clear" style="background:#dc3545;">Clear All</button>
        </form>
        <br>
    <?php } ?>

    <a href="home.php">Back to Home</a>
</body>
</html>