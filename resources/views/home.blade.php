<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Sulthan Herbal</title>
</head>
<body>
  <x-navbar></x-navbar>
  <x-banner></x-banner>
  <div class="container mx-auto px-4 py-8">
        
        {{-- ✅ Search Info --}}
        @if(request('search'))
            <div class="mb-6 bg-white rounded-lg p-4 shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600">
                            Hasil pencarian untuk: 
                            <span class="font-bold text-green-600">"{{ request('search') }}"</span>
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Ditemukan {{ $products->count() }} produk
                        </p>
                    </div>
                    <a href="{{ route('home') }}" 
                       class="text-sm text-gray-600 hover:text-green-600 transition-colors">
                        Hapus Filter ✕
                    </a>
                </div>
            </div>
        @endif

        {{-- ✅ Empty State jika tidak ada hasil --}}
        @if($products->isEmpty())
            <div class="bg-white rounded-lg p-12 text-center shadow">
                <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-gray-500 mb-6">
                    Tidak ada produk yang cocok dengan pencarian 
                    <span class="font-semibold">"{{ request('search') }}"</span>
                </p>
                <a href="{{ route('home') }}" 
                   class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                    Lihat Semua Produk
                </a>
            </div>
        @endif
  <x-grid :products="$products"></x-grid>
</body>
</html>