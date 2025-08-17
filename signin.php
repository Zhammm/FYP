<?php
session_start();
include 'config.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Common fields
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // --- SIGN UP ---
    if (isset($_POST['signup'])) {
        $username = trim($_POST['name']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql  = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            $msg = "User registered successfully! Please sign in.";
        } else {
            $msg = "Error registering user: " . $stmt->error;
        }
        $stmt->close();
    }

// --- SIGN IN ---
elseif (isset($_POST['signin'])) {
    $sql  = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
$_SESSION['user_name'] = $user['name'];         
$_SESSION['user_email'] = $user['email'];       
$_SESSION['user_id'] = $user['id'];             

            header("Location: class-registration.php");
            exit();
        } else {
            $msg = "Incorrect password!";
        }
    } else {
        $msg = "No user found with that email!";
    }

    $stmt->close();
}


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="signin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Modern Login Page</title>
</head>

<button onclick="window.location.href='index.php'" style="padding: 10px 20px; background-color: #1a3c34; color: white; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">
    ⬅ Back
</button>

<body>
    <div class="container" id="container">
        <div class="form-container sign-up">
            <form method="POST" action="">
                <h1 style="color: white;">Daftar Akaun</h1>
                <span style="color: white;">atau gunakan kata laluan e-mel anda</span>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="signup">DAFTAR</button>
            </form>
        </div>
        <div class="form-container sign-in">
            <form method="POST" action="">
                <h1 style="color: white;">Log Masuk</h1>
                <span style="color: white;">atau gunakan kata laluan e-mel anda</span>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <a href="login.php">Log masuk sebagai admin</a>
                <button type="submit" name="signin">Log Masuk</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Selamat Datang !!</h1>
                    <p>Masukkan butiran peribadi anda untuk menggunakan semua ciri tapak</p>
                    <button class="hidden" id="login">Log Masuk</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Selamat Kembali!!</h1>
                    <p>Daftar dengan butiran peribadi anda untuk menggunakan semua ciri tapak</p>
                    <button class="hidden" id="register">DAFTAR</button>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>