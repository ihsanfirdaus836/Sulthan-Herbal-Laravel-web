<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Product Detail | Sulthan Herbal</title>
</head>
<body>
    <script>
        
        function updateStok(delta) {
            let input = document.getElementById('stokInput');
            let value = parseInt(input.value);


            // Tambah / kurang
            value = value + delta;


            // Biar tidak minus
            if (value < 1) value = 1;


            input.value = value;
        }


        function previewImage(event) {
            const imagePreview = document.getElementById('imagePreview');
            const uploadLabel = document.getElementById('uploadLabel');
            
            if (event.target.files && event.target.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden'); // Tampilkan gambar
                    uploadLabel.classList.add('hidden');    // Sembunyikan label upload
                }
                
                // Baca file sebagai Data URL
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>


    <x-navbar></x-navbar>
    <div>


    </div>
    @if (session('success'))
        <div x-data="{ show: true }" 
            x-show="show" 
            x-transition
            class="max-w-7xl mx-auto px-6 mt-6">
            
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative flex justify-between items-center">
                <div>
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline ml-2">{{ session('success') }}</span>
                </div>
                
                <button @click="show = false" class="text-green-700 font-bold text-xl leading-none hover:text-green-900">
                    &times;
                </button>
            </div>
        </div>
    @endif
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-3 gap-10">


            <!-- Gambar -->
            <div class="w-64 h-64 bg-white rounded-xl shadow-md flex flex-col items-center justify-center border border-gray-300 relative">
    
                <img id="imagePreview" src="#" alt="Image Preview" 
                    class="w-full h-full object-cover rounded-xl hidden"> <input 
                    type="file" 
                    name="image" 
                    id="imageUpload" 
                    class="hidden" 
                    accept="image/*"
                    onchange="previewImage(event)"> <label 
                    for="imageUpload" 
                    id="uploadLabel" class="cursor-pointer flex flex-col items-center justify-center w-full h-full absolute">


                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <p class="text-gray-600 text-sm font-medium hover:text-gray-400">Tambahkan Foto Produk</p>
                </label>
            </div>



            
            <!-- Informasi Produk -->
            <div class="space-y-4 lg:col-span-1">
                <label class="block mb-1 font-medium text-gray-700">Nama Produk</label>
                <input 
                    type="text" 
                    name="title" 
                    class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    value="{{ old('title', $product->title) }}">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror        
                    <label class="block mb-1 font-medium text-gray-700">Harga Produk</label>
                    <input 
                        type="text" 
                        name="price" 
                        class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 "
                        value="{{ old('price', $product->price) }}">
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror      
                        <hr class="border-t border-black my-4">


                <div class="space-y-1 text-sm">
                    <p class="font-semibold">Detail</p>
                    <hr class="border-t border-black my-4">
                    <div class="flex flex-row justify-between gap-5">
                        <p>Jenis:  </p>
                        <input 
                        type="text" 
                        name="type" 
                        class="h-7 w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        value="{{ old('type', $product->type) }}">
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror 
                    </div>
                    <div class="flex flex-row justify-between gap-2">
                        <p>Ukuran: </p>
                        <input 
                        type="text" 
                        name="size" 
                        class="h-7 w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        value="{{ old('size', $product->size) }}">
                        @error('size')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror 
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium">Deskripsi:</label>


                        <textarea 
                            name="description"
                            rows="5"
                            class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror 
                    </div>
                </div>


                <p class="text-gray-700 text-sm leading-relaxed"></p>
            </div>


            <!-- Card Pembelian -->
            <div class="border rounded-xl p-6 h-fit shadow-sm space-y-5 bg-white">
                <h2 class="font-semibold">Jumlah Stok</h2>


                <div class="flex items-center gap-3">


                    <!-- Tombol Minus -->
                    <button type="button"
                        onclick="updateStok(-1)"
                        class="bg-gray-200 px-3 py-1 rounded text-xl font-semibold">
                        –
                    </button>


                    <!-- Input stok -->
                    <input id="stokInput" 
                        name="stock"
                        type="number" 
                        value="{{ old('stock', $product->stock) }}"
                        class="w-16 text-center border rounded py-1"
                        min="1">


                    <!-- Tombol Plus -->
                    <button type="button"
                        onclick="updateStok(1)"
                        class="bg-gray-200 px-3 py-1 rounded text-xl font-semibold">
                        +
                    </button>


                    <span class="text-sm text-gray-500">Masukkan stock barang</span>
                </div>


                <div class="flex flex-row gap-3">
                    <button class="bg-[#4caf50] hover:bg-green-600 text-white w-full font-semibold px-5 py-2.5 rounded-lg" type="submit">
                        Update
                    </button>
                </div>
            </div>


            


        </div>


    </form>
    


</body>
</html>
