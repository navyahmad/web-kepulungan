<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    /**
     * Display a listing of the resource (Public).
     */
    public function publicIndex(Request $request)
    {
        // Menggunakan eager loading untuk menghindari N+1 problem
        $query = Umkm::with('products');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->whereHas('products', function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%');
            });
        }
        
        $umkms = $query->latest()->get();
        
        // Filter products jika ada search
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $umkms = $umkms->map(function($umkm) use ($searchTerm) {
                $umkm->setRelation('products', $umkm->products->filter(function($product) use ($searchTerm) {
                    return stripos($product->name, $searchTerm) !== false;
                }));
                return $umkm;
            })->filter(function($umkm) {
                return $umkm->products->isNotEmpty();
            });
        }
        
        return view('umkm.index', compact('umkms'));
    }

    /**
     * Display a listing of the resource (Admin).
     */
    public function index()
    {
        $umkms = Umkm::with('products')->latest()->get();
        return view('admin.umkm.index', compact('umkms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.umkm.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_name' => ['required', 'string', 'max:255'],
            'umkm_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'products' => ['nullable', 'array'],
            'products.*.name' => ['required_with:products', 'string', 'max:255'],
            'products.*.price' => ['required_with:products', 'integer', 'min:0'],
            'products.*.image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'products.*.description' => ['nullable', 'string'],
        ]);

        // Buat UMKM
        $umkm = Umkm::create([
            'owner_name' => $validated['owner_name'],
            'umkm_name' => $validated['umkm_name'],
            'whatsapp' => $validated['whatsapp'],
            'description' => $validated['description'] ?? null,
        ]);

        // Simpan products jika ada
        if ($request->has('products') && is_array($request->products)) {
            foreach ($request->products as $index => $productData) {
                if (!empty($productData['name'])) {
                    $imagePath = null;
                    
                    // Handle file upload
                    if ($request->hasFile("products.{$index}.image")) {
                        $image = $request->file("products.{$index}.image");
                        $imagePath = $image->store('products', 'public');
                    }

                    Product::create([
                        'umkm_id' => $umkm->id,
                        'name' => $productData['name'],
                        'price' => $productData['price'] ?? 0,
                        'image' => $imagePath,
                        'description' => $productData['description'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('umkm.index')->with('success', 'UMKM berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Umkm $umkm)
    {
        $umkm->load('products');
        return view('admin.umkm.show', compact('umkm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Umkm $umkm)
    {
        $umkm->load('products');
        return view('admin.umkm.edit', compact('umkm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'owner_name' => ['required', 'string', 'max:255'],
            'umkm_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'products' => ['nullable', 'array'],
            'products.*.id' => ['nullable', 'exists:products,id'],
            'products.*.name' => ['required_with:products', 'string', 'max:255'],
            'products.*.price' => ['required_with:products', 'integer', 'min:0'],
            'products.*.image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'products.*.description' => ['nullable', 'string'],
            'products.*.delete' => ['nullable', 'boolean'],
        ]);

        // Update UMKM
        $umkm->update([
            'owner_name' => $validated['owner_name'],
            'umkm_name' => $validated['umkm_name'],
            'whatsapp' => $validated['whatsapp'],
            'description' => $validated['description'] ?? null,
        ]);

        // Handle products
        if ($request->has('products') && is_array($request->products)) {
            $existingProductIds = [];

            foreach ($request->products as $index => $productData) {
                // Hapus product jika ada flag delete
                if (isset($productData['delete']) && $productData['delete'] == '1' && isset($productData['id'])) {
                    $product = Product::find($productData['id']);
                    if ($product && $product->umkm_id == $umkm->id) {
                        // Hapus image
                        if ($product->image && Storage::disk('public')->exists($product->image)) {
                            Storage::disk('public')->delete($product->image);
                        }
                        $product->delete();
                        continue;
                    }
                }

                // Update atau create product
                if (isset($productData['id']) && !empty($productData['id'])) {
                    // Update existing product
                    $product = Product::find($productData['id']);
                    if ($product && $product->umkm_id == $umkm->id) {
                        $updateData = [
                            'name' => $productData['name'],
                            'price' => $productData['price'] ?? 0,
                            'description' => $productData['description'] ?? null,
                        ];

                        // Update image jika ada file baru
                        if ($request->hasFile("products.{$index}.image")) {
                            // Hapus image lama
                            if ($product->image && Storage::disk('public')->exists($product->image)) {
                                Storage::disk('public')->delete($product->image);
                            }
                            // Simpan image baru
                            $image = $request->file("products.{$index}.image");
                            $updateData['image'] = $image->store('products', 'public');
                        }

                        $product->update($updateData);
                        $existingProductIds[] = $product->id;
                    }
                } else {
                    // Create new product
                    if (!empty($productData['name'])) {
                        $imagePath = null;
                        
                        // Handle file upload
                        if ($request->hasFile("products.{$index}.image")) {
                            $image = $request->file("products.{$index}.image");
                            $imagePath = $image->store('products', 'public');
                        }

                        $newProduct = Product::create([
                            'umkm_id' => $umkm->id,
                            'name' => $productData['name'],
                            'price' => $productData['price'] ?? 0,
                            'image' => $imagePath,
                            'description' => $productData['description'] ?? null,
                        ]);
                        $existingProductIds[] = $newProduct->id;
                    }
                }
            }

            // Hapus products yang tidak ada di request
            $umkm->products()->whereNotIn('id', $existingProductIds)->each(function ($product) {
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $product->delete();
            });
        }

        return redirect()->route('umkm.index')->with('success', 'UMKM berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Umkm $umkm)
    {
        // Hapus semua image products
        foreach ($umkm->products as $product) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
        }

        // Hapus UMKM (products akan terhapus otomatis karena cascadeOnDelete)
        $umkm->delete();

        return redirect()->route('umkm.index')->with('success', 'UMKM berhasil dihapus.');
    }
}
