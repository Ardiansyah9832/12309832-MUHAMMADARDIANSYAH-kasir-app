<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyKasir</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Theme -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        dark: '#0f172a'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#f8fafc] text-gray-800">

<!-- NAVBAR -->
<nav class="flex items-center justify-between px-10 py-5 bg-white border-b border-gray-200">
    <div class="flex items-center gap-2">
        <div class="w-9 h-9 bg-primary rounded-lg flex items-center justify-center">
            <div class="w-4 h-4 bg-white rounded-sm"></div>
        </div>
        <span class="text-lg font-semibold text-primary">MyKasir</span>
    </div>

    <div class="hidden md:flex gap-10 text-sm text-gray-600">
        <a href="#">Fitur</a>
        <a href="#">Harga</a>
        <a href="#">Testimoni</a>
    </div>

    <a href="/login" class="bg-primary text-white px-5 py-2 rounded-full text-sm shadow-lg">
        Coba Gratis
    </a>
</nav>

<!-- HERO -->
<section class="px-10 py-20 grid md:grid-cols-2 gap-14 items-center">

    <div>
        <h1 class="text-[48px] font-extrabold leading-[1.2]">
            Kelola Toko Jadi 
            <span class="text-primary">Lebih Mudah</span><br>
            & Cepat
        </h1>

        <p class="mt-6 text-gray-600 text-lg max-w-lg">
            MyKasir adalah aplikasi kasir (POS) modern yang dirancang untuk membantu UMKM hingga bisnis besar mengelola transaksi, stok, dan laporan keuangan dalam satu platform.
        </p>

        <div class="mt-8 flex gap-4">
            <a href="/login" class="bg-primary text-white px-6 py-3 rounded-xl font-semibold shadow-xl">
                Mulai Sekarang →
            </a>
            <button class="border px-6 py-3 rounded-xl">
                Lihat Demo
            </button>
        </div>

        <div class="mt-6 flex gap-6 text-sm text-gray-500">
            <span>✔ Tanpa Kartu Kredit</span>
            <span>✔ Gratis 14 Hari</span>
        </div>
    </div>

    <!-- MOCKUP -->
    <div class="bg-white p-6 rounded-3xl shadow-2xl">
        <div class="flex justify-between mb-4">
            <div class="h-3 w-28 bg-gray-200 rounded"></div>
            <div class="w-6 h-6 bg-primary rounded-full"></div>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-gray-100 h-24 rounded-xl"></div>
            <div class="bg-gray-100 h-24 rounded-xl"></div>
            <div class="bg-gray-100 h-24 rounded-xl"></div>
        </div>

        <div class="space-y-3">
            <div class="bg-gray-200 h-3 rounded"></div>
            <div class="bg-gray-200 h-3 w-5/6 rounded"></div>
            <div class="bg-gray-200 h-3 w-2/3 rounded"></div>
        </div>
    </div>

</section>

<!-- FEATURES -->
<section class="px-10 py-24 bg-white text-center">
    <p class="text-primary text-sm font-semibold tracking-widest">
        KEUNGGULAN KAMI
    </p>

    <h2 class="text-3xl font-bold mt-3">
        Mengapa Memilih MyKasir?
    </h2>

    <div class="mt-14 grid md:grid-cols-3 gap-8">

        <div class="bg-gray-50 p-8 rounded-2xl border">
            <div class="text-2xl mb-4">⚡</div>
            <h3 class="font-semibold">Transaksi Kilat</h3>
            <p class="text-gray-600 text-sm mt-2">
                Pembayaran kurang dari 5 detik dengan berbagai metode digital.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl border shadow-xl scale-105">
            <div class="text-2xl mb-4">📦</div>
            <h3 class="font-semibold">Manajemen Stok</h3>
            <p class="text-gray-600 text-sm mt-2">
                Update stok real-time dan notifikasi otomatis.
            </p>
        </div>

        <div class="bg-gray-50 p-8 rounded-2xl border">
            <div class="text-2xl mb-4">📊</div>
            <h3 class="font-semibold">Laporan Akurat</h3>
            <p class="text-gray-600 text-sm mt-2">
                Pantau omzet dengan grafik mudah dipahami.
            </p>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white px-10 py-20">
    <div class="grid md:grid-cols-3 gap-12">

        <div>
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 bg-primary rounded-lg"></div>
                <span class="text-lg font-semibold">MyKasir</span>
            </div>

            <p class="text-gray-400 mt-4 max-w-sm">
                Memberdayakan jutaan pengusaha Indonesia dengan teknologi kasir modern.
            </p>
        </div>

        <div>
            <h4 class="font-semibold mb-4">Perusahaan</h4>
            <ul class="space-y-2 text-gray-400 text-sm">
                <li>Tentang Kami</li>
                <li>Karir</li>
                <li>Blog</li>
                <li>Kontak</li>
            </ul>
        </div>

        <div>
            <h4 class="font-semibold mb-4">Bantuan</h4>
            <ul class="space-y-2 text-gray-400 text-sm">
                <li>Pusat Bantuan</li>
                <li>Panduan</li>
                <li>Syarat</li>
                <li>Privasi</li>
            </ul>
        </div>

    </div>
</footer>

</body>
</html>