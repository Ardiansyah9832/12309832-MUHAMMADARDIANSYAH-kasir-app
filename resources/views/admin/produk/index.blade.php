<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

<a href="/admin" 
    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl ">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ">
        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
    </svg>
</a>
<h1 class="text-2xl font-bold mb-6">Data Produk</h1>

<a href="/produk/create" class="bg-blue-600 text-white px-4 py-2 rounded-xl">
    + Tambah Produk
</a>

@if(session('success'))
    <div class="bg-green-100 text-green-600 p-3 mt-4 rounded">
        {{ session('success') }}
    </div>
@endif

<table class="w-full mt-6 bg-white rounded-xl overflow-hidden">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3">Gambar</th>
            <th class="p-3 text-left">Nama</th>
            <th class="p-3">Harga</th>
            <th class="p-3">Stok</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $p)
        <tr class="border-t text-center">
            <td class="p-3">
                <img src="{{ asset('storage/' . $p->image) }}"
                     class="w-16 h-16 object-cover rounded mx-auto">
            </td>

            <td class="p-3 text-left">{{ $p->name }}</td>
            <td class="p-3">Rp {{ number_format($p->price) }}</td>
            <td class="p-3">{{ $p->stock }}</td>

            <td class="p-3 space-x-2">
                <a href="/produk/{{ $p->id }}/edit"
                   class="bg-yellow-400 px-3 py-1 rounded">Edit</a>
                
                <button onclick="openModal({{ $p->id }}, '{{ $p->name }}', {{ $p->stock }})"
                    class="bg-blue-500 text-white px-3 py-1 rounded">
                    Update Stok
                </button>  
                <form action="/produk/{{ $p->id }}/delete" method="POST">
                    @csrf
                    <button type="button"
                        onclick="openDeleteModal({{ $p->id }}, '{{ $p->name }}')"
                        class="bg-red-500 text-white px-3 py-1 rounded">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
        <div id="modalStock" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl w-80">
                <h2 class="text-lg font-bold mb-4">Update Stok</h2>
                <p id="productName" class="text-sm text-gray-500 mb-3"></p>
                <form id="formStock" method="POST">
                    @csrf
                    <input type="number" name="stock" id="stockInput"
                        class="w-full border p-3 rounded-xl mb-3">
                    <p id="stockError" class="text-red-500 text-sm mb-2 hidden"></p>
                    <div class="flex gap-2">
                        <button type="button" onclick="closeModal()"
                            class="w-full bg-gray-300 py-2 rounded-xl">
                            Batal
                        </button>

                        <button class="w-full bg-blue-600 text-white py-2 rounded-xl">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div id="deleteModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl w-80 text-center">
                <h2 class="text-lg font-bold text-red-600 mb-2">
                    ⚠️ Hapus Produk
                </h2>
                <p class="text-gray-600 mb-3">
                    Yakin ingin menghapus <br>
                    <span id="deleteProductName" class="font-semibold text-black"></span>?
                </p>
                <input type="text" id="confirmInput"
                placeholder="Ketik HAPUS untuk konfirmasi"
                class="w-full border p-2 rounded-xl mb-2 text-center">

                <p id="deleteError" class="text-red-500 text-sm mb-2 hidden"></p>
                <form id="deleteForm" method="POST">
                @csrf
                    <div class="flex gap-2 mt-2">
                        <button type="button" onclick="closeDeleteModal()"
                            class="w-full bg-gray-300 py-2 rounded-xl">
                            Batal
                        </button>

                        <button id="deleteBtn"
                            class="w-full bg-red-600 text-white py-2 rounded-xl opacity-50 cursor-not-allowed"
                            disabled>
                            Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </tbody>
</table>

</body>
</html>

<script>
const modal = document.getElementById('modalStock');
const form = document.getElementById('formStock');
const stockInput = document.getElementById('stockInput');
const productName = document.getElementById('productName');
const errorText = document.getElementById('stockError'); // tambah ini

function openModal(id, name, stock) {
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    form.action = '/produk/' + id + '/update-stock';
    stockInput.value = stock;
    productName.innerText = name;

    // reset error saat buka modal
    errorText.classList.add('hidden');
    stockInput.classList.remove('border-red-500');
}

function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

form.addEventListener('submit', function(e) {
    let value = stockInput.value;

    // reset dulu
    errorText.classList.add('hidden');
    stockInput.classList.remove('border-red-500');

    // VALIDASI ❗
    if (value === '' || value == 0) {
        e.preventDefault();

        errorText.innerText = 'Stok tidak boleh 0!';
        errorText.classList.remove('hidden');

        stockInput.classList.add('border-red-500');
    }
});

const deleteModal = document.getElementById('deleteModal');
const deleteForm = document.getElementById('deleteForm');
const deleteProductName = document.getElementById('deleteProductName');
const confirmInput = document.getElementById('confirmInput');
const deleteBtn = document.getElementById('deleteBtn');
const deleteError = document.getElementById('deleteError');

function openDeleteModal(id, name) {
    deleteModal.classList.remove('hidden');
    deleteModal.classList.add('flex');

    deleteForm.action = '/produk/' + id + '/delete';
    deleteProductName.innerText = name;

    // reset
    confirmInput.value = '';
    deleteBtn.disabled = true;
    deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
    deleteError.classList.add('hidden');
}

function closeDeleteModal() {
    deleteModal.classList.add('hidden');
    deleteModal.classList.remove('flex');
}

confirmInput.addEventListener('input', function() {
    if (this.value === 'HAPUS') {
        deleteBtn.disabled = false;
        deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        deleteError.classList.add('hidden');
    } else {
        deleteBtn.disabled = true;
        deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
    }
});

deleteForm.addEventListener('submit', function(e) {
    if (confirmInput.value !== 'HAPUS') {
        e.preventDefault();
        deleteError.innerText = 'Ketik HAPUS dengan benar!';
        deleteError.classList.remove('hidden');
    }
});
</script>