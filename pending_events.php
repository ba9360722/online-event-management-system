<?php
session_start();
include 'config/db.php';
include 'config/notify.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'], $_POST['action'])) {
    $id = (int)$_POST['id'];
    $reason = trim($_POST['reason'] ?? '');

    $stmt = $conn->prepare("SELECT title, created_by FROM events WHERE id = ? AND status = 'pending'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $ev = $stmt->get_result()->fetch_assoc();

    if (!$ev) {
        $message = "This event is already reviewed!";
    } elseif ($_POST['action'] == 'approve') {
        $stmt = $conn->prepare("UPDATE events SET status = 'approved', rejection_reason = NULL WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if (!empty($ev['created_by'])) {
            add_notification($conn, (int)$ev['created_by'], 'Good news! Your event "' . $ev['title'] . '" was approved and is now live.', 'events.php');
        }
        $message = "Event approved!";
    } elseif ($_POST['action'] == 'reject') {
        if ($reason == "") {
            $message = "Please type a reason to reject the event!";
        } else {
            $reason = mb_substr($reason, 0, 255);
            $stmt = $conn->prepare("UPDATE events SET status = 'rejected', rejection_reason = ? WHERE id = ?");
            $stmt->bind_param("si", $reason, $id);
            $stmt->execute();

            if (!empty($ev['created_by'])) {
                add_notification($conn, (int)$ev['created_by'], 'Your event "' . $ev['title'] . '" was rejected. Reason: ' . $reason, 'my_events.php');
            }
            $message = "Event rejected.";
        }
    }
}

$result = mysqli_query($conn, "SELECT events.*, users.name AS owner_name FROM events LEFT JOIN users ON events.created_by = users.id WHERE events.status = 'pending' ORDER BY events.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pending Events</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Pending Events (Waiting for Approval)</h2>

    <p><?php echo $message; ?></p>

    <?php if (mysqli_num_rows($result) == 0) { ?>
        <p>No pending events.</p>
    <?php } ?>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

            <?php if (!empty($row['image'])) { ?>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" style="max-width:100%; max-height:250px; border-radius:8px;">
            <?php } ?>

            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <p><b>Submitted by:</b> <?php echo htmlspecialchars($row['owner_name'] ?? 'Unknown'); ?></p>
            <p><b>Category:</b> <?php echo htmlspecialchars($row['category']); ?></p>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <p><b>Venue:</b> <?php echo htmlspecialchars($row['venue']); ?></p>
            <p><b>Date:</b> <?php echo $row['event_date']; ?></p>
            <p><b>Price:</b> ₹<?php echo $row['price']; ?></p>
            <p><b>Seats:</b> <?php echo $row['total_seats']; ?></p>

            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="text" name="reason" placeholder="Reason (needed only for reject)" maxlength="255">
                <div class="review-actions">
                    <button type="submit" name="action" value="approve" style="background:#28a745;">Approve</button>
                    <button type="submit" name="action" value="reject" style="background:#dc3545;">Reject</button>
                </div>
            </form>
        </div>
    <?php } ?>

    <a href="home.php">Back to Home</a>
</body>
</html>