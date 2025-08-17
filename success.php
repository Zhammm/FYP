<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success</title>
    <link rel="stylesheet" href="payment.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 30px 40px;
        }

        .header {
            text-align: center;
        }

        .header h2 {
            color: #2e7d32;
            margin-bottom: 10px;
        }

        .header p {
            margin-top: 0;
            font-size: 15px;
            color: #666;
        }

        .details {
            margin-top: 30px;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        .details td {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .details td:first-child {
            font-weight: bold;
            color: #333;
            width: 40%;
        }

        .btns {
            text-align: center;
            margin-top: 30px;
        }

        .btns a {
            display: inline-block;
            margin: 0 10px;
            padding: 12px 24px;
            font-size: 15px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-receipt {
            background-color: #2e7d32;
            color: #fff;
        }

        .btn-back {
            background-color: #eeeeee;
            color: #333;
        }

        @media print {
            .btns {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>✅ Payment Successful</h2>
        <p>Thank you for your payment</p>
    </div>

    <div class="details">
        <table>
            <tr>
                <td>Transaction ID</td>
                <td>#<?= $_SESSION['payment_id'] ?? '000000' ?></td>
            </tr>
            <tr>
                <td>Payer Name</td>
                <td><?= htmlspecialchars($_SESSION['name'] ?? 'John Doe') ?></td>
            </tr>
            <tr>
                <td>Payment Method</td>
                <td><?= strtoupper($_SESSION['method'] ?? 'FPX') ?></td>
            </tr>
            <tr>
                <td>Amount Paid</td>
                <td>RM <?= htmlspecialchars($_SESSION['amount'] ?? '50.00') ?></td>
            </tr>
            <tr>
                <td>Date & Time</td>
                <td><?= date('d M Y, h:i A') ?></td>
            </tr>
        </table>
    </div>

    <div class="btns">
        <a href="#" onclick="window.print()" class="btn-receipt">🧾 Generate Receipt</a>
        <a href="class-registration.php" class="btn-back">🔁 Back to Student Portal</a>
    </div>
</div>

</body>
</html>
