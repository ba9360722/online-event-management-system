<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$categories = ['Music', 'Tech', 'Sports', 'Education', 'Cultural', 'Other'];
$message = "";
$pending = false;

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $venue = $_POST['venue'];
    $event_date = $_POST['event_date'];
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];
    $category = in_array($_POST['category'], $categories) ? $_POST['category'] : 'Other';
    $created_by = $_SESSION['user_id'];
    $image_name = "";
    $ok = true;

    $status = ($_SESSION['role'] == 'admin') ? 'approved' : 'pending';

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            $message = "Only JPG, PNG, GIF images allowed!";
            $ok = false;
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $message = "Image must be less than 2 MB!";
            $ok = false;
        } else {
            $image_name = uniqid() . "." . $ext;
            $upload_dir = __DIR__ . "/uploads/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        }
    }

    if ($ok) {
        $stmt = $conn->prepare("INSERT INTO events (title, description, venue, event_date, price, total_seats, image, status, category, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdisssi", $title, $description, $venue, $event_date, $price, $total_seats, $image_name, $status, $category, $created_by);

        if ($stmt->execute()) {
            if ($status == 'approved') {
                $message = "Event added successfully!";
            } else {
                $message = "Event submitted! It will be visible after admin approval.";
                $pending = true;
            }
        } else {
            $message = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Add New Event</h2>

    <p><?php echo $message; ?>
        <?php if ($pending) { ?>
            <a href="my_events.php">Track it in My Events</a>
        <?php } ?>
    </p>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Event Title" required><br><br>
        <textarea name="description" placeholder="Description" required></textarea><br><br>
        <input type="text" name="venue" placeholder="Venue" required><br><br>
        <select name="category" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $c) { ?>
                <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
            <?php } ?>
        </select><br><br>
        <input type="date" name="event_date" required><br><br>
        <input type="number" name="price" placeholder="Ticket Price" step="0.01" required><br><br>
        <input type="number" name="total_seats" placeholder="Total Seats" required><br><br>
        <input type="file" name="image" accept="image/*"><br><br>
        <button type="submit" name="add">Add Event</button>
    </form>

    <br>
    <a href="home.php">Back to Home</a>
</body>
</html>