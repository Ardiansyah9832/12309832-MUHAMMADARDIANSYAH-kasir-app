<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembeli</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<h2 class="text-2xl font-bold mb-6">Data Pembeli</h2>

<form action="{{ route('kasir.checkout') }}" method="POST" class="bg-white p-6 rounded-xl shadow">
    @csrf

    <!-- =========================
         STATUS MEMBER
    ========================== -->
    <div class="mb-4">
        <label class="block font-semibold mb-2 text-gray-700">
            Status Member
        </label>

        <select
            name="status"
            id="status"
            onchange="toggleMember()"
            class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500"
        >
            <option value="">-- Pilih Status --</option>
            <option value="non">Bukan Member</option>
            <option value="member">Member</option>
        </select>
    </div>

    <!-- =========================
         MEMBER INPUT
    ========================== -->
    <div id="memberField" class="hidden bg-gray-50 p-4 rounded-lg border space-y-3">

        <div>
            <label class="text-sm font-medium">Nomor HP</label>
            <input
                type="text"
                name="phone"
                placeholder="08xxxxxxxxxx"
                class="w-full border p-2 rounded-lg"
            >
        </div>

        <!-- INFO POIN -->
        <div class="text-sm text-gray-600">
            Poin akan otomatis dihitung (10% dari total belanja)
        </div>
    </div>

    <!-- =========================
         TOTAL BAYAR
    ========================== -->
    <div class="mt-4">
        <label class="text-sm font-medium">Total Bayar</label>

        <input
            type="number"
            name="pay"
            id="pay"
            oninput="checkPay()"
            class="w-full border p-2 rounded-lg"
            placeholder="Masukkan uang bayar"
        >

        <p id="payWarning" class="text-red-500 text-sm hidden mt-1">
            Uang tidak cukup!
        </p>
    </div>

    <!-- =========================
         HIDDEN TOTAL
    ========================== -->
    <input type="hidden" id="total"
        value="{{ array_sum(array_column($cart, 'subtotal')) }}">

    <!-- =========================
         RINGKASAN BELANJA
    ========================== -->
    <div class="mt-6">
        <h3 class="font-bold mb-2">Ringkasan</h3>

        @php $total = 0; @endphp

        @foreach($cart as $item)
            <div class="flex justify-between text-sm">
                <span>{{ $item['name'] }} ({{ $item['qty'] }})</span>
                <span>Rp {{ number_format($item['subtotal'],0,',','.') }}</span>
            </div>
            @php $total += $item['subtotal']; @endphp
        @endforeach

        <hr class="my-2">

        <div class="flex justify-between font-bold text-lg">
            <span>Total</span>
            <span>Rp {{ number_format($total,0,',','.') }}</span>
        </div>

        <!-- INFO POIN (preview) -->
        <p class="text-xs text-gray-500 mt-2">
            Member akan mendapatkan ±10% poin dari total belanja
        </p>
    </div>

    <!-- =========================
         BUTTON
    ========================== -->
    <button type="submit"
        class="mt-6 bg-green-600 text-white px-6 py-2 rounded w-full">
        Bayar & Checkout
    </button>

</form>

<!-- =========================
     SCRIPT
========================== -->
<script>

function toggleMember() {
    let status = document.getElementById('status').value;
    let memberField = document.getElementById('memberField');

    if (status === 'member') {
        memberField.classList.remove('hidden');
    } else {
        memberField.classList.add('hidden');

        memberField.querySelectorAll('input').forEach(input => {
            input.value = '';
        });
    }
}

// =========================
// VALIDASI UANG BAYAR
// =========================
function checkPay() {
    let pay = parseInt(document.getElementById('pay').value) || 0;
    let total = parseInt(document.getElementById('total').value) || 0;

    let warning = document.getElementById('payWarning');

    if (pay < total) {
        warning.classList.remove('hidden');
    } else {
        warning.classList.add('hidden');
    }
}

</script>

</body>
</html>