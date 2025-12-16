<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>{{ $product->title }} | Sulthan Herbal</title>
</head>
<body>
    <x-navbar></x-navbar>
    <div>

    </div>
    <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-3 gap-10">

    <!-- Gambar -->
    <div class="flex justify-center">
        <img src="{{ asset('storage/'.$product->image) }}"
             alt="{{ $product->title }}"
             class="rounded-xl shadow-md w-80 h-80 object-cover">
    </div>

    
    <!-- Informasi Produk -->
    <div class="space-y-4 lg:col-span-1">
        <h1 class="text-xl font-bold">{{ $product->title }}</h1>

        <p class="text-lg font-semibold text-green-800">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

        <div class="space-y-1 text-sm">
            <hr class="border-t border-black my-4">
            <p class="font-semibold">Detail</p>
            <hr class="border-t border-black my-4">
            <p>Jenis: {{ $product->type }}</p>
            <p>Ukuran: {{ $product->size }}</p>
        </div>

        <p class="text-gray-700 text-sm leading-relaxed">{{ $product->description }}</p>
    </div>

    <!-- Card Pembelian (Alpine.js untuk interaktivitas) -->
    <div class="border rounded-xl p-6 h-fit shadow-sm space-y-5 bg-white" 
         x-data="{ 
             quantity: 1, 
             price: {{ $product->price }},
             stock: {{ $product->stock }},
             get subtotal() { 
                 return this.quantity * this.price 
             },
             increment() {
                 if (this.quantity < this.stock) {
                     this.quantity++
                 }
             },
             decrement() {
                 if (this.quantity > 1) {
                     this.quantity--
                 }
             },
             formatRupiah(amount) {
                 return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
             }
         }">

        <h2 class="font-semibold">Jumlah Pembelian</h2>

        <!-- Quantity Controls -->
        <div class="flex items-center gap-3">
            <!-- Tombol Minus (-) -->
            <button type="button"
                    @click="decrement()"
                    :disabled="quantity <= 1"
                    :class="quantity <= 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-300'"
                    class="bg-gray-200 px-3 py-1 rounded text-xl font-semibold transition-colors">
                –
            </button>

            <!-- Display Quantity -->
            <span class="text-md font-medium min-w-[30px] text-center" x-text="quantity">1</span>

            <!-- Tombol Plus (+) -->
            <button type="button"
                    @click="increment()"
                    :disabled="quantity >= stock"
                    :class="quantity >= stock ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-300'"
                    class="bg-gray-200 px-3 py-1 rounded text-xl font-semibold transition-colors">
                +
            </button>

            <!-- Stock Info -->
            <span class="text-sm text-gray-500">
                Stok Tersisa: <span x-text="stock">{{ $product->stock }}</span>
            </span>
        </div>

        <!-- Subtotal (Dynamic) -->
        <div>
            <p class="text-sm font-medium">Subtotal:</p>
            <p class="text-lg font-semibold text-green-800" x-text="formatRupiah(subtotal)">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-row gap-3">
            
            <!-- Beli Sekarang -->
            <form action="{{ route('cart.buyNow', $product->id) }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="qty" x-model="quantity">
                <button type="submit"
                        class="w-full bg-white hover:bg-green-800 hover:text-white border-2 border-green-300 text-black font-semibold px-5 py-2.5 rounded-lg transition-colors">
                    Beli Sekarang
                </button>
            </form>

            <!-- Tambah ke Keranjang -->
            <form action="{{ route('cart.store') }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="qty" x-model="quantity">
                <button type="submit"
                        class="w-full bg-[#4caf50] hover:bg-green-600 text-white font-semibold px-5 py-2.5 rounded-lg transition-colors">
                    + Keranjang
                </button>
            </form>
           
        </div>

    </div>

</div>

</body>
</html>
