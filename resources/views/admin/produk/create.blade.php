<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex justify-center items-center h-screen">

<div class="bg-white p-8 rounded-2xl shadow w-96">

<h2 class="text-xl font-bold mb-6">Tambah Produk</h2>

<form method="POST" action="/produk" enctype="multipart/form-data" 
      class="space-y-4">
@csrf

<div>
    <label class="text-sm font-semibold">Nama Produk</label>
    <input type="text" name="name"
        value="{{ old('name') }}"
        class="w-full border p-3 rounded-xl mt-1 focus:ring-2 focus:ring-blue-400
        @error('name') border-red-500 @enderror">

    @error('name')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="text-sm font-semibold">Harga</label>
    <input type="text" id="price"
        value="{{ old('price') ? 'Rp ' . number_format(old('price')) : '' }}"
        class="w-full border p-3 rounded-xl mt-1 focus:ring-2 focus:ring-blue-400
        @error('price') border-red-500 @enderror">

    <input type="hidden" name="price" id="priceValue" value="{{ old('price') }}">

    @error('price')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="text-sm font-semibold">Stok</label>
    <input type="number" name="stock"
        value="{{ old('stock') }}"
        class="w-full border p-3 rounded-xl mt-1 focus:ring-2 focus:ring-blue-400
        @error('stock') border-red-500 @enderror">

    @error('stock')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="text-sm font-semibold">Gambar</label>
    <input type="file" name="image" id="imageInput"
        class="w-full border p-3 rounded-xl mt-1
        @error('image') border-red-500 @enderror">

    @error('image')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<img id="preview" class="w-full h-40 object-cover rounded-xl hidden">
<button class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition">
    Simpan Produk
</button>

</form>

<script>
const priceInput = document.getElementById('price');
const priceValue = document.getElementById('priceValue');

priceInput.addEventListener('input', function(e) {
    let angka = e.target.value.replace(/[^0-9]/g, '');
    priceValue.value = angka;
    let format = new Intl.NumberFormat('id-ID').format(angka);
    e.target.value = 'Rp ' + format;
});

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