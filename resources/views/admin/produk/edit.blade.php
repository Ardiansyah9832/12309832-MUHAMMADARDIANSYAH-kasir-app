<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow w-96">

<!-- BUTTON BACK -->
<a href="/produk" class="text-sm text-blue-600 mb-4 inline-block">← Kembali</a>

<h2 class="text-xl font-bold mb-6">Edit Produk</h2>

@if ($errors->any())
    <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-4">
        Ada kesalahan, cek input!
    </div>
@endif

<form method="POST" action="/produk/{{ $product->id }}/update" enctype="multipart/form-data">
@csrf

<!-- NAMA -->
<div class="mb-3">
    <label class="text-sm font-semibold">Nama Produk</label>
    <input type="text" name="name"
        value="{{ old('name', $product->name) }}"
        class="w-full border p-3 rounded-xl mt-1
        @error('name') border-red-500 @enderror">

    @error('name')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
</div>

<!-- HARGA -->
<div class="mb-3">
    <label class="text-sm font-semibold">Harga</label>
    <input type="text" id="price"
        value="Rp {{ number_format(old('price', $product->price)) }}"
        class="w-full border p-3 rounded-xl mt-1">

    <input type="hidden" name="price" id="priceValue"
        value="{{ old('price', $product->price) }}">

    @error('price')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
</div>

<!-- STOCK (READONLY) -->
<div class="mb-3">
    <label class="text-sm font-semibold">Stok</label>
    <input type="number"
        value="{{ $product->stock }}"
        class="w-full border p-3 rounded-xl mt-1 bg-gray-100 cursor-not-allowed"
        readonly>
</div>

<!-- GAMBAR LAMA -->
<div class="mb-3">
    <label class="text-sm font-semibold">Gambar Saat Ini</label>
    <img src="{{ asset('storage/' . $product->image) }}"
         class="w-full h-40 object-cover rounded-xl mt-2">
</div>

<!-- UPLOAD BARU (OPSIONAL) -->
<div class="mb-3">
    <label class="text-sm font-semibold">Ganti Gambar (Opsional)</label>
    <input type="file" name="image" id="imageInput"
        class="w-full border p-3 rounded-xl mt-1">

    @error('image')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
</div>

<!-- PREVIEW -->
<img id="preview" class="w-full h-40 object-cover rounded-xl mb-3 hidden">

<button class="w-full bg-yellow-500 text-white py-3 rounded-xl hover:bg-yellow-600 transition">
    Update Produk
</button>

</form>
</div>

<!-- FORMAT RUPIAH -->
<script>
const priceInput = document.getElementById('price');
const priceValue = document.getElementById('priceValue');

priceInput.addEventListener('input', function(e) {
    let angka = e.target.value.replace(/[^0-9]/g, '');
    priceValue.value = angka;
    e.target.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
});
</script>

<!-- PREVIEW IMAGE -->
<script>
const input = document.getElementById('imageInput');
const preview = document.getElementById('preview');

input.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});
</script>

</body>
</html>