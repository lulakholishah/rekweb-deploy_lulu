<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                   @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea id="description" name="description" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                      @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="price" class="block text-sm font-medium text-gray-700">Harga</label>
                            <input type="text" id="price" name="price" value="{{ old('price', $product->price) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                   @error('price') border-red-500 @enderror">
                            @error('price')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="stock" class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="text" id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                   @error('stock') border-red-500 @enderror">
                            @error('stock')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label>Gambar Produk</label>
                            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2">
                            @error('image') <small class="text-red-600">{{ $message }}</small> @enderror

                            {{-- Preview gambar lama --}}
                            @if ($product->image)
                                <div class="mt-3">
                                    <p class="text-sm text-gray-600">Gambar saat ini:</p>
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" width="120" class="rounded shadow">
                                </div>
                            @else
                                <p class="text-gray-500 text-sm mt-2">Belum ada gambar produk.</p>
                            @endif
                        </div>

                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 24px;">
                            <button type="submit"
                                    style="background-color: #d97706; color: #ffffff; padding: 10px 24px;
                                    border-radius: 6px; font-weight: 600; font-size: 14px; border: none; cursor: pointer;">
                                Perbarui Data
                            </button>
                            <a href="{{ route('products.index') }}"
                               style="background-color: #e5e7eb; color: #374151; padding: 10px 20px;
                               border-radius: 6px; font-weight: 500; font-size: 14px; text-decoration: none;">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>