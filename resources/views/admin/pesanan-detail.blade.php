<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Detail Pesanan {{ $order->order_number }} | Admin</title>
</head>
<body class="bg-[#dad7cd]">
    
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8 max-w-4xl">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg">
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
                <p class="font-semibold">{{ session('error') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
                <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Back Button -->
        <a href="{{ route('admin.orders.index') }}" 
           class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold mb-6 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Pesanan
        </a>

        <!-- Header -->
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Detail Pesanan</h1>
                <p class="text-gray-600">{{ $order->order_number }}</p>
            </div>
            <span class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold text-sm">
                Admin Panel
            </span>
        </div>

        <!-- Order Status Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Status Pesanan</p>
                    <span class="inline-block px-4 py-2 rounded-lg text-sm font-semibold {{ $order->status_color }} text-white">
                        {{ $order->status_label }}
                    </span>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600 mb-1">Tanggal Pemesanan</p>
                    <p class="font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <!-- Payment Status -->
            <div class="pt-4 border-t">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Status Pembayaran</p>
                        <span class="inline-block px-4 py-2 rounded-lg text-sm font-semibold {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $order->payment_status_label }}
                        </span>
                        @if($order->paid_at)
                            <p class="text-xs text-gray-500 mt-1">
                                Dibayar: {{ $order->paid_at->format('d/m/Y H:i') }}
                            </p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600 mb-1">Metode Pembayaran</p>
                        <p class="font-semibold">{{ strtoupper($order->payment_method) }}</p>
                    </div>
                </div>
            </div>

            <!-- Tracking Number (if exists) -->
            @if($order->tracking_number)
                <div class="pt-4 border-t mt-4">
                    <p class="text-sm text-gray-600 mb-1">Nomor Resi</p>
                    <div class="flex items-center gap-2">
                        <p class="font-semibold text-lg">{{ $order->tracking_number }}</p>
                        <button onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}')"
                                class="text-green-600 hover:text-green-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- Customer Information -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Customer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Nama</p>
                    <p class="font-semibold">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Email</p>
                    <p class="font-semibold">{{ $order->user->email }}</p>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Alamat Pengiriman</h2>
            <div class="bg-green-50 border-2 border-green-500 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-green-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">{{ $order->address->receiver_name }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $order->address->phone }}</p>
                        <p class="text-sm text-gray-700 mt-2">{{ $order->address->address_text }}</p>
                        @if($order->address->city)
                            <p class="text-sm text-gray-600 mt-1">{{ $order->address->city }}, {{ $order->address->postal_code }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Produk yang Dipesan</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex gap-4 pb-4 {{ !$loop->last ? 'border-b' : '' }}">
                        <!-- Product Image -->
                        <img src="{{ asset('storage/' . $item->product_image) }}"
                             class="rounded-lg w-20 h-20 object-cover flex-shrink-0"
                             alt="{{ $item->product_name }}">

                        <!-- Product Info -->
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">{{ $item->product_name }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $item->product_size }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-sm text-gray-600">{{ $item->qty }} x</span>
                                <span class="text-sm font-semibold text-green-600">Rp {{ number_format($item->price) }}</span>
                            </div>
                        </div>

                        <!-- Subtotal -->
                        <div class="text-right">
                            <p class="font-bold text-gray-800">Rp {{ number_format($item->subtotal) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Summary -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Pembayaran</h2>
            <div class="space-y-3">
                <div class="flex justify-between text-gray-700">
                    <span>Total Harga ({{ $order->items->sum('qty') }} barang)</span>
                    <span class="font-semibold">Rp {{ number_format($order->total_price) }}</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Ongkos Kirim ({{ ucfirst($order->shipping_method) }})</span>
                    <span class="font-semibold">Rp {{ number_format($order->shipping_cost) }}</span>
                </div>
                @if($order->admin_fee > 0)
                    <div class="flex justify-between text-gray-700">
                        <span>Biaya Admin</span>
                        <span class="font-semibold">Rp {{ number_format($order->admin_fee) }}</span>
                    </div>
                @endif
                <hr class="my-4">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-bold text-gray-800">Total Pembayaran</span>
                    <span class="text-2xl font-bold text-green-600">Rp {{ number_format($order->grand_total) }}</span>
                </div>
            </div>
        </div>

        <!-- Action Button: Kirim Pesanan -->
        @if($order->payment_status === 'paid' && $order->status === 'processing')
            <div x-data="{ showShipModal: false }">
                <button @click="showShipModal = true"
                        class="w-full bg-green-600 text-white font-bold py-4 rounded-lg hover:bg-green-700 transition-colors shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                    Kirim Pesanan
                </button>

                <!-- Modal Input Nomor Resi -->
                <div x-show="showShipModal"
                     x-transition
                     @click.self="showShipModal = false"
                     class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    
                    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4" @click.stop>
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Input Nomor Resi</h3>
                            <button @click="showShipModal = false" class="text-gray-500 hover:text-gray-700">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <form action="{{ route('admin.orders.ship', $order->id) }}" method="POST">
                            @csrf
                            
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nomor Resi Pengiriman <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="tracking_number" 
                                       required
                                       placeholder="Contoh: JNE1234567890"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:ring-2 focus:ring-green-500 focus:ring-opacity-20 transition-colors">
                                <p class="text-xs text-gray-500 mt-2">Masukkan nomor resi dari ekspedisi pengiriman</p>
                            </div>

                            <div class="flex gap-3">
                                <button type="button"
                                        @click="showShipModal = false"
                                        class="flex-1 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg py-3 hover:bg-gray-100 transition-colors">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="flex-1 bg-green-600 text-white font-semibold rounded-lg py-3 hover:bg-green-700 transition-colors">
                                    Kirim Pesanan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @elseif($order->payment_status === 'pending')
            <!-- Info: Menunggu Pembayaran -->
            <div class="bg-yellow-50 border-2 border-yellow-400 rounded-lg p-6 text-center">
                <svg class="w-16 h-16 mx-auto text-yellow-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-lg font-semibold text-yellow-800 mb-2">Menunggu Pembayaran Customer</p>
                <p class="text-sm text-yellow-700">Pesanan belum dapat dikirim karena customer belum melakukan pembayaran</p>
            </div>
        @elseif($order->status === 'shipped')
            <!-- Info: Pesanan Sudah Dikirim -->
            <div class="bg-blue-50 border-2 border-blue-400 rounded-lg p-6 text-center">
                <svg class="w-16 h-16 mx-auto text-blue-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                </svg>
                <p class="text-lg font-semibold text-blue-800 mb-2">Pesanan Sedang Dikirim</p>
                <p class="text-sm text-blue-700">Nomor Resi: <span class="font-bold">{{ $order->tracking_number }}</span></p>
            </div>
        @elseif($order->status === 'delivered')
            <!-- Info: Pesanan Selesai -->
            <div class="bg-green-50 border-2 border-green-400 rounded-lg p-6 text-center">
                <svg class="w-16 h-16 mx-auto text-green-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-lg font-semibold text-green-800 mb-2">Pesanan Selesai</p>
                <p class="text-sm text-green-700">Pesanan telah diterima oleh customer</p>
            </div>
        @endif

    </div>

</body>
</html>
