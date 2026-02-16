<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit UMKM - Dashboard Admin</title>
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
                    <a href="{{ route('umkm.index') }}" class="text-orange-500 hover:text-orange-400 transition">
                        ← Kembali
                    </a>
                    <span class="text-gray-400">|</span>
                    <h1 class="text-lg font-semibold">Edit UMKM</h1>
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form action="{{ route('umkm.update', $umkm) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- UMKM Information -->
            <div class="bg-[#0f172a]/50 border border-gray-700 rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-6 text-orange-400">Informasi UMKM</h2>
                
                <div class="space-y-4">
                    <div>
                        <label for="umkm_name" class="block text-sm font-medium text-gray-300 mb-2">Nama UMKM *</label>
                        <input type="text" id="umkm_name" name="umkm_name" value="{{ old('umkm_name', $umkm->umkm_name) }}" required
                            class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        @error('umkm_name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="owner_name" class="block text-sm font-medium text-gray-300 mb-2">Nama Pemilik *</label>
                        <input type="text" id="owner_name" name="owner_name" value="{{ old('owner_name', $umkm->owner_name) }}" required
                            class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        @error('owner_name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-gray-300 mb-2">Nomor WhatsApp *</label>
                        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp) }}" placeholder="081234567890" required
                            class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        @error('whatsapp')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                        <textarea id="description" name="description" rows="3"
                            class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">{{ old('description', $umkm->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Products Section -->
            <div class="bg-[#0f172a]/50 border border-gray-700 rounded-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-orange-400">Produk UMKM</h2>
                    <button type="button" onclick="addProduct()" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        + Tambah Produk
                    </button>
                </div>

                <div id="products-container" class="space-y-4">
                    @foreach($umkm->products as $index => $product)
                        <div class="product-item bg-[#0d0805] border border-gray-600 rounded-lg p-4" data-index="{{ $index }}">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-medium text-gray-300">Produk #{{ $index + 1 }}</h3>
                                <label class="flex items-center gap-2 text-sm text-red-400 cursor-pointer">
                                    <input type="checkbox" name="products[{{ $index }}][delete]" value="1" onchange="toggleDelete(this)">
                                    <span>Hapus</span>
                                </label>
                            </div>
                            <input type="hidden" name="products[{{ $index }}][id]" value="{{ $product->id }}">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Produk *</label>
                                    <input type="text" name="products[{{ $index }}][name]" value="{{ old("products.{$index}.name", $product->name) }}" required
                                        class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Harga (Rp) *</label>
                                    <input type="number" name="products[{{ $index }}][price]" value="{{ old("products.{$index}.price", $product->price) }}" min="0" required
                                        class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Gambar Produk</label>
                                    @if($product->image)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded-lg border border-gray-600">
                                            <p class="text-xs text-gray-400 mt-1">Gambar saat ini</p>
                                        </div>
                                    @endif
                                    <input type="file" name="products[{{ $index }}][image]" accept="image/*"
                                        class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah gambar</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                                    <textarea name="products[{{ $index }}][description]" rows="2"
                                        class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old("products.{$index}.description", $product->description) }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('umkm.index') }}" class="px-6 py-2 border border-gray-600 text-gray-300 rounded-lg hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-6 py-2 rounded-lg font-medium transition shadow-lg shadow-orange-500/30">
                    Update UMKM
                </button>
            </div>
        </form>
    </main>

    <script>
        let productIndex = {{ $umkm->products->count() }};

        function addProduct() {
            const container = document.getElementById('products-container');
            const productHtml = `
                <div class="product-item bg-[#0d0805] border border-gray-600 rounded-lg p-4" data-index="${productIndex}">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-medium text-gray-300">Produk Baru</h3>
                        <button type="button" onclick="removeProduct(this)" class="text-red-400 hover:text-red-300 text-sm">
                            Hapus
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Nama Produk *</label>
                            <input type="text" name="products[${productIndex}][name]" required
                                class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Harga (Rp) *</label>
                            <input type="number" name="products[${productIndex}][price]" min="0" required
                                class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Gambar Produk *</label>
                            <input type="file" name="products[${productIndex}][image]" accept="image/*" required
                                class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                            <textarea name="products[${productIndex}][description]" rows="2"
                                class="w-full bg-[#0d0805] border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', productHtml);
            productIndex++;
        }

        function removeProduct(button) {
            button.closest('.product-item').remove();
        }

        function toggleDelete(checkbox) {
            const item = checkbox.closest('.product-item');
            if (checkbox.checked) {
                item.style.opacity = '0.5';
                item.querySelectorAll('input, textarea').forEach(el => {
                    if (el.type !== 'checkbox' && el.type !== 'hidden') {
                        el.disabled = true;
                    }
                });
            } else {
                item.style.opacity = '1';
                item.querySelectorAll('input, textarea').forEach(el => {
                    el.disabled = false;
                });
            }
        }
    </script>
</body>
</html>

