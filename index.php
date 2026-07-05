<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Gen Z Coffee</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap"
        rel="stylesheet">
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
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* HEADER */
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
            transition: all 0.3s ease;
        }

        header.scrolled {
            background: rgba(10, 10, 10, 0.95);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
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
            background: linear-gradient(135deg, #ff6b6b, #f5c842, #ff6b6b);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientMove 3s ease infinite;
        }

        .logo span {
            font-size: 12px;
            color: #888;
            font-weight: 300;
            -webkit-text-fill-color: #888;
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
            transition: all 0.3s ease !important;
        }

        .nav-cta:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(255, 107, 107, 0.4);
        }

        .nav-cta::after {
            display: none !important;
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
            padding: 5px;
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

        /* HERO */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 107, 107, 0.1), transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(245, 200, 66, 0.08), transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-text h2 {
            font-size: 20px;
            font-weight: 400;
            color: #ff6b6b;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .hero-text h1 {
            font-size: 64px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .hero-text h1 .highlight {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text p {
            font-size: 18px;
            color: #aaa;
            line-height: 1.8;
            margin-bottom: 30px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            box-shadow: 0 4px 20px rgba(255, 107, 107, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 40px rgba(255, 107, 107, 0.5);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .hero-image .coffee-cup {
            font-size: 200px;
            animation: float 4s ease-in-out infinite;
            filter: drop-shadow(0 20px 60px rgba(255, 107, 107, 0.2));
        }

        .floating-badge {
            position: absolute;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: float 5s ease-in-out infinite;
        }

        .floating-badge:nth-child(2) {
            top: 10%;
            right: -10%;
            animation-delay: 1s;
        }

        .floating-badge:nth-child(3) {
            bottom: 20%;
            left: -15%;
            animation-delay: 2s;
        }

        .floating-badge .icon {
            font-size: 24px;
        }

        .floating-badge .text {
            font-size: 12px;
            color: #aaa;
        }

        .floating-badge .text strong {
            color: #fff;
            display: block;
        }

        /* HERO CAROUSEL */
        .hero-slides {
            position: relative;
            width: 100%;
            height: calc(100vh - 80px);
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.7s ease;
        }

        .hero-slide.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .hero-slide .hero-content {
            width: 100%;
        }

        .hero-slide .hero-image img {
            width: 100%;
            max-width: 420px;
            height: 420px;
            object-fit: cover;
            border-radius: 30px;
            display: block;
            margin: 0 auto;
            box-shadow: 0 30px 80px rgba(255, 107, 107, 0.25);
            animation: float 4s ease-in-out infinite;
        }

        .hero-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 20;
            transition: all 0.3s ease;
        }

        .hero-arrow:hover {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 0 30px rgba(255, 107, 107, 0.4);
        }

        .hero-arrow-left {
            left: 15px;
        }

        .hero-arrow-right {
            right: 15px;
        }

        .hero-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 20;
        }

        .hero-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .hero-dot.active {
            width: 28px;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
        }

        @media (max-width: 768px) {
            .hero-arrow {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .hero-slide .hero-image img {
                max-width: 280px;
                height: 280px;
            }
        }

        /* FEATURES */
        .features {
            padding: 100px 0;
            background: linear-gradient(180deg, #0a0a0a, #141414);
        }

        .features .section-title {
            text-align: center;
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .features .section-subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 50px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .feature-item:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 107, 107, 0.2);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .feature-item .icon {
            font-size: 48px;
            display: block;
            margin-bottom: 20px;
        }

        .feature-item h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .feature-item p {
            color: #888;
            font-size: 14px;
            line-height: 1.6;
        }

        /* MENU PREVIEW */
        .menu-preview {
            padding: 100px 0;
            background: #0a0a0a;
        }

        .menu-preview .section-title {
            text-align: center;
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .menu-preview .section-subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 50px;
        }

        /* Tabs untuk Makanan & Minuman */
        .menu-tabs {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .menu-tab {
            padding: 12px 30px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 50px;
            color: #888;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .menu-tab:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        .menu-tab.active {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            border-color: transparent;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .menu-grid.hidden {
            display: none;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s ease;
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 107, 107, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .menu-card .badge-featured {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            z-index: 2;
        }

        .menu-card .menu-image {
            height: 220px;
            background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            position: relative;
            overflow: hidden;
        }

        .menu-card .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-card .menu-image .no-image {
            font-size: 60px;
            opacity: 0.3;
        }

        .menu-card .menu-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to top, #0a0a0a, transparent);
        }

        .menu-card .menu-info {
            padding: 25px;
            position: relative;
        }

        .menu-card .menu-info h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .menu-card .menu-info .category {
            color: #ff6b6b;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-card .menu-info .description {
            color: #888;
            font-size: 14px;
            margin: 10px 0 15px;
            line-height: 1.6;
        }

        .menu-card .menu-info .price {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .menu-card .menu-info .btn-order {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 24px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .menu-card .menu-info .btn-order:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(255, 107, 107, 0.3);
        }

        .text-center {
            text-align: center;
            margin-top: 50px;
        }

        /* LOCATION */
        .location {
            padding: 100px 0;
            background: linear-gradient(180deg, #0a0a0a, #141414);
        }

        .location-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .location-info h2 {
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .location-info p {
            color: #aaa;
            line-height: 2;
            margin-bottom: 15px;
        }

        .location-info .btn {
            margin-top: 10px;
        }

        .location-map iframe {
            border-radius: 20px;
            filter: grayscale(0.5) brightness(0.8);
            transition: filter 0.3s ease;
        }

        .location-map iframe:hover {
            filter: grayscale(0) brightness(1);
        }

        /* FOOTER NAVBAR */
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

        /* FOOTER */
        footer {
            background: #050505;
            color: #888;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-content h3,
        .footer-content h4 {
            color: #fff;
            margin-bottom: 15px;
        }

        .footer-content p {
            line-height: 1.8;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin: 10px 0;
        }

        .footer-links a {
            color: #888;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #ff6b6b;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            font-size: 24px;
        }

        .social-icons a {
            color: #888;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            color: #ff6b6b;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-text p {
                margin: 0 auto 30px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image .coffee-cup {
                font-size: 120px;
            }

            .floating-badge {
                display: none;
            }

            .location-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }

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

            .hero-text h1 {
                font-size: 36px;
            }

            .hero-text h2 {
                font-size: 16px;
            }

            .features .section-title,
            .menu-preview .section-title,
            .location-info h2 {
                font-size: 28px;
            }

            .footer-nav-links {
                gap: 5px;
            }

            .footer-nav-links a {
                font-size: 11px;
                padding: 5px 12px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .social-icons {
                justify-content: center;
            }

            .menu-tabs {
                gap: 8px;
            }

            .menu-tab {
                padding: 8px 16px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .hero-text h1 {
                font-size: 28px;
            }

            .btn {
                padding: 12px 24px;
                font-size: 12px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <header id="header">
        <div class="container">
            <nav>
                <a href="index.php" class="logo">
                    <h1>SIKOLA</h1>
                    <span>Coffee & Eatery</span>
                </a>
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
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

    <section class="hero" id="heroCarousel">
        <div class="hero-slides">
            <div class="hero-slide active" data-slide="0">
                <div class="container hero-content">
                    <div class="hero-text">
                        <h2>Gen Z Coffee Space</h2>
                        <h1>Ngopi <span class="highlight">Estetik</span>, Vibes Auto Naik</h1>
                        <p>Racikan kopi terbaik dengan suasana aesthetic yang pas buat nongkrong, kerja, atau sekadar
                            healing bareng teman.</p>
                        <div class="hero-buttons">
                            <a href="order.php" class="btn btn-primary">Pesan Sekarang</a>
                            <a href="menu.php" class="btn btn-secondary">Lihat Menu</a>
                        </div>
                    </div>
                    <div class="hero-image">
                        <img src="uploads/minuman/signature_latte.jpg" alt="Sikola Signature Latte">
                        <div class="floating-badge"><span class="icon">⭐</span><span
                                class="text"><strong>4.9/5</strong>Rating</span></div>
                        <div class="floating-badge"><span class="icon">☕</span><span
                                class="text"><strong>Signature</strong>Latte</span></div>
                    </div>
                </div>
            </div>
            <div class="hero-slide" data-slide="1">
                <div class="container hero-content">
                    <div class="hero-text">
                        <h2>Sikola Pasta Carbonara</h2>
                        <h1>Kenyang Dulu, <span class="highlight">Baru Healing</span></h1>
                        <p>Main course andalan Sikola siap nemenin nongkrong panjangmu, dari makan siang sampai begadang
                            malam.</p>
                        <div class="hero-buttons">
                            <a href="order.php" class="btn btn-primary">Pesan Sekarang</a>
                            <a href="menu.php" class="btn btn-secondary">Lihat Menu</a>
                        </div>
                    </div>
                    <div class="hero-image">
                        <img src="uploads/makanan/carbonara.jpg" alt="Sikola Pasta Carbonara">
                        <div class="floating-badge"><span class="icon">🔥</span><span
                                class="text"><strong>Best</strong>Seller</span></div>
                        <div class="floating-badge"><span class="icon">🍽️</span><span
                                class="text"><strong>Main</strong>Course</span></div>
                    </div>
                </div>
            </div>
            <div class="hero-slide" data-slide="2">
                <div class="container hero-content">
                    <div class="hero-text">
                        <h2>Buka 24 Jam Nonstop</h2>
                        <h1>Kapan Aja, <span class="highlight">Kita Ada</span></h1>
                        <p>Butuh tempat WFC tengah malam atau ngopi subuh? Sikola selalu buka buat kamu, 24 jam nonstop.
                        </p>
                        <div class="hero-buttons">
                            <a href="reservation.php" class="btn btn-primary">Reservasi Meja</a>
                            <a href="menu.php" class="btn btn-secondary">Lihat Menu</a>
                        </div>
                    </div>
                    <div class="hero-image">
                        <img src="uploads/minuman/coldbrew.jpg" alt="Sikola Cold Brew">
                        <div class="floating-badge"><span class="icon">⏰</span><span class="text"><strong>24
                                    Jam</strong>Nonstop</span></div>
                        <div class="floating-badge"><span class="icon">📶</span><span
                                class="text"><strong>WiFi</strong>Kencang</span></div>
                    </div>
                </div>
            </div>
        </div>
        <button class="hero-arrow hero-arrow-left" id="heroPrev" aria-label="Sebelumnya">❮</button>
        <button class="hero-arrow hero-arrow-right" id="heroNext" aria-label="Berikutnya">❯</button>
        <div class="hero-dots" id="heroDots">
            <span class="hero-dot active" data-slide="0"></span>
            <span class="hero-dot" data-slide="1"></span>
            <span class="hero-dot" data-slide="2"></span>
        </div>
    </section>

    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Kenapa <span style="color:#ff6b6b;">SIKOLA</span>?</h2>
            <p class="section-subtitle animate-on-scroll">Tempat terbaik buat kamu yang cari vibe aesthetic</p>
            <div class="feature-grid">
                <div class="feature-item animate-on-scroll">
                    <span class="icon">⏰</span>
                    <h3>24/7 Nonstop</h3>
                    <p>Buka 24 jam buat kamu yang suka begadang atau kerja malam</p>
                </div>
                <div class="feature-item animate-on-scroll">
                    <span class="icon">📶</span>
                    <h3>Wi-Fi Super Cepat</h3>
                    <p>Internet kencang buat WFC (Work From Cafe) atau gaming</p>
                </div>
                <div class="feature-item animate-on-scroll">
                    <span class="icon">📸</span>
                    <h3>Instagramable</h3>
                    <p>Banyak spot aesthetic buat konten TikTok & Instagram</p>
                </div>
                <div class="feature-item animate-on-scroll">
                    <span class="icon">🎵</span>
                    <h3>Live Music</h3>
                    <p>Event seru setiap weekend buat hangout bareng teman</p>
                </div>
            </div>
        </div>
    </section>

    <section class="menu-preview" id="menu">
        <div class="container">
            <h2 class="section-title animate-on-scroll">🔥 <span style="color:#ff6b6b;">Menu</span> Favorit</h2>
            <p class="section-subtitle animate-on-scroll">Yang lagi viral dan hits di kalangan Gen Z</p>

            <!-- Tabs Makanan & Minuman -->
            <div class="menu-tabs">
                <button class="menu-tab active" onclick="showMenu('minuman')">☕ Minuman</button>
                <button class="menu-tab" onclick="showMenu('makanan')">🍽️ Makanan</button>
            </div>

            <!-- Grid Minuman -->
            <div id="menu-minuman" class="menu-grid">
                <?php
                $stmt = $pdo->query("SELECT m.*, c.name as category_name, c.type 
                                    FROM menu_items m 
                                    LEFT JOIN categories c ON m.category_id = c.id 
                                    WHERE m.is_available = 1 AND c.type = 'minuman' AND m.is_featured = 1 
                                    ORDER BY m.id DESC LIMIT 4");
                while ($item = $stmt->fetch()):
                    ?>
                    <div class="menu-card animate-on-scroll">
                        <?php if ($item['is_featured']): ?>
                            <span class="badge-featured">⭐ Favorit</span>
                        <?php endif; ?>
                        <div class="menu-image">
                            <?php if ($item['image'] && file_exists('uploads/minuman/' . $item['image'])): ?>
                                <img src="uploads/minuman/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            <?php else: ?>
                                <span class="no-image">☕</span>
                            <?php endif; ?>
                        </div>
                        <div class="menu-info">
                            <h3><?php echo $item['name']; ?></h3>
                            <span class="category"><?php echo $item['category_name']; ?></span>
                            <p class="description"><?php echo substr($item['description'], 0, 60) . '...'; ?></p>
                            <span class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                            <a href="order.php?item=<?php echo $item['id']; ?>" class="btn-order">Pesan Sekarang</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Grid Makanan -->
            <div id="menu-makanan" class="menu-grid hidden">
                <?php
                $stmt = $pdo->query("SELECT m.*, c.name as category_name, c.type 
                                    FROM menu_items m 
                                    LEFT JOIN categories c ON m.category_id = c.id 
                                    WHERE m.is_available = 1 AND c.type = 'makanan' AND m.is_featured = 1 
                                    ORDER BY m.id DESC LIMIT 4");
                while ($item = $stmt->fetch()):
                    ?>
                    <div class="menu-card animate-on-scroll">
                        <?php if ($item['is_featured']): ?>
                            <span class="badge-featured">⭐ Favorit</span>
                        <?php endif; ?>
                        <div class="menu-image">
                            <?php if ($item['image'] && file_exists('uploads/makanan/' . $item['image'])): ?>
                                <img src="uploads/makanan/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            <?php else: ?>
                                <span class="no-image">🍽️</span>
                            <?php endif; ?>
                        </div>
                        <div class="menu-info">
                            <h3><?php echo $item['name']; ?></h3>
                            <span class="category"><?php echo $item['category_name']; ?></span>
                            <p class="description"><?php echo substr($item['description'], 0, 60) . '...'; ?></p>
                            <span class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                            <a href="order.php?item=<?php echo $item['id']; ?>" class="btn-order">Pesan Sekarang</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="text-center">
                <a href="menu.php" class="btn btn-primary">Lihat Semua Menu →</a>
            </div>
        </div>
    </section>

    <section class="location" id="location">
        <div class="container">
            <div class="location-content">
                <div class="location-info animate-on-scroll">
                    <h2>📍 <span style="color:#ff6b6b;">Kunjungi</span> Kami</h2>
                    <p>
                        <strong style="color:#fff;">SIKOLA Coffee & Eatery</strong><br>
                        Jl. Serayu No.1G, Labuh Baru Tim.<br>
                        Kec. Payung Sekaki, Kota Pekanbaru<br>
                        Riau 28122
                    </p>
                    <p>
                        📞 <strong style="color:#fff;">+62 823-1759-8686</strong><br>
                        ⏰ <strong style="color:#fff;">24 Jam Nonstop</strong>
                    </p>
                    <a href="https://www.google.com/maps/search/SIKOLA+Coffee+Eatery+Pekanbaru" target="_blank"
                        class="btn btn-secondary">
                        🗺️ Buka di Google Maps
                    </a>
                </div>
                <div class="location-map animate-on-scroll">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d255315.123456!2d101.3!3d0.5!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5a9876543210%3A0x1234567890abcdef!2sSIKOLA%20Coffee%20%26%20Eatery!5e0!3m2!1sid!2sid!4v1234567890"
                        width="100%" height="300" style="border:0; border-radius:20px;" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    <div class="footer-navbar">
        <div class="container">
            <div class="footer-nav-links">
                <a href="index.php" class="active">🏠 Home</a>
                <a href="menu.php">☕ Menu</a>
                <a href="order.php">🛍️ Pesan</a>
                <a href="reservation.php">📅 Reservasi</a>
                <a href="admin/login.php">🔐 Admin</a>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3
                        style="font-size:24px; background: linear-gradient(135deg, #ff6b6b, #f5c842); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        SIKOLA</h3>
                    <p style="color:#666;">Ruang kreatif Gen Z untuk menikmati kopi dan makanan terbaik di Pekanbaru.
                        Buka 24 jam nonstop.</p>
                </div>
                <div>
                    <h4>Menu</h4>
                    <ul class="footer-links">
                        <li><a href="menu.php?type=minuman">☕ Minuman</a></li>
                        <li><a href="menu.php?type=makanan">🍽️ Makanan</a></li>
                        <li><a href="menu.php">🍹 Mocktail</a></li>
                        <li><a href="menu.php">🍰 Dessert</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Layanan</h4>
                    <ul class="footer-links">
                        <li><a href="order.php">🛍️ Pesan Online</a></li>
                        <li><a href="reservation.php">📅 Reservasi</a></li>
                        <li><a href="#">🛵 Delivery</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="#">📷</a>
                        <a href="#">👍</a>
                        <a href="#">🐦</a>
                        <a href="#">🎵</a>
                    </div>
                    <p style="margin-top:15px; font-size:12px; color:#444;">
                        #SikolaVibes<br>
                        #GenZCoffee
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p style="font-size:12px;">&copy; 2026 SIKOLA Coffee & Eatery. Built with ☕ by Gen Z</p>
            </div>
        </div>
    </footer>

    <script>
        // Menu Tabs
        function showMenu(type) {
            // Hide all grids
            document.getElementById('menu-minuman').classList.add('hidden');
            document.getElementById('menu-makanan').classList.add('hidden');

            // Show selected grid
            document.getElementById('menu-' + type).classList.remove('hidden');

            // Update active tab
            document.querySelectorAll('.menu-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        // Hero Carousel
        (function () {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.hero-dot');
            const prevBtn = document.getElementById('heroPrev');
            const nextBtn = document.getElementById('heroNext');
            const heroSection = document.getElementById('heroCarousel');
            let current = 0;
            let autoSlide;

            function goToSlide(index) {
                slides[current].classList.remove('active');
                dots[current].classList.remove('active');
                current = (index + slides.length) % slides.length;
                slides[current].classList.add('active');
                dots[current].classList.add('active');
            }

            function nextSlide() { goToSlide(current + 1); }
            function prevSlide() { goToSlide(current - 1); }

            function startAutoSlide() {
                autoSlide = setInterval(nextSlide, 6000);
            }
            function resetAutoSlide() {
                clearInterval(autoSlide);
                startAutoSlide();
            }

            nextBtn.addEventListener('click', () => { nextSlide(); resetAutoSlide(); });
            prevBtn.addEventListener('click', () => { prevSlide(); resetAutoSlide(); });
            dots.forEach((dot, i) => {
                dot.addEventListener('click', () => { goToSlide(i); resetAutoSlide(); });
            });

            // Swipe kiri/kanan untuk mobile
            let touchStartX = 0;
            heroSection.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            heroSection.addEventListener('touchend', (e) => {
                const touchEndX = e.changedTouches[0].screenX;
                const diff = touchEndX - touchStartX;
                if (Math.abs(diff) > 50) {
                    diff > 0 ? prevSlide() : nextSlide();
                    resetAutoSlide();
                }
            }, { passive: true });

            startAutoSlide();
        })();

        // Mobile Menu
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

        // Header Scroll
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Scroll Animation
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        console.log('%c☕ SIKOLA Coffee & Eatery', 'font-size:24px; font-weight:bold; color:#ff6b6b;');
        console.log('%cBuilt with ☕ by Gen Z', 'font-size:14px; color:#888;');
    </script>

</body>

</html>