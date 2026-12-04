<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 min-h-screen text-stone-800">
    <div class="max-w-lg mx-auto px-4 py-10">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-red-950">Tambah Data Mahasiswa</h1>
            <p class="text-sm text-stone-500">Isi semua kolom lalu simpan</p>
        </div>

        <form action="/mahasiswa" method="POST" class="bg-white rounded-xl shadow p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">NIM</label>
                <input type="text" name="nim" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-800">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama</label>
                <input type="text" name="nama" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-800">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jurusan</label>
                <input type="text" name="jurusan" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-800">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-800">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-red-950 hover:bg-red-800 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition">
                    Simpan Data
                </button>
                <a href="/mahasiswa" class="text-sm text-stone-500 hover:text-red-900">Kembali</a>
            </div>
        </form>

    </div>
</body>
</html>
