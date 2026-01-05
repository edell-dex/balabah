<?php
require_once 'koneksi.php';
// Ambil semua menu dan kategori
$menus = [];
$categories = [];
$result = $conn->query("SELECT * FROM menu WHERE availability_status = 'tersedia'");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menus[] = $row;
        $categories[] = $row['category'];
    }
}
$categories = array_unique($categories);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <style>
        :root {
            --primary: #000000;
            --primary-dark: #333333;
            --bg: #ffffff;
            --text: #000000;
            --white: #ffffff;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg); color: var(--text); }
        header { background-color: var(--primary); padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 100; }
        .header-container { max-width: 1200px; margin: 0 auto; padding: 0 1rem; display: flex; justify-content: space-between; align-items: center; }
        .logo { display: flex; align-items: center; gap: 0.5rem; }
        .logo-bg { width: 60px; height: 60px; background-color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border: 3px solid var(--white); }
        .logo img { height: 50px; width: auto; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); }
        .logo-text { display: flex; flex-direction: column; }
        .logo-text .main { font-size: 1.4rem; font-weight: 800; color: #ffffff; line-height: 1; letter-spacing: -0.5px; text-transform: uppercase; }
        .logo-text .sub { font-size: 0.85rem; font-weight: 500; color: #ffffff; opacity: 0.8; letter-spacing: 1px; text-transform: uppercase; }
        nav ul { display: flex; list-style: none; gap: 1.5rem; align-items: center; }
        nav a { text-decoration: none; color: #ffffff; font-weight: 600; padding: 0.5rem 0; position: relative; }
        nav a.active::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 3px; background-color: #ffffff; }
        nav a.active { font-weight: 700; }
        main { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .category-filters { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
        .category-btn { padding: 0.5rem 1.2rem; background-color: var(--primary); border: none; border-radius: 20px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: background 0.2s; color: #fff; }
        .category-btn.active, .category-btn:hover { background-color: var(--primary-dark); color: #fff; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .menu-item { background-color: var(--white); border-radius: 14px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.08); transition: transform 0.3s; display: flex; flex-direction: column; }
        .menu-item:hover { transform: translateY(-5px); }
        .menu-item img { width: 100%; height: 200px; object-fit: cover; }
        .menu-item-content { padding: 1.2rem 1.2rem 1rem 1.2rem; flex: 1; display: flex; flex-direction: column; }
        .menu-item h3 { margin-bottom: 0.5rem; font-size: 1.15rem; font-weight: 700; }
        .menu-item p { color: #666; margin-bottom: 1rem; font-size: 0.97rem; }
        .menu-item .price { font-weight: bold; color: #000; display: block; margin-bottom: 1rem; font-size: 1.1rem; }
        .add-to-cart { width: 100%; padding: 0.7rem; background-color: var(--primary); color: #fff; border: none; border-radius: 7px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: background-color 0.3s; margin-top: auto; }
        .add-to-cart:hover { background-color: var(--primary-dark); color: #fff; }
        /* Cart Modal */
        .cart-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .cart-overlay.active { opacity: 1; visibility: visible; }
        .cart-modal { position: fixed; top: 0; right: 0; width: 100%; max-width: 400px; height: 100vh; background-color: var(--white); box-shadow: -5px 0 15px rgba(0,0,0,0.1); padding: 1.5rem; transform: translateX(100%); transition: transform 0.3s; z-index: 1000; display: flex; flex-direction: column; }
        .cart-modal.open { transform: translateX(0); }
        .cart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--primary); }
        .cart-items { flex-grow: 1; overflow-y: auto; margin-bottom: 1rem; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #eee; }
        .cart-item-info { flex-grow: 1; }
        .cart-item-actions { display: flex; align-items: center; gap: 0.5rem; }
        .cart-item-actions button { background: none; border: none; cursor: pointer; font-weight: bold; font-size: 1.1rem; }
        .remove-item { color: #ff4d4d; }
        .cart-total { font-weight: bold; font-size: 1.2rem; text-align: right; margin: 1rem 0; }
        .checkout-form input { width: 100%; padding: 0.8rem; margin-bottom: 1rem; border: 1px solid #ddd; border-radius: 5px; }
        .checkout-btn { width: 100%; padding: 0.8rem; background-color: var(--primary-dark); color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
        .checkout-btn:hover { background-color: #e6a900; }
        .close-cart { background: none; border: none; font-size: 1.5rem; cursor: pointer; }
        .order-confirmation { display: none; text-align: center; padding: 2rem 0; }
        .order-confirmation h3 { margin-bottom: 1rem; color: var(--primary-dark); }
        .order-code { font-size: 1.5rem; font-weight: bold; margin: 1rem 0; color: var(--text); }
        @media (max-width: 768px) { .menu-grid { grid-template-columns: 1fr; } }
        .cart-icon-btn {
            background: #fff;
            border: none;
            cursor: pointer;
            position: relative;
            padding: 0;
            margin-left: 1.5rem;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: box-shadow 0.2s, background 0.2s;
        }
        .cart-icon-btn:hover {
            background: var(--primary-dark);
            box-shadow: 0 4px 16px rgba(0,0,0,0.13);
        }
        .cart-icon-btn svg {
            width: 26px;
            height: 26px;
            color: #000000;
            transition: color 0.2s;
        }
        .cart-icon-btn:hover svg {
            color: #ffffff;
        }
        .cart-count {
            position: absolute;
            top: 4px;
            right: 4px;
            background-color: var(--primary-dark);
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            min-width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 6px rgba(0,0,0,0.15);
            z-index: 2;
            border: 2px solid #fff;
        }
        @media (max-width: 768px) {
            .cart-icon-btn { width: 38px; height: 38px; }
            .cart-icon-btn svg { width: 20px; height: 20px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <div class="logo-bg">
                    <img src="img/balabah.png" alt="Sunshine Coffee & Eatery" width="1000" height="1000">
                </div>
                <div class="logo-text">
                    <span class="main">BALABAH</span>
                    <span class="sub">X BALE</span>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="homepage.php">Beranda</a></li>
                    <li><a href="index.php" class="active">Menu</a></li>
                    <li>
                        <button class="cart-icon-btn" id="cartButton" aria-label="Keranjang">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A2 2 0 008.48 19h7.04a2 2 0 001.83-1.3L17 13M7 13V6a1 1 0 011-1h6a1 1 0 011 1v7" /></svg>
                            <span class="cart-count" id="cartCount">0</span>
                        </button>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="category-filters" id="categoryFilters">
            <button class="category-btn active" data-category="all">Semua</button>
            <?php foreach ($categories as $cat): ?>
                <button class="category-btn" data-category="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="menu-grid" id="menuGrid">
            <?php foreach ($menus as $item): ?>
                <div class="menu-item" data-category="<?= htmlspecialchars($item['category']) ?>">
                    <img src="uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <div class="menu-item-content">
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <p><?= htmlspecialchars($item['description']) ?></p>
                        <span class="price">Rp <?= number_format($item['price'], 0, ',', '.') ?></span>
                        <button class="add-to-cart"
                            data-id="<?= $item['id'] ?>"
                            data-name="<?= htmlspecialchars($item['name']) ?>"
                            data-price="<?= $item['price'] ?>">
                            Tambah
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
    <!-- Cart Modal & Overlay -->
    <div class="cart-overlay" id="cartOverlay"></div>
    <div class="cart-modal" id="cartModal">
        <div class="cart-header">
            <h2>Keranjang Belanja</h2>
            <button class="close-cart" id="closeCart">×</button>
        </div>
        <div class="cart-items" id="cartItems"></div>
        <div class="cart-total">Total: Rp <span id="cartTotal">0</span></div>
            <div class="checkout-form" id="checkoutForm">
                <input type="text" id="customerName" placeholder="Nama Pemesan" required>
                <textarea id="customerNote" placeholder="Catatan (opsional)" rows="3" style="width: 100%; padding: 0.8rem; margin-bottom: 1rem; border: 1px solid #ddd; border-radius: 5px; resize: vertical;"></textarea>
                <button class="checkout-btn" id="checkoutBtn">Pesan Sekarang</button>
            </div>
        <div class="order-confirmation" id="orderConfirmation">
            <h3>Pesanan Berhasil!</h3>
            <p>Terima kasih telah memesan di Sunshine Coffee & Eatery</p>
            <div class="order-code" id="orderCode"></div>
            <p>Silakan tunjukkan kode ini ke kasir</p>
        </div>
    </div>
    <script>
    // FILTER KATEGORI
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const cat = btn.dataset.category;
            document.querySelectorAll('.menu-item').forEach(item => {
                if (cat === 'all' || item.dataset.category === cat) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    // KERANJANG
    let cart = [];
    const cartButton = document.getElementById('cartButton');
    const cartCount = document.getElementById('cartCount');
    const cartModal = document.getElementById('cartModal');
    const cartOverlay = document.getElementById('cartOverlay');
    const closeCartBtn = document.getElementById('closeCart');
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const checkoutForm = document.getElementById('checkoutForm');
    const orderConfirmation = document.getElementById('orderConfirmation');
    const orderCode = document.getElementById('orderCode');
    const checkoutBtn = document.getElementById('checkoutBtn');
    cartButton.addEventListener('click', openCart);
    closeCartBtn.addEventListener('click', closeCart);
    cartOverlay.addEventListener('click', closeCart);
    function openCart() {
        cartModal.classList.add('open');
        cartOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        updateCartUI();
    }
    function closeCart() {
        cartModal.classList.remove('open');
        cartOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', addToCart);
    });
    function addToCart(e) {
        const id = parseInt(e.target.dataset.id);
        const name = e.target.dataset.name;
        const price = parseInt(e.target.dataset.price);
        const existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({ id, name, price, quantity: 1 });
        }
        updateCartCount();
        showCartNotification(name);
    }
    function updateCartCount() {
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        cartCount.textContent = totalItems;
    }
    function showCartNotification(itemName) {
        const notification = document.createElement('div');
        notification.style.position = 'fixed';
        notification.style.bottom = '20px';
        notification.style.right = '20px';
        notification.style.backgroundColor = '#ff0000';
        notification.style.color = '#ffffff';
        notification.style.padding = '10px 20px';
        notification.style.borderRadius = '5px';
        notification.style.boxShadow = '0 3px 10px rgba(0,0,0,0.2)';
        notification.style.zIndex = '1000';
        notification.style.animation = 'fadeIn 0.3s';
        notification.textContent = `${itemName} ditambahkan ke keranjang`;
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.style.animation = 'fadeOut 0.3s';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 2000);
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fadeOut {
                from { opacity: 1; transform: translateY(0); }
                to { opacity: 0; transform: translateY(20px); }
            }
        `;
        document.head.appendChild(style);
    }
    function updateCartUI() {
        if (cart.length === 0) {
            cartItems.innerHTML = '<p>Keranjang Anda kosong.</p>';
            cartTotal.textContent = '0';
            return;
        }
        cartItems.innerHTML = '';
        let total = 0;
        cart.forEach(item => {
            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item';
            cartItem.innerHTML = `
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>Rp ${item.price.toLocaleString('id-ID')} x ${item.quantity}</p>
                </div>
                <div class="cart-item-actions">
                    <button class="decrease-item" data-id="${item.id}">-</button>
                    <span>${item.quantity}</span>
                    <button class="increase-item" data-id="${item.id}">+</button>
                    <button class="remove-item" data-id="${item.id}">×</button>
                </div>
            `;
            cartItems.appendChild(cartItem);
            total += item.price * item.quantity;
        });
        cartTotal.textContent = total.toLocaleString('id-ID');
        document.querySelectorAll('.decrease-item').forEach(btn => btn.addEventListener('click', decreaseItem));
        document.querySelectorAll('.increase-item').forEach(btn => btn.addEventListener('click', increaseItem));
        document.querySelectorAll('.remove-item').forEach(btn => btn.addEventListener('click', removeItem));
    }
    function decreaseItem(e) {
        const id = parseInt(e.target.dataset.id);
        const item = cart.find(item => item.id === id);
        if (item.quantity > 1) {
            item.quantity -= 1;
        } else {
            cart = cart.filter(item => item.id !== id);
        }
        updateCartUI();
        updateCartCount();
    }
    function increaseItem(e) {
        const id = parseInt(e.target.dataset.id);
        const item = cart.find(item => item.id === id);
        item.quantity += 1;
        updateCartUI();
        updateCartCount();
    }
    function removeItem(e) {
        const id = parseInt(e.target.dataset.id);
        cart = cart.filter(item => item.id !== id);
        updateCartUI();
        updateCartCount();
    }
        checkoutBtn.addEventListener('click', () => {
            const customerName = document.getElementById('customerName').value.trim();
            const customerNote = document.getElementById('customerNote').value.trim();
            if (!customerName) { alert('Mohon masukkan nama pemesan'); return; }
            if (cart.length === 0) { alert('Keranjang Anda kosong'); return; }
            const orderCode = 'SUN' + Date.now().toString().slice(-6);
            const orderData = {
                code: orderCode,
                customer_name: customerName,
                catatan: customerNote,
                items: cart,
                total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0)
            };
            fetch('submit_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = `invoice.php?code=${data.code}`;
                } else {
                    alert('Gagal memproses pesanan. Silakan coba lagi.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses pesanan.');
            });
        });
    </script>
</body>
</html>