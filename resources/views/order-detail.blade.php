<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Detail Pesanan {{ $order->order_number }} | Sulthan Herbal</title>
</head>
<body class="bg-[#dad7cd]">
    <x-navbar></x-navbar>
    <div class="pt-20 flex justify-center px-4">
    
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

            <!-- Back Button -->
            <a href="{{ route('orders.index') }}" class="inline-flex items-center text-green-600 hover:text-green-700 mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Daftar Pesanan
            </a>

            <!-- Judul -->
            <h2 class="font-bold mb-3 text-left text-3xl">Detail Pesanan</h2>

            <!-- Order Info Card -->
            <div class="rounded-xl bg-white p-6 shadow mb-4">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-600">Nomor Pesanan</p>
                        <p class="font-semibold text-lg">{{ $order->order_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="inline-block px-3 py-1 rounded-md text-sm font-semibold {{ $order->status_color }} text-white">
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pemesanan</p>
                        <p class="font-medium">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Metode Pembayaran</p>
                        <p class="font-medium">{{ strtoupper($order->payment_method) }}</p>
                    </div>
                </div>

                <!-- ✅ STATUS PEMBAYARAN + BUTTON BAYAR -->
                <div class="mt-4 pt-4 border-t">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600">Status Pembayaran</p>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="inline-block px-3 py-1 rounded-md text-sm font-semibold {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $order->payment_status_label }}
                                </span>
                                
                                @if($order->paid_at)
                                    <p class="text-xs text-gray-500">
                                        Dibayar: {{ $order->paid_at->format('d/m/Y H:i') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- ✅ BUTTON BAYAR (Hanya tampil jika belum bayar) -->
                        @if($order->payment_status === 'pending')
                            <form action="{{ route('orders.pay', $order->id) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Konfirmasi pembayaran untuk pesanan {{ $order->order_number }}?')">
                                @csrf
                                <button type="submit" 
                                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Bayar Sekarang
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                @if($order->tracking_number)
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-sm text-gray-600">Nomor Resi</p>
                        <p class="font-semibold text-lg">{{ $order->tracking_number }}</p>
                    </div>
                @endif
            </div>

            <!-- Alamat Pengiriman -->
            <div class="rounded-xl bg-white p-6 shadow mb-4">
                <h3 class="font-bold text-lg mb-3">Alamat Pengiriman</h3>
                <p class="font-semibold">{{ $order->address->receiver_name }}</p>
                <p class="text-sm text-gray-600">{{ $order->address->phone }}</p>
                <p class="text-sm text-gray-600 mt-2">{{ $order->address->address_text }}</p>
                @if($order->address->city)
                    <p class="text-sm text-gray-600">{{ $order->address->city }}, {{ $order->address->postal_code }}</p>
                @endif
            </div>

            <!-- Items -->
            <div class="rounded-xl bg-white p-6 shadow mb-4">
                <h3 class="font-bold text-lg mb-4">Produk yang Dipesan</h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-start pb-4 {{ !$loop->last ? 'border-b' : '' }}">
                            <div class="flex items-start gap-4">
                                <img src="{{ asset('storage/' . $item->product_image) }}"
                                    class="rounded-xl shadow-md w-24 h-24 object-cover"
                                    alt="{{ $item->product_name }}">

                                <div>
                                    <h4 class="font-semibold">{{ $item->product_name }}</h4>
                                    <p class="text-sm text-gray-600">Ukuran: {{ $item->product_size }}</p>
                                    <p class="text-sm text-gray-600">{{ $item->qty }} x Rp {{ number_format($item->price) }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">Rp {{ number_format($item->subtotal) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="rounded-xl bg-white p-6 shadow">
                <h3 class="font-bold text-lg mb-4">Ringkasan Pembayaran</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Harga ({{ $order->items->sum('qty') }} barang)</span>
                        <span>Rp {{ number_format($order->total_price) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Ongkir ({{ ucfirst($order->shipping_method) }})</span>
                        <span>Rp {{ number_format($order->shipping_cost) }}</span>
                    </div>
                    @if($order->admin_fee > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Admin</span>
                            <span>Rp {{ number_format($order->admin_fee) }}</span>
                        </div>
                    @endif
                    <hr class="my-4">
                    <div class="flex justify-between font-semibold text-xl">
                        <span>Total Pembayaran</span>
                        <span class="text-green-600">Rp {{ number_format($order->grand_total) }}</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
    
</body>
</html>
