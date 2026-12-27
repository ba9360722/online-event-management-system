<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT bookings.*, events.title, events.venue, events.event_date
                        FROM bookings
                        JOIN events ON bookings.event_id = events.id
                        WHERE bookings.user_id = ?
                        ORDER BY bookings.booking_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>My Bookings</h2>

    <?php if ($result->num_rows == 0) { ?>
        <p>You have no bookings yet.</p>
    <?php } else { ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>Event</th>
                <th>Venue</th>
                <th>Event Date</th>
                <th>Tickets</th>
                <th>Total</th>
                <th>Booked On</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['venue']; ?></td>
                <td><?php echo $row['event_date']; ?></td>
                <td><?php echo $row['tickets']; ?></td>
                <td>₹<?php echo $row['total_amount']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
                <td>
                    <a href="ticket.php?id=<?php echo $row['id']; ?>">View Ticket</a>
<br><br>
    <form method="POST" action="cancel_booking.php" onsubmit="return confirm('Cancel this booking?');">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <button type="submit">Cancel</button>
    </form>
</td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>

    <br>
    <a href="home.php">Back to Home</a>
</body>
</html>