<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$categories = ['Music', 'Tech', 'Sports', 'Education', 'Cultural', 'Other'];

$sorts = [
    'date'       => 'event_date ASC',
    'price_low'  => 'price ASC, event_date ASC',
    'price_high' => 'price DESC, event_date ASC',
    'rating'     => 'avg_rating DESC, event_date ASC'
];
$sort = (isset($_GET['sort']) && isset($sorts[$_GET['sort']])) ? $_GET['sort'] : 'date';
$order_by = $sorts[$sort];

$per_page = 6;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$category = isset($_GET['category']) ? $_GET['category'] : "";
$like = "%" . $search . "%";

$date_filter = ($_SESSION['role'] == 'admin') ? "" : " AND event_date >= CURDATE()";

// Wishlist ids
$wish = [];
$w = $conn->prepare("SELECT event_id FROM wishlist WHERE user_id = ?");
$w->bind_param("i", $user_id);
$w->execute();
$wres = $w->get_result();
while ($wr = $wres->fetch_assoc()) {
    $wish[] = (int)$wr['event_id'];
}

// Filters
$where = "WHERE status = 'approved'" . $date_filter . " AND (title LIKE ? OR venue LIKE ?)";
$types = "ss";
$params = [$like, $like];

if ($category != "") {
    $where .= " AND category = ?";
    $types .= "s";
    $params[] = $category;
}

// Total events count
$cstmt = $conn->prepare("SELECT COUNT(*) AS c FROM events " . $where);
$cstmt->bind_param($types, ...$params);
$cstmt->execute();
$total = $cstmt->get_result()->fetch_assoc()['c'];

$total_pages = max(1, (int)ceil($total / $per_page));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;

// Indha page-ku events (featured mudhal-la)
$select = "SELECT events.*,
    (SELECT ROUND(AVG(rating), 1) FROM reviews WHERE reviews.event_id = events.id) AS avg_rating,
    (SELECT COUNT(*) FROM reviews WHERE reviews.event_id = events.id) AS review_count,
    (SELECT COALESCE(SUM(tickets),0) FROM bookings WHERE bookings.event_id = events.id) AS booked
    FROM events ";

$types2 = $types . "ii";
$params2 = $params;
$params2[] = $per_page;
$params2[] = $offset;

$stmt = $conn->prepare($select . $where . " ORDER BY is_featured DESC, " . $order_by . " LIMIT ? OFFSET ?");
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$result = $stmt->get_result();

function page_link($p, $search, $category, $sort) {
    return "events.php?" . http_build_query(['search' => $search, 'category' => $category, 'sort' => $sort, 'page' => $p]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Upcoming Events</h2>

    <form method="GET" class="filter-row">
        <input type="text" name="search" placeholder="Search event or venue" value="<?php echo htmlspecialchars($search); ?>">
        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $c) { ?>
                <option value="<?php echo $c; ?>" <?php if ($category == $c) echo 'selected'; ?>><?php echo $c; ?></option>
            <?php } ?>
        </select>
        <select name="sort">
            <option value="date" <?php if ($sort == 'date') echo 'selected'; ?>>Sort: Date (soonest)</option>
            <option value="price_low" <?php if ($sort == 'price_low') echo 'selected'; ?>>Sort: Price low to high</option>
            <option value="price_high" <?php if ($sort == 'price_high') echo 'selected'; ?>>Sort: Price high to low</option>
            <option value="rating" <?php if ($sort == 'rating') echo 'selected'; ?>>Sort: Top rated</option>
        </select>
        <button type="submit">Apply</button>
    </form>

    <p><a href="wishlist.php">❤️ My Wishlist</a></p>

    <?php if ($result->num_rows == 0) { ?>
        <p>No events available.</p>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="<?php echo $row['is_featured'] ? 'featured-card' : ''; ?>" style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

            <?php if ($row['is_featured']) { ?>
                <span class="badge badge-featured">⭐ Featured</span>
            <?php } ?>

            <?php if (!empty($row['image'])) { ?>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" style="max-width:100%; max-height:250px; border-radius:8px;">
            <?php } ?>

            <div class="card-top">
                <h3><a href="event_details.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></h3>
                <form method="POST" action="toggle_wishlist.php" class="heart-form">
                    <input type="hidden" name="event_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="back" value="events">
                    <?php $saved = in_array((int)$row['id'], $wish); ?>
                    <button type="submit" class="heart-btn <?php echo $saved ? '' : 'off'; ?>" title="<?php echo $saved ? 'Remove from wishlist' : 'Save to wishlist'; ?>"><?php echo $saved ? '♥' : '♡'; ?></button>
                </form>
            </div>

            <p><b>Category:</b> <?php echo htmlspecialchars($row['category']); ?></p>

            <p>
                <?php if ($row['review_count'] > 0) { ?>
                    <span style="color:#f5a623;">★</span> <b><?php echo $row['avg_rating']; ?></b> / 5
                    (<?php echo $row['review_count']; ?> review<?php echo $row['review_count'] > 1 ? 's' : ''; ?>)
                <?php } else { ?>
                    No reviews yet
                <?php } ?>
                | <a href="review.php?id=<?php echo $row['id']; ?>">Reviews</a>
            </p>

            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <p><b>Venue:</b> <?php echo htmlspecialchars($row['venue']); ?></p>
            <p><b>Date:</b> <?php echo $row['event_date']; ?></p>
            <p><b>Price:</b> ₹<?php echo $row['price']; ?></p>
            <p><b>Seats:</b> <?php echo $row['total_seats']; ?></p>
            <?php
                $capacity = $row['total_seats'] + $row['booked'];
                $filled = ($capacity > 0) ? round(($row['booked'] / $capacity) * 100) : 0;
            ?>
            <div class="seat-bar"><div class="seat-fill <?php echo $filled >= 80 ? 'hot' : ''; ?>" style="width: <?php echo $filled; ?>%;"></div></div>
            <small><?php echo $filled; ?>% filled</small>
            <br><br>

            <?php if ($row['total_seats'] > 0) { ?>
                <a href="book.php?id=<?php echo $row['id']; ?>">Book Now</a>
            <?php } else { ?>
                <b>Sold Out</b>
            <?php } ?>

            <?php if ($_SESSION['role'] == 'admin') { ?>
                <br><br>
                <a href="edit_event.php?id=<?php echo $row['id']; ?>">Edit</a>
                <form method="POST" action="toggle_featured.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit"><?php echo $row['is_featured'] ? '★ Unfeature' : '☆ Feature'; ?></button>
                </form>
                <form method="POST" action="delete_event.php" style="display:inline;" onsubmit="return confirm('Delete this event?');">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit">Delete</button>
                </form>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if ($total_pages > 1) { ?>
        <div class="pagination">
            <?php if ($page > 1) { ?>
                <a href="<?php echo page_link($page - 1, $search, $category, $sort); ?>">« Prev</a>
            <?php } else { ?>
                <span class="disabled">« Prev</span>
            <?php } ?>

            <?php for ($p = 1; $p <= $total_pages; $p++) { ?>
                <?php if ($p == $page) { ?>
                    <span class="current"><?php echo $p; ?></span>
                <?php } else { ?>
                    <a href="<?php echo page_link($p, $search, $category, $sort); ?>"><?php echo $p; ?></a>
                <?php } ?>
            <?php } ?>

            <?php if ($page < $total_pages) { ?>
                <a href="<?php echo page_link($page + 1, $search, $category, $sort); ?>">Next »</a>
            <?php } else { ?>
                <span class="disabled">Next »</span>
            <?php } ?>
        </div>
        <p style="text-align:center; color:#777;">Page <?php echo $page; ?> of <?php echo $total_pages; ?> (<?php echo $total; ?> events)</p>
    <?php } ?>

    <a href="home.php">Back to Home</a>
</body>
</html>