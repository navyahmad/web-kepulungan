<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Galeri - Dashboard Admin</title>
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
                    <a href="{{ route('galeri.index') }}" class="text-orange-500 hover:text-orange-400 transition">
                        ← Kembali
                    </a>
                    <span class="text-gray-400">|</span>
                    <h1 class="text-lg font-semibold">Edit Galeri</h1>
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form action="{{ route('galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Galeri Information -->
            <div class="bg-[#0f172a]/50 border border-gray-700 rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-6 text-orange-400">Informasi Galeri</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Gambar Saat Ini</label>
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $galeri->image) }}" alt="{{ $galeri->caption ?? 'Galeri' }}" class="w-full max-w-md h-auto rounded-lg border border-gray-600">
                        </div>
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-300 mb-2">Ganti Gambar</label>
                        <input type="file" id="image" name="image" accept="image/*"
                            class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                            onchange="previewImage(this)">
                        @error('image')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-400">Kosongkan jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, GIF, WEBP (Max: 2MB)</p>
                    </div>

                    <div id="image-preview" class="hidden">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Preview Gambar Baru</label>
                        <div class="w-full max-w-md">
                            <img id="preview" src="" alt="Preview" class="w-full h-auto rounded-lg border border-gray-600">
                        </div>
                    </div>

                    <div>
                        <label for="caption" class="block text-sm font-medium text-gray-300 mb-2">Caption</label>
                        <input type="text" id="caption" name="caption" value="{{ old('caption', $galeri->caption) }}" placeholder="Masukkan caption untuk gambar"
                            class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        @error('caption')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('galeri.index') }}" class="px-6 py-2 border border-gray-600 text-gray-300 rounded-lg hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-6 py-2 rounded-lg font-medium transition shadow-lg shadow-orange-500/30">
                    Update Galeri
                </button>
            </div>
        </form>
    </main>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                previewContainer.classList.add('hidden');
            }
        }
    </script>
</body>
</html>

