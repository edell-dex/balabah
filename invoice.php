<?php
require 'koneksi.php';

// Ambil kode pesanan dari URL
$orderCode = $_GET['code'] ?? '';

if (empty($orderCode)) {
    header("Location: index.php");
    exit;
}

// Query untuk mendapatkan data pesanan
$orderQuery = $conn->prepare("SELECT * FROM orders WHERE code = ?");
$orderQuery->bind_param("s", $orderCode);
$orderQuery->execute();
$orderResult = $orderQuery->get_result();

if ($orderResult->num_rows === 0) {
    header("Location: index.php");
    exit;
}

$order = $orderResult->fetch_assoc();

// Query untuk mendapatkan item pesanan
$itemsQuery = $conn->prepare("SELECT * FROM order_items WHERE orders_id = ?");
$itemsQuery->bind_param("i", $order['id']);
$itemsQuery->execute();
$itemsResult = $itemsQuery->get_result();
$items = $itemsResult->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Pesanan - Sunshine Coffee & Eatery</title>
    <style>
        :root {
            --primary: #000000;
            --primary-dark: #333333;
            --bg: #ffffff;
            --text: #000000;
            --white: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 3rem auto;
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .invoice-header {
            background-color: var(--primary);
            padding: 2rem;
            text-align: center;
            color: var(--white);
            position: relative;
        }
        
        .invoice-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: linear-gradient(90deg,
                var(--primary-dark) 0%,
                var(--primary) 50%,
                var(--primary-dark) 100%);
        }
        
        .logo {
            width: 100px;
            margin: 0 auto 1rem;
        }
        
        .logo img {
            width: 100%;
            height: auto;
        }
        
        .invoice-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }
        
        .order-code {
            display: inline-block;
            background-color: white;
            color: black;
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 1rem 0;
            letter-spacing: 1px;
        }
        
        .invoice-body {
            padding: 2.5rem;
        }
        
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        
        .info-box {
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .info-box h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.5rem;
        }
        
        .info-box p {
            margin-bottom: 0.5rem;
            color: var(--text);
        }
        
        .info-box strong {
            color: var(--primary);
            font-weight: 600;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }
        
        thead {
            background-color: var(--primary);
            color: var(--white);
        }
        
        th {
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 1rem;
            border-bottom: 1px solid var(--border);
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .text-right {
            text-align: right;
        }
        
        .total-row {
            background-color: var(--white);
            font-weight: 700;
        }
        
        .total-row td {
            padding: 1.2rem 1rem;
            font-size: 1.1rem;
        }
        
        .total-amount {
            color: var(--primary);
            font-size: 1.3rem;
        }
        
        .note {
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 2rem;
            border-left: 4px solid var(--primary);
        }
        
        .note p {
            color: var(--text);
            font-weight: 500;
        }

        .note strong {
            color: var(--primary);
        }
        
        .actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2.5rem;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-secondary {
            background-color: var(--text);
            color: var(--white);
        }
        
        .btn-secondary:hover {
            background-color: #111;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        @media print {
            body {
                background: none;
            }
            
            .invoice-container {
                box-shadow: none;
                margin: 0;
            }
            
            .actions {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .invoice-container {
                margin: 1rem;
                border-radius: 12px;
            }
            
            .invoice-body {
                padding: 1.5rem;
            }
            
            .order-info {
                grid-template-columns: 1fr;
            }
            
            .actions {
                flex-direction: column;
                gap: 0.8rem;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .invoice-header {
                padding: 1.5rem 1rem;
            }
            
            .invoice-title {
                font-size: 1.5rem;
            }
            
            th, td {
                padding: 0.8rem 0.5rem;
                font-size: 0.9rem;
            }
            
            .total-row td {
                font-size: 1rem;
            }
            
            .total-amount {
                font-size: 1.1rem;
            }
        }
        /* Modal Konfirmasi */
#confirmModal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}

#confirmModal > div {
    background: var(--white);
    padding: 2rem;
    border-radius: 12px;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

#confirmModal h3 {
    color: var(--text);
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
}

#confirmModal p {
    margin-bottom: 2rem;
    color: var(--text);
}

#confirmModal button {
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

#confirmYes {
    background: var(--primary);
    color: var(--white);
}

#confirmYes:hover {
    background: var(--primary-dark);
}

#confirmNo {
    background: var(--border);
    color: var(--text);
}

#confirmNo:hover {
    background: #e0e0e0;
}
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="logo">
                <img src="img/balabah.png" alt="Sunshine Coffee & Eatery">
            </div>
            <h1 class="invoice-title">INVOICE PESANAN</h1>
            <div class="order-code"><?= htmlspecialchars($order['code']) ?></div>
        </div>
        
        <div class="invoice-body">
            <div class="order-info">
                <div class="info-box">
                    <h3>Informasi Pesanan</h3>
                    <p><strong>Tanggal:</strong> <?= date('d M Y, H:i', strtotime($order['order_date'])) ?></p>
                    <p><strong>Status:</strong>
                        <?php
                            switch($order['status']) {
                                case 'pending': echo '<span style="color: #d32f2f;">Belum Dibayar</span>'; break;
                                case 'paid': echo '<span style="color: #388e3c;">Sudah Dibayar</span>'; break;
                                case 'cancelled': echo '<span style="color: #757575;">Dibatalkan</span>'; break;
                                default: echo htmlspecialchars($order['status']);
                            }
                        ?>
                    </p>
                </div>
                
                <div class="info-box">
                    <h3>Informasi Pelanggan</h3>
                    <p><strong>Nama:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                    <?php if (!empty($order['catatan'])): ?>
                    <p><strong>Catatan:</strong><br><?= nl2br(htmlspecialchars($order['catatan'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['menu_name']) ?></td>
                        <td class="text-right">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= htmlspecialchars($item['quantity']) ?></td>
                        <td class="text-right">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <tr class="total-row">
                        <td colspan="3" class="text-right"><strong>TOTAL</strong></td>
                        <td class="text-right total-amount">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>
            
            <div class="note">
                <p><strong>Catatan:</strong> Silakan tunjukkan kode pesanan ini ke kasir. Terima kasih telah memesan di BalabahXBale.</p>
            </div>
            
<div class="actions">
    <button onclick="showConfirmModal()" class="btn btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Kembali ke Menu
    </button>
    <button onclick="window.print()" class="btn btn-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/>
            <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
        </svg>
        Cetak
    </button>
</div>
<div id="confirmModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; padding: 2rem; border-radius: 12px; max-width: 400px; text-align: center;">
        <h3 style="margin-bottom: 1.5rem; color: var(--secondary);">Ingin memesan lagi?</h3>
        <p style="margin-bottom: 2rem;">Anda akan kembali ke halaman menu utama.</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <button id="confirmYes" style="padding: 0.8rem 1.5rem; background: var(--primary); border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">Ya, Pesan Lagi</button>
            <button id="confirmNo" style="padding: 0.8rem 1.5rem; background: #f0f0f0; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">Tidak</button>
        </div>
    </div>
</div>
<script>
    function showConfirmModal() {
        const modal = document.getElementById('confirmModal');
        modal.style.display = 'flex';
        
        document.getElementById('confirmYes').onclick = function() {
            window.location.href = 'index.php';
        };
        
        document.getElementById('confirmNo').onclick = function() {
            modal.style.display = 'none';
        };
    }
</script>
</body>
</html>