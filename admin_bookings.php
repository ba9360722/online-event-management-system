<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$from = isset($_GET['from']) ? $_GET['from'] : "";
$to = isset($_GET['to']) ? $_GET['to'] : "";

// Date format sariya irukka nu check
if ($from != "" && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $from = "";
}
if ($to != "" && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $to = "";
}

$like = "%" . $search . "%";

$joins = "FROM bookings
          JOIN users ON bookings.user_id = users.id
          JOIN events ON bookings.event_id = events.id";

$where = " WHERE (users.name LIKE ? OR users.email LIKE ? OR events.title LIKE ?)";
$types = "sss";
$params = [$like, $like, $like];

if ($from != "") {
    $where .= " AND DATE(bookings.booking_date) >= ?";
    $types .= "s";
    $params[] = $from;
}
if ($to != "") {
    $where .= " AND DATE(bookings.booking_date) <= ?";
    $types .= "s";
    $params[] = $to;
}

// Total bookings and revenue (filter-ku match-ah)
$stmt = $conn->prepare("SELECT COUNT(*) AS total_bookings, COALESCE(SUM(bookings.total_amount),0) AS revenue " . $joins . $where);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$summary = $stmt->get_result()->fetch_assoc();

$total = (int)$summary['total_bookings'];
$total_pages = max(1, (int)ceil($total / $per_page));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;

// Indha page-ku bookings
$types2 = $types . "ii";
$params2 = $params;
$params2[] = $per_page;
$params2[] = $offset;

$stmt = $conn->prepare("SELECT bookings.*, users.name AS user_name, users.email, events.title " . $joins . $where . " ORDER BY bookings.booking_date DESC LIMIT ? OFFSET ?");
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$result = $stmt->get_result();

function page_link($p, $search, $from, $to) {
    return "admin_bookings.php?" . http_build_query(['search' => $search, 'from' => $from, 'to' => $to, 'page' => $p]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Bookings</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Admin: All Bookings</h2>

    <p><a href="export_bookings.php" class="btn">⬇ Download CSV (all bookings)</a></p>

    <form method="GET" class="filter-row">
        <input type="text" name="search" placeholder="Search name, email or event" value="<?php echo htmlspecialchars($search); ?>">
        <label>From <input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>"></label>
        <label>To <input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>"></label>
        <button type="submit">Filter</button>
        <a href="admin_bookings.php" class="btn btn-outline">Reset</a>
    </form>

    <section class="stats">
        <div class="stat-card"><div class="num"><?php echo $total; ?></div><div class="label">Bookings (this filter)</div></div>
        <div class="stat-card"><div class="num">₹<?php echo number_format($summary['revenue']); ?></div><div class="label">Revenue (this filter)</div></div>
    </section>

    <?php if ($total == 0) { ?>
        <p>No bookings found.</p>
    <?php } else { ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Event</th>
                <th>Tickets</th>
                <th>Amount</th>
                <th>Booked On</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo $row['tickets']; ?></td>
                <td>₹<?php echo $row['total_amount']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>

    <?php if ($total_pages > 1) { ?>
        <div class="pagination">
            <?php if ($page > 1) { ?>
                <a href="<?php echo page_link($page - 1, $search, $from, $to); ?>">« Prev</a>
            <?php } else { ?>
                <span class="disabled">« Prev</span>
            <?php } ?>

            <?php for ($p = 1; $p <= $total_pages; $p++) { ?>
                <?php if ($p == $page) { ?>
                    <span class="current"><?php echo $p; ?></span>
                <?php } else { ?>
                    <a href="<?php echo page_link($p, $search, $from, $to); ?>"><?php echo $p; ?></a>
                <?php } ?>
            <?php } ?>

            <?php if ($page < $total_pages) { ?>
                <a href="<?php echo page_link($page + 1, $search, $from, $to); ?>">Next »</a>
            <?php } else { ?>
                <span class="disabled">Next »</span>
            <?php } ?>
        </div>
        <p style="text-align:center; color:#777;">Page <?php echo $page; ?> of <?php echo $total_pages; ?></p>
    <?php } ?>

    <br>
    <a href="home.php">Back to Home</a>
</body>
</html>