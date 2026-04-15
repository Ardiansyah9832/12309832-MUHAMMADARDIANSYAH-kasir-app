<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f5f7fb] flex items-center justify-center min-h-screen">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow">

    <!-- HEADER -->
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold">Edit User</h1>
        <p class="text-gray-400 text-sm">Perbarui data pengguna</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-4 text-sm">
            Periksa kembali input kamu!
        </div>
    @endif

    <form method="POST" action="/user/{{ $user->id }}/update" class="space-y-4">
    @csrf

    <!-- NAMA -->
    <div>
        <label class="text-sm font-semibold">Nama</label>
        <input type="text" name="name"
            value="{{ old('name', $user->name) }}"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-yellow-400
            @error('name') border-red-500 @enderror">
    </div>

    <!-- EMAIL -->
    <div>
        <label class="text-sm font-semibold">Email</label>
        <input type="email" name="email"
            value="{{ old('email', $user->email) }}"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-yellow-400
            @error('email') border-red-500 @enderror">
    </div>

    <!-- PASSWORD -->
    <div>
        <label class="text-sm font-semibold">Password</label>
        <input type="password" name="password"
            placeholder="Kosongkan jika tidak diubah"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-yellow-400">
    </div>

    <!-- ROLE -->
    <div>
        <label class="text-sm font-semibold">Role</label>
        <select name="role"
            class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-yellow-400">
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
        </select>
    </div>

    <!-- BUTTON -->
    <button class="w-full bg-yellow-500 text-white py-3 rounded-xl hover:bg-yellow-600 transition">
        Update User
    </button>

    </form>

</div>

</body>
</html>