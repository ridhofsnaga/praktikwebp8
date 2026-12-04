<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 min-h-screen text-stone-800">
    <div class="max-w-5xl mx-auto px-4 py-10">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-red-950">Daftar Mahasiswa</h1>
                <p class="text-sm text-stone-500">Data mahasiswa dari database</p>
            </div>
            <a href="/mahasiswa/create"
               class="bg-red-950 hover:bg-red-800 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                + Tambah Mahasiswa
            </a>
        </div>

        <!-- Tabel -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-red-950 text-white">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Jurusan</th>
                        <th class="px-4 py-3">Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($mahasiswa as $mhs)
                    <tr class="hover:bg-stone-50">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-mono">{{ $mhs->nim }}</td>
                        <td class="px-4 py-3 font-medium">{{ $mhs->nama }}</td>
                        <td class="px-4 py-3">{{ $mhs->jurusan }}</td>
                        <td class="px-4 py-3 text-stone-500">{{ $mhs->email }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-stone-400">Belum ada data mahasiswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
