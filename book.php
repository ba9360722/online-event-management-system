<?php
session_start();
include 'config/db.php';
include 'config/notify.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event || $event['status'] != 'approved') {
    die("Event not found!");
}

if ($event['event_date'] < date('Y-m-d')) {
    die("This event has already ended!");
}

$message = "";

if (isset($_POST['book'])) {
    $tickets = (int)$_POST['tickets'];

    if ($tickets < 1) {
        $message = "Enter a valid number of tickets!";
    } elseif ($tickets > $event['total_seats']) {
        $message = "Not enough seats available!";
    } else {
        $total = $tickets * $event['price'];
        $user_id = $_SESSION['user_id'];

        $stmt = $conn->prepare("INSERT INTO bookings (user_id, event_id, tickets, total_amount) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $user_id, $event_id, $tickets, $total);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE events SET total_seats = total_seats - ? WHERE id = ?");
        $stmt->bind_param("ii", $tickets, $event_id);
        $stmt->execute();

        $event['total_seats'] -= $tickets;
        $message = "Booking successful! Total amount: ₹" . $total;

        add_notification($conn, $user_id, 'Booking confirmed: ' . $tickets . ' ticket(s) for "' . $event['title'] . '". Total Rs. ' . $total . '.', 'my_bookings.php');
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Event</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Book: <?php echo htmlspecialchars($event['title']); ?></h2>
    <p><b>Venue:</b> <?php echo htmlspecialchars($event['venue']); ?></p>
    <p><b>Date:</b> <?php echo $event['event_date']; ?></p>
    <p><b>Price per ticket:</b> ₹<?php echo $event['price']; ?></p>
    <p><b>Seats available:</b> <?php echo $event['total_seats']; ?></p>

    <p><?php echo $message; ?></p>

    <form method="POST">
        <input type="number" name="tickets" placeholder="Number of tickets" min="1" required><br><br>
        <button type="submit" name="book">Confirm Booking</button>
    </form>

    <br>
    <a href="events.php">Back to Events</a> |
    <a href="my_bookings.php">My Bookings</a>
</body>
</html>