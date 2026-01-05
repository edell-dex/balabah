<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';

// Get admin info
$admin_username = $_SESSION['admin_username'];

// Get total orders
$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

// Get total revenue (paid orders)
$total_revenue = $conn->query("SELECT SUM(total) as revenue FROM orders WHERE status = 'paid'")->fetch_assoc()['revenue'] ?? 0;

// Get pending orders
$pending_orders = $conn->query("SELECT COUNT(*) as pending FROM orders WHERE status = 'pending'")->fetch_assoc()['pending'];

// Get total menu items
$total_menu = $conn->query("SELECT COUNT(*) as menu FROM menu")->fetch_assoc()['menu'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        :root {
            --primary: #000000;
            --primary-dark: #333333;
            --bg: #ffffff;
            --text: #000000;
            --white: #ffffff;
            --gray: #f5f5f5;
            --border: #e0e0e0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        header {
            background-color: var(--primary);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-bg {
            width: 50px;
            height: 50px;
            background-color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: 2px solid var(--white);
        }

        .logo img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-text .main {
            font-size: 1.2rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1;
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }

        .logo-text .sub {
            font-size: 0.8rem;
            font-weight: 500;
            color: #ffffff;
            opacity: 0.8;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: #ffffff;
            font-weight: 600;
            border-radius: 6px;
            transition: background 0.2s;
        }

        nav a:hover, nav a.active {
            background-color: var(--primary-dark);
            color: #ffffff;
        }

        main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .welcome-section {
            background-color: var(--white);
            padding: 2rem;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .welcome-text h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .welcome-text p {
            color: #666;
            font-size: 1.1rem;
        }

        .user-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 0.7rem 1.5rem;
            background-color: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            background-color: var(--primary-dark);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            text-align: center;
        }

        .stat-card h3 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: #666;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .quick-actions {
            background-color: var(--white);
            padding: 2rem;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .quick-actions h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .action-card {
            background-color: var(--gray);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: var(--text);
            display: block;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .action-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .action-card p {
            color: #666;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .welcome-section {
                flex-direction: column;
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            nav ul {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <div class="logo-bg">
                    <img src="img/balabah.png" alt="Sunshine Coffee & Eatery">
                </div>
                <div class="logo-text">
                    <span class="main">BALABAH X BALE</span>
                    <span class="sub">ADMIN PANEL</span>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="admin_orders.php">Pesanan</a></li>
                    <li><a href="admin_menu.php">Menu</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="welcome-section">
            <div class="welcome-text">
                <h1>Selamat Datang, <?= htmlspecialchars($admin_username) ?>!</h1>
                <p>Kelola restoran BALABAH X BALE dengan mudah</p>
            </div>
            <div class="user-actions">
                <a href="change_password.php" class="btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                    </svg>
                    Ganti Password
                </a>
            </div>
        </section>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?= number_format($total_orders) ?></h3>
                <p>Total Pesanan</p>
            </div>
            <div class="stat-card">
                <h3>Rp <?= number_format($total_revenue, 0, ',', '.') ?></h3>
                <p>Total Pendapatan</p>
            </div>
            <div class="stat-card">
                <h3><?= number_format($pending_orders) ?></h3>
                <p>Pesanan Pending</p>
            </div>
            <div class="stat-card">
                <h3><?= number_format($total_menu) ?></h3>
                <p>Total Menu</p>
            </div>
        </div>

        <section class="quick-actions">
            <h2>Aksi Cepat</h2>
            <div class="actions-grid">
                <a href="admin_orders.php" class="action-card">
                    <h3>Kelola Pesanan</h3>
                    <p>Lihat dan update status pesanan</p>
                </a>
                <a href="admin_menu.php" class="action-card">
                    <h3>Kelola Menu</h3>
                    <p>Tambah, edit, atau hapus menu</p>
                </a>
                <a href="change_password.php" class="action-card">
                    <h3>Ganti Password</h3>
                    <p>Update password admin</p>
                </a>
                <a href="logout.php" class="action-card">
                    <h3>Keluar</h3>
                    <p>Logout dari panel admin</p>
                </a>
            </div>
        </section>
    </main>
</body>
</html>
