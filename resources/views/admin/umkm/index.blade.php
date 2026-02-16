<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola UMKM - Dashboard Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#0d0805] text-gray-100 min-h-screen">
    <!-- Header -->
    <header class="bg-[#0f172a] border-b border-gray-700 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="text-orange-500 hover:text-orange-400 transition">
                        ← Kembali
                    </a>
                    <span class="text-gray-400">|</span>
                    <h1 class="text-lg font-semibold">Kelola UMKM</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('umkm.create') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-4 py-2 rounded-full text-sm font-medium transition shadow-lg shadow-orange-500/30">
                        + Tambah UMKM
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 bg-green-500/20 border border-green-500/50 text-green-300 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($umkms->isEmpty())
            <div class="text-center py-16">
                <p class="text-gray-400 mb-4">Belum ada data UMKM.</p>
                <a href="{{ route('umkm.create') }}" class="inline-block bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-6 py-3 rounded-full font-medium transition shadow-lg shadow-orange-500/30">
                    Tambah UMKM Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full bg-[#0f172a]/50 border border-gray-700 rounded-lg overflow-hidden">
                    <thead class="bg-[#0f172a]">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nama UMKM</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Pemilik</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">WhatsApp</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Jumlah Produk</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($umkms as $umkm)
                            <tr class="hover:bg-[#0f172a]/30 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium">{{ $umkm->umkm_name }}</div>
                                    @if($umkm->description)
                                        <div class="text-sm text-gray-400 mt-1 line-clamp-1">{{ Str::limit($umkm->description, 50) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $umkm->owner_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp) }}" target="_blank" class="text-green-400 hover:text-green-300">
                                        {{ $umkm->whatsapp }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-300">
                                    <span class="bg-orange-500/20 text-orange-400 px-2 py-1 rounded text-xs font-medium">
                                        {{ $umkm->products->count() }} produk
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('umkm.edit', $umkm) }}" class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                                            Edit
                                        </a>
                                        <span class="text-gray-600">|</span>
                                        <form action="{{ route('umkm.destroy', $umkm) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus UMKM ini? Semua produk terkait juga akan dihapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
</body>
</html>

