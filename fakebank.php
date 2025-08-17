<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($_SESSION['bank'] ?? 'Fake Bank') ?> - Authorize Payment</title>
    <link rel="stylesheet" href="payment.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .bank-page {
            max-width: 450px;
            margin: 80px auto;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .bank-page h2 {
            color: #2e7d32;
            margin-bottom: 10px;
        }

        .bank-page p {
            color: #555;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .bank-page input[type="text"],
        .bank-page input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .bank-page button {
            width: 100%;
            padding: 12px;
            background-color: #2e7d32;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .bank-page button:hover {
            background-color: #256029;
        }

        .bank-logo {
            margin-bottom: 15px;
        }

        .bank-logo img {
            height: 40px;
        }
    </style>
</head>
<body>

<div class="bank-page">
    <div class="bank-logo">
        <img src="bank-logo.png" alt="Bank Logo" onerror="this.style.display='none';">
    </div>

    <h2><?= htmlspecialchars($_SESSION['bank'] ?? 'Dummy Bank') ?> Online Payment</h2>
    <p>Authorizing payment for <strong><?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></strong></p>

    <form action="success.php" method="post">
        <input type="text" name="bank_username" placeholder="Bank Username" required>
        <input type="password" name="bank_password" placeholder="Password" required>
        <button type="submit">💳 Authorize Payment</button>
    </form>
</div>

</body>
</html>
