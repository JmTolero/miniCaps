<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #73D1DF;
        }
        .success-container {
            max-width: 500px;
            margin: 0 auto;
            background-color: #FEF5C0;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .success-icon {
            font-size: 50px;
            color: #28a745; /* Green for success */
        }
        .success-message {
            font-size: 20px;
            font-weight: bold;
            margin-top: 15px;
        }
        .btn-home {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="success-container">
            <div class="success-icon">
                ✅
            </div>
            <div class="success-message">
                Your order has been placed successfully!
            </div>
            <p>Thank you for your purchase. We will notify you when your order is shipped.</p>
            <a href="user_panel.php" class="btn btn-primary btn-home">Go to Home</a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
