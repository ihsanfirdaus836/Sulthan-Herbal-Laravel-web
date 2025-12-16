<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Pesanan Berhasil | Sulthan Herbal</title>
</head>
<body class="bg-[#dad7cd]">
    <x-navbar></x-navbar>
    
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8">
            
            <!-- Success Icon -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-green-100 rounded-full mb-4">
                    <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Pesanan Berhasil Dibuat!</h1>
                <p class="text-gray-600">Terima kasih telah berbelanja di Sulthan Herbal</p>
            </div>

            <!-- Order Info Card -->
            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-lg p-6 mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Nomor Order</p>
                        <p class="text-xl font-bold text-green-700">{{ $order->order_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600 mb-1">Tanggal Order</p>
                        <p class="font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-green-200">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700">Status Pembayaran:</span>
                        <span class="px-4 py-1 {{ $order->getPaymentStatusBadgeClass() }} rounded-full text-sm font-semibold">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-gray-700">Status Order:</span>
                        <span class="px-4 py-1 {{ $order->getStatusBadgeClass() }} rounded-full text-sm font-semibold">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Alamat Pengiriman -->
            <div class="mb-6">
                <h3 class="font-bold text-lg text-gray-800 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Alamat Pengiriman
                </h3>
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <p class="font-semibold text-gray-800">{{ $order->address->receiver_name }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $order->address->phone }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $order->address->address_text }}</p>
                    @if($order->address->city)
                        <p class="text-sm text-gray-600">{{ $order->address->city }}, {{ $order->address->postal_code }}</p>
                    @endif
                </div>
            </div>

            <!-- Produk yang Dipesan -->
            <div class="mb-6">
                <h3 class="font-bold text-lg text-gray-800 mb-3">Produk yang Dipesan</h3>
                <div class="border rounded-lg overflow-hidden">
                    @foreach($order->items as $item)
                        <div class="flex items-center gap-4 p-4 {{ !$loop->last ? 'border-b' : '' }} hover:bg-gray-50">
                            @if($item->product_image)
                                <img src="{{ asset('storage/' . $item->product_image) }}" 
                                     alt="{{ $item->product_name }}"
                                     class="w-16 h-16 rounded-lg object-cover">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $item->product_name }}</p>
                                <p class="text-sm text-gray-600">{{ $item->product_size }}</p>
                                <p class="text-sm text-gray-500">{{ $item->qty }} × Rp {{ number_format($item->price) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-800">Rp {{ number_format($item->subtotal) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Ringkasan Pembayaran</h3>
                
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal Produk ({{ $order->items->sum('qty') }} item)</span>
                        <span class="font-semibold">Rp {{ number_format($order->total_price) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Ongkir ({{ ucfirst($order->shipping_method) }})</span>
                        <span class="font-semibold">Rp {{ number_format($order->shipping_cost) }}</span>
                    </div>
                    @if($order->admin_fee > 0)
                        <div class="flex justify-between text-gray-700">
                            <span>Biaya Admin</span>
                            <span class="font-semibold">Rp {{ number_format($order->admin_fee) }}</span>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t-2 border-gray-300">
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-gray-800">Total Pembayaran</span>
                        <span class="text-2xl font-bold text-green-600">Rp {{ number_format($order->grand_total) }}</span>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-300">
                    <p class="text-sm text-gray-600 mb-1">Metode Pembayaran:</p>
                    <p class="font-bold text-gray-800">{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</p>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="font-semibold text-blue-800 mb-1">Informasi Penting</p>
                        <ul class="text-sm text-blue-700 space-y-1 list-disc list-inside">
                            <li>Simpan nomor order untuk tracking pesanan</li>
                            <li>Pesanan akan diproses setelah pembayaran dikonfirmasi</li>
                            <li>Estimasi pengiriman {{ $order->shipping_method === 'ekonomi' ? '7-14' : ($order->shipping_method === 'prioritas' ? '3-5' : '1-2') }} hari kerja</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('home') }}" 
                   class="flex-1 text-center py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 font-semibold transition-colors">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('orders.index') }}" 
                   class="flex-1 text-center py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold transition-colors">
                    Lihat Detail Pesanan
                </a>
            </div>

        </div>
    </div>
</body>
</html>
