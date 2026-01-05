<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Pesanan</title>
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
            background: var(--white);
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        main h2 {
            margin-top: 0;
            padding: 2rem 2rem 1rem 2rem;
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 700;
        }

        .search-container {
            margin: 1rem 2rem;
            display: flex;
            gap: 0.5rem;
        }

        .search-container input {
            flex: 1;
            padding: 0.5rem 1rem;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
        }

        .search-container button {
            background-color: var(--primary);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            color: var(--white);
        }

        .search-container button:hover {
            background-color: var(--primary-dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
            color: var(--text);
            margin-top: 1rem;
        }

        thead {
            background-color: var(--primary);
            color: var(--white);
        }

        thead th {
            padding: 12px 10px;
            text-align: left;
            font-weight: 700;
            border-bottom: 3px solid var(--primary-dark);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1.5px solid var(--border);
            transition: background-color 0.2s ease;
            vertical-align: top;
        }

        tbody tr:hover {
            background-color: var(--gray);
        }

        tbody td {
            padding: 10px 8px;
            vertical-align: top;
        }

        ul {
            margin: 0;
            padding-left: 18px;
            max-height: 120px;
            overflow-y: auto;
        }

        ul li {
            margin-bottom: 4px;
        }

        form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        select[name="status"] {
            padding: 0.35rem 0.5rem;
            font-size: 0.95rem;
            border: 1.5px solid var(--border);
            border-radius: 5px;
            transition: border-color 0.3s ease;
            font-family: inherit;
            cursor: pointer;
            min-width: 140px;
        }

        select[name="status"]:focus {
            border-color: var(--primary);
            outline: none;
        }

        button.btn {
            background-color: var(--primary);
            border: none;
            color: var(--white);
            padding: 0.45rem 1rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button.btn:hover {
            background-color: var(--primary-dark);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .delete-btn {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 0.35rem 0.7rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .delete-btn:hover {
            background-color: #cc0000;
        }

        @media (max-width: 800px) {
            thead th:nth-child(5), tbody td:nth-child(5) {
                display: none;
            }
            tbody td {
                font-size: 0.9rem;
            }
            form {
                flex-direction: column;
                align-items: stretch;
            }
            select[name="status"], button.btn {
                width: 100%;
                min-width: unset;
            }
            .action-buttons {
                flex-direction: column;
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
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="admin_orders.php" class="active">Pesanan</a></li>
                    <li><a href="admin_menu.php">Menu</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h2>Daftar Pesanan</h2>

        <div class="search-container">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Cari pesanan..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button type="submit">Cari</button>
                <?php if(isset($_GET['search'])): ?>
                    <a href="admin_orders.php" style="padding: 0.5rem 1rem; background: #ddd; border-radius: 8px; text-decoration: none; color: #333;">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 12%;">Kode</th>
                    <th style="width: 15%;">Atas Nama</th>
                    <th style="width: 15%;">Catatan</th>
                    <th style="width: 15%;">Tanggal Pemesanan</th>
                    <th style="width: 10%;">Total</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 12%;">Item Dipesan</th>
                    <th style="width: 8%;">Jumlah Item</th>
                    <th style="width: 13%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Build search query
                $search = '';
                if (isset($_GET['search']) && !empty($_GET['search'])) {
                    $searchTerm = $conn->real_escape_string($_GET['search']);
                    $search = "WHERE (code LIKE '%$searchTerm%' OR
                                customer_name LIKE '%$searchTerm%' OR
                                table_number LIKE '%$searchTerm%')";
                }

                // Query untuk mendapatkan pesanan
                $orders = $conn->query("SELECT * FROM orders $search ORDER BY id DESC");

                if ($orders && $orders->num_rows > 0) {
                    while ($order = $orders->fetch_assoc()) {
                        $items = $conn->query("SELECT * FROM order_items WHERE orders_id = {$order['id']}");
                        // Calculate total quantity of ordered items
                        $totalQuantity = 0;
                        while ($itemQtyCalc = $items->fetch_assoc()) {
                            $totalQuantity += $itemQtyCalc['quantity'];
                        }
                        // Reset items query result pointer for output
                        $items->data_seek(0);
                ?>
                    <tr>
                        <td><?= htmlspecialchars($order['code']) ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= nl2br(htmlspecialchars($order['catatan'])) ?></td>
                        <td><?= date('d M Y, H:i', strtotime($order['order_date'])) ?></td>
                        <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                        <td>
                            <?php
                            // Display status with Indonesian labels
                            switch ($order['status']) {
                                case 'pending':
                                    echo 'Belum Dibayar';
                                    break;
                                case 'paid':
                                    echo 'Sudah Dibayar';
                                    break;
                                case 'cancelled':
                                    echo 'Dibatalkan';
                                    break;
                                default:
                                    echo htmlspecialchars($order['status']);
                            }
                            ?>
                        </td>
                        <td>
                            <ul>
                                <?php while ($item = $items->fetch_assoc()) { ?>
                                    <li><?= htmlspecialchars($item['menu_name']) ?> - Rp <?= number_format($item['price'], 0, ',', '.') ?></li>
                                <?php } ?>
                            </ul>
                        </td>
                        <td><?= $totalQuantity ?></td>
                        <td>
                            <div class="action-buttons">
                                <form method="POST" action="update_status.php" onsubmit="return confirm('Yakin ingin mengubah status pesanan?');">
                                    <input type="hidden" name="orders_id" value="<?= $order['id'] ?>" />
                                    <select name="status" required>
                                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Belum Dibayar</option>
                                        <option value="paid" <?= $order['status'] == 'paid' ? 'selected' : '' ?>>Sudah Dibayar</option>
                                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                                    </select>
                                    <button type="submit" class="btn">Update</button>
                                </form>
                                <form method="POST" action="delete_order.php" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                    <input type="hidden" name="orders_id" value="<?= $order['id'] ?>" />
                                    <button type="submit" class="delete-btn">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="9" style="text-align:center; padding: 20px 0;">
                            <?= isset($_GET['search']) ? 'Tidak ditemukan pesanan yang sesuai' : 'Belum ada pesanan.' ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </main>
</body>
</html>
