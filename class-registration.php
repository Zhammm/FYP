<?php
// includes/sidebar.php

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

// Admin Action Handling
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
$name = $_SESSION['user_name'] ?? $_SESSION['username'] ?? 'Guest';
$email = $_SESSION['user_email'] ?? '';

// If email not available, try to fetch using user_id
if (empty($email) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $getEmailStmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
    $getEmailStmt->bind_param("i", $user_id);
    $getEmailStmt->execute();
    $getEmailStmt->bind_result($fetched_email);
    if ($getEmailStmt->fetch()) {
        $email = $fetched_email;
        $_SESSION['user_email'] = $email; // optional: cache it in session
    }
    $getEmailStmt->close();
}

$current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Class Registration & Schedule</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-card table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            font-size: 0.95rem;
        }
        .admin-card table th,
        .admin-card table td {
            border: 1px solid #ddd;
            padding: 0.5rem;
            text-align: left;
        }
        .admin-card table th {
            background: #f5f5f5;
        }
        .admin-status-pending { color: #d58512; font-weight: bold; }
        .admin-status-approved { color: #3c763d; font-weight: bold; }
        .admin-status-rejected { color: #a94442; font-weight: bold; }
        .admin-inline-form {
            display: inline-block;
            margin: 0 2px;
        }
        .admin-inline-btn {
            font-size: 0.85rem;
            padding: 2px 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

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

<div class="main-content">
    
    <header>
        <h1>My Class & Schedule</h1>
    </header>

    <!-- 📢 Announcements -->
    <section class="card info-card">
        <h2>📢 Announcement</h2>
        <ul>
            <?php
            $check = $conn->query("SHOW TABLES LIKE 'announcements'");
            if ($check && $check->num_rows > 0) {
                $announcements = $conn->query("SELECT content FROM announcements ORDER BY updated_at DESC LIMIT 5");
                if ($announcements && $announcements->num_rows > 0) {
                    while ($a = $announcements->fetch_assoc()) {
                        echo "<li>" . nl2br(htmlspecialchars($a['content'])) . "</li>";
                    }
                } else {
                    echo "<li>No announcements at the moment.</li>";
                }
            } else {
                echo "<li>Registration is open until 31 August 2025.</li>";
                echo "<li>Schedule will be shown once approved by admin.</li>";
                echo "<li>Contact us if your registration is pending.</li>";
            }
            ?>
        </ul>
    </section>

    <!-- 📝 Register Button -->
    <section class="card registration-card">
        <h2>📝 Class Registration</h2>
        <a href="register.php"
           style="display:inline-block; margin-top:2.5rem; background:#1a3c34; color:#fff; padding:0.8rem 2rem; font-size:1.1rem; border-radius:8px; text-decoration:none; box-shadow:0 4px 10px rgba(0,0,0,0.15); transition:0.3s;">
            <i class="fas fa-edit"></i> Daftar Sekarang
        </a>
    </section>

   <!-- 📅 Your Schedule -->
<section class="card schedule-card">
    <h2>📅 Your Schedule</h2>

    <?php
    if ($email) {
        // ✅ Show status message (pending/rejected)
        $pending_stmt = $conn->prepare("SELECT status FROM student_registration WHERE email = ? ORDER BY id DESC LIMIT 1");
        $pending_stmt->bind_param("s", $email);
        $pending_stmt->execute();
        $pending_result = $pending_stmt->get_result();

        if ($pending_result->num_rows > 0) {
            $latest_status = $pending_result->fetch_assoc()['status'];
            if ($latest_status === 'pending') {
                echo "<p style='color:orange'><strong>Your registration is pending. Please wait for admin approval.</strong></p>";
            } elseif ($latest_status === 'rejected') {
                echo "<p style='color:red'><strong>Your registration has been rejected. Please contact admin for more info.</strong></p>";
            }
        }
        $pending_stmt->close();

        // ✅ Show approved schedules
        $stmt = $conn->prepare("SELECT class, schedule, status, registration_date FROM student_registration WHERE email = ? AND status = 'approved' ORDER BY id DESC");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $class = htmlspecialchars($row['class']);
                $schedule = htmlspecialchars($row['schedule']);
                $registration_date = date('d M Y', strtotime($row['registration_date'] ?? 'now'));

                echo "<div style='margin-bottom: 1rem; padding: 0.7rem; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px;'>";
                echo "<p><strong>Status:</strong> <span style='color: green;'>Approved</span></p>";
                echo "<p><strong>Class:</strong> $class</p>";
                echo "<p><strong>Schedule:</strong> $schedule</p>";
                echo "<p><small><em>Approved on: $registration_date</em></small></p>";
                echo "<form action='make-payment.php' method='GET' style='margin-top: 10px;'>
                        <button type='submit' style='padding: 8px 16px; background-color: #007BFF; color: white; border: none; border-radius: 5px;'>
                            💳 Make Payment
                        </button>
                      </form>";
                echo "</div>";
            }
        } else {
            echo "<p>No approved schedule found yet.</p>";
        }

        $stmt->close();
    } else {
        echo "<p>User not logged in.</p>";
    }
    ?>
</section>

    <!-- 👨‍💼 Admin View -->
    <?php if ($is_admin): ?>
    <section class="card admin-card" style="margin-top:2rem;">
        <h2>👨‍💼 Admin: Manage Student Registrations</h2>
        <?php
        $admin_sql = "SELECT * FROM student_registration ORDER BY id DESC";
        $admin_res = $conn->query($admin_sql);

        if ($admin_res && $admin_res->num_rows > 0): ?>
            <table>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Class</th>
                    <th>Schedule</th>
                    <th>Status</th>
                    <th>Approve / Reject</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($r = $admin_res->fetch_assoc()):
                    $display_name = $r['full_name'] ?? $r['name'] ?? $r['nama'] ?? '—';
                    $status_class = 'admin-status-' . strtolower($r['status']);
                ?>
                    <tr>
                        <td><?= (int)$r['id'] ?></td>
                        <td><?= htmlspecialchars($display_name) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['class']) ?></td>
                        <td><?= htmlspecialchars($r['schedule']) ?></td>
                        <td class="<?= $status_class ?>"><?= ucfirst($r['status']) ?></td>
                        <td>
                            <?php if ($r['status'] === 'pending'): ?>
                                <a href="assign-class.php?id=<?= (int)$r['id'] ?>" class="admin-inline-btn" style="background:#1a3c34; color:#fff; border-radius:4px;">
                                    Assign & Approve
                                </a>
                                <form class="admin-inline-form" method="post" action="class-registration.php" onsubmit="return confirm('Reject this registration?');">
                                    <input type="hidden" name="reg_id" value="<?= (int)$r['id'] ?>">
                                    <input type="hidden" name="admin_action" value="reject">
                                    <button type="submit" class="admin-inline-btn">Reject</button>
                                </form>
                            <?php else: ?>
                                <em>—</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No registrations found.</p>
        <?php endif; ?>
    </section>
    <?php endif; ?>
</div>

<?php
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>

</body>
</html>
