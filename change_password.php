<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['change'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!password_verify($current, $user['password'])) {
        $message = "Current password is wrong!";
    } elseif (strlen($new) < 6) {
        $message = "New password must be at least 6 characters!";
    } elseif ($new !== $confirm) {
        $message = "New passwords do not match!";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed, $user_id);
        $stmt->execute();

        $message = "Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Change Password</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">
        <input type="password" name="current_password" placeholder="Current Password" required><br><br>
        <input type="password" name="new_password" placeholder="New Password (min 6 characters)" required><br><br>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required><br><br>
        <button type="submit" name="change">Change Password</button>
    </form>

    <br>
    <a href="home.php">Back to Home</a>
</body>
</html>