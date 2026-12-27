<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] == 'admin');

$sql = "SELECT bookings.*, events.title, events.venue, events.event_date, users.name, users.email
        FROM bookings
        JOIN events ON bookings.event_id = events.id
        JOIN users ON bookings.user_id = users.id
        WHERE bookings.id = ?";

if (!$is_admin) {
    $sql .= " AND bookings.user_id = ?";
}

$stmt = $conn->prepare($sql);

if ($is_admin) {
    $stmt->bind_param("i", $id);
} else {
    $stmt->bind_param("ii", $id, $user_id);
}

$stmt->execute();
$t = $stmt->get_result()->fetch_assoc();

if (!$t) {
    die("Ticket not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ticket #<?php echo $t['id']; ?></title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
    <style>
        .ticket {
            background: white;
            max-width: 520px;
            margin: 20px auto;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        .ticket-head {
            background: #4a3aff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .ticket-head h2 {
            color: white;
            border: none;
            margin: 0 0 5px 0;
        }
        .ticket-body {
            padding: 20px 25px;
        }
        .ticket-body table {
            box-shadow: none;
        }
        .ticket-body td {
            border-bottom: 1px dashed #ddd;
        }
        .ticket-foot {
            text-align: center;
            padding: 15px;
            background: #f4f6fb;
            font-size: 13px;
            color: #777;
        }
        .ticket-actions {
            text-align: center;
            margin-top: 20px;
        }
        @media print {
            body { background: white; margin: 0; }
            .ticket-actions { display: none; }
            .ticket { box-shadow: none; border: 1px solid #333; }
        }
    </style>
</head>
<body>

    <div class="ticket">
        <div class="ticket-head">
            <h2>🎫 EventHub Ticket</h2>
            <div>Booking ID: #<?php echo $t['id']; ?></div>
        </div>

        <div class="ticket-body">
            <table>
                <tr><td><b>Event</b></td><td><?php echo htmlspecialchars($t['title']); ?></td></tr>
                <tr><td><b>Venue</b></td><td><?php echo htmlspecialchars($t['venue']); ?></td></tr>
                <tr><td><b>Event Date</b></td><td><?php echo $t['event_date']; ?></td></tr>
                <tr><td><b>Name</b></td><td><?php echo htmlspecialchars($t['name']); ?></td></tr>
                <tr><td><b>Email</b></td><td><?php echo htmlspecialchars($t['email']); ?></td></tr>
                <tr><td><b>Tickets</b></td><td><?php echo $t['tickets']; ?></td></tr>
                <tr><td><b>Total Paid</b></td><td>₹<?php echo $t['total_amount']; ?></td></tr>
                <tr><td><b>Booked On</b></td><td><?php echo $t['booking_date']; ?></td></tr>
            </table>
        </div>
        <div style="text-align:center; padding:0 0 20px 0;">
    <div id="qrcode" style="display:inline-block;"></div>
    <div style="font-size:12px; color:#777; margin-top:6px;">Scan to verify ticket</div>
</div>

        <div class="ticket-foot">Please show this ticket at the venue entrance.</div>
    </div>

    <div class="ticket-actions">
        <button onclick="window.print()">🖨️ Print Ticket</button>
        <br><br>
        <a href="my_bookings.php">Back to My Bookings</a>
    </div>
    <script src="qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: <?php echo json_encode("EventHub Ticket #" . $t['id'] . " | " . $t['title'] . " | " . $t['name'] . " | Tickets: " . $t['tickets']); ?>,
        width: 120,
        height: 120
    });
</script>

</body>
</html>