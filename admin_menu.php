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
    <title>Admin - Kelola Menu</title>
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
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .form-section {
            background: var(--white);
            flex: 1 1 350px;
            padding: 2rem;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            gap: 1rem;
            min-width: 320px;
        }

        .form-section h2 {
            margin: 0 0 1.5rem 0;
            font-weight: 700;
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.4rem;
        }

        form input[type="text"],
        form input[type="number"],
        form textarea,
        form input[type="file"] {
            width: 100%;
            padding: 0.8rem;
            font-size: 1rem;
            border: 2px solid var(--border);
            border-radius: 8px;
            transition: border-color 0.3s;
            font-family: inherit;
            resize: vertical;
        }

        form input[type="text"]:focus,
        form input[type="number"]:focus,
        form textarea:focus,
        form input[type="file"]:focus {
            border-color: var(--primary);
            outline: none;
        }

        form textarea {
            min-height: 80px;
            font-family: inherit;
        }

        .btn {
            background-color: var(--primary);
            border: none;
            color: var(--white);
            padding: 0.8rem 1.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 0.5rem;
        }

        .btn:hover {
            background-color: var(--primary-dark);
        }

        .table-section {
            background: var(--white);
            flex: 2 1 600px;
            padding: 2rem;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            overflow-x: auto;
            min-width: 320px;
        }

        .table-section h2 {
            margin: 0 0 1.5rem 0;
            font-weight: 700;
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.4rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
            color: var(--text);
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
        }

        tbody tr:hover {
            background-color: var(--gray);
        }

        tbody td {
            padding: 10px 8px;
            vertical-align: middle;
        }

        tbody img {
            border-radius: 5px;
            object-fit: cover;
            height: 50px;
            width: 50px;
            border: 1px solid var(--border);
        }

        a {
            color: #d32f2f;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #9a0007;
        }

        @media (max-width: 900px) {
            main {
                flex-direction: column;
                align-items: center;
            }
            .form-section, .table-section {
                flex: unset;
                width: 100%;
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
                    <li><a href="admin_orders.php">Pesanan</a></li>
                    <li><a href="admin_menu.php" class="active">Menu</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="form-section">
            <h2>Tambah Menu Baru</h2>
            <form action="add_menu.php" method="POST" enctype="multipart/form-data" novalidate>
                <input
                    type="text"
                    name="name"
                    placeholder="Nama Makanan"
                    required
                    pattern=".{1,100}"
                    title="Nama harus diisi dan maksimal 100 karakter"
                />
                <textarea
                    name="description"
                    placeholder="Deskripsi"
                    required
                    minlength="5"
                    maxlength="500"
                    title="Deskripsi harus diisi antara 5 sampai 500 karakter"
                ></textarea>
                <input
                    type="number"
                    name="price"
                    placeholder="Harga"
                    required
                    min="0"
                    step="100"
                    title="Harga harus angka positif"
                />
                <input
                    type="text"
                    name="category"
                    placeholder="Kategori"
                    required
                    pattern=".{1,50}"
                    title="Kategori harus diisi dan maksimal 50 karakter"
                />
                <input type="file" name="image" accept="image/*" required />
    <label for="status">Status Ketersediaan:</label>
    <select name="status" id="status" required>
        <option value="tersedia" selected>Tersedia</option>
        <option value="habis">Habis</option>
    </select>
    <br />
    <button class="btn" type="submit">Tambah</button>
            </form>
        </section>

        <section class="table-section">
            <h2>Daftar Menu</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM menu");
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td>
                                <form style="margin:0;" method="POST" action="update_status.php">
                                    <input type="hidden" name="menu_id" value="<?= $row['id'] ?>">
                                    <select name="availability_status" onchange="this.form.submit()">
                                        <option value="tersedia" <?= $row['availability_status'] === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                        <option value="habis" <?= $row['availability_status'] === 'habis' ? 'selected' : '' ?>>Habis</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <img
                                    src="uploads/<?= htmlspecialchars($row['image']) ?>"
                                    alt="Gambar <?= htmlspecialchars($row['name']) ?>"
                                    width="50"
                                />
                            </td>
                            <td>
                                <a
                                    href="delete_menu.php?id=<?= $row['id'] ?>"
                                    onclick="return confirm('Yakin ingin menghapus?')"
                                >Hapus</a>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">Belum ada menu.</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
