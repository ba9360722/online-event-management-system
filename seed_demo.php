<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = (int)$_SESSION['user_id'];
$demo_password = 'Demo@123';

$users = [
    ['Aarav Kumar', 'demo.aarav@gmail.com'],
    ['Priya Sharma', 'demo.priya@gmail.com'],
    ['Karthik Raj', 'demo.karthik@gmail.com'],
    ['Divya Lakshmi', 'demo.divya@gmail.com'],
    ['Mohamed Rizwan', 'demo.rizwan@gmail.com'],
];

// title, description, venue, category, price, seats, day offset, status, featured, creator (-1 = admin, else user index), rejection reason
$events = [
    ['Tech Fest 2027', 'Two-day tech fest with coding contests, a project expo, and talks by industry guests.', 'Main Auditorium, Chennai', 'Tech', 200, 150, 10, 'approved', 1, -1, null],
    ['AI and Machine Learning Workshop', 'Hands-on workshop on building and testing simple machine learning models. Bring your laptop.', 'Computer Lab Block B, Coimbatore', 'Tech', 350, 60, 14, 'approved', 0, -1, null],
    ['Classical Music Evening', 'An evening of Carnatic and Hindustani classical performances by young artists.', 'Music Academy Hall, Chennai', 'Music', 500, 200, 18, 'approved', 0, 3, null],
    ['Inter-College Cricket Cup', 'Knockout cricket tournament with teams from ten colleges.', 'City Sports Ground, Madurai', 'Sports', 100, 300, 21, 'approved', 0, -1, null],
    ['Cultural Night', 'Dance, drama, and music performances by students from across the district.', 'Open Air Theatre, Trichy', 'Cultural', 150, 250, 25, 'approved', 1, -1, null],
    ['Career Guidance Seminar', 'Learn about career paths in IT from working professionals and ask your questions.', 'Seminar Hall, Salem', 'Education', 50, 120, 8, 'approved', 0, -1, null],
    ['Startup Pitch Day', 'Student teams pitch their startup ideas to a panel of mentors and investors.', 'Innovation Centre, Coimbatore', 'Education', 250, 80, 30, 'approved', 0, -1, null],
    ['Stand-up Comedy Night', 'A relaxed evening of stand-up comedy with local comedians.', 'Town Hall, Tirunelveli', 'Other', 400, 100, 12, 'approved', 0, 4, null],
    ['Photography Walk', 'A guided morning photo walk through the old city with tips from a professional.', 'Fort Gate, Vellore', 'Other', 100, 40, 6, 'approved', 0, -1, null],
    ['Freshers Welcome 2026', 'Welcome party for first year students with games, music, and food.', 'College Campus, Chennai', 'Cultural', 120, 200, -20, 'approved', 0, -1, null],
    ['Hackathon 2026', '24 hour coding hackathon with mentors and prizes.', 'Innovation Lab, Chennai', 'Tech', 100, 250, -35, 'approved', 0, -1, null],
    ['Annual Day 2026', 'Annual day celebration with cultural programs and prize distribution.', 'College Auditorium, Chennai', 'Cultural', 80, 400, -50, 'approved', 0, -1, null],
    ['Open Mic Night', 'Open stage for singers, poets, and storytellers. Sign up to perform.', 'Cafe Hall, Pondicherry', 'Music', 150, 80, 16, 'pending', 0, 1, null],
    ['Late Night Party', 'Late night party with DJ and dance floor.', 'Rooftop Club, Chennai', 'Other', 300, 100, 9, 'rejected', 0, 2, 'Venue permission is missing. Please add the venue approval details and submit again.'],
];

// user index, event index, tickets, days ago
$bookings = [
    [0,0,2,6],[1,0,3,5],[3,0,1,4],[2,0,4,3],
    [0,1,1,7],[4,1,2,2],
    [3,2,4,5],[1,2,2,3],[0,2,2,1],
    [2,3,5,6],[4,3,3,4],[1,3,2,2],
    [3,4,3,3],[0,4,2,2],
    [1,5,1,4],
    [2,7,2,2],[4,7,1,1],
    [0,8,10,3],[1,8,8,3],[2,8,6,2],[3,8,5,2],[4,8,5,1],
    [0,9,2,25],[1,9,1,24],[3,9,2,23],[4,9,1,22],[2,9,3,22],
    [0,10,2,40],[2,10,1,39],[4,10,2,38],
    [1,11,3,55],[3,11,2,54],
];

// user index, event index, rating, comment (only for users who booked)
$reviews = [
    [0,9,5,'Great welcome party. Loved the games and the music.'],
    [1,9,4,'Well organised event. The food could have been better.'],
    [3,9,5,'Fun evening and I met many seniors.'],
    [4,9,4,'Nice atmosphere and good coordination.'],
    [2,9,3,'Good event but the hall was crowded.'],
    [0,10,5,'Intense 24 hours with great mentors.'],
    [2,10,4,'Good problem statements and a helpful team.'],
    [4,10,5,'Best coding event of the year.'],
    [1,11,4,'Wonderful performances by the students.'],
    [3,11,5,'Loved the dance and drama programs.'],
];

// user index, event index
$wishlist = [[0,2],[0,7],[1,0],[1,8],[3,1],[4,0],[2,4]];

function banner($file, $title, $cat) {
    if (!function_exists('imagecreatetruecolor')) {
        return false;
    }
    $colors = [
        'Tech' => [74, 58, 255], 'Music' => [214, 69, 128], 'Sports' => [40, 167, 69],
        'Education' => [230, 140, 20], 'Cultural' => [140, 80, 180], 'Other' => [52, 152, 219],
    ];
    $c = isset($colors[$cat]) ? $colors[$cat] : $colors['Other'];
    $w = 160;
    $h = 80;
    $im = imagecreatetruecolor($w, $h);
    $bg = imagecolorallocate($im, $c[0], $c[1], $c[2]);
    $dark = imagecolorallocate($im, max(0, $c[0] - 50), max(0, $c[1] - 50), max(0, $c[2] - 50));
    $light = imagecolorallocate($im, min(255, $c[0] + 60), min(255, $c[1] + 60), min(255, $c[2] + 60));
    $white = imagecolorallocate($im, 255, 255, 255);
    imagefilledrectangle($im, 0, 0, $w, $h, $bg);
    imagefilledellipse($im, 140, 15, 90, 90, $dark);
    imagefilledellipse($im, 10, 75, 70, 70, $light);
    imagestring($im, 2, 10, 8, strtoupper($cat), $white);
    $lines = explode("\n", wordwrap($title, 20, "\n", true));
    $y = 26;
    foreach (array_slice($lines, 0, 3) as $line) {
        imagestring($im, 3, 10, $y, $line, $white);
        $y += 14;
    }
    $big = imagecreatetruecolor(800, 400);
    imagecopyresampled($big, $im, 0, 0, 0, 0, 800, 400, $w, $h);
    $ok = imagepng($big, $file);
    imagedestroy($im);
    imagedestroy($big);
    return $ok;
}

$msg = "";
$created = false;

if (isset($_POST['create'])) {
    $first = $users[0][1];
    $chk = $conn->prepare("SELECT COUNT(*) AS c FROM users WHERE email = ?");
    $chk->bind_param("s", $first);
    $chk->execute();

    if ($chk->get_result()->fetch_assoc()['c'] > 0) {
        $msg = "Demo data already exists. Remove it first if you want to create it again.";
    } else {
        $upload_dir = __DIR__ . "/uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Users
        $hash = password_hash($demo_password, PASSWORD_DEFAULT);
        $uid = [];
        foreach ($users as $i => $u) {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $u[0], $u[1], $hash);
            $stmt->execute();
            $uid[$i] = $conn->insert_id;
        }

        // Events
        $eid = [];
        foreach ($events as $i => $e) {
            list($title, $desc, $venue, $cat, $price, $seats, $off, $status, $feat, $by, $reason) = $e;
            $date = date('Y-m-d', strtotime(($off >= 0 ? '+' : '') . $off . ' days'));
            $creator = ($by < 0) ? $admin_id : $uid[$by];

            $img = '';
            $fname = 'demo_event_' . $i . '.png';
            if (banner($upload_dir . $fname, $title, $cat)) {
                $img = $fname;
            }

            $stmt = $conn->prepare("INSERT INTO events (title, description, venue, event_date, price, total_seats, image, status, category, rejection_reason, created_by, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssdissssii", $title, $desc, $venue, $date, $price, $seats, $img, $status, $cat, $reason, $creator, $feat);
            $stmt->execute();
            $eid[$i] = $conn->insert_id;

            if ($by >= 0 && $status == 'approved') {
                $text = 'Good news! Your event "' . $title . '" was approved and is now live.';
                $link = 'events.php';
                $n = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
                $n->bind_param("iss", $uid[$by], $text, $link);
                $n->execute();
            }
            if ($by >= 0 && $status == 'rejected') {
                $text = 'Your event "' . $title . '" was rejected. Reason: ' . $reason;
                $link = 'my_events.php';
                $n = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
                $n->bind_param("iss", $uid[$by], $text, $link);
                $n->execute();
            }
        }

        // Bookings (seats reduce automatically)
        foreach ($bookings as $b) {
            list($u, $ev, $t, $ago) = $b;
            $total = $t * $events[$ev][4];
            $when = date('Y-m-d H:i:s', strtotime("-$ago days"));

            $stmt = $conn->prepare("INSERT INTO bookings (user_id, event_id, tickets, total_amount, booking_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiids", $uid[$u], $eid[$ev], $t, $total, $when);
            $stmt->execute();

            $stmt = $conn->prepare("UPDATE events SET total_seats = total_seats - ? WHERE id = ?");
            $stmt->bind_param("ii", $t, $eid[$ev]);
            $stmt->execute();

            if ($ago <= 2 && $events[$ev][6] > 0) {
                $text = 'Booking confirmed: ' . $t . ' ticket(s) for "' . $events[$ev][0] . '". Total Rs. ' . $total . '.';
                $link = 'my_bookings.php';
                $n = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
                $n->bind_param("iss", $uid[$u], $text, $link);
                $n->execute();
            }
        }

        // Reviews
        foreach ($reviews as $r) {
            $stmt = $conn->prepare("INSERT INTO reviews (user_id, event_id, rating, comment) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiis", $uid[$r[0]], $eid[$r[1]], $r[2], $r[3]);
            $stmt->execute();
        }

        // Wishlist
        foreach ($wishlist as $w) {
            $stmt = $conn->prepare("INSERT INTO wishlist (user_id, event_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $uid[$w[0]], $eid[$w[1]]);
            $stmt->execute();
        }

        $created = true;
        $msg = "Demo data created successfully.";
    }
}

if (isset($_POST['remove'])) {
    foreach ($events as $e) {
        $s = $conn->prepare("SELECT id FROM events WHERE title = ?");
        $s->bind_param("s", $e[0]);
        $s->execute();
        $res = $s->get_result();
        while ($row = $res->fetch_assoc()) {
            $d = $conn->prepare("DELETE FROM bookings WHERE event_id = ?");
            $d->bind_param("i", $row['id']);
            $d->execute();
            $d = $conn->prepare("DELETE FROM events WHERE id = ?");
            $d->bind_param("i", $row['id']);
            $d->execute();
        }
    }
    foreach ($users as $u) {
        $s = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $s->bind_param("s", $u[1]);
        $s->execute();
        $res = $s->get_result();
        while ($row = $res->fetch_assoc()) {
            $d = $conn->prepare("DELETE FROM bookings WHERE user_id = ?");
            $d->bind_param("i", $row['id']);
            $d->execute();
            $d = $conn->prepare("DELETE FROM users WHERE id = ?");
            $d->bind_param("i", $row['id']);
            $d->execute();
        }
    }
    foreach (glob(__DIR__ . '/uploads/demo_event_*.png') as $f) {
        unlink($f);
    }
    $msg = "Demo data removed.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Demo Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Demo Data</h2>

    <p><?php echo htmlspecialchars($msg); ?></p>

    <?php if ($created) { ?>
        <h3>Demo accounts (password for all: <?php echo $demo_password; ?>)</h3>
        <table border="1" cellpadding="8">
            <tr><th>Name</th><th>Email</th></tr>
            <?php foreach ($users as $u) { ?>
                <tr><td><?php echo htmlspecialchars($u[0]); ?></td><td><?php echo htmlspecialchars($u[1]); ?></td></tr>
            <?php } ?>
        </table>
        <p>Created: <?php echo count($users); ?> users, <?php echo count($events); ?> events, <?php echo count($bookings); ?> bookings, <?php echo count($reviews); ?> reviews, <?php echo count($wishlist); ?> wishlist items.</p>
    <?php } ?>

    <form method="POST">
        <button type="submit" name="create">Create demo data</button>
        <button type="submit" name="remove" style="background:#dc3545;" onclick="return confirm('Remove all demo data?');">Remove demo data</button>
    </form>

    <br>
    <a href="home.php">Back to Home</a>
</body>
</html>