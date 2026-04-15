<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-2xl shadow-xl w-96">

    <h2 class="text-2xl font-bold mb-6 text-center">Login MyKasir</h2>

    @if(session('error'))
        <div class="bg-red-100 text-red-600 p-2 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input type="email" name="email" placeholder="Email"
            class="w-full border p-3 rounded-lg mb-4" required>

        <input type="password" name="password" placeholder="Password"
            class="w-full border p-3 rounded-lg mb-4" required>

        <button class="w-full bg-blue-600 text-white py-3 rounded-lg">
            Login
        </button>
    </form>

</div>

</body>
</html>