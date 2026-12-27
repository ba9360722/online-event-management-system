<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM events WHERE created_by = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Events</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>My Events</h2>

    <p><a href="add_event.php" class="btn btn-success">+ Add New Event</a></p>

    <?php if ($result->num_rows == 0) { ?>
        <p>You have not added any events yet.</p>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

            <?php if (!empty($row['image'])) { ?>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" style="max-width:100%; max-height:200px; border-radius:8px;">
            <?php } ?>

            <h3><?php echo htmlspecialchars($row['title']); ?></h3>

            <p>
                <?php if ($row['status'] == 'pending') { ?>
                    <span class="badge badge-pending">⏳ Pending approval</span>
                <?php } elseif ($row['status'] == 'approved') { ?>
                    <span class="badge badge-approved">✅ Approved</span>
                <?php } else { ?>
                    <span class="badge badge-rejected">❌ Rejected</span>
                <?php } ?>
            </p>

            <?php if ($row['status'] == 'rejected' && !empty($row['rejection_reason'])) { ?>
                <div class="reason-box">
                    <b>Reason:</b> <?php echo htmlspecialchars($row['rejection_reason']); ?>
                </div>
            <?php } ?>

            <p><b>Category:</b> <?php echo htmlspecialchars($row['category']); ?></p>
            <p><b>Venue:</b> <?php echo htmlspecialchars($row['venue']); ?></p>
            <p><b>Date:</b> <?php echo $row['event_date']; ?></p>
            <p><b>Price:</b> ₹<?php echo $row['price']; ?> | <b>Seats:</b> <?php echo $row['total_seats']; ?></p>
        </div>
    <?php } ?>

    <a href="home.php">Back to Home</a>
</body>
</html>