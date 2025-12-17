<?php
    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $course = htmlspecialchars($_POST['course']);
    $address = htmlspecialchars($_POST['address']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Success</title>
    <style>
        body {
            margin: 0; min-height: 100vh;
            background: #185a9d;
            display: flex; justify-content: center; align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            background: white; padding: 40px; border-radius: 24px;
            width: 400px; text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes popIn {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .checkmark { width: 80px; height: 80px; background: #4CAF50; border-radius: 50%; color: white; font-size: 40px; line-height: 80px; margin: 0 auto 20px; animation: bounce 1s infinite alternate; }
        @keyframes bounce { from { transform: translateY(0); } to { transform: translateY(-10px); } }
        .details { text-align: left; background: #f9f9f9; padding: 20px; border-radius: 12px; margin-top: 20px; }
        .details p { margin: 8px 0; border-bottom: 1px solid #eee; padding-bottom: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="checkmark">✓</div>
        <h2>Success!</h2>
        <p>Registration completed for:</p>
        <div class="details">
            <p><strong>Name:</strong> <?= $fullname ?></p>
            <p><strong>Course:</strong> <?= $course ?></p>
            <p><strong>Email:</strong> <?= $email ?></p>
        </div>
        <br>
        <a href="index.html" style="color: #185a9d; text-decoration: none; font-weight: bold;">← Go Back</a>
    </div>
</body>
</html>