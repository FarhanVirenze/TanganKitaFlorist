@extends('layouts.owner')

@section('title', 'Edit Ready-Made Bouquet')

@section('content')
    <div class="p-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-moss-900">Edit Ready-Made Bouquet</h1>
            <p class="text-sm text-moss-500 mt-1">Perbarui data produk {{ $product->name }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('owner.products.update', $product) }}" method="POST" enctype="multipart/form-data"
            class="max-w-4xl">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl border border-moss-200 p-8 mb-8 shadow-sm">
                <!-- Nama Buket -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Buket</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-moss-500 outline-none transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Tema -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tema</label>
                        <select name="theme" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-moss-500 outline-none transition-all appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]"
                            style="background-image: url('data:image/svg+xml;charset=utf-8,%3Csvg xmlns=%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%234A5D3F%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22%2F%3E%3C%2Fsvg%3E')">
                            <option value="">Pilih Tema</option>
                            @foreach ($themes as $theme)
                                <option value="{{ $theme->name }}"
                                    {{ old('theme', $product->theme) == $theme->name ? 'selected' : '' }}>
                                    {{ $theme->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Ukuran Buket -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran</label>
                        <select name="size" id="size" required onchange="calculateFields()"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-moss-500 outline-none transition-all appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]"
                            style="background-image: url('data:image/svg+xml;charset=utf-8,%3Csvg xmlns=%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%234A5D3F%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22%2F%3E%3C%2Fsvg%3E')">
                            <option value="" data-multiplier="0">Pilih Ukuran</option>
                            @foreach ($sizes as $size)
                                <option value="{{ $size->name }}" data-multiplier="{{ $size->price_modifier }}"
                                    {{ old('size', $product->size) == $size->name ? 'selected' : '' }}>
                                    {{ $size->name }} ({{ $size->price_modifier }} Tangkai)</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Foto Buket -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Buket</label>
                    <div
                        class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-gray-400 transition-all bg-gray-50/30">
                        <input type="file" name="image" id="image" accept="image/*" class="hidden"
                            onchange="previewImage(event)">
                        <label for="image" class="cursor-pointer block">
                            <div id="preview-container" class="{{ $product->image_path ? '' : 'hidden' }} mb-4">
                                <img id="preview" src="{{ $product->image_path ? asset($product->image_path) : '' }}"
                                    class="mx-auto max-h-48 rounded-xl shadow-md">
                            </div>
                            <div id="upload-icon-container" class="{{ $product->image_path ? 'hidden' : '' }}">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="mt-2 text-sm text-gray-600 font-medium">Klik untuk ganti foto buket
                                </p>
                                <p class="text-xs text-xs text-gray-400 mt-1">Format: JPG, PNG (Maks. 5MB)</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Jenis Bunga -->
                    @php
                        $selectedFlowers = array_map('trim', explode(', ', $product->flower_type));
                    @endphp
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Bunga (Bisa Pilih Banyak)</label>
                        <select name="flower_type[]" id="flower" onchange="calculateFields()" multiple
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-moss-500 outline-none transition-all bg-white min-h-[120px]">
                            @foreach ($flowers as $flower)
                                <option value="{{ $flower->name }}" data-price="{{ $flower->price_modifier }}"
                                    data-stock="{{ $flower->stock_quantity ?? 9999 }}"
                                    {{ (is_array(old('flower_type')) ? in_array($flower->name, old('flower_type')) : in_array($flower->name, $selectedFlowers)) ? 'selected' : '' }}>
                                    {{ $flower->name }} (Rp{{ number_format($flower->price_modifier, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-gray-500 mt-1 italic">Tahan Ctrl / Cmd untuk pilih lebih dari satu</p>
                    </div>

                    <!-- Kertas Cellophane -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kertas Cellophane</label>
                        <select name="paper_type" id="paper" onchange="calculateFields()"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-moss-500 outline-none transition-all appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]"
                            style="background-image: url('data:image/svg+xml;charset=utf-8,%3Csvg xmlns=%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%234A5D3F%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22%2F%3E%3C%2Fsvg%3E')">
                            <option value="" data-price="0" data-stock="0">Pilih Kertas</option>
                            @foreach ($papers as $paper)
                                <option value="{{ $paper->name }}" data-price="{{ $paper->price_modifier }}"
                                    data-stock="{{ $paper->stock_quantity ?? 9999 }}"
                                    {{ old('paper_type', $product->paper_type) == $paper->name ? 'selected' : '' }}>
                                    {{ $paper->name }} (Rp{{ number_format($paper->price_modifier, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Warna -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Warna (Bisa Pilih Banyak)</label>
                        @php
                            $selectedColors = is_array(old('color')) ? old('color') : explode(', ', $product->color);
                        @endphp
                        <select name="color[]" id="color" onchange="calculateFields()" multiple
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-moss-500 outline-none transition-all bg-white min-h-[120px]">
                            @foreach ($colors as $color)
                                <option value="{{ $color->name }}" data-price="{{ $color->price_modifier }}"
                                    data-stock="{{ $color->stock_quantity ?? 9999 }}"
                                    {{ in_array($color->name, $selectedColors) ? 'selected' : '' }}>
                                    {{ $color->name }} (+Rp{{ number_format($color->price_modifier, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-gray-500 mt-1 italic">Tahan Ctrl / Cmd untuk pilih lebih dari satu</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Harga Jual -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual (Otomatis)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Rp</span>
                            <input type="number" name="price" id="final_price"
                                value="{{ old('price', (int) $product->price) }}" required readonly
                                class="w-full pl-12 pr-4 py-2.5 bg-moss-50 border border-moss-100 rounded-xl font-bold text-moss-900 outline-none shadow-inner">
                        </div>
                        <p class="text-[10px] text-gray-500 mt-2 italic">Dihitung otomatis: ((Bunga + Rata-rata Warna) x
                            Ukuran) +
                            Kertas</p>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok Ready (Otomatis)</label>
                        <input type="number" name="stock_quantity" id="final_stock"
                            value="{{ old('stock_quantity', $product->stock_quantity) }}" required readonly
                            class="w-full px-4 py-2.5 bg-moss-50 border border-moss-100 rounded-xl font-bold text-moss-900 outline-none shadow-inner">
                        <p class="text-[10px] text-gray-500 mt-2 italic">Diambil dari stok elemen paling rendah
                            (memperhitungkan jumlah tangkai di Ukuran)</p>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Produk (Opsional)</label>
                    <textarea name="description" id="final_description" rows="4"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black outline-none transition-all">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 mb-10">
                <a href="{{ route('owner.products.index') }}"
                    class="px-8 py-2.5 border border-moss-300 rounded-xl text-sm font-medium text-moss-700 hover:bg-moss-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-10 py-2.5 bg-moss-700 text-white rounded-xl text-sm font-bold hover:bg-moss-800 transition-all flex items-center justify-center gap-2 shadow-lg shadow-moss-900/10">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Update Produk
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function calculateFields() {
                const flowerSelect = document.getElementById('flower');
                const colorSelect = document.getElementById('color');
                const paperSelect = document.getElementById('paper');
                const sizeSelect = document.getElementById('size');

                const paperOption = paperSelect.options[paperSelect.selectedIndex];
                const sizeOption = sizeSelect.options[sizeSelect.selectedIndex];

                // Multi-Flower Logic
                let totalFlowerPrice = 0;
                let minFlowerStock = Infinity;
                let flowerCount = 0;
                let selectedFlowers = [];

                for (let i = 0; i < flowerSelect.options.length; i++) {
                    if (flowerSelect.options[i].selected) {
                        totalFlowerPrice += parseFloat(flowerSelect.options[i].dataset.price) || 0;
                        minFlowerStock = Math.min(minFlowerStock, parseInt(flowerSelect.options[i].dataset.stock) || 0);
                        flowerCount++;
                        selectedFlowers.push(flowerSelect.options[i].value);
                    }
                }

                const avgFlowerPrice = flowerCount > 0 ? (totalFlowerPrice / flowerCount) : 0;
                if (minFlowerStock === Infinity) minFlowerStock = 0;

                // Multi-Color Logic
                let totalColorPrice = 0;
                let minColorStock = Infinity;
                let colorCount = 0;
                let selectedColors = [];

                for (let i = 0; i < colorSelect.options.length; i++) {
                    if (colorSelect.options[i].selected) {
                        totalColorPrice += parseFloat(colorSelect.options[i].dataset.price) || 0;
                        minColorStock = Math.min(minColorStock, parseInt(colorSelect.options[i].dataset.stock) || 0);
                        colorCount++;
                        selectedColors.push(colorSelect.options[i].value);
                    }
                }

                const avgColorPrice = colorCount > 0 ? (totalColorPrice / colorCount) : 0;
                if (minColorStock === Infinity) minColorStock = 0;

                const paperPrice = parseFloat(paperOption.dataset.price) || 0;
                const paperStock = parseInt(paperOption.dataset.stock) || 0;

                const multiplier = parseInt(sizeOption.dataset.multiplier) || 0;

                // Price Formula: ((AvgFlower + AvgColor) * Multiplier) + Paper
                let finalPrice = 0;
                if (multiplier > 0) {
                    finalPrice = ((avgFlowerPrice + avgColorPrice) * multiplier) + paperPrice;
                }

                // Refined Stock Formula:
                // If 1 flower type is selected, stock = FlowerStock / Multiplier
                // If 2 flower types are selected, each bouquet uses Multiplier/2 stems of each
                // Max bouquets = Min( (FlowerStock_i * FlowerCount) / Multiplier )
                // Same applies to colors
                let finalStock = 0;
                if (flowerCount > 0 && colorCount > 0 && multiplier > 0 && paperSelect.value) {
                    const maxBouquetsFromFlowers = Math.floor((minFlowerStock * flowerCount) / multiplier);
                    const maxBouquetsFromColors = Math.floor((minColorStock * colorCount) / multiplier);
                    finalStock = Math.min(maxBouquetsFromFlowers, maxBouquetsFromColors, paperStock);
                }

                document.getElementById('final_price').value = Math.round(finalPrice);
                document.getElementById('final_stock').value = finalStock;

                // Auto-generate basic description if empty
                const desc = document.getElementById('final_description');
                if (!desc.value && flowerCount > 0 && sizeSelect.value) {
                    const flowerText = selectedFlowers.join(' & ');
                    const colorText = colorCount > 0 ? ` perpaduan warna ${selectedColors.join(', ')}` : '';
                    desc.value =
                        `Buket cantik berukuran ${sizeSelect.value} dengan bunga ${flowerText}${colorText} pilihan segar.`;
                }
            }

            function previewImage(event) {
                const file = event.target.files[0];
                const uploadIcon = document.getElementById('upload-icon-container');
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('preview').src = e.target.result;
                        document.getElementById('preview-container').classList.remove('hidden');
                        uploadIcon.classList.add('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            }

            // Initial calculation
            document.addEventListener('DOMContentLoaded', calculateFields);
        </script>
    @endpush
@endsection
