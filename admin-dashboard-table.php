<?php
session_start();
include 'config.php'; // database connection

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle approval/rejection actions
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['action'] === 'approve' ? 'approved' : 'rejected';

    $update = $conn->prepare("UPDATE student_registration SET status = ? WHERE id = ?");
    $update->bind_param("si", $status, $id);
    $update->execute();
    $update->close();
}

// Fetch all pending registrations
$sql = "SELECT * FROM student_registration ORDER BY registration_date DESC";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard Table - IBNU DARUL SALAAM</title>
    <link rel="stylesheet" href="admin-dashboard.css">
    <style>
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .back-btn {
            padding: 10px 20px;
            background-color: #1a3c34;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background-color: #145a43;
        }

        .dashboard-table-section {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #0984e3;
            color: #fff;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .btn-success {
            background-color: #2ecc71;
        }

        .btn-danger {
            background-color: #e74c3c;
        }

        .btn-success:hover {
            background-color: #27ae60;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .btn {
    padding: 4px 10px;
    font-size: 13px;
    white-space: nowrap;
}
    </style>
</head>
<body>

<div class="main-content">
    <button class="back-btn" onclick="history.back()">⬅ Back</button>

    <div class="dashboard-table-section">
        <h2>Student Registration List</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>ID Number</th>
                    <th>Age</th>
                    <th>Class Level</th>
                    <th>Mastery Level</th>
                    <th>Status</th>
                    <th>Schedule</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['id_number']) ?></td>
                    <td><?= $row['age'] ?></td>
                    <td><?= htmlspecialchars($row['class_level']) ?></td>
                    <td><?= htmlspecialchars($row['mastery_level']) ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['schedule'] ?? 'Not set' ?></td>
                    <td>
    <?php if ($row['status'] === 'pending') { ?>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="approve_reject.php?id=<?= $row['id'] ?>&action=approved" class="btn btn-success">Approve</a>
            <a href="approve_reject.php?id=<?= $row['id'] ?>&action=rejected" class="btn btn-danger">Reject</a>
        </div>
    <?php } else {
        echo '—';
    } ?>
</td>

                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>