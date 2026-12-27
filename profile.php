<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if (isset($_POST['update'])) {
    $name = trim($_POST['name']);

    if ($name == "") {
        $message = "Name cannot be empty!";
    } elseif (strlen($name) > 100) {
        $message = "Name is too long!";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $user_id);
        $stmt->execute();

        $_SESSION['name'] = $name;
        $message = "Profile updated successfully!";
    }
}

$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COUNT(*) AS total_bookings, COALESCE(SUM(tickets),0) AS total_tickets, COALESCE(SUM(total_amount),0) AS total_spent FROM bookings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>My Profile</h2>

    <p><?php echo $message; ?></p>

    <section class="stats">
        <div class="stat-card"><div class="num"><?php echo $stats['total_bookings']; ?></div><div class="label">Bookings</div></div>
        <div class="stat-card"><div class="num"><?php echo $stats['total_tickets']; ?></div><div class="label">Tickets</div></div>
        <div class="stat-card"><div class="num">₹<?php echo number_format($stats['total_spent']); ?></div><div class="label">Total Spent</div></div>
    </section>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

        <label>Email (cannot be changed)</label>
        <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>

        <label>Role</label>
        <input type="text" value="<?php echo htmlspecialchars($user['role']); ?>" disabled>

        <button type="submit" name="update">Update Profile</button>
    </form>

    <br>
    <a href="change_password.php">Change Password</a> |
    <a href="home.php">Back to Home</a>
</body>
</html>