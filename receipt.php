<?php
// receipt.php
include 'config.php'; // Your DB connection

// Get payment ID from query parameter
if (!isset($_GET['id'])) {
    echo "No payment ID provided.";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM payments WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "Payment not found.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .receipt-container {
            width: 600px;
            margin: 40px auto;
            padding: 30px;
            border: 2px solid #444;
            border-radius: 10px;
        }
        h2 {
            text-align: center;
        }
        .receipt-details {
            margin-top: 20px;
        }
        .receipt-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .receipt-details td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .print-btn {
            text-align: center;
            margin-top: 20px;
        }
        .print-btn button {
            padding: 10px 20px;
            font-size: 16px;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <h2>Payment Receipt</h2>
    <div class="receipt-details">
        <table>
            <tr><td><strong>Receipt ID:</strong></td><td>#<?= $row['id'] ?></td></tr>
            <tr><td><strong>Name:</strong></td><td><?= htmlspecialchars($row['name']) ?></td></tr>
            <tr><td><strong>Method:</strong></td><td><?= htmlspecialchars($row['method']) ?></td></tr>
            <tr><td><strong>Bank:</strong></td><td><?= htmlspecialchars($row['bank']) ?></td></tr>
            <tr><td><strong>Amount:</strong></td><td>RM <?= number_format($row['amount'], 2) ?></td></tr>
            <tr><td><strong>Date:</strong></td><td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td></tr>
        </table>
    </div>
    <div class="print-btn">
        <button onclick="window.print()">Print Receipt</button>
    </div>
</div>

</body>
</html>
