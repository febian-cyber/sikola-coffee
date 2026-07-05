<?php
require_once 'includes/config.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['customer_name'] ?? '';
    $phone = $_POST['customer_phone'] ?? '';
    $email = $_POST['customer_email'] ?? '';
    $date = $_POST['reservation_date'] ?? '';
    $time = $_POST['reservation_time'] ?? '';
    $guests = (int)($_POST['guests'] ?? 0);
    $table_type = $_POST['table_type'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if (empty($name) || empty($phone) || empty($date) || empty($time) || $guests < 1) {
        $message = '⚠️ Silakan lengkapi semua data yang diperlukan.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO reservations (customer_name, customer_phone, customer_email, reservation_date, reservation_time, guests, table_type, notes) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $phone, $email, $date, $time, $guests, $table_type, $notes])) {
            $success = true;
            $message = '✅ Reservasi berhasil! Kami akan mengonfirmasi segera.';
        } else {
            $message = '❌ Gagal melakukan reservasi. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        header { background: #1a1a1a; padding: 20px 0; border-bottom: 3px solid #f5c842; }
        nav { display: flex; justify-content: space-between; align-items: center; }
        .logo h1 { color: #f5c842; font-size: 28px; }
        .logo span { color: #fff; font-size: 14px; }
        .nav-links { list-style: none; display: flex; gap: 30px; }
        .nav-links a { color: #fff; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #f5c842; }
        
        .reservation-page { padding: 40px 0; }
        .reservation-wrapper { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 900px; margin: 0 auto; }
        .reservation-info h1 { font-size: 36px; color: #1a1a1a; }
        .reservation-info p { color: #666; margin: 20px 0; }
        .info-box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .info-box ul { list-style: none; }
        .info-box ul li { padding: 8px 0; border-bottom: 1px solid #eee; }
        
        .reservation-form { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group textarea { min-height: 60px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn { padding: 12px 30px; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; }
        .btn-primary { background: #f5c842; color: #1a1a1a; width: 100%; }
        .btn-primary:hover { background: #e6b832; }
        .btn-block { width: 100%; }
        
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        
        @media (max-width: 768px) {
            .reservation-wrapper { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <h1>SIKOLA</h1>
                    <span>Coffee & Eatery</span>
                </div>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="order.php">Pesan</a></li>
                    <li><a href="reservation.php" class="active">Reservasi</a></li>
                    <li><a href="admin/login.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="reservation-page">
        <div class="container">
            <div class="reservation-wrapper">
                <div class="reservation-info">
                    <h1>📅 Reservasi Meja</h1>
                    <p>Pesan meja Anda sekarang untuk pengalaman terbaik di SIKOLA Coffee & Eatery.</p>
                    <div class="info-box">
                        <h3>Informasi Reservasi</h3>
                        <ul>
                            <li><strong>⏰ Buka:</strong> 24 Jam Nonstop</li>
                            <li><strong>👥 Kapasitas:</strong> 2 - 20 orang</li>
                            <li><strong>🏠 Ruang VIP:</strong> Tersedia min. purchase Rp 750.000</li>
                            <li><strong>📞 Kontak:</strong> +62 823-1759-8686</li>
                        </ul>
                    </div>
                </div>
                <div class="reservation-form">
                    <?php if($message): ?>
                        <div class="alert <?php echo $success ? 'alert-success' : 'alert-error'; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(!$success): ?>
                    <form method="POST">
                        <div class="form-group">
                            <label>Nama Lengkap *</label>
                            <input type="text" name="customer_name" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor WhatsApp *</label>
                            <input type="text" name="customer_phone" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="customer_email">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tanggal *</label>
                                <input type="date" name="reservation_date" required>
                            </div>
                            <div class="form-group">
                                <label>Jam *</label>
                                <input type="time" name="reservation_time" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Jumlah Tamu *</label>
                                <input type="number" name="guests" min="1" max="20" required>
                            </div>
                            <div class="form-group">
                                <label>Tipe Meja</label>
                                <select name="table_type">
                                    <option value="regular">Reguler</option>
                                    <option value="vip">VIP (Min. 10 orang)</option>
                                    <option value="outdoor">Outdoor</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="notes" placeholder="Permintaan khusus, dll."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Kirim Reservasi</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</body>
</html>