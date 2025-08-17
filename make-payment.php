<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Payment</title>
    <link rel="stylesheet" href="payment.css">
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .payment-container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h2 {
            margin-bottom: 8px;
            color: #2e7d32;
        }

        .subtitle {
            color: #666;
            font-size: 15px;
        }

        .back-btn {
            background-color: #eeeeee;
            color: #333;
            padding: 8px 16px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        .card-logos {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .card-logos img {
            height: 30px;
        }

        .card-flex {
            display: flex;
            gap: 10px;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: #2e7d32;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #256029;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>

<div class="payment-container">
    <!-- Header -->
    <div class="header">
        <button onclick="window.location.href='class-registration.php'" class="back-btn">⬅ Kembali</button>
        <h2>🧾 Secure Payment</h2>
        <p class="subtitle">Please complete the payment to finalize your registration.</p>
    </div>

    <!-- Payment Form -->
    <form action="process-payment.php" method="POST">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" required placeholder="e.g. Ahmad Aiman bin Rosli">
        </div>

        <input type="hidden" name="amount" value="50.00">

        <div class="form-group">
            <label for="method">Select Payment Method</label>
            <select name="method" id="method" required onchange="togglePaymentOptions(this.value)">
                <option value="">-- Choose Payment Method --</option>
                <option value="fpx">💻 FPX (Online Banking)</option>
                <option value="card">💳 Credit/Debit Card</option>
            </select>
        </div>

        <!-- FPX Bank Options -->
        <div id="fpx-options" class="form-group hidden">
            <label for="bank">Choose Your Bank</label>
            <select name="bank" id="bank">
                <option value="">-- Select Bank --</option>
                <option>Maybank</option>
                <option>CIMB</option>
                <option>Bank Islam</option>
                <option>RHB</option>
                <option>Public Bank</option>
                <option>Hong Leong Bank</option>
                <option>BSN</option>
                <option>Affin Bank</option>
                <option>AmBank</option>
                <option>UOB</option>
            </select>
        </div>

        <!-- Credit/Debit Card Details -->
        <div id="card-options" class="form-group hidden">
            <label>Card Details</label>
            <div class="card-logos">
                <img src="visa.png" alt="Visa">
                <img src="mastercard.png" alt="MasterCard">
            </div>
            <input type="text" placeholder="Card Number" name="card_number">
            <div class="card-flex">
                <input type="text" placeholder="MM/YY" name="expiry">
                <input type="text" placeholder="CVV" name="cvv">
            </div>
        </div>

        <button type="submit" class="submit-btn">💳 Pay RM 50.00</button>
    </form>
</div>

<script>
    function togglePaymentOptions(value) {
        document.getElementById('fpx-options').classList.add('hidden');
        document.getElementById('card-options').classList.add('hidden');
        if (value === 'fpx') document.getElementById('fpx-options').classList.remove('hidden');
        if (value === 'card') document.getElementById('card-options').classList.remove('hidden');
    }
</script>

</body>
</html>
