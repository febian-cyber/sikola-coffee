<?php
require_once 'includes/config.php';

$menu_items = $pdo->query("SELECT m.*, c.name as category_name, c.type 
                          FROM menu_items m 
                          LEFT JOIN categories c ON m.category_id = c.id 
                          WHERE m.is_available = 1 
                          ORDER BY c.type, c.name, m.name")->fetchAll();

$message = '';
$success = false;

if (isset($_SESSION['success'])) {
    $message = $_SESSION['success'];
    $success = true;
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    $message = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Online - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #0a0a0a; color: #fff; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 0;
        }
        nav { display: flex; justify-content: space-between; align-items: center; }
        .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo h1 {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .logo span { font-size: 12px; color: #888; -webkit-text-fill-color: #888; }
        .nav-links { list-style: none; display: flex; gap: 30px; align-items: center; }
        .nav-links a {
            color: #aaa;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #ff6b6b, #f5c842);
            transition: width 0.3s ease;
        }
        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
        .nav-links a:hover, .nav-links a.active { color: #fff; }
        .nav-cta {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            padding: 8px 20px;
            border-radius: 50px;
            color: #0a0a0a !important;
            font-weight: 700 !important;
        }
        .nav-cta::after { display: none !important; }
        .menu-toggle { display: none; flex-direction: column; gap: 6px; cursor: pointer; }
        .menu-toggle span { width: 28px; height: 3px; background: #fff; border-radius: 3px; transition: all 0.3s ease; }
        .menu-toggle.active span:nth-child(1) { transform: rotate(45deg) translate(6px, 6px); }
        .menu-toggle.active span:nth-child(2) { opacity: 0; }
        .menu-toggle.active span:nth-child(3) { transform: rotate(-45deg) translate(6px, -6px); }

        .order-page { padding: 120px 0 60px; }
        .page-title { text-align: center; font-size: 48px; font-weight: 900; margin-bottom: 10px; }
        .page-title .highlight { background: linear-gradient(135deg, #ff6b6b, #f5c842); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .page-subtitle { text-align: center; color: #888; margin-bottom: 40px; }
        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .alert-success { background: rgba(46,204,113,0.15); color: #2ecc71; border: 1px solid rgba(46,204,113,0.2); }
        .alert-error { background: rgba(231,76,60,0.15); color: #e74c3c; border: 1px solid rgba(231,76,60,0.2); }
        .order-wrapper { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
        .order-menu-grid { display: grid; grid-template-columns: 1fr; gap: 10px; }
        .order-menu-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 15px 20px;
            transition: all 0.3s ease;
        }
        .order-menu-item:hover { border-color: rgba(255,107,107,0.2); background: rgba(255,255,255,0.05); }
        .item-detail h4 { font-size: 16px; }
        .item-category { font-size: 12px; color: #888; }
        .item-price { font-weight: 700; color: #ff6b6b; }
        .btn-add {
            padding: 5px 15px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            border: none;
            border-radius: 50px;
            font-size: 20px;
            font-weight: 700;
            color: #0a0a0a;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-add:hover { transform: scale(1.1); box-shadow: 0 0 30px rgba(255,107,107,0.3); }
        .order-cart {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 25px;
            position: sticky;
            top: 100px;
        }
        .order-cart h2 { font-size: 20px; margin-bottom: 20px; }
        .empty-cart { text-align: center; color: #555; padding: 30px 0; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .btn-remove { background: rgba(231,76,60,0.2); color: #e74c3c; border: none; border-radius: 50%; width: 24px; height: 24px; cursor: pointer; transition: all 0.3s ease; }
        .btn-remove:hover { background: rgba(231,76,60,0.4); }
        .cart-total { display: flex; justify-content: space-between; font-size: 20px; font-weight: 700; padding: 15px 0; border-top: 2px solid rgba(255,255,255,0.05); margin: 10px 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #ff6b6b;
            outline: none;
            background: rgba(255,255,255,0.08);
        }
        .form-group textarea { min-height: 60px; resize: vertical; }
        .form-group input::placeholder, .form-group textarea::placeholder { color: #555; }
        .btn-block { width: 100%; padding: 14px; }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        .btn-primary { background: linear-gradient(135deg, #ff6b6b, #f5c842); color: #0a0a0a; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(255,107,107,0.3); }
        select option { background: #1a1a1a; color: #fff; }

        .footer-navbar {
            background: rgba(10,10,10,0.9);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255,255,255,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 20px 0;
            position: sticky;
            bottom: 0;
            z-index: 999;
        }
        .footer-nav-links { display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; }
        .footer-nav-links a {
            color: #888;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .footer-nav-links a:hover { color: #fff; background: rgba(255,255,255,0.05); }
        .footer-nav-links a.active { color: #ff6b6b; background: rgba(255,107,107,0.1); }

        /* Menu Item dengan Gambar di Order */
        .order-menu-item .item-image {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
            margin-right: 15px;
        }
        .order-menu-item .item-info {
            display: flex;
            align-items: center;
            flex: 1;
        }
        .order-menu-item .item-detail {
            flex: 1;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(10,10,10,0.98);
                backdrop-filter: blur(20px);
                flex-direction: column;
                padding: 20px;
                gap: 15px;
                border-bottom: 1px solid rgba(255,255,255,0.05);
            }
            .nav-links.open { display: flex; }
            .menu-toggle { display: flex; }
            .page-title { font-size: 32px; }
            .order-wrapper { grid-template-columns: 1fr; }
            .order-cart { position: relative; top: 0; }
            .footer-nav-links { gap: 5px; }
            .footer-nav-links a { font-size: 11px; padding: 5px 12px; }
        }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">
                    <h1>SIKOLA</h1>
                    <span>Coffee & Eatery</span>
                </a>
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="order.php" class="active">Pesan</a></li>
                    <li><a href="reservation.php">Reservasi</a></li>
                    <li><a href="admin/login.php" class="nav-cta">Admin</a></li>
                </ul>
                <div class="menu-toggle" id="menuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <section class="order-page">
        <div class="container">
            <h1 class="page-title">🛍️ <span class="highlight">Pesan</span> Sekarang</h1>
            <p class="page-subtitle">Pilih menu favoritmu dan checkout dengan mudah!</p>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $success ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="order-wrapper">
                <div class="order-menu">
                    <h2 style="margin-bottom:15px;">☕ Pilih Menu</h2>
                    <div class="order-menu-grid">
                        <?php foreach ($menu_items as $item): ?>
                            <div class="order-menu-item" data-id="<?php echo $item['id']; ?>" 
                                 data-name="<?php echo $item['name']; ?>" 
                                 data-price="<?php echo $item['price']; ?>">
                                <div class="item-info">
                                    <?php 
                                    $folder = $item['type'] == 'makanan' ? 'makanan' : 'minuman';
                                    $image_path = 'uploads/' . $folder . '/' . $item['image'];
                                    if ($item['image'] && file_exists($image_path)): 
                                    ?>
                                        <img src="<?php echo $image_path; ?>" alt="<?php echo $item['name']; ?>" class="item-image">
                                    <?php else: ?>
                                        <div class="item-image" style="background:linear-gradient(135deg,#1a1a1a,#2a2a2a);display:flex;align-items:center;justify-content:center;font-size:24px;">
                                            <?php echo $item['type'] == 'makanan' ? '🍽️' : '☕'; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="item-detail">
                                        <h4><?php echo $item['name']; ?></h4>
                                        <span class="item-category"><?php echo $item['category_name']; ?></span>
                                        <span class="item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                                    </div>
                                </div>
                                <button class="btn-add" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo $item['name']; ?>', <?php echo $item['price']; ?>)">+</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="order-cart">
                    <h2>🛒 Keranjang</h2>
                    <div id="cart-items">
                        <p class="empty-cart">Belum ada pesanan</p>
                    </div>
                    <div class="cart-total">
                        <span>Total:</span>
                        <span id="cart-total-amount">Rp 0</span>
                    </div>

                    <form method="POST" action="process_order.php" id="order-form">
                        <input type="hidden" name="order_items" id="order-items-input">
                        <div class="form-group">
                            <label>Nama Lengkap *</label>
                            <input type="text" name="customer_name" id="customer_name" placeholder="Masukkan nama kamu" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor WhatsApp</label>
                            <input type="text" name="customer_phone" id="customer_phone" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label>Tipe Pesanan</label>
                            <select name="order_type" id="order_type">
                                <option value="dine_in">🍽️ Makan di Tempat</option>
                                <option value="takeaway">🛍️ Takeaway</option>
                                <option value="delivery">🛵 Delivery</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="notes" id="notes" placeholder="Misal: tingkat kepedasan, alergi, dll."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" onclick="return submitOrder()">Pesan Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <div class="footer-navbar">
        <div class="container">
            <div class="footer-nav-links">
                <a href="index.php">🏠 Home</a>
                <a href="menu.php">☕ Menu</a>
                <a href="order.php" class="active">🛍️ Pesan</a>
                <a href="reservation.php">📅 Reservasi</a>
                <a href="admin/login.php">🔐 Admin</a>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function addToCart(id, name, price) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            updateCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCart();
        }

        function updateCart() {
            const cartDiv = document.getElementById('cart-items');
            const totalSpan = document.getElementById('cart-total-amount');
            const hiddenInput = document.getElementById('order-items-input');

            if (cart.length === 0) {
                cartDiv.innerHTML = '<p class="empty-cart">Belum ada pesanan</p>';
                totalSpan.textContent = 'Rp 0';
                hiddenInput.value = '';
                return;
            }

            let html = '';
            let total = 0;
            cart.forEach(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                html += `
                    <div class="cart-item">
                        <span>${item.name} (${item.quantity}x)</span>
                        <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                        <button onclick="removeFromCart(${item.id})" class="btn-remove">✕</button>
                    </div>
                `;
            });

            cartDiv.innerHTML = html;
            totalSpan.textContent = 'Rp ' + total.toLocaleString('id-ID');
            hiddenInput.value = JSON.stringify(cart);
        }

        function submitOrder() {
            if (cart.length === 0) {
                alert('⚠️ Silakan pilih menu terlebih dahulu!');
                return false;
            }
            const name = document.getElementById('customer_name').value;
            if (!name.trim()) {
                alert('⚠️ Silakan isi nama lengkap!');
                return false;
            }
            return true;
        }

        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');
        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('active');
            navLinks.classList.toggle('open');
        });
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                menuToggle.classList.remove('active');
                navLinks.classList.remove('open');
            });
        });

        <?php if (isset($_GET['item'])): ?>
            document.addEventListener('DOMContentLoaded', function() {
                const itemId = <?php echo (int)$_GET['item']; ?>;
                const itemElement = document.querySelector(`.order-menu-item[data-id="${itemId}"]`);
                if (itemElement) {
                    const name = itemElement.dataset.name;
                    const price = parseFloat(itemElement.dataset.price);
                    addToCart(itemId, name, price);
                }
            });
        <?php endif; ?>
    </script>

</body>
</html>