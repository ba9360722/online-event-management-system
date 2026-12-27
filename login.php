<?php
session_start();
include 'config/db.php';

$max_attempts = 5;
$lock_minutes = 5;
$message = "";
if (isset($_GET['timeout'])) {
    $message = "Your session expired due to inactivity. Please login again.";
}

if (isset($_POST['login'])) {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT *, TIMESTAMPDIFF(SECOND, NOW(), locked_until) AS lock_secs FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && $user['lock_secs'] !== null && $user['lock_secs'] > 0) {
        // Lock irukku
        $mins = (int)ceil($user['lock_secs'] / 60);
        $message = "Too many wrong attempts. Try again in " . $mins . " minute(s).";

    } elseif ($user && password_verify($password, $user['password'])) {
        if ($user['is_blocked']) {
            $message = "Your account is blocked. Please contact the admin.";
        } else {
            // Success, counter reset
            $stmt = $conn->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?");
            $stmt->bind_param("i", $user['id']);
            $stmt->execute();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: home.php");
            exit();
        }

    } else {
        // Thappa password
        if ($user) {
            $attempts = $user['failed_attempts'] + 1;

            if ($attempts >= $max_attempts) {
                $stmt = $conn->prepare("UPDATE users SET failed_attempts = 0, locked_until = DATE_ADD(NOW(), INTERVAL ? MINUTE) WHERE id = ?");
                $stmt->bind_param("ii", $lock_minutes, $user['id']);
                $stmt->execute();
                $message = "Too many wrong attempts. Account locked for " . $lock_minutes . " minutes.";
            } else {
                $stmt = $conn->prepare("UPDATE users SET failed_attempts = ? WHERE id = ?");
                $stmt->bind_param("ii", $attempts, $user['id']);
                $stmt->execute();
                $left = $max_attempts - $attempts;
                $message = "Wrong email or password! " . $left . " attempt(s) left.";
            }
        } else {
            $message = "Wrong email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Login</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>

    <p>New user? <a href="register.php">Register here</a></p>
</body>
</html>