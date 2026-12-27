<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT events.* FROM wishlist
                        JOIN events ON wishlist.event_id = events.id
                        WHERE wishlist.user_id = ? AND events.status = 'approved'
                        ORDER BY wishlist.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>❤️ My Wishlist</h2>

    <?php if ($result->num_rows == 0) { ?>
        <p>Your wishlist is empty. Click the 🤍 on any event to save it here.</p>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

            <?php if (!empty($row['image'])) { ?>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" style="max-width:100%; max-height:250px; border-radius:8px;">
            <?php } ?>

            <div class="card-top">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <form method="POST" action="toggle_wishlist.php" class="heart-form">
                    <input type="hidden" name="event_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="back" value="wishlist">
                    <button type="submit" class="heart-btn" title="Remove from wishlist">❤️</button>
                </form>
            </div>

            <p><b>Venue:</b> <?php echo htmlspecialchars($row['venue']); ?></p>
            <p><b>Date:</b> <?php echo $row['event_date']; ?></p>
            <p><b>Price:</b> ₹<?php echo $row['price']; ?></p>
            <p><b>Seats:</b> <?php echo $row['total_seats']; ?></p>

            <?php if ($row['event_date'] < $today) { ?>
                <b>Event ended</b>
            <?php } elseif ($row['total_seats'] > 0) { ?>
                <a href="book.php?id=<?php echo $row['id']; ?>">Book Now</a>
            <?php } else { ?>
                <b>Sold Out</b>
            <?php } ?>
        </div>
    <?php } ?>

    <a href="events.php">Back to Events</a> |
    <a href="home.php">Back to Home</a>
</body>
</html>