<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Pesanan Anda | Sulthan Herbal</title>
</head>
<body class="bg-[#dad7cd]">
    <x-navbar></x-navbar>
    <div class="pt-20 flex justify-center px-4">
    
        <!-- Container card + judul, width terkendali -->
        <div class="w-full max-w-4xl">

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-lg" role="alert">
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-lg" role="alert">
                    <p class="font-semibold">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Judul -->
            <h2 class="font-bold mb-3 text-left text-3xl">Pesanan Saya</h2>

            <!-- Cek apakah ada pesanan -->
            @if($orders->isEmpty())
                <div class="rounded-xl bg-white p-8 shadow text-center">
                    <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-500 text-lg font-semibold mb-2">Belum ada pesanan</p>
                    <p class="text-gray-400 text-sm mb-4">Anda belum melakukan pemesanan apapun</p>
                    <a href="{{ route('home') }}" class="inline-block px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        Mulai Belanja
                    </a>
                </div>
            @else
                <!-- List Pesanan -->
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="rounded-xl bg-white p-4 shadow" x-data="{ expanded: false }">
                            
                            <!-- Header Order -->
                            <div class="flex justify-between items-start mb-4 pb-4 border-b">
                                <div>
                                    <p class="font-semibold text-lg">{{ $order->order_number }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-3 py-1 rounded-md text-xs font-semibold {{ $order->status_color }} text-white">
                                        {{ $order->status_label }}
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">{{ $order->payment_status_label }}</p>
                                </div>
                            </div>

                            <!-- List Items (max 2 tampil, sisanya collapsed) -->
                            @foreach($order->items->take(2) as $item)
                                <div class="flex flex-row justify-between {{ !$loop->last ? 'mb-4' : '' }}">
                                    <div class="flex items-start gap-4">
                                        <img src="{{ asset('storage/' . $item->product_image) }}"
                                            class="rounded-xl shadow-md w-20 h-20 object-cover"
                                            alt="{{ $item->product_name }}">

                                        <div class="flex flex-col gap-1">
                                            <h2 class="font-semibold text-sm">{{ $item->product_name }}</h2>
                                            <p class="font-normal text-xs text-gray-500">Ukuran: {{ $item->product_size }}</p>
                                            <p class="font-normal text-xs text-gray-500">Qty: {{ $item->qty }} x Rp {{ number_format($item->price) }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-sm">Rp {{ number_format($item->subtotal) }}</p>
                                    </div>
                                </div>
                            @endforeach

                            <!-- Show more items -->
                            @if($order->items->count() > 2)
                                <div x-show="expanded" x-collapse>
                                    @foreach($order->items->skip(2) as $item)
                                        <div class="flex flex-row justify-between mb-4 pt-4 border-t">
                                            <div class="flex items-start gap-4">
                                                <img src="{{ asset('storage/' . $item->product_image) }}"
                                                    class="rounded-xl shadow-md w-20 h-20 object-cover"
                                                    alt="{{ $item->product_name }}">

                                                <div class="flex flex-col gap-1">
                                                    <h2 class="font-semibold text-sm">{{ $item->product_name }}</h2>
                                                    <p class="font-normal text-xs text-gray-500">Ukuran: {{ $item->product_size }}</p>
                                                    <p class="font-normal text-xs text-gray-500">Qty: {{ $item->qty }} x Rp {{ number_format($item->price) }}</p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-semibold text-sm">Rp {{ number_format($item->subtotal) }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button @click="expanded = !expanded" 
                                        class="text-sm text-green-600 hover:text-green-700 font-semibold mt-2">
                                    <span x-show="!expanded">Lihat {{ $order->items->count() - 2 }} produk lainnya ▼</span>
                                    <span x-show="expanded">Sembunyikan ▲</span>
                                </button>
                            @endif

                            <!-- Summary -->
                            <hr class="border-t border-gray-300 my-4">
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Total Harga</span>
                                    <span>Rp {{ number_format($order->total_price) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Ongkir ({{ ucfirst($order->shipping_method) }})</span>
                                    <span>Rp {{ number_format($order->shipping_cost) }}</span>
                                </div>
                                @if($order->admin_fee > 0)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Biaya Admin</span>
                                        <span>Rp {{ number_format($order->admin_fee) }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between font-semibold text-lg pt-2 border-t">
                                    <span>Total Pembayaran</span>
                                    <span class="text-green-600">Rp {{ number_format($order->grand_total) }}</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2 mt-4">
                                <a href="{{ route('orders.show', $order->id) }}" 
                                   class="flex-1 text-center px-4 py-2 border border-green-600 text-green-600 rounded-lg hover:bg-green-50 transition-colors font-semibold">
                                    Lihat Detail
                                </a>

                                @if($order->status === 'pending')
                                    <form action="{{ route('orders.cancel', $order->id) }}" 
                                          method="POST" 
                                          class="flex-1"
                                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full px-4 py-2 border border-red-600 text-red-600 rounded-lg hover:bg-red-50 transition-colors font-semibold">
                                            Batalkan Pesanan
                                        </button>
                                    </form>
                                @endif

                                @if($order->status === 'shipped')
                                    <form action="{{ route('orders.confirm', $order->id) }}" 
                                          method="POST" 
                                          class="flex-1"
                                          onsubmit="return confirm('Konfirmasi bahwa pesanan sudah diterima?')">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold">
                                            Pesanan Diterima
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($orders->hasPages())
                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                @endif
            @endif

        </div>

    </div>
    
</body>
</html>
