<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pembelian</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <a href="/petugas" 
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl ">
        <svg xmlns="http://www.ww3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ">
            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
    </a>
    

<div class="flex">
    <!-- Sidebar -->
    <div class="w-64 h-screen bg-white shadow-md p-4">
        <button class="w-full bg-blue-500 text-white py-2 rounded-lg flex items-center justify-center gap-2">
            🛒 Pembelian
        </button>
    </div>

    <!-- Content -->
    <div class="flex-1 p-6">
        <div class="bg-white p-6 rounded-xl shadow">

            <!-- Header -->
            <div class="flex justify-between items-center mb-4">

                <a href="/kasir/create" class="bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Tambah Pembelian
                </a>
            </div>

            <!-- Filter -->
            <div class="flex justify-between items-center mb-4">
                <div>
                    Tampilkan 
                    <select class="border rounded px-2 py-1">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                    entri
                </div>

                <div>
                    Cari:
                    <input type="text" class="border px-2 py-1 rounded">
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="text-left border-b">
                            <th class="py-2">#</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Pembelian</th>
                            <th>Total Harga</th>
                            <th>Dibuat Oleh</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $i => $order)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2">{{ $i + 1 }}</td>

                            <td>
                                {{ $order->customer ? $order->customer->name ?? $order->customer->phone : 'Non Member' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($order->sale_date)->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                Rp. {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $order->employee->name ?? '-' }}
                            </td>

                            <td>
                                <a href="{{ route('kasir.receipt', $order->id) }}"
                                class="bg-yellow-400 text-white px-3 py-1 rounded">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">
                                Belum ada transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>