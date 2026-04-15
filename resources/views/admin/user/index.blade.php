<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8"></body>
    <a href="/admin" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl ">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ">
            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold mb-6">Data User</h1>
    <a href="/user/create" class="bg-blue-600 text-white px-4 py-2 rounded-xl">
        + Tambah User
    </a>

    @if(session('success'))
    <div class="bg-green-100 text-green-600 p-3 mt-4 rounded">
        {{ session('success') }}
    </div>
    @endif

    <table class="w-full mt-6 bg-white rounded-xl">
        <tr class="bg-gray-200">
            <th class="p-3">Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        @foreach($users as $u)
        <tr class="text-center border-t">
            <td class="p-3">{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
                <span class="px-2 py-1 rounded 
                    {{ $u->role == 'admin' ? 'bg-green-200' : 'bg-blue-200' }}">
                    {{ $u->role }}
                </span>
            </td>

            <td class="space-x-2">
                <a href="/user/{{ $u->id }}/edit"
                    class="bg-yellow-400 px-3 py-1 rounded">Edit</a>

                <form action="/user/{{ $u->id }}/delete" method="POST" class="inline">
                    @csrf
                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>