<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Profil Saya | Sulthan Herbal</title>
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

        <!-- Profile Card -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
            
            <!-- Header dengan Icon User -->
            <div class="flex items-start gap-6 mb-8">
                <!-- User Icon (SVG) -->
                <div class="flex-shrink-0">
                    <svg class="w-20 h-20 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>

                <!-- User Data -->
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $user->name }}</h1>
                    
                    <div class="space-y-3 mt-4">
                        <!-- Username -->
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-gray-500">Username</p>
                                <p class="text-gray-700 font-medium">{{ $user->username ?? $user->name }}</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="text-gray-700 font-medium">{{ $user->email }}</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        @if($user->phone)
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <div>
                                    <p class="text-xs text-gray-500">Nomor Telepon</p>
                                    <p class="text-gray-700 font-medium">{{ $user->phone }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <hr class="my-6">

            <!-- ✅ Alamat Section (Dropdown seperti Order Detail) -->
            <div class="mt-6" x-data="{ 
                showAddresses: false, 
                selectedAddressId: {{ $addresses->where('is_default', true)->first()->id ?? 'null' }} 
            }">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Alamat Pengiriman</h2>

                @if($addresses->isEmpty())
                    <!-- Empty State -->
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <p class="text-gray-600 mb-4">Belum ada alamat tersimpan</p>
                        <button @click="showAddForm = true" 
                                x-data="{ showAddForm: false }"
                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                            Tambah Alamat
                        </button>
                    </div>
                @else
                    <!-- Selected Address Display (Dropdown Trigger) -->
                    <div @click="showAddresses = !showAddresses" 
                         class="border-2 border-green-500 rounded-lg p-4 cursor-pointer hover:bg-green-50 transition-colors">
                        
                        @php
                            $defaultAddress = $addresses->where('is_default', true)->first() ?? $addresses->first();
                        @endphp

                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <h3 class="font-semibold text-gray-800">{{ $defaultAddress->receiver_name }}</h3>
                                    <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">Default</span>
                                </div>
                                <p class="text-sm text-gray-600">{{ $defaultAddress->phone }}</p>
                                <p class="text-sm text-gray-700 mt-2">{{ $defaultAddress->address_text }}</p>
                                @if($defaultAddress->city)
                                    <p class="text-sm text-gray-600">{{ $defaultAddress->city }}, {{ $defaultAddress->postal_code }}</p>
                                @endif
                            </div>

                            <!-- Dropdown Icon -->
                            <svg class="w-5 h-5 text-gray-500 transition-transform" 
                                 :class="{ 'rotate-180': showAddresses }"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- ✅ Dropdown Address List (Popup) -->
                    <div x-show="showAddresses" 
                         x-transition
                         @click.away="showAddresses = false"
                         class="mt-2 bg-white border rounded-lg shadow-lg max-h-96 overflow-y-auto">
                        
                        @foreach($addresses as $address)
                            <div class="p-4 hover:bg-gray-50 transition-colors border-b last:border-b-0">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <h3 class="font-semibold text-gray-800">{{ $address->receiver_name }}</h3>
                                            @if($address->is_default)
                                                <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">Default</span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-600">{{ $address->phone }}</p>
                                        <p class="text-sm text-gray-700 mt-2">{{ $address->address_text }}</p>
                                        @if($address->city)
                                            <p class="text-sm text-gray-600">{{ $address->city }}, {{ $address->postal_code }}</p>
                                        @endif

                                        <!-- Action Buttons -->
                                        <div class="flex gap-3 mt-3">
                                            @if(!$address->is_default)
                                                <form action="{{ route('address.setDefault', $address->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="text-xs text-green-600 hover:text-green-700 font-semibold">
                                                        ✓ Set sebagai Default
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form action="{{ route('address.destroy', $address->id) }}" 
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-xs text-red-600 hover:text-red-700 font-semibold">
                                                    ✕ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                @endif

                <!-- Add Address Button -->
                <div x-data="{ showAddForm: false }" class="mt-4">
                    <button @click="showAddForm = !showAddForm" 
                            class="w-full border-2 border-dashed border-green-600 text-green-600 rounded-lg py-3 hover:bg-green-50 transition-colors font-semibold">
                        + Tambah Alamat Baru
                    </button>

                    <!-- ✅ Add Address Form (Popup Modal) -->
                    <div x-show="showAddForm" 
                         x-transition
                         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                         @click.self="showAddForm = false">
                        
                        <div class="bg-white rounded-xl p-6 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-2xl font-bold text-gray-800">Tambah Alamat Baru</h3>
                                <button @click="showAddForm = false" class="text-gray-500 hover:text-gray-700">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <form action="{{ route('address.store') }}" method="POST">
                                @csrf
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-2">Nama Penerima <span class="text-red-500">*</span></label>
                                        <input type="text" name="receiver_name" required
                                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-2">Nomor Telepon <span class="text-red-500">*</span></label>
                                        <input type="text" name="phone" required
                                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <label class="block text-sm font-medium mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <textarea name="address_text" rows="3" required
                                              class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500"></textarea>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-2">Kota</label>
                                        <input type="text" name="city"
                                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-2">Kode Pos</label>
                                        <input type="text" name="postal_code"
                                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                                    </div>
                                </div>

                                <div class="flex gap-3 mt-6">
                                    <button type="button" @click="showAddForm = false"
                                            class="flex-1 border rounded-lg py-2 hover:bg-gray-100">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="flex-1 bg-green-600 text-white rounded-lg py-2 hover:bg-green-700">
                                        Simpan Alamat
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <a href="{{ route('profile.edit') }}" 
               class="flex-1 bg-green-600 text-white text-center font-semibold py-3 rounded-lg hover:bg-green-700 transition-colors">
                Edit Profil
            </a>
            
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" 
                        class="w-full bg-red-600 text-white font-semibold py-3 rounded-lg hover:bg-red-700 transition-colors">
                    Logout
                </button>
            </form>
        </div>

    </div>

</body>
</html>
