<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LensaCamp') — Heritage Expedition</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600;1,9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Fraunces"', 'serif'],
                    },
                },
            },
        };
    </script>
    <style>
        .bg-expedition {
            background-color: #F5EFC6;
            background-image:
                radial-gradient(at 0% 0%, rgba(212, 228, 242, 0.65) 0px, transparent 48%),
                radial-gradient(at 100% 100%, rgba(232, 221, 166, 0.85) 0px, transparent 52%);
        }

        /* Efek halus untuk semua tombol & link */
        a, button {
            transition: transform 0.15s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.2s ease,
                        background-color 0.2s ease,
                        filter 0.2s ease;
        }
        a:hover, button:hover {
            filter: brightness(1.04);
        }
        a:active, button:active {
            transform: scale(0.95) translateY(1px);
            filter: brightness(0.94);
        }

        /* Efek interaktif standar untuk kartu */
        .card-interactive {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease;
        }
        .card-interactive:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px -12px rgba(35, 24, 21, 0.22);
        }
        .card-interactive:active {
            transform: translateY(-1px) scale(0.985);
        }

        /* Animasi masuk memantul (spring/bouncy) untuk kartu katalog */
        @keyframes cardPopIn {
            0% {
                opacity: 0;
                transform: translateY(18px) scale(0.95);
            }
            65% {
                opacity: 1;
                transform: translateY(-6px) scale(1.02);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .card-bounce {
            animation: cardPopIn 0.55s cubic-bezier(0.34, 1.56, 0.64, 1) both;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.25s ease;
        }
        .card-bounce:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 22px 40px -12px rgba(35, 24, 21, 0.28);
        }
        .card-bounce:active {
            transform: translateY(-2px) scale(0.96);
        }
    </style>
</head>
<body class="bg-expedition text-[#231815] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-[#8B1E24] selection:text-[#F5EFC6]">
    <div>
        <!-- Top Strip Gelap -->
        <div class="bg-[#231815] text-[#F5EFC6] text-[11px] font-medium border-b border-[#3E2721]">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 h-9 flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-[#F5EFC6]/85">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8EB4D6] inline-block"></span>
                    Sistem Inventaris &amp; Reservasi Aktif
                </span>
                <span class="hidden sm:inline text-[#F5EFC6]/90 font-semibold">
                    ✦ LensaCamp — Kamera Mirrorless, Lensa Sinema &amp; Ekspedisi Camping ✦
                </span>
                <span class="text-[#8EB4D6] font-semibold">Heritage Expedition</span>
            </div>
        </div>

        <!-- Floating Navbar Kapsul (sejajar penuh dengan main) -->
        <header class="sticky top-0 z-40 pt-3">
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                <div class="w-full rounded-2xl bg-[#3E2721] border border-[#F5EFC6]/10 shadow-[0_14px_34px_-10px_rgba(35,24,21,0.32)] px-4 sm:px-5 h-16 flex items-center justify-between gap-4">
                    <!-- Brand -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#8B1E24] to-[#231815] border border-[#F5EFC6]/20 flex items-center justify-center text-[#F5EFC6] shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <span class="font-serif font-bold text-lg tracking-tight text-[#F5EFC6] block leading-none">LensaCamp</span>
                            <span class="text-[9px] font-semibold uppercase tracking-[0.22em] text-[#F5EFC6]/65 block mt-0.5">Editorial Rental</span>
                        </div>
                    </a>

                    <!-- Center Nav Pills -->
                    <nav class="hidden md:flex items-center gap-1">
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('dashboard') ? 'bg-[#8EB4D6] text-[#231815] shadow-sm' : 'text-[#F5EFC6]/85 hover:bg-[#F5EFC6]/10' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('equipments.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('equipments.*') ? 'bg-[#8EB4D6] text-[#231815] shadow-sm' : 'text-[#F5EFC6]/85 hover:bg-[#F5EFC6]/10' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            Katalog Alat
                        </a>
                        <a href="{{ route('rentals.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('rentals.*') ? 'bg-[#8EB4D6] text-[#231815] shadow-sm' : 'text-[#F5EFC6]/85 hover:bg-[#F5EFC6]/10' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Data Penyewaan
                        </a>
                    </nav>

                    <!-- Right Actions -->
                    <div class="flex items-center gap-2">
                        <a href="{{ route('rentals.create') }}"
                           class="hidden sm:inline-flex items-center px-4 py-1.5 rounded-full bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold border border-[#F5EFC6]/15 transition shadow-sm">
                            + Booking Alat
                        </a>

                        <div class="hidden sm:flex items-center gap-2 pl-1">
                            <span class="w-8 h-8 rounded-full bg-[#D4E4F2] text-[#231815] font-bold text-[11px] flex items-center justify-center border border-[#8EB4D6]" title="{{ Auth::user()->name }}">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#231815] text-[#F5EFC6] hover:bg-[#8B1E24] transition">
                                    Keluar
                                </button>
                            </form>
                        </div>

                        <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" aria-label="Buka Menu"
                                class="md:hidden p-2 rounded-xl border border-[#F5EFC6]/25 bg-[#231815] text-[#F5EFC6]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div id="mobile-menu" class="hidden md:hidden mt-2 rounded-2xl bg-[#3E2721] border border-[#F5EFC6]/15 p-4 space-y-2 shadow-xl">
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-xl text-xs font-bold {{ request()->routeIs('dashboard') ? 'bg-[#8EB4D6] text-[#231815]' : 'text-[#F5EFC6]' }}">Dashboard</a>
                    <a href="{{ route('equipments.index') }}" class="block px-4 py-2 rounded-xl text-xs font-bold {{ request()->routeIs('equipments.*') ? 'bg-[#8EB4D6] text-[#231815]' : 'text-[#F5EFC6]' }}">Katalog Alat</a>
                    <a href="{{ route('rentals.index') }}" class="block px-4 py-2 rounded-xl text-xs font-bold {{ request()->routeIs('rentals.*') ? 'bg-[#8EB4D6] text-[#231815]' : 'text-[#F5EFC6]' }}">Data Penyewaan</a>
                    <a href="{{ route('rentals.create') }}" class="block px-4 py-2 rounded-xl text-xs font-bold bg-[#8B1E24] text-[#F5EFC6] text-center">+ Booking Alat</a>
                    <form action="{{ route('logout') }}" method="POST" class="pt-2 border-t border-[#F5EFC6]/15 flex items-center justify-between px-1">
                        @csrf
                        <span class="text-xs font-semibold text-[#F5EFC6]">{{ Auth::user()->name }}</span>
                        <button type="submit" class="text-xs font-bold text-[#8EB4D6] underline">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Content Wrapper (identik: max-w-5xl mx-auto px-4 sm:px-6) -->
        <main class="max-w-5xl mx-auto px-4 sm:px-6 pt-5 pb-16">
            @if (session('success'))
                <div class="mb-5 rounded-xl bg-[#231815] text-[#F5EFC6] px-4 py-3 text-xs font-semibold flex items-center gap-2.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#8EB4D6] shrink-0"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-5 rounded-xl bg-[#8B1E24] text-[#F5EFC6] px-4 py-3 text-xs font-semibold flex items-center gap-2.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#F5EFC6] shrink-0"></span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Footer (identik: max-w-5xl mx-auto px-4 sm:px-6) -->
    <footer class="mt-auto bg-[#231815] text-[#F5EFC6] border-t border-[#3E2721]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <span class="font-semibold text-[#F5EFC6]/90">© 2026 LensaCamp — Heritage Expedition Gear Rental</span>
            <div class="flex items-center gap-5 font-semibold text-[#F5EFC6]/75">
                <a href="{{ route('dashboard') }}" class="hover:text-[#8EB4D6] transition">Dashboard</a>
                <a href="{{ route('equipments.index') }}" class="hover:text-[#8EB4D6] transition">Katalog</a>
                <a href="{{ route('rentals.index') }}" class="hover:text-[#8EB4D6] transition">Penyewaan</a>
            </div>
        </div>
    </footer>
</body>
</html>