<?php
require_once "core/db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost in Space? | 404 Error</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --brand: #6366f1;
            --text: #f8fafc;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-align: center;
        }

        .container {
            position: relative;
            z-index: 10;
        }

        .error-code {
            font-size: 180px;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, var(--brand), #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            filter: drop-shadow(0 0 30px rgba(99, 102, 241, 0.3));
        }

        h1 {
            font-size: 32px;
            margin-top: -20px;
        }

        p {
            opacity: 0.7;
            font-size: 18px;
            max-width: 500px;
            margin: 20px auto;
            line-height: 1.6;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            background: var(--brand);
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
            margin-top: 20px;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
            background: #4f46e5;
        }

        .glow {
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--brand);
            filter: blur(150px);
            opacity: 0.2;
            z-index: -1;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
</head>

<body>
    <div class="glow"></div>
    <div class="container">
        <div class="error-code">404</div>
        <h1>Wait, Where are we? 🛰️</h1>
        <p>It looks like you've wandered into a corner of the enterprise that doesn't exist yet. Let's get you back to
            headquarters!</p>
        <a href="<?= BASE_URL ?>dashboard.php" class="btn">🚀 Back to Dashboard</a>
    </div>
</body>

</html>