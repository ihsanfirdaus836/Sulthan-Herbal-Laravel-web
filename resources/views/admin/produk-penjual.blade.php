<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @vite('resources/css/app.css')
        <title>Produk Anda | Sulthan Herbal</title>
    </head>
    <body class="bg-[#dad7cd]">
       
        <x-navbar></x-navbar>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mx-6 mt-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
                <p class="font-semibold">{{ session('error') }}</p>
            </div>
        @endif

        <header class="grid grid-cols-4 bg-[#dad79cd] py-3 px-6 font-semibold text-sm border-b">
            <!-- Kolom 1 -->
            <div class="flex items-center gap-6">
                <p>Info Produk</p>
            </div>

            <!-- Kolom 2 -->
            <p class="text-center">Harga Produk</p>

            <!-- Kolom 3 -->
            <p class="text-center">Jumlah Stok</p>

            <!-- Kolom 4 -->
            <p class="text-right">Aktif</p>
        </header>

        @forelse ($products as $product)
            <div class="grid grid-cols-4 items-center px-6 py-4 border-b bg-white">

                <!-- Kolom 1 -->
                <div class="flex items-start gap-4">
                    <img src="{{ asset('storage/'.$product->image) }}"
                        class="rounded-xl shadow-md w-24 h-24 object-cover"
                        alt="{{ $product->title }}">

                    <div class="flex flex-col gap-1">
                        <h2 class="font-semibold">{{ $product->title }}</h2>
                        <p class="font-normal text-xs text-gray-500">{{ $product->size }}</p>
                    </div>
                </div>

                <!-- Kolom 2: Harga -->
                <h2 class="font-semibold text-gray-600 text-center">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>

                <!-- Kolom 3: Stok -->
                <h2 class="font-semibold text-gray-600 text-center">{{ $product->stock }}</h2>

                <!-- Kolom 4: Toggle & Button -->
                <div class="flex items-center justify-end gap-2">
                    
                    <!-- Edit Button -->
                    <a href="{{ route('admin.products.edit', $product->id) }}" 
                       class="text-gray-600 hover:text-green-600 transition-colors"
                       title="Edit Produk">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                            <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                            <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                        </svg>
                    </a>

                    <!-- Delete Button -->
                    <form method="POST" 
                          action="{{ route('admin.products.destroy', $product->id) }}"
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="text-gray-600 hover:text-red-600 transition-colors"
                                title="Hapus Produk">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>

                    <!-- Toggle Active/Inactive -->
                    <form action="{{ route('admin.products.toggle', $product->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <label class="relative inline-flex items-center cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="is_active"
                                value="1"
                                class="sr-only peer"
                                onchange="this.form.submit()"
                                {{ $product->is_active ? 'checked' : '' }}
                            >

                            <div class="w-12 h-6 bg-gray-300 rounded-full 
                                        peer-checked:bg-green-500 transition duration-300"></div>

                            <div class="absolute top-0.5 left-0.5 h-5 w-5 bg-white rounded-full shadow 
                                        transition-all duration-300 peer-checked:translate-x-6"></div>
                        </label>
                    </form>
                </div>
            </div>
        @empty
            <!-- Empty State -->
            <div class="bg-white mx-6 mt-8 rounded-xl p-12 text-center">
                <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-500 mb-6">Mulai tambahkan produk pertama Anda dengan klik tombol tambah di bawah kanan.</p>
            </div>
        @endforelse

        <!-- ========== FLOATING ACTION BUTTON (FAB) ========== -->
        <a href="{{ route('admin.products.create') }}" 
           class="fixed bottom-8 right-8 bg-[#4caf50] text-white rounded-3xl w-16 h-16 flex items-center justify-center shadow-2xl hover:bg-[#3d8b40] hover:scale-110 transition-all duration-300 group z-50"
           title="Tambah Produk Baru">
            
            <!-- Plus Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" 
                 viewBox="0 0 24 24" 
                 fill="currentColor" 
                 class="w-8 h-8">
                <path fill-rule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
            </svg>

            <!-- Tooltip -->
            <span class="absolute right-20 bg-gray-800 text-white text-sm px-3 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap">
                Tambah Produk
            </span>
        </a>

    </body>
</html>
