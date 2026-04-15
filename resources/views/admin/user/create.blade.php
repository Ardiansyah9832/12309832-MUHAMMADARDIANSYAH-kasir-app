<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f5f7fb] flex items-center justify-center min-h-screen">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow">

    <!-- HEADER -->
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold">Tambah User</h1>
        <p class="text-gray-400 text-sm">Masukkan data pengguna baru</p>
    </div>

    <!-- ERROR GLOBAL -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-4 text-sm">
            Periksa kembali input kamu!
        </div>
    @endif

    <form method="POST" action="/user" class="space-y-4">
    @csrf

    <!-- NAMA -->
    <div>
        <label class="text-sm font-semibold">Nama</label>
        <input type="text" name="name" value="{{ old('name') }}"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-blue-400
            @error('name') border-red-500 @enderror">

        @error('name')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <!-- EMAIL -->
    <div>
        <label class="text-sm font-semibold">Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-blue-400
            @error('email') border-red-500 @enderror">

        @error('email')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <!-- PASSWORD -->
    <div>
        <label class="text-sm font-semibold">Password</label>
        <input type="password" name="password"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-blue-400
            @error('password') border-red-500 @enderror">

        @error('password')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <!-- ROLE -->
    <div>
        <label class="text-sm font-semibold">Role</label>
        <select name="role"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-blue-400">
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
        </select>
    </div>

    <!-- BUTTON -->
    <button class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition">
        Simpan User
    </button>

    </form>

</div>

</body>
</html>