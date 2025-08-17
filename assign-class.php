<?php
session_start();
require 'config.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: login.php');
    exit;
}

$reg_id = intval($_GET['id'] ?? $_POST['reg_id'] ?? 0);
if (!$reg_id) {
    header('Location: class-registration.php?error=missingid');
    exit;
}

// Get registration
$stmt = $conn->prepare("SELECT id, name, email FROM student_registration WHERE id=?");
$stmt->bind_param("i", $reg_id);
$stmt->execute();
$reg = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reg) {
    header('Location: class-registration.php?error=notfound');
    exit;
}

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = intval($_POST['class_id']);

    $sql = "UPDATE student_registration 
            SET status='approved', assigned_class_id=?, status_changed_at=NOW(), admin_id=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $class_id, $_SESSION['admin_id'], $reg_id);
    $stmt->execute();
    $stmt->close();

    // Optional: send approval email to user
    // sendApprovalEmail($reg['email'], $class_id);

    header("Location: class-registration.php?msg=approved");
    exit;
}

// Load classes
$classes = $conn->query("SELECT id, class_name, day_of_week, start_time FROM classes ORDER BY class_name ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Assign Class</title>
</head>
<body>
    <h1>Assign Class for <?php echo htmlspecialchars($reg['name']); ?></h1>
    <form method="post">
        <input type="hidden" name="reg_id" value="<?php echo $reg_id; ?>">
        <label>Class:</label>
        <select name="class_id" required>
            <option value="">-- Select Class --</option>
            <?php while ($c = $classes->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>">
                    <?php echo htmlspecialchars($c['class_name'] . ' (' . $c['day_of_week'] . ' ' . $c['start_time'] . ')'); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Approve & Assign</button>
    </form>
</body>
</html>