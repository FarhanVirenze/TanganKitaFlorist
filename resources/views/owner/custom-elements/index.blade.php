@extends('layouts.owner')

@section('title', 'Pengelolaan Elemen Katalog')

@section('content')
    <div class="p-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-moss-900">Pengelolaan Elemen Katalog</h1>
                <p class="text-sm text-moss-500 mt-1">Atur master data bunga, warna, ukuran, kertas (Global) dan tema
                    (Ready-Made)</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('owner.catalog.index') }}"
                    class="px-4 py-2 bg-white border border-moss-200 rounded-xl text-sm font-medium text-moss-700 hover:bg-moss-50 transition-all flex items-center gap-2 shadow-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard Katalog
                </a>
            </div>
        </div>

        @if (session('success'))
            <div data-notification
                class="mb-8 bg-green-50 border border-green-200 text-green-800 px-4 py-4 rounded-2xl flex items-center justify-between shadow-sm">
                <div class="flex items-center">
                    <div class="bg-green-100 p-1 rounded-full mr-3">
                        <svg class="h-4 w-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endif

        <!-- Add Element Form -->
        <div class="bg-white rounded-2xl border border-gray-200 p-8 mb-8 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-6">Tambah Element Baru</h2>

            <form action="{{ route('owner.custom-elements.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <!-- Jenis Element -->
                    <div>
                        <label class="block text-sm font-medium text-moss-700 mb-2">Jenis Element</label>
                        <select name="type" id="elementType" required onchange="updateFormFields()"
                            class="w-full px-4 py-2.5 border border-moss-200 rounded-xl focus:ring-2 focus:ring-moss-400 outline-none transition-all appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em] bg-white"
                            style="background-image: url('data:image/svg+xml;charset=utf-8,%3Csvg xmlns=%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%234A5D3F%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22%2F%3E%3C%2Fsvg%3E')">
                            <option value="">Pilih Jenis</option>
                            <optgroup label="Master Elemen (Custom & Ready-Made)">
                                <option value="flower">Jenis Bunga</option>
                                <option value="color">Warna Bunga</option>
                                <option value="size">Ukuran Buket</option>
                                <option value="paper">Jenis Kertas</option>
                            </optgroup>
                            <optgroup label="Pengaturan Khusus Ready-Made">
                                <option value="theme">Tema Buket</option>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Nama Element -->
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Element</label>
                        <input type="text" name="name" id="elementName" required placeholder="Contoh: Rose"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black outline-none transition-all">
                    </div>

                    <!-- Estimasi Harga -->
                    <div id="priceField">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estimasi Harga</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Rp</span>

                            <input type="number" name="price_modifier" id="price_modifier" min="0" placeholder="0"
                                class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black outline-none transition-all">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Foto Element -->
                    <div id="imageField" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Element</label>
                        <input type="file" name="image" id="elementImage" accept="image/*"
                            class="w-full text-sm text-moss-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-moss-700 file:text-white hover:file:bg-moss-800 transition-all">
                        <p class="text-[10px] text-gray-400 mt-1 italic">*Wajib untuk Bunga & Kertas, Opsional untuk lainnya
                        </p>
                    </div>

                    <!-- Deskripsi -->
                    <div id="descField" class="md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (opsional)</label>
                        <input type="text" name="description" id="elementDescription" placeholder="Deskripsi tambahan"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black outline-none transition-all">
                    </div>

                    <!-- Stok -->
                    <div id="stockField">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok Tersedia</label>
                        <input type="number" name="stock_quantity" min="0" placeholder="50"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black outline-none transition-all">
                        <p class="text-[10px] text-gray-400 mt-2 italic">Kosongkan jika stok tidak terbatas (∞)</p>
                    </div>

                    <!-- Variasi Warna (Hanya untuk Bunga) -->
                    <div id="colorsField" class="col-span-1 md:col-span-2 hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Variasi Warna yang Tersedia</label>
                        <div
                            class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-4 bg-gray-50 rounded-xl border border-gray-100 max-h-40 overflow-y-auto">
                            @foreach ($availableColors as $color)
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="checkbox" name="colors[]" value="{{ $color->id }}"
                                        class="w-4 h-4 rounded border-gray-300 text-black focus:ring-black">
                                    <span
                                        class="text-xs text-gray-600 group-hover:text-black transition-colors">{{ $color->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 italic">Tentukan warna apa saja yang tersedia untuk jenis
                            bunga ini.</p>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                    <p id="typeHelp" class="text-xs text-gray-500 italic"></p>
                    <div class="flex gap-3">
                        <button type="reset"
                            class="px-6 py-2.5 border border-moss-200 rounded-xl text-sm font-medium text-moss-700 hover:bg-moss-50 transition-colors">
                            Reset
                        </button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-moss-700 text-white rounded-xl text-sm font-bold hover:bg-moss-800 transition-all shadow-md">
                            Tambah Element
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Elements Table -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div
                class="p-8 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-gray-50/30">
                <h2 class="text-lg font-bold text-gray-900">Seluruh Daftar Element</h2>
                <div class="flex gap-3 w-full md:w-auto">
                    <div class="relative flex-1 md:w-64">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" id="searchInput" placeholder="Cari element..."
                            class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-black outline-none transition-all">
                    </div>
                    <select id="filterType" onchange="filterTable()"
                        class="px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-black outline-none transition-all bg-white">
                        <option value="">Semua Jenis</option>
                        <optgroup label="Master (Global)">
                            <option value="flower">Bunga</option>
                            <option value="color">Warna</option>
                            <option value="size">Ukuran</option>
                            <option value="paper">Kertas</option>
                        </optgroup>
                        <optgroup label="Ready-Made Only">
                            <option value="theme">Tema</option>
                        </optgroup>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-moss-50/50">
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Foto
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jenis
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama
                            Element</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                            Deskripsi</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Est.
                            Harga</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                            Variasi Warna</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Stok
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi
                        </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="elementsTable">
                        @php
                            $allElements = collect();
                            foreach ($elements as $type => $typeElements) {
                                $allElements = $allElements->merge($typeElements);
                            }
                            $allElements = $allElements->sortByDesc('created_at');
                        @endphp

                        @forelse($allElements as $element)
                            <tr class="hover:bg-gray-50/80 transition-colors" data-type="{{ $element->type }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($element->image_path)
                                        <img src="{{ asset($element->image_path) }}" alt="{{ $element->name }}"
                                            class="h-10 w-10 rounded-lg object-cover bg-gray-100">
                                    @else
                                        <span
                                            class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-300 text-xs text-center p-1">No
                                            Img</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 text-[10px] font-bold uppercase rounded-full tracking-wider
                                {{ $element->type == 'flower' ? 'bg-pink-100 text-pink-700 border border-pink-200' : '' }}
                                {{ $element->type == 'color' ? 'bg-blue-100 text-blue-700 border border-blue-200' : '' }}
                                {{ $element->type == 'size' ? 'bg-green-100 text-green-700 border border-green-200' : '' }}
                                {{ $element->type == 'paper' ? 'bg-purple-100 text-purple-700 border border-purple-200' : '' }}
                                {{ $element->type == 'theme' ? 'bg-orange-100 text-orange-700 border border-orange-200' : '' }}">
                                        {{ $types[$element->type] ?? ucfirst($element->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-gray-900">{{ $element->name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-500 truncate max-w-[200px]">
                                        {{ $element->type == 'theme' || !$element->description ? '-' : $element->description }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    @if ($element->type == 'theme')
                                        -
                                    @elseif ($element->type == 'size')
                                        {{ (int) $element->price_modifier }} Tangkai
                                    @else
                                        {{ $element->formatted_price }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    @if ($element->type == 'flower')
                                        <div class="flex flex-wrap gap-1 max-w-[200px]">
                                            @forelse($element->colors as $color)
                                                <span
                                                    class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600">{{ $color->name }}</span>
                                            @empty
                                                <span class="text-xs text-gray-300 italic">-</span>
                                            @endforelse
                                        </div>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-center">
                                    @if ($element->type == 'theme' || $element->type == 'size')
                                        <span class="text-gray-300">-</span>
                                    @elseif ($element->stock_quantity === null)
                                        <span class="text-gray-400 text-lg">∞</span>
                                    @else
                                        <span
                                            class="px-2 py-0.5 text-xs font-medium {{ $element->stock_quantity < 10 ? 'bg-red-50 text-red-600' : 'bg-gray-50 text-gray-600' }} rounded-lg border border-current opacity-70">
                                            {{ $element->stock_quantity }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-[10px] font-bold uppercase
                                {{ $element->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $element->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                        {{ $element->is_active ? 'Aktif' : 'Off' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <button
                                            onclick="editElement({{ $element->id }}, '{{ $element->type }}', '{{ $element->name }}', '{{ $element->description }}', {{ $element->price_modifier }}, {{ $element->stock_quantity ?? 'null' }}, {{ $element->colors->pluck('id') }}, '{{ $element->image_path ? asset($element->image_path) : '' }}')"
                                            class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <button type="button"
                                            onclick="confirmDelete('{{ route('owner.custom-elements.destroy', $element) }}', '{{ $element->name }}')"
                                            class="p-2 text-red-400 hover:bg-red-50 rounded-lg transition-colors">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="bg-gray-50 p-4 rounded-full mb-4">
                                            <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                        </span>
                                        <p class="text-gray-500 text-sm">Belum ada element yang ditambahkan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Unified Edit Modal with Backdrop Blur -->
    <div id="editModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>

        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div
                class="relative bg-white rounded-3xl p-8 w-full max-w-lg text-left shadow-2xl transform transition-all border border-gray-100">
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Perbarui Elemen Katalog</h3>
                        <p id="edit_type_subtitle"
                            class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1"></p>
                    </div>
                    <button onclick="closeEditModal()"
                        class="p-2 bg-gray-50 rounded-full text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-6">

                        <!-- Foto Upload -->
                        <div id="edit_image_field">
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Ganti
                                Foto</label>
                            <input type="file" name="image" accept="image/*"
                                class="w-full text-sm text-moss-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-moss-700 file:text-white hover:file:bg-moss-800 transition-all">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama
                                Elemen</label>
                            <input type="text" name="name" id="edit_name" required
                                class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-medium">
                        </div>

                        <div id="edit_desc_container">
                            <label
                                class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Deskripsi</label>
                            <input type="text" name="description" id="edit_description"
                                class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-medium">
                        </div>

                        <div id="edit_price_stock_container" class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Estimasi
                                    Harga</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 font-bold">Rp</span>
                                    <input type="number" name="price_modifier" id="edit_price" min="0"
                                        class="w-full pl-12 pr-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-bold">
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Stok</label>
                                <input type="number" name="stock_quantity" id="edit_stock" min="0"
                                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-medium">
                            </div>
                        </div>

                        <div id="edit_colors_container" class="hidden">
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Variasi
                                Warna</label>
                            <div
                                class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100 max-h-48 overflow-y-auto">
                                @foreach ($availableColors as $color)
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="checkbox" name="colors[]" value="{{ $color->id }}"
                                            id="edit_color_{{ $color->id }}"
                                            class="w-4 h-4 rounded border-gray-200 text-black focus:ring-black">
                                        <span
                                            class="text-xs text-gray-600 group-hover:text-black transition-colors">{{ $color->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 mt-10">
                        <button type="submit"
                            class="w-full py-4 bg-moss-700 text-white rounded-2xl text-sm font-bold hover:bg-moss-800 transition-all shadow-xl shadow-moss-900/10 flex items-center justify-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="closeEditModal()"
                            class="w-full py-3.5 bg-white border border-moss-200 rounded-2xl text-xs font-bold text-moss-400 hover:text-moss-600 transition-colors uppercase tracking-widest">
                            Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
        <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                class="relative bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl transform transition-all border border-gray-100">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-50 mb-6">
                        <svg class="h-10 w-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Elemen?</h3>
                    <p class="text-sm text-gray-500 mb-8 px-4">Anda yakin ingin menghapus <span id="deleteElementName"
                            class="font-bold text-gray-900"></span>? Tindakan ini tidak dapat dibatalkan.</p>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex flex-col gap-3">
                            <button type="submit"
                                class="w-full py-4 bg-red-600 text-white rounded-2xl text-sm font-bold hover:bg-red-700 transition-all shadow-xl shadow-red-900/10">
                                Ya, Hapus Elemen
                            </button>
                            <button type="button" onclick="closeDeleteModal()"
                                class="w-full py-3.5 bg-white border border-gray-100 rounded-2xl text-xs font-bold text-gray-400 hover:text-gray-600 transition-colors uppercase tracking-widest">
                                Batalkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const typeLabelMap = {
                'flower': 'Jenis Bunga',
                'color': 'Warna Bunga',
                'size': 'Ukuran Buket',
                'paper': 'Jenis Kertas',
                'theme': 'Tema Buket'
            };

            const placeholders = {
                flower: {
                    name: 'Rose',
                    desc: 'Bunga mawar segar',
                    help: 'Digunakan di: Custom & Ready-Made'
                },
                color: {
                    name: 'Merah',
                    desc: 'Warna utama bunga',
                    help: 'Digunakan di: Custom & Ready-Made'
                },
                size: {
                    name: 'Large',
                    desc: '14-20 tangkai',
                    help: 'Digunakan di: Custom & Ready-Made'
                },
                paper: {
                    name: 'Cellophane Pink',
                    desc: 'Kertas premium',
                    help: 'Digunakan di: Custom & Ready-Made'
                },
                theme: {
                    name: 'Valentine Specials',
                    desc: '',
                    help: 'HANYA untuk kategori Ready-Made'
                }
            };

            function updateFormFields() {
                const type = document.getElementById('elementType').value;
                const nameInput = document.getElementById('elementName');
                const descInput = document.getElementById('elementDescription');
                const typeHelp = document.getElementById('typeHelp');

                const descField = document.getElementById('descField');
                const priceField = document.getElementById('priceField');
                const colorsField = document.getElementById('colorsField');
                const imageField = document.getElementById('imageField');
                const stockField = document.getElementById('stockField');

                // Reset
                typeHelp.innerText = '';
                descField.classList.remove('hidden');
                priceField.classList.remove('hidden');
                stockField.classList.remove('hidden'); // Ensure stock is visible by default
                colorsField.classList.add('hidden');
                imageField.classList.add('hidden');

                // Reset price prefix and label to default
                const priceLabelAdd = document.getElementById('priceLabelAdd');
                const pricePrefixAdd = document.getElementById('pricePrefixAdd');
                const priceInputAdd = document.getElementById('price_modifier');

                if (priceLabelAdd) priceLabelAdd.innerText = 'Estimasi Harga';
                if (pricePrefixAdd) pricePrefixAdd.innerText = 'Rp';
                if (priceInputAdd) {
                    priceInputAdd.classList.remove('px-5');
                    priceInputAdd.classList.add('pl-12');
                }

                if (type && placeholders[type]) {
                    nameInput.placeholder = 'Contoh: ' + placeholders[type].name;
                    descInput.placeholder = placeholders[type].desc || 'Deskripsi...';
                    typeHelp.innerText = '💡 Info Penggunaan: ' + placeholders[type].help;
                } else {
                    nameInput.placeholder = 'Contoh: Element Baru';
                    descInput.placeholder = 'Deskripsi tambahan';
                }

                // Logic per type
                if (type === 'theme') {
                    descField.classList.add('hidden');
                    priceField.classList.add('hidden');
                    stockField.classList.add('hidden');
                } else if (type === 'size') {
                    if (priceLabelAdd) priceLabelAdd.innerText = 'Jumlah Tangkai';
                    if (pricePrefixAdd) pricePrefixAdd.innerText = 'x';
                    if (priceInputAdd) {
                        priceInputAdd.classList.remove('pl-12');
                        priceInputAdd.classList.add('px-5');
                    }
                    stockField.classList.add('hidden'); // Hide stock for size
                } else if (type === 'flower') {
                    colorsField.classList.remove('hidden');
                    imageField.classList.remove('hidden');
                } else if (type === 'paper') {
                    imageField.classList.remove('hidden');
                }
            }

            // Edit Modal Functions
            function editElement(id, type, name, description, price, stock, activeColors = [], imagePath = '') {
                const modal = document.getElementById('editModal');
                const form = document.getElementById('editForm');
                const subtitle = document.getElementById('edit_type_subtitle');
                const descContainer = document.getElementById('edit_desc_container');
                const priceStockContainer = document.getElementById('edit_price_stock_container');
                const colorsContainer = document.getElementById('edit_colors_container');
                const imgPreview = document.getElementById('edit_image_preview');
                const imgContainer = document.getElementById('edit_image_preview_container');
                const imgField = document.getElementById('edit_image_field');
                const editPriceInput = document.getElementById('edit_price');
                const editStockInput = document.getElementById('edit_stock');
                const editPriceLabel = priceStockContainer.querySelector('div:first-child label');
                const editPricePrefix = editPriceInput.previousElementSibling;


                // Show modal
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.querySelector('div').classList.remove('opacity-0', 'scale-95');
                }, 10);

                // Update form action
                form.action = `/owner/custom-elements/${id}`;
                subtitle.innerText = (typeLabelMap[type] || type) + ' - ' + (placeholders[type]?.help || '');

                // Populate fields
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_description').value = description || ''; // Handle null description
                editPriceInput.value = parseInt(price) || 0;
                editStockInput.value = (stock === 'null' || !stock) ? '' : stock;

                // Reset visibility for all containers
                descContainer.classList.remove('hidden');
                priceStockContainer.classList.remove('hidden');
                priceStockContainer.querySelector('div:last-child').classList.remove('hidden'); // Show stock field by default
                colorsContainer.classList.add('hidden');
                if (imgField) imgField.classList.add('hidden');
                if (imgContainer) imgContainer.classList.add('hidden'); // Hide image preview by default

                // Reset price label and prefix for edit modal
                if (editPriceLabel) editPriceLabel.innerText = 'Estimasi Harga';
                if (editPricePrefix) editPricePrefix.innerText = 'Rp';
                if (editPriceInput) {
                    editPriceInput.classList.remove('px-5');
                    editPriceInput.classList.add('pl-12');
                }

                if (imagePath && imgPreview && imgContainer) {
                    imgPreview.src = imagePath;
                    imgContainer.classList.remove('hidden');
                } else if (imgPreview) {
                    imgPreview.src = '';
                }

                // Reset all color checkboxes
                const checkboxes = document.querySelectorAll('input[name="colors[]"]');
                checkboxes.forEach(cb => cb.checked = false);

                // Handle Active Colors
                if (activeColors.length > 0) {
                    activeColors.forEach(colorId => {
                        const checkbox = document.getElementById(`edit_color_${colorId}`);
                        if (checkbox) checkbox.checked = true;
                    });
                }

                // Handle Type Logic for Edit
                if (type === 'theme') {
                    descContainer.classList.add('hidden');
                    priceStockContainer.classList.add('hidden');
                } else if (type === 'flower') {
                    colorsContainer.classList.remove('hidden');
                    if (imgField) imgField.classList.remove('hidden');
                } else if (type === 'size') {
                    descContainer.classList.remove('hidden');
                    priceStockContainer.classList.remove('hidden');
                    priceStockContainer.querySelector('div:last-child').classList.add('hidden'); // Hide stock
                    colorsContainer.classList.add('hidden');
                    if (editPriceLabel) editPriceLabel.innerText = 'Jumlah Tangkai';
                    if (editPricePrefix) editPricePrefix.classList.add('hidden');
                    if (editPriceInput) {
                        editPriceInput.classList.remove('pl-12');
                        editPriceInput.classList.add('px-5');
                    }
                } else if (type === 'paper') {
                    descContainer.classList.remove('hidden');
                    priceStockContainer.classList.remove('hidden');
                    if (imgField) imgField.classList.remove('hidden');
                } else {
                    descContainer.classList.remove('hidden');
                    priceStockContainer.classList.remove('hidden');
                    priceStockContainer.querySelector('div:last-child').classList.remove('hidden');
                    colorsContainer.classList.add('hidden');
                    if (editPriceLabel) editPriceLabel.innerText = 'Estimasi Harga';
                    if (editPricePrefix) editPricePrefix.classList.remove('hidden');
                    if (editPriceInput) {
                        editPriceInput.classList.remove('px-5');
                        editPriceInput.classList.add('pl-12');
                    }
                }
            }

            function closeEditModal() {
                document.getElementById('editModal').classList.add('hidden');
            }

            function confirmDelete(url, name) {
                const modal = document.getElementById('deleteModal');
                const form = document.getElementById('deleteForm');
                const nameSpan = document.getElementById('deleteElementName');

                form.action = url;
                nameSpan.innerText = name;
                modal.classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
            }

            function filterTable() {
                const filterType = document.getElementById('filterType').value;
                const searchInput = document.getElementById('searchInput').value.toLowerCase();
                const rows = document.querySelectorAll('#elementsTable tr');

                rows.forEach(row => {
                    if (row.querySelector('td')) {
                        const type = row.dataset.type;
                        const text = row.textContent.toLowerCase();
                        const typeMatch = !filterType || type === filterType;
                        const textMatch = !searchInput || text.includes(searchInput);

                        row.style.display = (typeMatch && textMatch) ? '' : 'none';
                    }
                });
            }

            document.getElementById('searchInput').addEventListener('input', filterTable);

            document.addEventListener('DOMContentLoaded', function() {
                const notifications = document.querySelectorAll('[data-notification]');
                notifications.forEach(n => {
                    setTimeout(() => {
                        n.style.opacity = '0';
                        setTimeout(() => n.remove(), 500);
                    }, 4000);
                });
            });
        </script>
    @endpush
@endsection
