<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Models\Wallet;
use App\Models\Expense;

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get all wallets for this user
$walletModel = new Wallet();
$wallets = $walletModel->allByUser($user_id);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Expense Tracker</title>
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
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            border: none;
            cursor: pointer;
            font-size: 0.95em;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .add-btn.expense {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);
        }

        .add-btn.expense:hover {
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.5);
        }

        h1 {
            font-size: 2.5em;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.5);
        }

        .wallet-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .wallet-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .wallet-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .wallet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
            border-color: rgba(102, 126, 234, 0.5);
        }

        .wallet-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .wallet-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
        }

        .wallet-name {
            font-size: 1.5em;
            font-weight: 700;
            color: #fff;
        }

        .budget-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .budget-item {
            background: rgba(255, 255, 255, 0.03);
            padding: 15px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .budget-label {
            font-size: 0.85em;
            color: #999;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .budget-amount {
            font-size: 1.4em;
            font-weight: 700;
            color: #fff;
        }

        .budget-amount.positive {
            color: #4ade80;
        }

        .budget-amount.negative {
            color: #f87171;
        }

        .expenses-section {
            margin-top: 25px;
        }

        .expenses-header {
            font-size: 1.1em;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ccc;
        }

        .expense-list {
            list-style: none;
        }

        .expense-item {
            background: rgba(255, 255, 255, 0.03);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
        }

        .expense-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .expense-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .expense-title {
            font-weight: 600;
            color: #fff;
        }

        .expense-category {
            font-size: 0.85em;
            color: #999;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .expense-amount {
            font-size: 1.2em;
            font-weight: 700;
            color: #f87171;
        }

        .no-expenses {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        .no-expenses i {
            font-size: 3em;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        @media (max-width: 768px) {
            .wallet-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 1.8em;
            }

            header {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>
            <i class="fas fa-chart-line"></i>
            Dashboard
        </h1>
        <div class="action-buttons">
            <button class="add-btn" onclick="window.location.href='add-wallet.php'">
                <i class="fas fa-plus-circle"></i>
                Add Wallet
            </button>
            <button class="add-btn expense" onclick="window.location.href='add-expense.php'">
                <i class="fas fa-plus-circle"></i>
                Add Expense
            </button>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </header>

    <div class="wallet-grid">
        <?php foreach ($wallets as $w): 
            $wallet = new Wallet($w['id'], $w['user_id'], $w['name'], $w['budget']);
            $expenseModel = new Expense();
            $expenses = $expenseModel->all($wallet->id);
            $remaining = $wallet->remaining();
            $remainingClass = $remaining >= 0 ? 'positive' : 'negative';
        ?>
            <div class="wallet-card">
                <div class="wallet-header">
                    <div class="wallet-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="wallet-name"><?= htmlspecialchars($wallet->name) ?></div>
                </div>

                <div class="budget-info">
                    <div class="budget-item">
                        <div class="budget-label">
                            <i class="fas fa-piggy-bank"></i>
                            Budget
                        </div>
                        <div class="budget-amount">
                            <?= number_format($wallet->total(), 2) ?> MAD
                        </div>
                    </div>
                    <div class="budget-item">
                        <div class="budget-label">
                            <i class="fas fa-coins"></i>
                            Remaining
                        </div>
                        <div class="budget-amount <?= $remainingClass ?>">
                            <?= number_format($remaining, 2) ?> MAD
                        </div>
                    </div>
                </div>

                <div class="expenses-section">
                    <div class="expenses-header">
                        <i class="fas fa-receipt"></i>
                        Expenses
                    </div>
                    
                    <?php if (!empty($expenses)): ?>
                        <ul class="expense-list">
                        <?php foreach ($expenses as $e): ?>
                            <li class="expense-item">
                                <div class="expense-details">
                                    <div class="expense-title">
                                        <?= htmlspecialchars($e['title']) ?>
                                    </div>
                                    <div class="expense-category">
                                        <i class="fas fa-tag"></i>
                                        <?= htmlspecialchars($e['category']) ?>
                                    </div>
                                </div>
                                <div class="expense-amount">
                                    -<?= number_format($e['amount'], 2) ?> MAD
                                </div>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="no-expenses">
                            <i class="fas fa-inbox"></i>
                            <p>No expenses yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>