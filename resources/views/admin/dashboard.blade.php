<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="font-[Inter] bg-[#f5f7fb]">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r p-6">

        <h2 class="text-xl font-bold mb-10">MyKasir</h2>

        <nav class="space-y-3">

            <div class="flex items-center gap-3 bg-blue-500 text-white px-4 py-3 rounded-xl">
                📊 <span>Dashboard</span>
            </div>

            <a href="/produk" class="flex items-center gap-3 text-gray-600 px-4 py-3 rounded-xl hover:bg-gray-100">
                🏪 <span>Produk</span>
            </a>

            <div class="flex items-center gap-3 text-gray-600 px-4 py-3 rounded-xl hover:bg-gray-100">
                🛒 <span>Transaksi</span>
            </div>

            <a href="/user" class="flex items-center gap-3 text-gray-600 px-4 py-3 rounded-xl hover:bg-gray-100">
                👤 <span>User</span>
            </a>

        </nav>

    </aside>

    <!-- MAIN -->
    <main class="flex-1 p-8">

        <!-- TOPBAR -->
        <div class="flex justify-between items-center mb-6">

            <div class="relative w-80">
                <input type="text" placeholder="Search"
                    class="w-full bg-white border rounded-xl px-4 py-2 pl-10 outline-none">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
            </div>

            <div class="flex items-center gap-3">

    <!-- AVATAR -->
        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <!-- LOGOUT -->
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                </svg>
            </button>
        </form>
        </div>

        </div>

        <p class="text-sm text-gray-400 mb-2">
            Home > Dashboard
        </p>

        <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
        <div class="bg-white rounded-2xl p-6 shadow border">

            <h2 class="text-lg font-semibold mb-4">
                Selamat Datang, {{ auth()->user()->name }}!
            </h2>

            <div class="bg-gray-100 rounded-2xl text-center py-10">
                <p class="text-gray-500 mb-2">Ringkasan Sistem</p>

                <h3 class="text-4xl font-bold mb-2">Admin Panel</h3>

                <p class="text-gray-500 text-sm">
                    Anda memiliki akses penuh untuk mengelola sistem kasir.
                </p>
            </div>

        </div>

    </main>

</div>

</body>
</html>