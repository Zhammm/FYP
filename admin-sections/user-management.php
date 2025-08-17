<?php
include 'config.php'; 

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

<!-- 💳 Payment Records Section -->
<?php
include 'config.php';

// Fetch all payment records
$sql = "SELECT id, name, method, bank, amount, created_at FROM payments ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Payment Records</title>
    <link rel="stylesheet" href="admin-dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        .payment-table th,
        .payment-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .payment-table th {
            background-color: #007bff;
            color: #fff;
        }

        .payment-table tr:hover {
            background-color: #f1f1f1;
        }

        .no-records {
            text-align: center;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h2>Payment Records</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table class="payment-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Payment Method</th>
                    <th>Bank</th>
                    <th>Amount (RM)</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= strtoupper(htmlspecialchars($row['method'])) ?></td>
                        <td><?= htmlspecialchars($row['bank']) ?></td>
                        <td><?= number_format($row['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-records">No payment records found.</div>
    <?php endif; ?>

</body>
</html>


        <!-- Metrics Section -->
        <div class="dashboard-section">
            <h2>📊 Dashboard Overview</h2>
            <div class="dashboard-grid">
                <div class="card green"><h4>👥 Users</h4><p><?= $userCount ?></p></div>
                <div class="card green"><h4>🧑‍🎓 Students</h4><p><?= $studentCount ?></p></div>
                <div class="card yellow"><h4>⏳ Pending</h4><p><?= $pendingCount ?></p></div>
                <div class="card blue"><h4>✅ Approved</h4><p><?= $approvedCount ?></p></div>
                <div class="card red"><h4>❌ Rejected</h4><p><?= $rejectedCount ?></p></div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="dashboard-section">
            <h2>📈 Registrations (Last 7 Days)</h2>
            <div class="chart-container">
                <canvas id="userChart"></canvas>
            </div>
        </div>

        <!-- 📅 Schedule Update Form -->
        <div class="dashboard-section">
            <h2>📅 Update Class Schedule</h2>
            <?php if ($scheduleMsg): ?>
                <p style="font-weight:bold;color:<?= strpos($scheduleMsg, '✅') === 0 ? 'green' : 'red' ?>"><?= $scheduleMsg ?></p>
            <?php endif; ?>
            <form method="POST">
<label for="reg_id"><strong>Select Student:</strong></label><br>
<select name="reg_id" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
    <option value="">-- Select Student --</option>
    <?php foreach ($registrations as $row): ?>
        <option value="<?= $row['id'] ?>">
            <?= htmlspecialchars($row['student_name']) ?> (<?= ucfirst($row['status']) ?>)
        </option>
    <?php endforeach; ?>
</select><br>

    <label for="schedule"><strong>Schedule:</strong></label><br>
    <input type="text" name="schedule" required style="width: 100%; padding: 10px; margin-bottom: 15px;"><br>

    <button type="submit" name="update_schedule">💾 Update Schedule</button>
</form>

        </div>

        <!-- 📢 Announcement Section -->
        <div class="dashboard-section">
            <h2>📢 Edit Announcement</h2>
            <?php if (!empty($announcementMsg)): ?>
                <p style="color: green; font-weight: bold;">📬 <?= $announcementMsg ?></p>
            <?php endif; ?>
            <form method="POST">
                <textarea name="announcement" rows="5" style="width:100%; padding:10px;"><?= htmlspecialchars($currentAnnouncement) ?></textarea><br>
                <button type="submit" style="margin-top:10px; padding:10px 20px;">💾 Save Announcement</button>
            </form>
        </div>
    </div>
</div>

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
