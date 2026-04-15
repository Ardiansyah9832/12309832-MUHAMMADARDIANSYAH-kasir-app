<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-md mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-center text-xl font-bold mb-4">STRUK PEMBELIAN</h2>

    <p class="text-sm">Tanggal: {{ $order->sale_date }}</p>

    @if($order->customer)
        <p class="text-sm">Member: {{ $order->customer->phone }}</p>
    @else
        <p class="text-sm">Non Member</p>
    @endif

    <hr class="my-3">

    @foreach($order->details as $item)
        <div class="flex justify-between text-sm">
            <span>{{ $item->product->name }} ({{ $item->amount }})</span>
            <span>Rp {{ number_format($item->subtotal,0,',','.') }}</span>
        </div>
    @endforeach

    <hr class="my-3">

    <div class="flex justify-between font-bold">
        <span>Total</span>
        <span>Rp {{ number_format($order->total_price,0,',','.') }}</span>
    </div>

    <div class="flex justify-between">
        <span>Bayar</span>
        <span>Rp {{ number_format($order->total_pay,0,',','.') }}</span>
    </div>

    <div class="flex justify-between">
        <span>Kembali</span>
        <span>Rp {{ number_format($order->total_return,0,',','.') }}</span>
    </div>

    <a href="{{ route('kasir.export', $order->id) }}" class="mt-4 block text-center bg-green-600 text-white py-2 rounded">
                    Download Excel
    </a>
    <a href="{{ route('kasir.index') }}"
        class="mt-3 block text-center bg-gray-500 text-white py-2 rounded">
        Kembali ke Kasir
    </a>

</div>

</body>
</html>