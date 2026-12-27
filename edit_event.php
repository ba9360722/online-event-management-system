<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$categories = ['Music', 'Tech', 'Sports', 'Education', 'Cultural', 'Other'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = "";

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $venue = $_POST['venue'];
    $event_date = $_POST['event_date'];
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];
    $category = in_array($_POST['category'], $categories) ? $_POST['category'] : 'Other';

    $stmt = $conn->prepare("UPDATE events SET title=?, description=?, venue=?, event_date=?, price=?, total_seats=?, category=? WHERE id=?");
    $stmt->bind_param("ssssdisi", $title, $description, $venue, $event_date, $price, $total_seats, $category, $id);
    $stmt->execute();
    $message = "Event updated successfully!";
}

$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    die("Event not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Edit Event</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">
        <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required><br><br>
        <textarea name="description" required><?php echo htmlspecialchars($event['description']); ?></textarea><br><br>
        <input type="text" name="venue" value="<?php echo htmlspecialchars($event['venue']); ?>" required><br><br>
        <select name="category" required>
            <?php foreach ($categories as $c) { ?>
                <option value="<?php echo $c; ?>" <?php if ($event['category'] == $c) echo 'selected'; ?>><?php echo $c; ?></option>
            <?php } ?>
        </select><br><br>
        <input type="date" name="event_date" value="<?php echo $event['event_date']; ?>" required><br><br>
        <input type="number" name="price" value="<?php echo $event['price']; ?>" step="0.01" required><br><br>
        <input type="number" name="total_seats" value="<?php echo $event['total_seats']; ?>" required><br><br>
        <button type="submit" name="update">Update Event</button>
    </form>

    <br>
    <a href="events.php">Back to Events</a>
</body>
</html>