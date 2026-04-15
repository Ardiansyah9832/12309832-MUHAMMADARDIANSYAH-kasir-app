<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <aside class="w-64 bg-white border-r p-6">

        <h2 class="text-xl font-bold mb-10">MyKasir</h2>

        <nav class="space-y-3">

            <!-- ACTIVE -->
            <a href="/petugas" class="flex items-center gap-3 bg-blue-500 text-white px-4 py-3 rounded-xl hover:bg-gray-100">
                <span>📊</span>
                <span>Dashboard</span>
            </a>

            <a href="petugas/produk" class="flex items-center gap-3 text-gray-600 px-4 py-3 rounded-xl">
                <span>🏪</span>
                <span>Produk</span>
            </a>

            <a href="kasir" class="flex items-center gap-3 text-gray-600 px-4 py-3 rounded-xl hover:bg-gray-100">
                <span>🛒</span>
                <span>Pembelian</span>
            </a>

        </nav>

    </aside>

        
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="p-8">

        <h1 class="text-3xl font-bold mb-6">Produk</h1>

        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-50 text-gray-500 text-sm">
                    <tr>
                        <th class="p-4">Gambar</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Stok</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($products as $p)
                    <tr class="border-t">

                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/'.$p->image) }}"
                                    class="w-14 h-14 rounded object-cover">
                            </div>
                        </td>
                        <td class="p-4">{{ $p->name }}</td>

                        <td class="p-4">
                            Rp {{ number_format($p->price) }}
                        </td>

                        <td class="p-4">
                            <span class="{{ $p->stock == 0 ? 'text-red-500' : 'text-green-600' }}">
                                {{ $p->stock }}
                            </span>
                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
</body>
</html>