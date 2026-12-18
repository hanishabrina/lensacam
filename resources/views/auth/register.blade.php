<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — LensaCamp</title>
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
</head>
<body class="bg-[#231815] text-[#231815] font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 rounded-3xl overflow-hidden shadow-2xl border border-[#F5EFC6]/10 bg-[#F5EFC6]">
        <!-- Kiri: Form Register Krem -->
        <div class="md:col-span-6 p-8 sm:p-10 bg-[#F5EFC6] flex flex-col justify-center">
            <div class="inline-flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#8B1E24] to-[#231815] text-[#F5EFC6] flex items-center justify-center font-serif font-bold text-sm shadow-sm">
                    LC
                </div>
                <div>
                    <span class="font-serif font-bold text-xl block leading-none text-[#231815]">LensaCamp</span>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#3E2721]">Heritage Expedition</span>
                </div>
            </div>

            <h1 class="font-serif text-3xl font-bold text-[#231815] leading-tight">
                Buat Akun <span class="italic text-[#8B1E24]">Member</span> Baru.
            </h1>
            <p class="text-xs text-[#3E2721]/80 mt-2 mb-5 leading-relaxed">
                Daftar gratis untuk mulai memesan kamera, lensa, dan perlengkapan camping.
            </p>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-[#8B1E24] text-[#F5EFC6] px-4 py-2.5 text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-3.5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-[#231815] mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="Nama lengkap kamu"
                           class="w-full rounded-xl bg-[#E3EEF9] text-[#231815] border border-[#8EB4D6]/60 px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-[#231815] mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@gmail.com"
                           class="w-full rounded-xl bg-[#E3EEF9] text-[#231815] border border-[#8EB4D6]/60 px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-bold text-[#231815] mb-1">Password</label>
                        <input id="password" type="password" name="password" required
                               placeholder="Min. 8 karakter"
                               class="w-full rounded-xl bg-[#E3EEF9] text-[#231815] border border-[#8EB4D6]/60 px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-[#231815] mb-1">Konfirmasi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                               placeholder="Ulangi password"
                               class="w-full rounded-xl bg-[#E3EEF9] text-[#231815] border border-[#8EB4D6]/60 px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#8EB4D6]">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-full bg-[#8B1E24] hover:bg-[#A6262D] text-[#F5EFC6] text-xs font-bold transition shadow-sm mt-2">
                    Daftar Sekarang →
                </button>
            </form>

            <p class="mt-5 text-xs text-center text-[#3E2721]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#231815] underline hover:text-[#8B1E24]">Masuk di sini</a>
            </p>
        </div>

        <!-- Kanan: Foto Kamera Gelap -->
        <div class="hidden md:flex md:col-span-6 relative bg-[#231815] flex-col justify-end p-8 text-[#F5EFC6]">
            <img src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1000&q=80" alt="Camping"
                 class="absolute inset-0 w-full h-full object-cover opacity-55">
            <div class="absolute inset-0 bg-gradient-to-t from-[#231815] via-[#231815]/40 to-transparent"></div>

            <div class="relative z-10 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#D4E4F2] text-[#231815] text-[10px] font-bold">Kamera &amp; Lensa Pro</span>
                    <span class="px-3 py-1 rounded-full bg-[#8B1E24] text-[#F5EFC6] text-[10px] font-bold">Camping Gear</span>
                </div>
                <h2 class="font-serif text-2xl font-bold leading-snug">
                    Satu Tempat untuk Semua Kebutuhan Produksi &amp; Ekspedisi Alam.
                </h2>
            </div>
        </div>
    </div>
</body>
</html>