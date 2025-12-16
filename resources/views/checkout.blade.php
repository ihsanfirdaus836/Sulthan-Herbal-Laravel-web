<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Checkout | Sulthan Herbal</title>
</head>
<body class="bg-[#dad7cd]">
    <x-navbar></x-navbar>
    <div class="container mx-auto px-4 py-6">

    <!-- Error Messages -->
    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-lg" role="alert">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-semibold">Terdapat kesalahan:</p>
                    <ul class="mt-1 list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-lg" role="alert">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-semibold">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-lg" role="alert">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- ✅ ALPINE.JS WRAPPER - TANPA NESTED FORM -->
    <div x-data="{ 
            showAddressModal: false,
            showAddForm: false,
            shippingMethod: 'ekonomi', 
            shippingPrice: {{ $shipping }},
            baseShipping: {{ $shipping }},
            premiumShipping: {{ $shipping + 8000 }},
            expressShipping: {{ $shipping + 18000 }},
            loading: false,

            selectAddress() {
                const selected = document.querySelector('input[name=selected_address]:checked');
                if (selected) {
                    document.querySelector('input[name=address_id]').value = selected.value;
                    location.reload();
                }
            },

            async submitAddress(event) {
                const form = event.target;
                const formData = new FormData(form);

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: formData
                    });

                    if (res.ok) {
                        location.reload();
                    } else {
                        const data = await res.json();
                        alert('Gagal menyimpan alamat: ' + (data.message || 'Unknown error'));
                    }
                } catch (e) {
                    alert('Terjadi kesalahan saat menyimpan alamat');
                }
            },

            // ✅ AJAX CART UPDATE - TIDAK PAKAI NESTED FORM
            async updateCart(itemId, action) {
                try {
                    const formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('action', action);

                    const res = await fetch(`/cart/${itemId}/update`, {
                        method: 'POST',
                        body: formData
                    });

                    if (res.ok) {
                        location.reload();
                    } else {
                        alert('Gagal mengupdate keranjang');
                    }
                } catch (e) {
                    console.error('Error updating cart:', e);
                    alert('Terjadi kesalahan saat mengupdate keranjang');
                }
            },

            // ✅ SUBMIT CHECKOUT VIA AJAX
            async submitCheckout() {
                console.log('=== SUBMIT CHECKOUT CALLED ===');
                
                // Validasi alamat
                const addressId = document.querySelector('input[name=address_id]');
                if (!addressId || !addressId.value) {
                    alert('Silakan pilih alamat pengiriman terlebih dahulu');
                    this.showAddressModal = true;
                    return;
                }

                // Validasi payment method
                const paymentMethod = document.querySelector('input[name=payment_method]:checked');
                if (!paymentMethod) {
                    alert('Silakan pilih metode pembayaran');
                    return;
                }

                this.loading = true;

                // Prepare form data
                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('items', '{{ request('items') }}');
                formData.append('shipping_method', this.shippingMethod);
                formData.append('shipping_price', this.shippingPrice);
                formData.append('address_id', addressId.value);
                formData.append('payment_method', paymentMethod.value);

                console.log('Sending data:', {
                    shipping_method: this.shippingMethod,
                    shipping_price: this.shippingPrice,
                    address_id: addressId.value,
                    payment_method: paymentMethod.value
                });

                try {
                    const res = await fetch('{{ route('checkout.store') }}', {
                        method: 'POST',
                        body: formData
                    });

                    if (res.redirected) {
                        // Laravel redirect berhasil
                        window.location.href = res.url;
                    } else if (res.ok) {
                        const data = await res.json();
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                    } else {
                        const data = await res.json();
                        alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                        this.loading = false;
                    }
                } catch (e) {
                    console.error('Checkout error:', e);
                    alert('Terjadi kesalahan saat checkout');
                    this.loading = false;
                }
            }
         }">

        <!-- Grid utama: kiri + kanan -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- bagian kiri -->
            <div class="lg:col-span-2 space-y-6">

                <!-- card alamat -->
                <div class="rounded-xl p-5 bg-white {{ !$defaultAddress ? 'border-2 border-red-300' : '' }}">
                    <div class="flex justify-between">
                        <div class="grid grid-row-4">
                            <h2 class="font-semibold">Alamat Pengiriman 
                                @if(!$defaultAddress)
                                    <span class="text-red-500 text-xs">*Wajib diisi</span>
                                @endif
                            </h2>

                            @if($defaultAddress)
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 21s-6-5.686-6-10a6 6 0 0112 0c0 4.314-6 10-6 10z" />
                                        <circle cx="12" cy="11" r="2" />
                                    </svg>
                                    <p class="font-bold text-sm">{{ $defaultAddress->label }} | {{ $defaultAddress->receiver_name }}</p>
                                </div>
                                <p class="font-normal text-xs">{{ $defaultAddress->address_text }}</p>
                            @else
                                <p class="text-sm text-red-500 font-semibold">⚠️ Belum ada alamat pengiriman</p>
                                <p class="text-xs text-gray-600">Klik tombol "Pilih Alamat" untuk menambahkan alamat</p>
                            @endif
                        </div>

                        <!-- tombol Ganti → buka popup alamat -->
                        <button type="button"
                            @click="showAddressModal = true"
                            class="rounded-sm {{ $defaultAddress ? 'w-15' : 'w-auto px-4' }} h-8 bg-[#4caf50] text-white hover:bg-white border hover:border-gray-300 hover:text-black font-semibold px-3 flex items-center justify-center transition-colors">
                            {{ $defaultAddress ? 'Ganti' : 'Pilih Alamat' }}
                        </button>
                    </div>
                </div>

                <!-- popup pilih/tambah alamat -->
                <div x-show="showAddressModal"
                     x-cloak
                     @click.self="showAddressModal = false"
                     class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                    <div class="bg-white rounded-xl p-6 w-full max-w-2xl max-h-[85vh] overflow-y-auto"
                         @click.stop>
                        
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-lg">Pilih Alamat Pengiriman</h3>
                            <button type="button" 
                                    class="text-gray-500 hover:text-black"
                                    @click="showAddressModal = false">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        @php
                            $userAddresses = auth()->user()->addresses ?? collect();
                            $hasAddresses = $userAddresses->count() > 0;
                        @endphp

                        <!-- List Alamat yang Ada -->
                        @if($hasAddresses)
                            <div class="space-y-3 mb-4" x-show="!showAddForm">
                                @foreach($userAddresses as $addr)
                                    <label class="block border rounded-lg p-4 cursor-pointer hover:border-green-500 transition
                                                  {{ $addr->is_default ? 'border-green-500 bg-green-50' : 'border-gray-300' }}">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" 
                                                   name="selected_address" 
                                                   value="{{ $addr->id }}"
                                                   {{ $addr->is_default ? 'checked' : '' }}
                                                   class="mt-1 w-4 h-4 text-green-600">
                                            
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <span class="font-semibold">{{ $addr->label }}</span>
                                                    @if($addr->is_default)
                                                        <span class="text-xs bg-green-600 text-white px-2 py-0.5 rounded">Default</span>
                                                    @endif
                                                </div>
                                                <p class="font-medium text-sm">{{ $addr->receiver_name }} | {{ $addr->phone }}</p>
                                                <p class="text-sm text-gray-600">{{ $addr->address_text }}</p>
                                                @if($addr->city)
                                                    <p class="text-sm text-gray-600">{{ $addr->city }}, {{ $addr->postal_code }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <button type="button"
                                    @click="showAddForm = true"
                                    x-show="!showAddForm"
                                    class="w-full border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-green-500 hover:bg-green-50 transition">
                                <span class="text-green-600 font-semibold">+ Tambah Alamat Baru</span>
                            </button>
                        @else
                            <!-- Jika belum ada alamat -->
                            <div class="text-center py-6 mb-4" x-show="!showAddForm">
                                <svg class="w-16 h-16 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <p class="text-gray-500 mb-4 font-semibold">Belum ada alamat tersimpan</p>
                                <p class="text-sm text-gray-600 mb-4">Tambahkan alamat pengiriman untuk melanjutkan checkout</p>
                                <button type="button"
                                        @click="showAddForm = true"
                                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                    Tambah Alamat
                                </button>
                            </div>
                        @endif

                        <!-- Form Tambah Alamat (Hidden by default) -->
                        <div x-show="showAddForm" 
                             x-cloak
                             class="border-t pt-4 mt-4">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="font-semibold">Tambah Alamat Baru</h4>
                                @if($hasAddresses)
                                    <button type="button"
                                            @click="showAddForm = false"
                                            class="text-sm text-gray-600 hover:text-black">
                                        ← Kembali ke daftar
                                    </button>
                                @endif
                            </div>
                            
                            <form action="{{ route('address.store') }}" 
                                  method="POST"
                                  @submit.prevent="submitAddress($event)">
                                @csrf
                                
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Label Alamat <span class="text-red-500">*</span></label>
                                        <input type="text" 
                                               name="label" 
                                               placeholder="Rumah, Kantor, Kost, dll"
                                               required
                                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium mb-1">Nama Penerima <span class="text-red-500">*</span></label>
                                        <input type="text" 
                                               name="receiver_name" 
                                               required
                                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium mb-1">Nomor Telepon <span class="text-red-500">*</span></label>
                                        <input type="tel" 
                                               name="phone" 
                                               required
                                               pattern="[0-9]+"
                                               placeholder="08xxxxxxxxxx"
                                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                                        <textarea name="address_text" 
                                                  rows="3" 
                                                  required
                                                  placeholder="Jalan, RT/RW, Kelurahan, Kecamatan"
                                                  class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent"></textarea>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-sm font-medium mb-1">Kota</label>
                                            <input type="text" 
                                                   name="city" 
                                                   placeholder="Nama Kota"
                                                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium mb-1">Kode Pos</label>
                                            <input type="text" 
                                                   name="postal_code" 
                                                   pattern="[0-9]{5}"
                                                   placeholder="12345"
                                                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        </div>
                                    </div>

                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" name="is_default" value="1" class="w-4 h-4 text-green-600" checked>
                                        <span class="text-sm">Jadikan alamat default</span>
                                    </label>
                                </div>

                                <div class="flex gap-3 mt-4">
                                    @if($hasAddresses)
                                        <button type="button"
                                                @click="showAddForm = false"
                                                class="flex-1 border rounded-lg py-2 hover:bg-gray-50">
                                            Batal
                                        </button>
                                    @endif
                                    <button type="submit"
                                            class="flex-1 bg-green-600 text-white rounded-lg py-2 hover:bg-green-700 transition-colors">
                                        Simpan Alamat
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Button Pilih Alamat (jika sudah ada alamat) -->
                        @if($hasAddresses)
                            <div class="flex gap-3 mt-4" x-show="!showAddForm">
                                <button type="button"
                                        @click="showAddressModal = false"
                                        class="flex-1 border rounded-lg py-2 hover:bg-gray-50">
                                    Batal
                                </button>
                                <button type="button"
                                        @click="selectAddress()"
                                        class="flex-1 bg-green-600 text-white rounded-lg py-2 hover:bg-green-700 transition-colors">
                                    Gunakan Alamat Ini
                                </button>
                            </div>
                        @endif

                    </div>
                </div>

                <!-- ✅ HIDDEN INPUTS - BUKAN FORM, HANYA INPUT -->
                <input type="hidden" name="items" value="{{ request('items') }}">
                @if($defaultAddress)
                    <input type="hidden" name="address_id" value="{{ $defaultAddress->id }}">
                @endif

                <!-- card produk -->
                <div class="space-y-4">
                    @foreach($cart->items as $item)
                        <div class="grid grid-cols-2 gap-4 p-5 bg-white rounded-xl">
                            
                            <!-- Kiri: gambar + title -->
                            <div class="flex items-start gap-4">
                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                    class="rounded-xl shadow-md w-24 h-24 object-cover"
                                    alt="{{ $item->product->title }}">

                                <div class="flex flex-col gap-1">
                                    <h2 class="font-semibold">{{ $item->product->title }}</h2>
                                    <p class="font-normal text-xs text-gray-500">Ukuran: {{ $item->product->size }}</p>
                                    
                                    <!-- Stock indicator -->
                                    @if($item->product->stock < $item->qty)
                                        <p class="text-xs text-red-600 font-semibold">
                                            ⚠️ Stok tersisa: {{ $item->product->stock }}
                                        </p>
                                    @else
                                        <p class="text-xs text-green-600">
                                            ✓ Stok tersedia: {{ $item->product->stock }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Kanan atas: harga + qty -->
                            <div class="flex flex-col items-end">
                                <h2 class="font-semibold">Rp {{ number_format($item->product->price) }}</h2>

                                <!-- ✅ QTY UPDATE - AJAX TIDAK PAKAI FORM -->
                                <div class="rounded-lg border w-24 h-8 grid grid-cols-3 items-center px-2 text-sm">
                                    <button type="button" 
                                            @click="updateCart({{ $item->id }}, 'decrease')"
                                            class="justify-self-start hover:text-gray-500">-</button>

                                    <p class="justify-self-center">{{ $item->qty }}</p>

                                    <button type="button" 
                                            @click="updateCart({{ $item->id }}, 'increase')"
                                            class="justify-self-end hover:text-gray-500">+</button>
                                </div>
                            </div>

                            <!-- Kanan bawah: shipping -->
                            <div class="col-span-2 flex justify-end mt-2">
                                <div class="w-120 border rounded-lg p-2 flex justify-between items-center relative"
                                     x-data="{ open: false }">
                                    <div class="cursor-pointer" @click="open = !open">
                                        <p class="font-medium" x-text="shippingMethod === 'ekonomi' ? 'Ekonomi' : (shippingMethod === 'prioritas' ? 'Prioritas' : 'Express')"></p>
                                        <p class="text-xs text-gray-500">
                                            <span x-show="shippingMethod === 'ekonomi'">Estimasi tiba 7-14 hari</span>
                                            <span x-show="shippingMethod === 'prioritas'">Estimasi tiba 3-5 hari</span>
                                            <span x-show="shippingMethod === 'express'">Estimasi tiba 1-2 hari</span>
                                        </p>
                                    </div>

                                    <div class="flex justify-between items-center gap-1 cursor-pointer" @click="open = !open">
                                        <p class="font-medium justify-self-end">
                                            Rp <span x-text="shippingPrice.toLocaleString('id-ID')"></span>
                                        </p>
                                        <svg class="w-5 h-5 text-gray-600"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>

                                    <!-- dropdown pilihan pengiriman -->
                                    <div x-show="open" x-cloak
                                         class="absolute right-0 top-full mt-2 w-56 bg-white border rounded-lg shadow-lg z-10">
                                        <button type="button"
                                                class="w-full text-left px-3 py-2 text-sm hover:bg-gray-100"
                                                @click="
                                                    shippingMethod = 'ekonomi';
                                                    shippingPrice = baseShipping;
                                                    open = false;
                                                ">
                                            Ekonomi - Rp {{ number_format($shipping) }}
                                        </button>
                                        <button type="button"
                                                class="w-full text-left px-3 py-2 text-sm hover:bg-gray-100"
                                                @click="
                                                    shippingMethod = 'prioritas';
                                                    shippingPrice = premiumShipping;
                                                    open = false;
                                                ">
                                            Prioritas - Rp {{ number_format($shipping + 8000) }}
                                        </button>
                                        <button type="button"
                                                class="w-full text-left px-3 py-2 text-sm hover:bg-gray-100"
                                                @click="
                                                    shippingMethod = 'express';
                                                    shippingPrice = expressShipping;
                                                    open = false;
                                                ">
                                            Express - Rp {{ number_format($shipping + 18000) }}
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

            </div>

            <!-- sebelah kanan -->
            <div class="space-y-6">

                <!-- Pembayaran -->
                <div class="rounded-xl p-6 bg-white flex flex-col gap-1">
                    <h2 class="font-bold">Metode Pembayaran</h2>
                    <hr class="border-t border-black my-4">
                    <div class="flex flex-col gap-y-0.1">
                        <div class="flex items-center justify-between p-3 w-full">
                            <label for="radio-1" class="text-sm font-semibold text-black select-none cursor-pointer">
                                BSI Virtual Account
                            </label>
                            <input
                                id="radio-1"
                                type="radio"
                                name="payment_method"
                                class="w-4 h-4 text-green-600 border-gray-400 focus:ring-green-500 cursor-pointer"
                                value="bsi_va">
                        </div>

                        <div class="flex items-center justify-between p-3 w-full mt-4">
                            <label for="radio-2" class="text-sm font-semibold text-black select-none cursor-pointer">
                                Gopay
                            </label>
                            <input
                                id="radio-2"
                                type="radio"
                                name="payment_method"
                                class="w-4 h-4 text-green-600 border-gray-400 focus:ring-green-500 cursor-pointer"
                                value="gopay"
                                checked>
                        </div>
                        <div class="flex items-center justify-between p-3 w-full mt-4">
                            <label for="radio-3" class="text-sm font-semibold text-black select-none cursor-pointer">
                                Dana
                            </label>
                            <input
                                id="radio-3"
                                type="radio"
                                name="payment_method"
                                class="w-4 h-4 text-green-600 border-gray-400 focus:ring-green-500 cursor-pointer"
                                value="dana">
                        </div>
                    </div>

                    <hr class="border-t border-black">
                    <h2 class="font-bold">Detail Transaksi</h2>
                    <div class="flex justify-between">
                        <p class="font-medium text-sm">Total Harga</p>
                        <p class="font-medium text-sm">Rp {{ number_format($totalPrice) }}</p>
                    </div>
                    <div class="flex justify-between">
                        <p class="font-medium text-sm">Total Ongkir</p>
                        <p class="font-medium text-sm">
                            Rp <span x-text="shippingPrice.toLocaleString('id-ID')"></span>
                        </p>
                    </div>
                    <hr class="border-t border-black my-4">
                    <div class="flex justify-between">
                        <p class="font-bold">Total Tagihan</p>
                        <p class="font-semibold">
                            Rp
                            <span
                                x-text="({{ $totalPrice }} + shippingPrice).toLocaleString('id-ID')">
                            </span>
                        </p>
                    </div>
                    
                    <!-- ✅ BUTTON BAYAR SEKARANG - AJAX SUBMIT -->
                    <button type="button"
                            @click="submitCheckout()"
                            :disabled="loading"
                            :class="loading ? 'opacity-50 cursor-not-allowed' : ''"
                            class="rounded-sm h-10 border border-grey font-bold bg-[#4caf50] hover:bg-white text-white hover:text-black transition-colors mt-4">
                        <span x-show="!loading">Bayar Sekarang</span>
                        <span x-show="loading" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
