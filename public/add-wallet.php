<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '../../vendor/autoload.php';
use App\Models\Wallet;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $budget = floatval($_POST['budget'] ?? 0);

    if ($name === '') $errors[] = "Wallet name is required";
    if ($budget < 0) $errors[] = "Budget cannot be negative";

    if (empty($errors)) {
        $wallet = new Wallet(0, $user_id, $name, $budget);
        $wallet->create();
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Wallet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            color: #fff;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 500px;
            width: 100%;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h1 {
            font-size: 2em;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #999;
            font-size: 0.95em;
        }

        .error-list {
            background: rgba(248, 113, 113, 0.1);
            border: 1px solid rgba(248, 113, 113, 0.3);
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            list-style: none;
        }

        .error-list li {
            color: #f87171;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .error-list li:last-child {
            margin-bottom: 0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #ccc;
            font-size: 0.95em;
        }

        label i {
            color: #667eea;
        }

        input {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #fff;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        input::placeholder {
            color: #666;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #999;
            text-decoration: none;
            font-size: 0.95em;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: #667eea;
        }

        .back-link i {
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .form-card {
                padding: 30px 20px;
            }

            .form-header h1 {
                font-size: 1.6em;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-card">
        <div class="form-header">
            <h1>
                <i class="fas fa-wallet"></i>
                Add Wallet
            </h1>
            <p>Create a new wallet to track your expenses</p>
        </div>

        <?php if ($errors): ?>
            <ul class="error-list">
                <?php foreach ($errors as $e): ?>
                    <li>
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($e) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="name">
                    <i class="fas fa-tag"></i>
                    Wallet Name
                </label>
                <input type="text" id="name" name="name" placeholder="e.g., Personal, Savings, Business" required>
            </div>

            <div class="form-group">
                <label for="budget">
                    <i class="fas fa-coins"></i>
                    Budget (MAD)
                </label>
                <input type="number" step="0.01" id="budget" name="budget" placeholder="0.00" required>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-check-circle"></i>
                Create Wallet
            </button>
        </form>

        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>