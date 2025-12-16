<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Kelola Pesanan | Admin Sulthan Herbal</title>
</head>
<body class="bg-[#dad7cd]">
    <x-navbar></x-navbar>
    <div class="pt-20 flex justify-center px-4">
    
        <div class="w-full max-w-6xl">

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

            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-bold text-3xl">Kelola Pesanan</h2>
                <span class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold">
                    Admin Panel
                </span>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white rounded-xl p-4 shadow mb-4">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Cari Pesanan</label>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="No. pesanan / Nama customer"
                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                    </div>

                    <!-- Filter Status Order -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Status Pesanan</label>
                        <select name="status" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <!-- Filter Payment Status -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Status Bayar</label>
                        <select name="payment_status" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                            <option value="all" {{ request('payment_status') == 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                        </select>
                    </div>

                    <!-- Button -->
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-green-600 text-white rounded-lg px-4 py-2 hover:bg-green-700 transition-colors font-semibold">
                            Filter
                        </button>
                    </div>

                </form>
            </div>

            <!-- Orders List -->
            @if($orders->isEmpty())
                <div class="rounded-xl bg-white p-8 shadow text-center">
                    <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-500 text-lg font-semibold">Tidak ada pesanan</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="rounded-xl bg-white p-4 shadow">
                            
                            <!-- Header Order -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 pb-4 border-b">
                                <div>
                                    <p class="text-xs text-gray-500">No. Pesanan</p>
                                    <p class="font-semibold">{{ $order->order_number }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Customer</p>
                                    <p class="font-medium">{{ $order->user->username }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Tanggal</p>
                                    <p class="font-medium">{{ $order->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-3 py-1 rounded-md text-xs font-semibold {{ $order->status_color }} text-white mb-1">
                                        {{ $order->status_label }}
                                    </span>
                                    <br>
                                    <span class="inline-block px-3 py-1 rounded-md text-xs font-semibold {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $order->payment_status_label }}
                                    </span>
                                </div>
                            </div>

                            <!-- Items Preview (max 2) -->
                            <div class="space-y-2 mb-4">
                                @foreach($order->items->take(2) as $item)
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $item->product_image) }}"
                                            class="rounded-lg w-12 h-12 object-cover"
                                            alt="{{ $item->product_name }}">
                                        <div class="flex-1">
                                            <p class="font-medium text-sm">{{ $item->product_name }}</p>
                                            <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price) }}</p>
                                        </div>
                                        <p class="font-semibold text-sm">Rp {{ number_format($item->subtotal) }}</p>
                                    </div>
                                @endforeach
                                @if($order->items->count() > 2)
                                    <p class="text-xs text-gray-500">+ {{ $order->items->count() - 2 }} produk lainnya</p>
                                @endif
                            </div>

                            <!-- Summary & Action -->
                            <div class="flex justify-between items-center pt-4 border-t">
                                <div>
                                    <p class="text-sm text-gray-600">Total Pembayaran</p>
                                    <p class="font-bold text-lg text-green-600">Rp {{ number_format($order->grand_total) }}</p>
                                </div>
                                <a href="{{ route('admin.orders.show', $order->id) }}" 
                                   class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold">
                                    Lihat Detail
                                </a>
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
