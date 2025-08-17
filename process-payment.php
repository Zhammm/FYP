<?php
// process-payment.php
session_start();
include 'config.php'; // Include your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $method = $_POST['method'] ?? '';
    $bank = $_POST['bank'] ?? null;
    $card_number = $_POST['card_number'] ?? null;
    $expiry = $_POST['expiry'] ?? null;
    $cvv = $_POST['cvv'] ?? null;
    $amount = $_POST['amount'] ?? '50.00'; // Default to RM 50 if not provided

    // Insert into database
    $sql = "INSERT INTO payments (name, method, bank, card_number, expiry, cvv, amount)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssd", $name, $method, $bank, $card_number, $expiry, $cvv, $amount);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    // Store key info in session
    $_SESSION['name'] = $name;
    $_SESSION['method'] = $method;
    $_SESSION['bank'] = $bank;
    $_SESSION['amount'] = $amount;

    // Redirect after 2 seconds
    header("refresh:2;url=fakebank.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Processing Payment</title>
    <link rel="stylesheet" href="payment.css">
    <style>
        .loading-screen {
            text-align: center;
            margin-top: 100px;
        }

        .loader {
            margin: 20px auto;
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg">
    <div class="loading-screen">
        <h2>🔄 Redirecting to bank...</h2>
        <div class="loader"></div>
    </div>
</body>
</html>