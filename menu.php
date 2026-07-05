<?php
require_once 'includes/config.php';

$type_filter = isset($_GET['type']) ? $_GET['type'] : '';

$sql = "SELECT m.*, c.name as category_name, c.type 
        FROM menu_items m 
        LEFT JOIN categories c ON m.category_id = c.id 
        WHERE m.is_available = 1";
if ($type_filter == 'makanan' || $type_filter == 'minuman') {
    $sql .= " AND c.type = '$type_filter'";
}
$sql .= " ORDER BY c.type, c.name, m.name";
$menu_items = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== HEADER ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 0;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .logo h1 {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .logo span {
            font-size: 12px;
            color: #888;
        }
        .nav-links {
            list-style: none;
            display: flex;
            gap: 30px;
            align-items: center;
        }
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
        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }
        .nav-links a:hover,
        .nav-links a.active {
            color: #fff;
        }
        .nav-cta {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            padding: 8px 20px;
            border-radius: 50px;
            color: #0a0a0a !important;
            font-weight: 700 !important;
        }
        .nav-cta::after {
            display: none !important;
        }
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
        }
        .menu-toggle span {
            width: 28px;
            height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: all 0.3s ease;
        }
        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }
        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* ===== MENU PAGE ===== */
        .menu-page {
            padding: 120px 0 60px;
        }
        .page-title {
            text-align: center;
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 10px;
        }
        .page-title .highlight {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .page-subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 40px;
        }

        .menu-tabs {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 12px 30px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 50px;
            text-decoration: none;
            color: #888;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .filter-btn:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            border-color: transparent;
        }

        .menu-grid-full {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        .menu-card-full {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s ease;
        }
        .menu-card-full:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 107, 107, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }
        .menu-image-full {
            height: 220px;
            background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .menu-image-full img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .menu-image-full .no-image {
            font-size: 60px;
            opacity: 0.3;
        }
        .menu-image-full .placeholder-text {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.7);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            color: #fff;
            white-space: nowrap;
        }
        .menu-info-full {
            padding: 25px;
        }
        .menu-info-full h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        .category-tag {
            display: inline-block;
            padding: 2px 14px;
            background: rgba(255, 107, 107, 0.15);
            color: #ff6b6b;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin: 5px 0 10px;
        }
        .menu-info-full p {
            color: #888;
            font-size: 14px;
            line-height: 1.6;
            margin: 10px 0 15px;
        }
        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .price {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn {
            padding: 8px 24px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(255, 107, 107, 0.3);
        }
        .btn-disabled {
            background: rgba(255, 255, 255, 0.05);
            color: #555;
            cursor: not-allowed;
        }
        .empty-message {
            text-align: center;
            padding: 60px;
            color: #888;
            font-size: 18px;
        }

        /* ===== FOOTER NAVBAR ===== */
        .footer-navbar {
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px 0;
            position: sticky;
            bottom: 0;
            z-index: 999;
        }
        .footer-nav-links {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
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
        .footer-nav-links a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }
        .footer-nav-links a.active {
            color: #ff6b6b;
            background: rgba(255, 107, 107, 0.1);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(10, 10, 10, 0.98);
                backdrop-filter: blur(20px);
                flex-direction: column;
                padding: 20px;
                gap: 15px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }
            .nav-links.open {
                display: flex;
            }
            .menu-toggle {
                display: flex;
            }
            .page-title {
                font-size: 32px;
            }
            .menu-grid-full {
                grid-template-columns: 1fr;
            }
            .footer-nav-links {
                gap: 5px;
            }
            .footer-nav-links a {
                font-size: 11px;
                padding: 5px 12px;
            }
            .menu-tabs {
                gap: 8px;
            }
            .filter-btn {
                padding: 8px 16px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== HEADER ===== -->
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">
                    <h1>SIKOLA</h1>
                    <span>Coffee & Eatery</span>
                </a>
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php" class="active">Menu</a></li>
                    <li><a href="order.php">Pesan</a></li>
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

    <!-- ===== MENU PAGE ===== -->
    <section class="menu-page">
        <div class="container">
            <h1 class="page-title">☕ <span class="highlight">Menu</span> Kami</h1>
            <p class="page-subtitle">Pilih menu favoritmu dan pesan sekarang!</p>

            <div class="menu-tabs">
                <a href="menu.php" class="filter-btn <?php echo $type_filter == '' ? 'active' : ''; ?>">🔥 Semua</a>
                <a href="menu.php?type=minuman" class="filter-btn <?php echo $type_filter == 'minuman' ? 'active' : ''; ?>">☕ Minuman</a>
                <a href="menu.php?type=makanan" class="filter-btn <?php echo $type_filter == 'makanan' ? 'active' : ''; ?>">🍽️ Makanan</a>
            </div>

            <div class="menu-grid-full">
                <?php if (count($menu_items) > 0): ?>
                    <?php foreach ($menu_items as $item): ?>
                        <div class="menu-card-full">
                            <div class="menu-image-full">
                                <?php
                                $folder = $item['type'] == 'makanan' ? 'makanan' : 'minuman';
                                // Cek file gambar dengan case insensitive
$image_path = 'uploads/' . $folder . '/' . $item['image'];
$image_exists = false;

// Cek berbagai kemungkinan nama file
$possible_names = [
    $item['image'],
    strtolower($item['image']),
    strtoupper($item['image']),
    str_replace(' ', '_', $item['image']),
    str_replace(' ', '', $item['image'])
];

foreach ($possible_names as $name) {
    if (file_exists('uploads/' . $folder . '/' . $name)) {
        $image_path = 'uploads/' . $folder . '/' . $name;
        $image_exists = true;
        break;
    }
}

if ($item['image'] && $image_exists):
                                ?>
                                    <img src="<?php echo $image_path; ?>" alt="<?php echo $item['name']; ?>">
                                <?php else: ?>
                                    <span class="no-image"><?php echo $item['type'] == 'makanan' ? '🍽️' : '☕'; ?></span>
                                    <span class="placeholder-text"><?php echo $item['name']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="menu-info-full">
                                <h3><?php echo $item['name']; ?></h3>
                                <span class="category-tag"><?php echo $item['category_name']; ?></span>
                                <p><?php echo $item['description']; ?></p>
                                <div class="menu-footer">
                                    <span class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                                    <?php if ($item['is_available']): ?>
                                        <a href="order.php?item=<?php echo $item['id']; ?>" class="btn btn-primary">Pesan</a>
                                    <?php else: ?>
                                        <span class="btn btn-disabled">Habis</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-message">😅 Belum ada menu di kategori ini. Coba kategori lain yuk!</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER NAVBAR ===== -->
    <div class="footer-navbar">
        <div class="container">
            <div class="footer-nav-links">
                <a href="index.php">🏠 Home</a>
                <a href="menu.php" class="active">☕ Menu</a>
                <a href="order.php">🛍️ Pesan</a>
                <a href="reservation.php">📅 Reservasi</a>
                <a href="admin/login.php">🔐 Admin</a>
            </div>
        </div>
    </div>

    <!-- ===== JAVASCRIPT ===== -->
    <script>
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
    </script>

</body>
</html>