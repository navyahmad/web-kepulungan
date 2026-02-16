<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="Kontak - Wisata Air Panas Wong Pulungan">
    <title>Kontak - Wisata Air Panas Wong Pulungan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { width: 100%; max-width: 100%; overflow-x: hidden; }
        body { font-family: 'Poppins', sans-serif; background: #0d0805; min-height: 100vh; color: #fff; }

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
        nav.navbar-hidden { transform: translateY(-100%); }
        .logo { position: absolute; left: 4rem; height: 80px; width: auto; }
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
        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(8px, 8px); }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(7px, -7px); }
        .nav-menu { display: flex; gap: 1.5rem; list-style: none; }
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
        .nav-menu a:hover { color: #c2906f; }
        .nav-menu a.active { background: rgba(0, 0, 0, 0.5); color: #fff; }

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
        @media (max-width: 968px) { .footer-content { grid-template-columns: 1fr 1fr; gap: 2rem; } .footer-brand { grid-column: 1 / -1; } }
        @media (max-width: 640px) { .footer-content { grid-template-columns: 1fr; gap: 2rem; } .footer-brand { grid-column: 1; text-align: center; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(212, 163, 115, 0.2); } .footer-column { margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(212, 163, 115, 0.1); } .footer-column:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; } .footer-logo { margin: 0 auto 0.5rem; } .footer-title { text-align: center; } .footer-description { text-align: center; } .footer-social { justify-content: center; } .footer-logo { height: 80px; } }

        /* Mobile Menu Responsive */
        @media (max-width: 768px) {
            nav { padding: 1rem 2rem; justify-content: space-between; }
            .logo { position: static; height: 50px; margin: 0; }
            .hamburger { display: flex; }
            .nav-menu {
                position: fixed;
                top: 70px;
                right: -100%;
                width: 280px;
                height: calc(100vh - 70px);
                background: rgba(13, 8, 5, 0.98);
                backdrop-filter: blur(10px);
                flex-direction: column;
                padding: 2rem;
                gap: 0;
                transition: right 0.3s ease-in-out;
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.3);
                overflow-y: auto;
            }
            .nav-menu.active { right: 0; }
            .nav-menu li { width: 100%; margin: 0.5rem 0; }
            .nav-menu a {
                font-size: 1.1rem;
                padding: 1rem;
                display: block;
                width: 100%;
                text-align: left;
                border-radius: 8px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .nav-menu a:hover { background: rgba(255, 255, 255, 0.1); }
        }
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
            <li><a href="/galeri">Galeri</a></li>
            <li><a href="/kontak" class="active">Kontak</a></li>
        </ul>
    </nav>

    <main class="pt-32 md:pt-36 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <p class="text-sm tracking-widest text-white/70 uppercase">Hubungi Kami</p>
                <h1 class="mt-2 text-3xl md:text-5xl font-bold">Kontak</h1>
                <p class="mt-3 text-white/75 max-w-2xl">
                    Kirim pesan untuk pertanyaan, kerja sama, atau informasi lainnya. Kami akan merespons secepatnya.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Form -->
                <section class="lg:col-span-7 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 md:p-8">
                    <h2 class="text-xl font-semibold">Kirim Pesan</h2>
                    <p class="mt-1 text-white/70 text-sm">Isi data di bawah ini, lalu klik kirim.</p>

                    <form method="POST" action="{{ route('kontak.send') }}" class="mt-6 space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm text-white/80">Nama</label>
                                <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap"
                                       class="mt-2 w-full rounded-2xl border border-white/10 bg-black/30 px-4 py-3 text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-[#d4a373]/60">
                                @error('name')
                                    <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-sm text-white/80">Email</label>
                                <input name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com"
                                       class="mt-2 w-full rounded-2xl border border-white/10 bg-black/30 px-4 py-3 text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-[#d4a373]/60">
                                @error('email')
                                    <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="text-sm text-white/80">Pesan</label>
                            <textarea name="message" rows="6" placeholder="Tulis pesan kamu di sini..."
                                      class="mt-2 w-full rounded-2xl border border-white/10 bg-black/30 px-4 py-3 text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-[#d4a373]/60">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-full bg-[#6b4423] hover:bg-[#8b5a3c] transition px-6 py-3 font-semibold shadow-lg shadow-black/30">
                            <!-- paper-plane icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path d="M3.478 2.405a.75.75 0 0 1 .804-.163l19.5 8.25a.75.75 0 0 1 0 1.384l-19.5 8.25A.75.75 0 0 1 3.25 19.5v-6.379a.75.75 0 0 1 .47-.696l8.726-3.49-8.726-3.49a.75.75 0 0 1-.47-.696V3.0a.75.75 0 0 1 .228-.595Z"/>
                            </svg>
                            Kirim Pesan
                        </button>
                    </form>
                </section>

                <!-- Info -->
                <aside class="lg:col-span-5 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 md:p-8">
                    <h2 class="text-xl font-semibold">Info & Sosial Media</h2>
                    <p class="mt-1 text-white/70 text-sm">Temukan kami di platform berikut.</p>

                    <div class="mt-6 space-y-4">
                        <!-- WhatsApp -->
                        <a href="https://wa.me/6289699815985" target="_blank"
                           class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/30 px-4 py-3 hover:bg-black/40 transition">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/15 flex items-center justify-center border border-emerald-400/20">
                                <!-- WhatsApp icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-emerald-300">
                                    <path d="M12.04 2C6.52 2 2.03 6.49 2.03 12c0 1.77.46 3.49 1.33 5.01L2 22l5.12-1.34A9.97 9.97 0 0 0 12.04 22C17.56 22 22.05 17.51 22.05 12S17.56 2 12.04 2Zm5.86 14.35c-.25.7-1.23 1.35-1.98 1.52-.52.11-1.19.2-3.83-.8-3.38-1.27-5.56-4.39-5.73-4.62-.17-.23-1.38-1.83-1.38-3.49 0-1.66.87-2.48 1.18-2.82.3-.34.66-.43.88-.43.22 0 .44 0 .63.01.2.01.47-.08.73.56.25.6.86 2.08.94 2.23.08.16.13.35.03.56-.1.21-.15.35-.3.54-.15.19-.31.42-.44.56-.15.15-.31.31-.13.61.17.3.77 1.27 1.66 2.06 1.14 1.01 2.1 1.32 2.4 1.47.3.15.48.13.66-.08.18-.21.76-.88.96-1.18.2-.3.4-.25.67-.15.27.1 1.71.8 2.0.95.3.15.5.22.57.34.07.12.07.71-.18 1.41Z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-semibold">WhatsApp Admin</div>
                                <div class="text-white/70 text-sm">+62 896-9981-5985</div>
                            </div>
                        </a>

                        <!-- Email -->
                        <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/30 px-4 py-3">
                            <div class="w-10 h-10 rounded-xl bg-sky-500/15 flex items-center justify-center border border-sky-400/20">
                                <!-- Mail icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-sky-300">
                                    <path d="M1.5 8.67v8.58A2.25 2.25 0 0 0 3.75 19.5h16.5A2.25 2.25 0 0 0 22.5 17.25V8.67l-8.696 5.508a3 3 0 0 1-3.608 0L1.5 8.67Z"/>
                                    <path d="M22.5 6.908V6.75A2.25 2.25 0 0 0 20.25 4.5H3.75A2.25 2.25 0 0 0 1.5 6.75v.158l9.48 6.004a1.5 1.5 0 0 0 1.84 0l9.68-6.004Z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-semibold">Email</div>
                                <div class="text-white/70 text-sm">bumdesa@kepulungan.desa.id</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-sm font-semibold text-white/80 tracking-widest uppercase">Sosial Media</h3>
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <a href="#" target="_blank" class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/30 px-4 py-3 hover:bg-black/40 transition">
                                <div class="w-9 h-9 rounded-xl bg-pink-500/15 flex items-center justify-center border border-pink-400/20">
                                    <!-- Instagram icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-pink-300">
                                        <path fill-rule="evenodd" d="M7.5 2.25A5.25 5.25 0 0 0 2.25 7.5v9A5.25 5.25 0 0 0 7.5 21.75h9a5.25 5.25 0 0 0 5.25-5.25v-9A5.25 5.25 0 0 0 16.5 2.25h-9ZM12 8.25a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5Zm0 1.5a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5ZM17.25 6.75a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-medium">Instagram</div>
                            </a>

                            <a href="#" target="_blank" class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/30 px-4 py-3 hover:bg-black/40 transition">
                                <div class="w-9 h-9 rounded-xl bg-blue-500/15 flex items-center justify-center border border-blue-400/20">
                                    <!-- Facebook icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-blue-300">
                                        <path d="M13.5 22.5v-9h3l.5-3h-3.5V8.5c0-.87.13-1.5 1.5-1.5H17V4.25c-.47-.06-1.49-.2-2.69-.2-2.67 0-4.31 1.6-4.31 4.55V10.5H7v3h3v9h3.5Z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-medium">Facebook</div>
                            </a>

                            <a href="#" target="_blank" class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/30 px-4 py-3 hover:bg-black/40 transition">
                                <div class="w-9 h-9 rounded-xl bg-slate-500/15 flex items-center justify-center border border-slate-400/20">
                                    <!-- X icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-slate-200">
                                        <path d="M18.9 2H21l-6.3 7.2L22.1 22h-6.4l-4.2-6.2L6 22H3.9l7-8L2 2h6.6l3.8 5.6L18.9 2Zm-1.1 18h1.2L7.9 3.9H6.6L17.8 20Z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-medium">X</div>
                            </a>

                            <a href="#" target="_blank" class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/30 px-4 py-3 hover:bg-black/40 transition">
                                <div class="w-9 h-9 rounded-xl bg-red-500/15 flex items-center justify-center border border-red-400/20">
                                    <!-- YouTube icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-red-300">
                                        <path fill-rule="evenodd" d="M19.812 5.418c.861.23 1.538.907 1.768 1.768.42 1.57.42 4.845.42 4.845s0 3.275-.42 4.845a2.502 2.502 0 0 1-1.768 1.768c-1.57.42-7.812.42-7.812.42s-6.242 0-7.812-.42a2.502 2.502 0 0 1-1.768-1.768C2 15.306 2 12.031 2 12.031s0-3.275.42-4.845A2.502 2.502 0 0 1 4.188 5.418C5.758 5 12 5 12 5s6.242 0 7.812.418ZM10 15.5v-7l6 3.5-6 3.5Z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-medium">YouTube</div>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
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

        // Navbar Auto Hide on Scroll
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
    </script>
</body>
</html>


