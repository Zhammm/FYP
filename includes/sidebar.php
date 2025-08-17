<?php
$gameAccess = false;
if ($email) {
    $stmt = $conn->prepare("SELECT status FROM student_registration WHERE email = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $status = $stmt->get_result()->fetch_assoc()['status'] ?? 'none';
    $stmt->close();

    if ($status === 'approved') $gameAccess = true;
}
?>

<nav>
    <a href="dashboard.php" class="<?php echo $current === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
    <a href="class-registration.php" class="<?php echo $current === 'class-registration.php' ? 'active' : ''; ?>">Class & Schedule</a>

    <?php if ($gameAccess): ?>
        <a href="game.php" class="<?php echo $current === 'game.php' ? 'active' : ''; ?>">🎮 Game</a>
    <?php endif; ?>

    <a href="login.php" onclick="return confirm('Are you sure you want to log out?');" class="logout">Logout</a>
</nav>