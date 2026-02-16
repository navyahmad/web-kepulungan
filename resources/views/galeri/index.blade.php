<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="Galeri - Wisata Air Panas Wong Pulungan">
    <title>Galeri - Wisata Air Panas Wong Pulungan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #171210;
            min-height: 100vh;
            color: #fff;
        }

        /* Navbar Styles */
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
            background: #fff;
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
            color: #fff;
            text-decoration: none;
            font-weight: 400;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
        }

        .nav-menu a:hover {
            color: #c2906f;
        }

        .nav-menu a.active {
            background: rgba(0, 0, 0, 0.5);
            color: #fff;
        }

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
                background: rgba(23, 18, 16, 0.98);
                backdrop-filter: blur(10px);
                flex-direction: column;
                padding: 2rem;
                gap: 0;
                transition: right 0.3s ease-in-out;
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.3);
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
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .nav-menu a:hover {
                background: rgba(255, 255, 255, 0.1);
            }
        }

        /* Footer Styles */
        .footer {
            background: #0d0805;
            padding: 4rem 0 2rem;
            border-top: 1px solid rgba(212, 163, 115, 0.1);
        }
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
        @media (max-width: 968px) { .footer-content { grid-template-columns: 1fr 1fr; gap: 2rem; } .footer-brand { grid-column: 1 / -1; } }
        @media (max-width: 640px) { .footer-content { grid-template-columns: 1fr; gap: 2rem; } .footer-brand { grid-column: 1; text-align: center; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(212, 163, 115, 0.2); } .footer-column { margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(212, 163, 115, 0.1); } .footer-column:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; } .footer-logo { margin: 0 auto 0.5rem; } .footer-title { text-align: center; } .footer-description { text-align: center; } .footer-social { justify-content: center; } .footer-logo { height: 80px; } }
    </style>
</head>
<body>
    <!-- Navigation -->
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
            <li><a href="/umkm">UMKM</a></li>
            <li><a href="/galeri" class="active">Galeri</a></li>
            <li><a href="/kontak">Kontak</a></li>
        </ul>
    </nav>

    <!-- Page Header -->
    <header class="pt-32 md:pt-36 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 md:p-10">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                    <div>
                        <p class="text-sm tracking-widest text-white/70 uppercase">Dokumentasi</p>
                        <h1 class="mt-2 text-3xl md:text-5xl font-bold leading-tight">
                            Galeri Wong Pulungan
                        </h1>
                        <p class="mt-3 text-white/75 max-w-2xl">
                            Kumpulan momen terbaik, suasana wisata, dan aktivitas pengunjung. Klik foto untuk melihat lebih jelas.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="rounded-full bg-black/40 border border-white/10 px-4 py-2 text-sm text-white/80">
                            Total: <span class="font-semibold text-white">{{ $galeris->total() }}</span> foto
                        </div>
                        <a href="/kontak" class="rounded-full bg-[#6b4423] hover:bg-[#8b5a3c] transition px-4 py-2 text-sm font-medium">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Gallery Grid -->
    <main class="pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($galeris->count() === 0)
                <div class="text-center py-20">
                    <p class="text-white/70">Belum ada foto di galeri.</p>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
                    @foreach($galeris as $item)
                        @php
                            $imgUrl = $item->image ? asset('storage/' . $item->image) : asset('/images/umkm.png');
                        @endphp
                        <button
                            type="button"
                            class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 aspect-square focus:outline-none focus:ring-2 focus:ring-[#c2906f]/70"
                            data-src="{{ $imgUrl }}"
                            data-caption="{{ $item->caption ?? '' }}"
                            onclick="openLightbox(this)">
                            <img
                                src="{{ $imgUrl }}"
                                alt="{{ $item->caption ?? 'Galeri' }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='{{ asset('/images/umkm.png') }}';">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent opacity-60 group-hover:opacity-75 transition"></div>

                            <div class="absolute left-3 right-3 bottom-3">
                                @if($item->caption)
                                    <p class="text-left text-xs md:text-sm font-medium text-white line-clamp-2 drop-shadow">
                                        {{ $item->caption }}
                                    </p>
                                @else
                                    <p class="text-left text-xs text-white/80">
                                        Lihat foto
                                    </p>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $galeris->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </main>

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

                <!-- Destinasi Wisata -->
                <div class="footer-column">
                    <h1>Tentang Kami</h2>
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
                <p><i class="footer-copyright">
                        Supported By Teknik Informatika PSDKU Sidoarjo
                </p>
                <p><i class="footer-copyright">
                        Politeknik Negeri Jember
                </p>
            </div>
        </div>
    </footer>

    <!-- Lightbox -->
    <div id="lightbox" class="fixed inset-0 z-[2000] hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeLightbox()"></div>
        <div class="relative mx-auto w-full max-w-5xl px-4 sm:px-6 lg:px-8 pt-24 pb-10">
            <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-[#171210] shadow-2xl">
                <button
                    type="button"
                    class="absolute top-3 right-3 z-10 rounded-full bg-black/40 hover:bg-black/60 transition border border-white/10 p-2"
                    onclick="closeLightbox()"
                    aria-label="Tutup"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white">
                        <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div class="grid grid-cols-1 lg:grid-cols-5">
                    <div class="lg:col-span-3 bg-black/30">
                        <img id="lightboxImage" src="" alt="Galeri" class="w-full h-[60vh] lg:h-[72vh] object-contain">
                    </div>
                    <div class="lg:col-span-2 p-5 md:p-6">
                        <h2 class="text-lg font-semibold">Caption</h2>
                        <p id="lightboxCaption" class="mt-2 text-white/75 leading-relaxed">
                            -
                        </p>
                        <div class="mt-6 text-sm text-white/60">
                            Tips: tekan <span class="font-semibold text-white/80">ESC</span> untuk menutup.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Hamburger Menu Toggle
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

        // Lightbox
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxCaption = document.getElementById('lightboxCaption');

        function openLightbox(el) {
            const src = el.getAttribute('data-src');
            const caption = el.getAttribute('data-caption') || '';

            lightboxImage.src = src;
            lightboxCaption.textContent = caption.trim() ? caption : '-';
            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            lightbox.classList.add('hidden');
            lightboxImage.src = '';
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
</body>
</html>


