<?php
session_start();
include 'config.php'; // MySQLi connection

// ✅ Admin login check
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// ✅ Handle Approve/Reject
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $status = ($_GET['action'] === 'approve') ? 'approved' : 'rejected';

    $stmt = $conn->prepare("UPDATE student_registration SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
}

// ✅ PDO Connection
$pdo = new PDO("mysql:host=localhost;dbname=ibnudarulsalaam", "root", "");

$registrations = $pdo->query("SELECT id, email, class, schedule, status FROM student_registration")->fetchAll(PDO::FETCH_ASSOC);

// ✅ Metrics
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$studentCount = $pdo->query("SELECT COUNT(*) FROM student_registration")->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM student_registration WHERE status = 'pending'")->fetchColumn();
$approvedCount = $pdo->query("SELECT COUNT(*) FROM student_registration WHERE status = 'approved'")->fetchColumn();
$rejectedCount = $pdo->query("SELECT COUNT(*) FROM student_registration WHERE status = 'rejected'")->fetchColumn();

// ✅ Chart data (7 days)
$stmt = $pdo->prepare("
    SELECT DATE(created_at) AS reg_date, COUNT(*) AS count 
    FROM users 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY reg_date ORDER BY reg_date ASC
");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dates = [];
$counts = [];
foreach ($data as $row) {
    $dates[] = $row['reg_date'];
    $counts[] = $row['count'];
}

// ✅ Announcement section
$announcementMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['announcement'])) {
    $announcement = trim($_POST['announcement']);

    $stmt = $pdo->query("SELECT COUNT(*) FROM announcements");
    $exists = $stmt->fetchColumn();

    if ($exists > 0) {
        $update = $pdo->prepare("UPDATE announcements SET content = ?, updated_at = NOW()");
        $update->execute([$announcement]);
    } else {
        $insert = $pdo->prepare("INSERT INTO announcements (content) VALUES (?)");
        $insert->execute([$announcement]);
    }

    $announcementMsg = "✅ Announcement updated successfully!";
}

// ✅ Schedule update section
$scheduleMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_schedule'])) {
    $reg_id = intval($_POST['reg_id']);
    $new_schedule = trim($_POST['schedule']);

    if (!empty($reg_id) && !empty($new_schedule)) {
        $stmt = $pdo->prepare("UPDATE student_registration SET schedule = ? WHERE id = ?");
        $stmt->execute([$new_schedule, $reg_id]);
        $scheduleMsg = "✅ Schedule updated successfully.";
    } else {
        $scheduleMsg = "❌ Please fill in all fields.";
    }
}

// ✅ Get current announcement
$currentAnnouncement = $pdo->query("SELECT content FROM announcements LIMIT 1")->fetchColumn();

// ✅ Get registration records
$registrations = $pdo->query("SELECT id, student_name, email, class, schedule, status FROM student_registration ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - IBNU DARUL SALAAM</title>
    <link rel="stylesheet" href="admin-dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-section {
            background: #fff;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .dashboard-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            flex: 1;
            padding: 20px;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .card.green { background: #27ae60; }
        .card.blue { background: #2980b9; }
        .card.red { background: #c0392b; }
        .card.yellow { background: #f39c12; }
        .chart-container { height: 300px; }
        .back-btn {
            margin: 20px 0;
            padding: 10px 20px;
            background: #1a3c34;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
        <h2>IBNU DARUL SALAAM</h2>
<!-- Inside the sidebar in admin-dashboard.php -->
<ul>
    <li><a href="admin-dashboard.php?page=dashboard">Dashboard</a></li>
    <li><a href="admin-dashboard.php?page=users">User Management</a></li>
    <li><a href="admin-dashboard.php?page=attendance">Attendance</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
    </div>

<div class="main-content">
    <?php
    $page = $_GET['page'] ?? 'dashboard';

    switch ($page) {
        case 'dashboard':
            include 'admin-sections/dashboard.php';
            break;
        case 'users':
            include 'admin-sections/user-management.php';
            break;
        case 'attendance':
            include 'admin-sections/admin-attendance.php';
            break;
        default:
            echo "<p>Page not found.</p>";
    }
    ?>
</div>

<!-- 💳 Payment Records Section -->
<?php
// Connect to the database
include 'config.php'; // MySQLi connection

// Fetch all payment records
$sql = "SELECT id, name, method, bank, amount, created_at FROM payments ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!-- Chart.js -->
<script>
const ctx = document.getElementById('userChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [{
            label: 'Users Registered',
            data: <?= json_encode($counts) ?>,
            backgroundColor: 'rgba(46, 204, 113, 0.6)',
            borderColor: 'rgba(39, 174, 96, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                precision: 0
            }
        }
    }
});
</script>
</body>
</html>
