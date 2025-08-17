<?php

// attendance-student.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_admin = false;
if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
    $is_admin = true;
} elseif (!empty($_SESSION['user_role']) && strtolower($_SESSION['user_role']) === 'admin') {
    $is_admin = true;
}

include 'config.php'; // database connection

$name = $_SESSION['user_name'] ?? $_SESSION['username'] ?? 'Guest';
$email = $_SESSION['user_email'] ?? '';

// Fallback: fetch email from users table
if (empty($email) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $getEmailStmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
    $getEmailStmt->bind_param("i", $user_id);
    $getEmailStmt->execute();
    $getEmailStmt->bind_result($fetched_email);
    if ($getEmailStmt->fetch()) {
        $email = $fetched_email;
        $_SESSION['user_email'] = $email;
    }
    $getEmailStmt->close();
}

// ✅ FETCH ATTENDANCE JOINED BY EMAIL
$attendance_records = [];
if (!empty($email)) {
    $stmt = $conn->prepare("
        SELECT a.attendance_date, a.status 
        FROM attendance a
        JOIN student_registration sr ON sr.id = a.student_id
        JOIN users u ON u.email = sr.email
        WHERE u.email = ?
        ORDER BY a.attendance_date DESC
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $attendance_records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// attendance-student.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_admin = false;
if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
    $is_admin = true;
} elseif (!empty($_SESSION['user_role']) && strtolower($_SESSION['user_role']) === 'admin') {
    $is_admin = true;
}

include 'config.php'; // database connection

// Admin-only actions (still present in case needed)
if ($is_admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'], $_POST['reg_id'])) {
    $reg_id = (int)$_POST['reg_id'];
    $admin_action = $_POST['admin_action'];

    if ($admin_action === 'approve') {
        $class = trim($_POST['class_name'] ?? '');
        $schedule = trim($_POST['schedule_text'] ?? '');

        $sql = "UPDATE student_registration SET status='approved', class=?, schedule=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $class, $schedule, $reg_id);
        $stmt->execute();
        $stmt->close();

        header("Location: class-registration.php?msg=approved");
        exit;
    }

    if ($admin_action === 'reject') {
        $sql = "UPDATE student_registration SET status='rejected' WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $reg_id);
        $stmt->execute();
        $stmt->close();

        header("Location: class-registration.php?msg=rejected");
        exit;
    }
}

$name = $_SESSION['user_name'] ?? $_SESSION['username'] ?? 'Guest';
$email = $_SESSION['user_email'] ?? '';

$attendance_records = [];
if (!empty($email)) {
    $stmt = $conn->prepare("
        SELECT a.attendance_date, a.status 
        FROM attendance a
        JOIN student_registration sr ON sr.id = a.student_id
        JOIN users u ON u.email = sr.email
        WHERE u.email = ?
        ORDER BY a.attendance_date DESC
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $attendance_records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}


// If email not available, try to fetch using user_id
if (empty($email) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $getEmailStmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
    $getEmailStmt->bind_param("i", $user_id);
    $getEmailStmt->execute();
    $getEmailStmt->bind_result($fetched_email);
    if ($getEmailStmt->fetch()) {
        $email = $fetched_email;
        $_SESSION['user_email'] = $email;
    }
    $getEmailStmt->close();
}

// ✅ Fetch attendance records
$result = null;
if (isset($_SESSION['user_id'])) {
    $studentId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT attendance_date, status FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
}

$current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Attendance</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .container {
            padding: 30px;
            margin-left: 260px;
        }
        h2 {
            margin-bottom: 20px;
        }
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }
        .attendance-table th, .attendance-table td {
            padding: 12px 16px;
            border: 1px solid #ddd;
        }
        .attendance-table thead {
            background-color: #34495e;
            color: #fff;
        }
        .badge {
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 13px;
            color: white;
        }
        .badge.present { background-color: #27ae60; }
        .badge.absent { background-color: #c0392b; }
        .badge.late { background-color: #f39c12; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="profile">
        <p><?php echo htmlspecialchars($name); ?></p>
        <?php if ($email !== ''): ?>
            <p class="id"><?php echo htmlspecialchars($email); ?></p>
        <?php endif; ?>
    </div>
    <?php
    $can_play = false;
    if ($email) {
        $stmt = $conn->prepare("SELECT status FROM student_registration WHERE email = ? ORDER BY id DESC LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($status);
        if ($stmt->fetch() && $status === 'approved') {
            $can_play = true;
        }
        $stmt->close();
    }
    ?>
    <nav>
        <a href="class-registration.php" class="<?php echo $current === 'class-registration.php' ? 'active' : ''; ?>">Class & Schedule</a>
        <a href="attendance-student.php" class="<?php echo $current === 'attendance-student.php' ? 'active' : ''; ?>">Attendance</a>
        <a href="signin.php" onclick="return confirm('Are you sure you want to log out?');" class="logout">Logout</a>
    </nav>
</div>

<!-- Main Content -->
<!-- Main Content -->
<div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h1>
    <p style="margin-bottom: 30px;">Here is a summary of your attendance performance.</p>

    <!-- Summary Cards -->
    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <?php
        $summary = ['present' => 0, 'absent' => 0, 'late' => 0];
        if (!empty($attendance_records)) {
            foreach ($attendance_records as $row) {
                $status = strtolower($row['status']);
                if (isset($summary[$status])) {
                    $summary[$status]++;
                }
            }
        }
        $total_days = array_sum($summary);
        $attendance_percentage = $total_days > 0 ? round(($summary['present'] / $total_days) * 100) : 0;
        ?>
        <div style="flex:1; background:#ecf0f1; padding:20px; border-radius:10px;">
            <h3>✅ Present</h3>
            <p style="font-size: 2rem; color: #27ae60;"><?php echo $summary['present']; ?></p>
        </div>
        <div style="flex:1; background:#ecf0f1; padding:20px; border-radius:10px;">
            <h3>❌ Absent</h3>
            <p style="font-size: 2rem; color: #c0392b;"><?php echo $summary['absent']; ?></p>
        </div>
        <div style="flex:1; background:#ecf0f1; padding:20px; border-radius:10px;">
            <h3>⏰ Late</h3>
            <p style="font-size: 2rem; color: #f39c12;"><?php echo $summary['late']; ?></p>
        </div>
    </div>

    <!-- Attendance Progress -->
    <h3>📈 Attendance Rate</h3>
    <div style="background: #ddd; border-radius: 20px; overflow: hidden; height: 30px; margin-bottom: 30px;">
        <div style="background: #27ae60; height: 100%; width: <?php echo $attendance_percentage; ?>%; text-align: center; color: white; line-height: 30px;">
            <?php echo $attendance_percentage; ?>%
        </div>
    </div>

    <!-- Attendance Table -->
    <h2>Your Attendance Record</h2>
    <?php if (!empty($attendance_records)): ?>
        <table class="attendance-table" style="font-size: 1rem;">
            <thead>
                <tr>
                    <th style="width: 30%;">Date</th>
                    <th style="width: 70%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attendance_records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['attendance_date']) ?></td>
                        <td><span class="badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No attendance records available yet.</p>
    <?php endif; ?>

    <!-- Extra Tips -->
    <div style="margin-top: 40px; font-style: italic; color: #666;">
        💡 Tip: Regular attendance helps you stay on track and keeps your progress consistent. Stay motivated!
    </div>
</div>

</body>
</html>
