<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f5f7fb] p-6">
<div class="flex">

    <div class="w-64 h-screen bg-white shadow-md p-4">
        <a href="/kasir" class="w-full bg-blue-500 text-white py-2 rounded-lg flex items-center justify-center gap-2">
            🛒 Pembelian
        </a>
    </div>
<form action="{{ route('kasir.store') }}" method="POST">
    @csrf

    <div class="grid grid-cols-3 gap-6">
        @foreach($products as $p)
        <div class="bg-white p-6 rounded-2xl shadow text-center">

            <img src="{{ asset('storage/'.$p->image) }}"
                class="w-32 h-32 object-cover mx-auto rounded">

            <h3 class="font-bold mt-3 text-lg">{{ $p->name }}</h3>

            <p class="text-gray-500 text-sm">Stok {{ $p->stock }}</p>

            <p class="font-semibold mt-1">
                Rp {{ number_format($p->price,0,',','.') }}
            </p>

            <!-- QTY -->
            <div class="flex justify-center items-center gap-4 mt-3">

                <button type="button"
                    onclick="minus({{ $p->id }}, {{ $p->price }})"
                    class="px-3 py-1 bg-gray-300 rounded">
                    -
                </button>

                <input type="number"
                    name="qty[{{ $p->id }}]"
                    id="qty_{{ $p->id }}"
                    value="0"
                    min="0"
                    max="{{ $p->stock }}"
                    class="w-12 text-center border rounded"
                    oninput="updateSubtotal({{ $p->id }}, {{ $p->price }})">

                <button type="button"
                    onclick="plus({{ $p->id }}, {{ $p->stock }}, {{ $p->price }})"
                    class="px-3 py-1 bg-blue-500 text-white rounded">
                    +
                </button>

            </div>

            <!-- SUBTOTAL -->
            <p class="mt-3 text-gray-500 text-sm">
                Sub Total Rp.
                <span id="subtotal_{{ $p->id }}">0</span>
            </p>

        </div>
        @endforeach
    </div>

    <!-- ✅ PINDAH KE SINI -->
    <div class="text-center mt-10">
        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl">
            Selanjutnya
        </button>
    </div>

</form>

</div>

<script>
    function plus(id, stock, price) {
        let input = document.getElementById('qty_' + id);

        let qty = parseInt(input.value) || 0;

        if (qty < stock) {
            qty++;
            input.value = qty;
            updateSubtotal(id, price);
        } else {
            alert('Stok tidak cukup!');
        }
    }

    function minus(id, price) {
        let input = document.getElementById('qty_' + id);

        let qty = parseInt(input.value) || 0;

        if (qty > 0) {
            qty--;
            input.value = qty;
            updateSubtotal(id, price);
        }
    }

    function updateSubtotal(id, price) {
        let input = document.getElementById('qty_' + id);

        let qty = parseInt(input.value) || 0;

        let max = parseInt(input.max);

        // batasi stok
        if (qty > max) {
            qty = max;
            input.value = max;
            alert('Melebihi stok!');
        }

        if (qty < 0) {
            qty = 0;
            input.value = 0;
        }

        let subtotal = qty * price;

        document.getElementById('subtotal_' + id)
            .innerText = subtotal.toLocaleString('id-ID');
    }
</script>

</body>
</html>