<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$is_admin = ($_SESSION['role'] == 'admin');
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$unread = $stmt->get_result()->fetch_assoc()['c'];

if ($is_admin) {
    $total_events = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM events"))['c'];
    $total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='user'"))['c'];
    $total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings"))['c'];
    $revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount),0) AS s FROM bookings"))['s'];
    $pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM events WHERE status='pending'"))['c'];

    $chart = mysqli_query($conn, "SELECT events.title, COALESCE(SUM(bookings.tickets),0) AS sold
                                  FROM events
                                  LEFT JOIN bookings ON bookings.event_id = events.id
                                  GROUP BY events.id
                                  ORDER BY sold DESC
                                  LIMIT 5");
    $chart_rows = [];
    $max_sold = 0;
    while ($r = mysqli_fetch_assoc($chart)) {
        $chart_rows[] = $r;
        if ($r['sold'] > $max_sold) {
            $max_sold = $r['sold'];
        }
    }
} else {
    $upcoming = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM events WHERE status='approved' AND event_date >= CURDATE()"))['c'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM bookings WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $my_bookings = $stmt->get_result()->fetch_assoc()['c'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>

    <section class="hero">
        <p style="font-size:18px; font-weight:bold; margin-bottom:10px;">🎉 EventHub</p>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
        <p>Logged in as <b><?php echo $_SESSION['role']; ?></b></p>
    </section>

    <section class="actions" style="margin-bottom:25px;">
        <a href="events.php" class="btn">View Events</a>
        <a href="add_event.php" class="btn btn-success">+ Add Event</a>
        <a href="my_events.php" class="btn btn-outline">My Events</a>
        <a href="my_bookings.php" class="btn btn-outline">My Bookings</a>
        <a href="wishlist.php" class="btn btn-outline">Wishlist</a>
        <a href="notifications.php" class="btn btn-outline">🔔 Notifications<?php if ($unread > 0) { ?><span class="count-badge"><?php echo $unread; ?></span><?php } ?></a>
        <a href="profile.php" class="btn btn-outline">My Profile</a>
        <a href="change_password.php" class="btn btn-outline">Change Password</a>
        <?php if ($is_admin) { ?>
            <a href="admin_bookings.php" class="btn btn-outline">All Bookings</a>
            <a href="pending_events.php" class="btn btn-outline">Pending Events<?php if ($pending_count > 0) { ?><span class="count-badge"><?php echo $pending_count; ?></span><?php } ?></a>
            <a href="manage_users.php" class="btn btn-outline">Manage Users</a>
        <?php } ?>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </section>

    <section class="stats">
        <?php if ($is_admin) { ?>
            <div class="stat-card"><div class="num"><?php echo $total_events; ?></div><div class="label">Total Events</div></div>
            <div class="stat-card"><div class="num"><?php echo $total_users; ?></div><div class="label">Registered Users</div></div>
            <div class="stat-card"><div class="num"><?php echo $total_bookings; ?></div><div class="label">Total Bookings</div></div>
            <div class="stat-card"><div class="num">₹<?php echo number_format($revenue); ?></div><div class="label">Total Revenue</div></div>
        <?php } else { ?>
            <div class="stat-card"><div class="num"><?php echo $upcoming; ?></div><div class="label">Upcoming Events</div></div>
            <div class="stat-card"><div class="num"><?php echo $my_bookings; ?></div><div class="label">My Bookings</div></div>
        <?php } ?>
    </section>

    <?php if ($is_admin) { ?>
        <section class="chart-box">
            <h3>Top Events by Tickets Sold</h3>

            <?php if (count($chart_rows) == 0) { ?>
                <p>No events yet.</p>
            <?php } ?>

            <?php foreach ($chart_rows as $row) {
                $percent = ($max_sold > 0) ? round(($row['sold'] / $max_sold) * 100) : 0;
            ?>
                <div class="bar-row">
                    <div class="bar-label" title="<?php echo htmlspecialchars($row['title']); ?>"><?php echo htmlspecialchars($row['title']); ?></div>
                    <div class="bar-track"><div class="bar-fill" style="width: <?php echo $percent; ?>%;"></div></div>
                    <div class="bar-value"><?php echo $row['sold']; ?></div>
                </div>
            <?php } ?>
        </section>
    <?php } ?>

</body>
</html>