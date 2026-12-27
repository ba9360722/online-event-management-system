<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT title FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    die("Event not found!");
}

// User indha event-ah book pannirukkaara?
$stmt = $conn->prepare("SELECT id FROM bookings WHERE user_id = ? AND event_id = ? LIMIT 1");
$stmt->bind_param("ii", $user_id, $event_id);
$stmt->execute();
$has_booked = $stmt->get_result()->num_rows > 0;

$message = "";

if ($has_booked && isset($_POST['submit_review'])) {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5) {
        $message = "Please select a rating from 1 to 5!";
    } else {
        $stmt = $conn->prepare("INSERT INTO reviews (user_id, event_id, rating, comment) VALUES (?, ?, ?, ?)
                                ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)");
        $stmt->bind_param("iiis", $user_id, $event_id, $rating, $comment);
        $stmt->execute();
        $message = "Thank you! Your review is saved.";
    }
}

// User-oda existing review
$stmt = $conn->prepare("SELECT rating, comment FROM reviews WHERE user_id = ? AND event_id = ?");
$stmt->bind_param("ii", $user_id, $event_id);
$stmt->execute();
$mine = $stmt->get_result()->fetch_assoc();

// Ella reviews
$stmt = $conn->prepare("SELECT reviews.*, users.name FROM reviews JOIN users ON reviews.user_id = users.id WHERE reviews.event_id = ? ORDER BY reviews.created_at DESC");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$reviews = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reviews</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Reviews: <?php echo htmlspecialchars($event['title']); ?></h2>

    <p><?php echo $message; ?></p>

    <?php if ($has_booked) { ?>
        <h3>Your Review</h3>
        <form method="POST">
            <select name="rating" required>
                <option value="">Select Rating</option>
                <?php for ($i = 5; $i >= 1; $i--) { ?>
                    <option value="<?php echo $i; ?>" <?php if ($mine && $mine['rating'] == $i) echo 'selected'; ?>>
                        <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?>
                    </option>
                <?php } ?>
            </select>
            <textarea name="comment" placeholder="Write your comment (optional)"><?php echo $mine ? htmlspecialchars($mine['comment']) : ''; ?></textarea>
            <button type="submit" name="submit_review">Submit Review</button>
        </form>
    <?php } else { ?>
        <p><i>Only users who booked this event can write a review.</i></p>
    <?php } ?>

    <h3>All Reviews</h3>

    <?php if ($reviews->num_rows == 0) { ?>
        <p>No reviews yet.</p>
    <?php } ?>

    <?php while ($r = $reviews->fetch_assoc()) { ?>
        <div style="background:white; padding:12px 16px; border-radius:8px; margin-bottom:10px; box-shadow:0 1px 4px rgba(0,0,0,0.1);">
            <b><?php echo htmlspecialchars($r['name']); ?></b>
            <span style="color:#f5a623;"><?php echo str_repeat("★", $r['rating']) . str_repeat("☆", 5 - $r['rating']); ?></span>
            <p style="margin:6px 0;"><?php echo htmlspecialchars($r['comment']); ?></p>
            <small style="color:#777;"><?php echo $r['created_at']; ?></small>
        </div>
    <?php } ?>

    <a href="events.php">Back to Events</a>
</body>
</html>