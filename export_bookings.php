<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Excel-la formula-va run aagaama thadukka
function safe($value) {
    $value = (string)$value;
    if ($value !== '' && strpos('=+-@', $value[0]) !== false) {
        return "'" . $value;
    }
    return $value;
}

$result = mysqli_query($conn, "SELECT bookings.id, users.name AS user_name, users.email, events.title, events.venue, events.event_date, bookings.tickets, bookings.total_amount, bookings.booking_date
                               FROM bookings
                               JOIN users ON bookings.user_id = users.id
                               JOIN events ON bookings.event_id = events.id
                               ORDER BY bookings.booking_date DESC");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="bookings_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // Excel-la correct-ah theriya

fputcsv($out, ['Booking ID', 'User Name', 'Email', 'Event', 'Venue', 'Event Date', 'Tickets', 'Amount', 'Booked On'], ',', '"', '');

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($out, [
        $row['id'],
        safe($row['user_name']),
        safe($row['email']),
        safe($row['title']),
        safe($row['venue']),
        $row['event_date'],
        $row['tickets'],
        $row['total_amount'],
        $row['booking_date']
    ], ',', '"', '');
}

fclose($out);
exit();
?>