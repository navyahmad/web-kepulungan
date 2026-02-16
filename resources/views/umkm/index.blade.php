<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="UMKM Lokal - Produk dan oleh-oleh khas dari Wisata Air Panas Wong Pulungan">
    <title>UMKM Lokal · Wong Pulungan</title>
    <!-- Google Fonts + Tailwind -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Navigation Bar Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
            background: #FFEACE;
            min-height: 100vh;
            color: #333;
        }

        /* Navbar Container */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 3rem 4rem;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            background: transparent;
            transition: transform 0.3s ease-in-out;
        }

        nav.navbar-hidden {
            transform: translateY(-100%);
        }

        .logo {
            position: absolute;
            left: 4rem;
            height: 80px;
            width: auto;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 0.5rem;
            position: absolute;
            right: 2rem;
            z-index: 1001;
            background: transparent;
            border: none;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: #333;
            margin: 3px 0;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(8px, 8px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -7px);
        }

        .nav-menu {
            display: flex;
            gap: 1.5rem;
            list-style: none;
        }

        .nav-menu a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
        }

        .nav-menu a:hover {
            color: #6b4423;
        }

        .nav-menu a.active {
            background: rgba(107, 68, 35, 0.2);
            color: #6b4423;
        }

        /* Mobile Menu Styles */
        @media (max-width: 768px) {
            nav {
                padding: 1rem 2rem;
                justify-content: space-between;
            }

            .logo {
                position: static;
                height: 50px;
                margin: 0;
            }

            .hamburger {
                display: flex;
            }

            .nav-menu {
                position: fixed;
                top: 70px;
                right: -100%;
                width: 280px;
                height: calc(100vh - 70px);
                background: rgba(255, 234, 206, 0.98);
                backdrop-filter: blur(10px);
                flex-direction: column;
                padding: 2rem;
                gap: 0;
                transition: right 0.3s ease-in-out;
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
                overflow-y: auto;
            }

            .nav-menu.active {
                right: 0;
            }

            .nav-menu li {
                width: 100%;
                margin: 0.5rem 0;
            }

            .nav-menu a {
                font-size: 1.1rem;
                padding: 1rem;
                display: block;
                width: 100%;
                text-align: left;
                border-radius: 8px;
                border-bottom: 1px solid rgba(107, 68, 35, 0.1);
                color: #333;
            }

            .nav-menu a:hover {
                background: rgba(107, 68, 35, 0.1);
            }
        }

        /* Carousel Styles */
        .carousel-wrapper { margin-top: 140px; padding: 0 1.5rem; }
        .carousel-container {
            position: relative;
            max-width: 1280px;
            margin: 0 auto;
            height: 460px;
            overflow: hidden;
            border-radius: 36px;
            box-shadow: 0 25px 40px -15px rgba(0,0,0,0.15);
        }
        .carousel-slide { display: none; width: 100%; height: 100%; }
        .carousel-slide.active { display: block; }
        .carousel-slide img { width: 100%; height: 100%; object-fit: cover; }
        .carousel-dots {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
        }
        .carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .carousel-dot.active {
            background: #ffffff;
            width: 36px;
            box-shadow: 0 0 12px rgba(255,215,0,0.6);
        }

        /* Search Section Styles */
        .search-section { max-width: 800px; margin: 2.5rem auto 1.5rem; padding: 0 1.5rem; }
        .search-container { position: relative; max-width: 600px; margin: 0 auto; }
        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3.5rem;
            border: 2px solid #e5e5e5;
            border-radius: 50px;
            font-size: 1rem;
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .search-input:focus {
            outline: none;
            border-color: #6b4423;
            box-shadow: 0 4px 15px rgba(107, 68, 35, 0.2);
        }
        .search-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b4423;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 999px;
            background: rgba(107, 68, 35, 0.08);
        }
        .search-icon i { font-size: 1.2rem; color: #6b4423; }

        /* Product Card Styles */
        .product-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 8px 20px -6px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 1px solid rgba(107,68,35,0.05);
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -10px rgba(107,68,35,0.15);
            border-color: rgba(107,68,35,0.15);
        }
        .product-header {
            background: linear-gradient(135deg, #6b4423, #8b5e3c);
            padding: 0.85rem 1rem;
            color: white;
        }
        .product-header h3 { 
            font-weight: 700; 
            font-size: 1rem; 
            letter-spacing: -0.01em; 
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .product-header p { 
            font-size: 0.7rem; 
            opacity: 0.9; 
            font-weight: 400; 
            display: flex; 
            align-items: center; 
            gap: 4px; 
        }
        .product-header i { font-size: 0.7rem; }
        
        .image-container {
            position: relative;
            height: 160px;
            overflow: hidden;
            background: #f9f1ea;
        }
        @media (min-width: 768px) {
            .image-container { height: 200px; }
        }
        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .product-card:hover .image-container img { transform: scale(1.05); }
        
        .product-detail { 
            padding: 1rem 1rem 1.25rem; 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
        }
        .product-name { 
            font-weight: 700; 
            font-size: 1rem; 
            color: #1e1e2f; 
            line-height: 1.4; 
            margin-bottom: 0.4rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        @media (min-width: 768px) {
            .product-name { font-size: 1.2rem; }
        }
        .product-desc { 
            color: #5c5c6e; 
            font-size: 0.75rem; 
            line-height: 1.5; 
            margin-bottom: 0.75rem; 
            display: -webkit-box; 
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
        @media (min-width: 768px) {
            .product-desc { font-size: 0.85rem; }
        }
        .price-tag {
            font-size: 1.25rem;
            font-weight: 800;
            color: #4f3420;
            letter-spacing: -0.01em;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
        }
        .price-tag span {
            font-size: 0.7rem;
            font-weight: 600;
            color: #8f7a66;
            margin-left: 4px;
        }
        @media (min-width: 768px) {
            .price-tag { font-size: 1.6rem; }
            .price-tag span { font-size: 0.9rem; }
        }
        
        .wa-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: linear-gradient(115deg, #1FAE57, #169b46);
            color: white;
            font-weight: 700;
            padding: 0.6rem 0.75rem;
            border-radius: 40px;
            font-size: 0.75rem;
            transition: all 0.25s;
            box-shadow: 0 6px 14px -4px rgba(31,174,87,0.3);
            margin-top: auto;
            border: none;
            text-decoration: none;
        }
        @media (min-width: 768px) {
            .wa-button {
                gap: 10px;
                padding: 0.85rem 1rem;
                font-size: 0.95rem;
            }
        }
        .wa-button:hover {
            background: linear-gradient(115deg, #169b46, #0e7a36);
            transform: scale(1.02);
            box-shadow: 0 12px 20px -8px #0f7837;
        }
        .wa-button i { font-size: 0.9rem; }
        @media (min-width: 768px) {
            .wa-button i { font-size: 1.2rem; }
        }

        /* Footer Styles */
        .footer { background: #0d0805; padding: 4rem 0 2rem; border-top: 1px solid rgba(212, 163, 115, 0.1); }
        .footer-container { max-width: 1400px; margin: 0 auto; padding: 0 2rem; }
        .footer-content { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-brand { display: flex; flex-direction: column; }
        .footer-logo { height: 120px; width: 240px; margin-bottom: 0.5rem; }
        .footer-title { color: #ffffff; font-size: 1.3rem; font-weight: 600; margin: 0 0 0.5rem 0; }
        .footer-description { color: #d1d5db; font-size: 0.95rem; line-height: 1.6; margin: 0; }
        .footer-column h3 { color: #ffffff; font-size: 1.1rem; font-weight: 600; margin-bottom: 1.5rem; }
        .footer-links { display: flex; flex-direction: column; gap: 0.8rem; }
        .footer-links a { color: #d1d5db; font-size: 0.95rem; text-decoration: none; transition: color 0.3s ease; }
        .footer-links a:hover { color: #d4a373; }
        .footer-contact { display: flex; flex-direction: column; gap: 1rem; }
        .footer-contact-item { display: flex; align-items: center; gap: 0.8rem; color: #d1d5db; font-size: 0.95rem; line-height: 1.6; }
        .footer-contact-icon { width: 20px; height: 20px; object-fit: contain; flex-shrink: 0; }
        .footer-social { display: flex; gap: 1rem; margin-top: 0.5rem; }
        .footer-column.footer-social-column h3 { text-align: center; }
        .footer-column.footer-social-column .footer-social { justify-content: center; }
        .footer-social a { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(212, 163, 115, 0.1); border-radius: 50%; text-decoration: none; transition: all 0.3s ease; }
        .footer-social a:hover { background: #d4a373; transform: translateY(-3px); }
        .footer-social img { width: 20px; height: 20px; object-fit: contain; }
        .footer-bottom { border-top: 1px solid rgba(212, 163, 115, 0.1); padding-top: 2rem; text-align: center; }
        .footer-copyright { color: #9ca3af; font-size: 0.9rem; }
        
        @media (max-width: 968px) { 
            .footer-content { grid-template-columns: 1fr 1fr; gap: 2rem; } 
            .footer-brand { grid-column: 1 / -1; } 
        }
        @media (max-width: 640px) { 
            .footer-content { grid-template-columns: 1fr; gap: 2rem; } 
            .footer-brand { grid-column: 1; text-align: center; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(212, 163, 115, 0.2); } 
            .footer-column { margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(212, 163, 115, 0.1); } 
            .footer-column:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; } 
            .footer-logo { margin: 0 auto 0.5rem; height: 80px; width: auto; } 
            .footer-title { text-align: center; } 
            .footer-description { text-align: center; } 
            .footer-social { justify-content: center; } 
        }

        /* Responsive untuk carousel dan card */
        @media (max-width: 768px) {
            .carousel-wrapper {
                margin-top: 90px;
                padding: 0 1rem;
            }
            .carousel-container {
                height: 200px;
                border-radius: 24px;
            }
            .carousel-dots { bottom: 16px; }
            .carousel-dot.active { width: 28px; }
            
            /* grid 2 kolom di HP */
            .grid {
                gap: 0.75rem !important;
            }
        }

        /* empty state */
        .empty-state {
            background: white; border-radius: 32px; padding: 3rem 1.5rem;
            box-shadow: 0 6px 22px rgba(0,0,0,0.02); max-width: 600px; margin: 2rem auto;
        }
    </style>
</head>
<body>
    <!-- Navigation Menu -->
    <nav>
        <img src="{{ asset('/images/logo.png') }}" alt="Logo Wong Pulungan" class="logo">
        <button class="hamburger" id="hamburger" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <ul class="nav-menu" id="navMenu">
            <li><a href="/#home">Home</a></li>
            <li><a href="/#destinasi">Destinasi</a></li>
            <li><a href="/umkm" class="active">UMKM</a></li>
            <li><a href="/galeri">Galeri</a></li>
            <li><a href="/kontak">Kontak</a></li>
        </ul>
    </nav>

    <!-- Carousel Banner -->
    <div class="carousel-wrapper">
        <div class="carousel-container">
            <div class="carousel-slide active">
                <img src="{{ asset('/images/umkm.png') }}" alt="Produk UMKM" loading="lazy">
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('/images/umkm.png') }}" alt="Oleh-oleh" loading="lazy">
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('/images/umkm.png') }}" alt="Kerajinan Lokal" loading="lazy">
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('/images/umkm.png') }}" alt="Kuliner Khas" loading="lazy">
            </div>
            <div class="carousel-dots" id="carouselDots">
                <span class="carousel-dot active" onclick="currentSlide(0)"></span>
                <span class="carousel-dot" onclick="currentSlide(1)"></span>
                <span class="carousel-dot" onclick="currentSlide(2)"></span>
                <span class="carousel-dot" onclick="currentSlide(3)"></span>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <div class="search-section">
        <form action="{{ route('umkm.public') }}" method="GET" class="search-container">
            <div class="search-icon">
                <i class="fas fa-search"></i>
            </div>
            <input type="text" 
                   name="search" 
                   class="search-input" 
                   placeholder="Cari produk UMKM, makanan, kerajinan..." 
                   value="{{ request('search') }}"
                   autocomplete="off">
        </form>
    </div>

    <section class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="mb-8 text-center">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-[#6b4423] tracking-tight">
                @if(request('search'))
                    ✦ Hasil Pencarian ✦
                @else
                    Oleh-Oleh & Karya Lokal
                @endif
            </h2>
            @if(request('search'))
                <p class="text-[#7a5a44] mt-3 text-base md:text-lg bg-white/80 inline-block px-5 py-2 rounded-full shadow-sm">
                    “{{ request('search') }}”
                </p>
            @else
                <p class="text-[#6b4423] max-w-2xl mx-auto mt-3 text-base md:text-lg opacity-80">
                    Produk pilihan dari tangan-tangan kreatif Desa Kepulungan
                </p>
            @endif
        </div>

        @if($umkms->isEmpty() || ($umkms->every(fn($u) => $u->products->isEmpty())))
            <div class="empty-state text-center">
                <i class="fas fa-store-slash text-5xl text-[#a58d7a] mb-4"></i>
                <p class="text-gray-700 text-xl font-semibold">
                    @if(request('search'))
                        Produk "{{ request('search') }}" tidak ditemukan
                    @else
                        Belum ada produk UMKM tersedia
                    @endif
                </p>
                <p class="text-gray-500 mt-2">Silakan cek kembali nanti atau cari kata kunci lain.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-5 lg:gap-7">
                @foreach($umkms as $umkm)
                    @if($umkm->products->isNotEmpty())
                        @foreach($umkm->products as $product)
                            <div class="product-card">
                                <!-- Header UMKM -->
                                <div class="product-header flex justify-between items-start">
                                    <div>
                                        <h3 class="flex items-center gap-1.5">
                                            <i class="fas fa-shop"></i> {{ Str::limit($umkm->umkm_name, 12) }}
                                        </h3>
                                        <p><i class="fas fa-user-circle"></i> {{ Str::limit($umkm->owner_name, 10) }}</p>
                                    </div>
                                    <span class="bg-white/20 rounded-full px-2 py-0.5 text-[0.6rem] font-medium backdrop-blur-sm">UMKM</span>
                                </div>
                                <!-- Image -->
                                <div class="image-container">
                                    @php
                                        $imageUrl = $product->image ? asset('storage/' . $product->image) : asset('/images/umkm.png');
                                    @endphp
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('/images/umkm.png') }}';">
                                </div>
                                <!-- Detail -->
                                <div class="product-detail">
                                    <h4 class="product-name">{{ Str::limit($product->name, 30) }}</h4>
                                    @if($product->description)
                                        <p class="product-desc">{{ Str::limit($product->description, 60) }}</p>
                                    @else
                                        <p class="product-desc text-gray-400 italic">Tidak ada deskripsi</p>
                                    @endif
                                    <div class="price-tag">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                        <span>/pcs</span>
                                    </div>
                                    <!-- WA Button -->
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp) }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->name . ' dari ' . $umkm->umkm_name . '. Apakah masih tersedia?') }}" 
                                       target="_blank" class="wa-button">
                                        <i class="fab fa-whatsapp"></i> 
                                        <span class="hidden xs:inline md:inline">Beli Sekarang</span>
                                        <span class="inline xs:hidden md:hidden">Beli</span>
                                        <i class="fas fa-arrow-right ml-auto opacity-80"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endforeach
            </div>
        @endif
    </section>

    <!-- Footer -->
    <footer class="footer" id="kontak">
        <div class="footer-container">
            <div class="footer-content">
                <!-- Brand -->
                <div class="footer-brand">
                    <img src="{{ asset('/images/logo.png') }}" alt="Wong Pulungan Logo" class="footer-logo">
                    <h3 class="footer-title">BumDesa Kepulungan</h3>
                    <p class="footer-description">
                        Jl. Raya Malang - Surabaya Dusun Gondang RT. 08 RW. 002 Desa Kepulungan Kecamatan Gempol
                    </p>
                </div>

                <!-- Tentang Kami -->
                <div class="footer-column">
                    <h3>Tentang Kami</h3>
                    <div class="footer-links">
                        <a href="#home">Berita</a>
                        <a href="#destinasi">Destinasi Wisata</a>
                        <a href="#news">UMKM</a>
                    </div>
                </div>

                <!-- Ikuti Kami -->
                <div class="footer-column footer-social-column">
                    <h3>Ikuti Kami</h3>
                    <div class="footer-social">
                        <a href="#" target="_blank" aria-label="Facebook">
                            <img src="{{ asset('/images/facebook-icon.png') }}" alt="Facebook">
                        </a>
                        <a href="#" target="_blank" aria-label="Instagram">
                            <img src="{{ asset('/images/instagram-icon.png') }}" alt="Instagram">
                        </a>
                        <a href="#" target="_blank" aria-label="Twitter">
                            <img src="{{ asset('/images/twitter-icon.png') }}" alt="Twitter">
                        </a>
                        <a href="#" target="_blank" aria-label="YouTube">
                            <img src="{{ asset('/images/youtube-icon.png') }}" alt="YouTube">
                        </a>
                    </div>
                </div>

                <!-- Kontak Kami -->
                <div class="footer-column">
                    <h3>Kontak Kami</h3>
                    <div class="footer-contact">
                        <div class="footer-contact-item">
                            <img src="{{ asset('/images/phone-icon.png') }}" alt="Phone" class="footer-contact-icon">
                            <span>+62 896-9981-5985</span>
                        </div>
                        <div class="footer-contact-item">
                            <img src="{{ asset('/images/email-icon.png') }}" alt="Email" class="footer-contact-icon">
                            <span>bumdesa@kepulungan.desa.id</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-bottom">
                <p class="footer-copyright">
                    Copyright © 2025. All rights reserved Developed By Bara Api Digital
                </p>
                <p class="footer-copyright">
                    Supported By Teknik Informatika PSDKU Sidoarjo — Politeknik Negeri Jember
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Navigation Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('navMenu');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });

        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            const nav = document.querySelector('nav');
            
            if (currentScroll <= 0) {
                nav.classList.remove('navbar-hidden');
                return;
            }
            
            if (currentScroll > lastScroll && !nav.classList.contains('navbar-hidden')) {
                nav.classList.add('navbar-hidden');
            } else if (currentScroll < lastScroll && nav.classList.contains('navbar-hidden')) {
                nav.classList.remove('navbar-hidden');
            }
            lastScroll = currentScroll;
        });

        // Carousel Auto Slide
        let currentSlideIndex = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        function currentSlide(index) {
            currentSlideIndex = index;
            showSlide(currentSlideIndex);
        }

        function nextSlide() {
            currentSlideIndex = (currentSlideIndex + 1) % slides.length;
            showSlide(currentSlideIndex);
        }

        setInterval(nextSlide, 5000);

        // Search Form Submit on Enter
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.form.submit();
                }
            });
        }
    </script>
</body>
</html>