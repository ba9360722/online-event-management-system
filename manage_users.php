<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'], $_POST['action'])) {
    $id = (int)$_POST['id'];
    $action = $_POST['action'];

    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $target = $stmt->get_result()->fetch_assoc();

    if (!$target || $target['role'] != 'user') {
        $message = "Admin accounts cannot be changed here!";
    } elseif ($action == 'block' || $action == 'unblock') {
        $flag = ($action == 'block') ? 1 : 0;
        $stmt = $conn->prepare("UPDATE users SET is_blocked = ? WHERE id = ?");
        $stmt->bind_param("ii", $flag, $id);
        $stmt->execute();
        $message = ($flag == 1) ? "User blocked." : "User unblocked.";
    } elseif ($action == 'delete') {
        // Andha user-oda bookings-oda seats thirumbi kodukkalam
        $stmt = $conn->prepare("SELECT event_id, tickets FROM bookings WHERE user_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $bk = $stmt->get_result();

        while ($b = $bk->fetch_assoc()) {
            $u = $conn->prepare("UPDATE events SET total_seats = total_seats + ? WHERE id = ?");
            $u->bind_param("ii", $b['tickets'], $b['event_id']);
            $u->execute();
        }

        $stmt = $conn->prepare("DELETE FROM bookings WHERE user_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $message = "User deleted.";
    }
}

$result = mysqli_query($conn, "SELECT users.*, (SELECT COUNT(*) FROM bookings WHERE bookings.user_id = users.id) AS booking_count FROM users ORDER BY users.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css"><script src="theme.js"></script>
</head>
<body>
    <h2>Admin: Manage Users</h2>

    <p><?php echo $message; ?></p>

    <table border="1" cellpadding="8">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Bookings</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($u = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($u['name']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo $u['role']; ?></td>
            <td><?php echo $u['booking_count']; ?></td>
            <td><?php echo $u['is_blocked'] ? 'Blocked' : 'Active'; ?></td>
            <td>
                <?php if ($u['role'] == 'user') { ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                        <input type="hidden" name="action" value="<?php echo $u['is_blocked'] ? 'unblock' : 'block'; ?>">
                        <button type="submit"><?php echo $u['is_blocked'] ? 'Unblock' : 'Block'; ?></button>
                    </form>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user and their bookings?');">
                        <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" style="background:#dc3545;">Delete</button>
                    </form>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="home.php">Back to Home</a>
</body>
</html>