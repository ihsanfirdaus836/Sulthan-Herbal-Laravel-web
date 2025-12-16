<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <title>Keranjang | Sulthan Herbal</title>
</head>
<body class="bg-[#dad7cd]">
    <x-navbar></x-navbar>
    
    <div class="container mx-auto px-4 py-6">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6"
         x-data="cartPage()">

        <!-- ===================== KIRI ===================== -->
        <div class="lg:col-span-2 space-y-6">

            <!-- PILIH SEMUA & HAPUS -->
            <div class="rounded-xl p-5 bg-white flex justify-between items-center">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox"
                        x-model="selectAll"
                        @change="toggleSelectAll()"
                        class="w-5 h-5 rounded text-green-600 focus:ring-green-500">
                    <h2 class="font-semibold">Pilih Semua</h2>
                </label>

                <button type="button"
                    @click="deleteSelected()"
                    class="rounded-sm h-8 text-black hover:text-red-600 font-semibold">
                    Hapus
                </button>
            </div>

            <!-- LIST PRODUK -->
            @forelse ($cart->items as $item)
                <div class="p-5 bg-white rounded-xl space-y-3 item-container"
                     data-item-id="{{ $item->id }}">

                    <!-- PRODUK + CHECKBOX -->
                    <div class="grid grid-cols-2 gap-4">

                        <!-- Kiri -->
                        <div class="flex items-start gap-4">
                            <input type="checkbox"
                                   class="item-checkbox w-5 h-5 rounded border-gray-400 text-green-600 focus:ring-green-500"
                                   data-id="{{ $item->id }}"
                                   @change="recalculateTotal()">

                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                 class="rounded-xl shadow-md w-24 h-24 object-cover">

                            <div class="flex flex-col gap-1">
                                <h2 class="font-semibold">{{ $item->product->title}}</h2>
                                <p class="text-xs text-gray-500">
                                    Ukuran: {{ $item->product->size ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <!-- Harga + Qty -->
                        <div class="flex flex-col items-end">

                            <h2 class="font-semibold">
                                Rp <span class="item-price" data-price="{{ $item->price }}" data-id="{{ $item->id }}">
                                    {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </h2>

                            <div class="flex items-center gap-2 mt-2">

                                <!-- DELETE ICON -->
                                <button type="button"
                                        @click="deleteItem({{ $item->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 hover:text-red-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>

                                </button>

                                <!-- QTY -->
                                <div class="grid grid-cols-3 border rounded-lg w-24 h-8 items-center text-sm">
                                    <button type="button"
                                            class="hover:text-gray-500 cursor-pointer"
                                            @click="changeQty({{ $item->id }}, 'decrease')">−</button>

                                    <p class="text-center item-qty" data-id="{{ $item->id }}">{{ $item->qty }}</p>

                                    <button type="button"
                                            class="hover:text-gray-500 cursor-pointer"
                                            @click="changeQty({{ $item->id }}, 'increase')">+</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
            <div class="text-center p-10 text-gray-500">
                <img src="{{ asset('storage/images/otan.png') }}" class="mx-auto w-40 opacity-70 mb-4">
                <h2 class="text-xl font-semibold mb-2">Keranjangmu masih kosong</h2>
                <p class="mb-4">Ayo mulai belanja dan isi keranjangmu!</p>
                <a href="/" class="px-5 py-3 bg-green-600 text-white rounded-lg">
                    Mulai Belanja
                </a>
            </div>
                
            @endforelse

        </div>

        <!-- ===================== KANAN ===================== -->
        <div class="space-y-6">

            <!-- TOTAL -->
            <div class="rounded-xl p-6 bg-white">
                <h2 class="font-bold">Total Pembelian</h2>
                <hr class="border-black my-4">

                <div class="flex justify-between">
                    <span>Total Harga</span>
                    <p class="font-semibold">
                        Rp <span id="total-price">0</span>
                    </p>
                </div>

                <form action="{{ route('checkout.index') }}" method="GET" id="checkout-form">
                    <input type="hidden" name="items" id="checkout-items">
                    
                    <button type="submit" 
                            @click.prevent="proceedToCheckout()"
                            class="mt-6 rounded-sm h-10 w-full border bg-green-600 text-white font-bold hover:bg-white hover:text-black">
                        Bayar Sekarang
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>

<script>
    function cartPage() {
        return {
            selectAll: false,

            init() {
                this.recalculateTotal();
            },

            toggleSelectAll() {
                const checkboxes = document.querySelectorAll('.item-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = this.selectAll;
                });
                this.recalculateTotal();
            },

            getSelectedIds() {
                return [...document.querySelectorAll('.item-checkbox')]
                    .filter(cb => cb.checked)
                    .map(cb => cb.getAttribute('data-id'));
            },

            recalculateTotal() {
                const selectedIds = this.getSelectedIds();
                let total = 0;

                selectedIds.forEach(id => {
                    const qtyEl = document.querySelector(`.item-qty[data-id="${id}"]`);
                    const priceEl = document.querySelector(`.item-price[data-id="${id}"]`);

                    if (qtyEl && priceEl) {
                        const qty = parseInt(qtyEl.textContent.trim(), 10) || 0;
                        const price = parseInt(priceEl.getAttribute('data-price'), 10) || 0;
                        total += qty * price;
                    }
                });

                document.getElementById('total-price').textContent = total.toLocaleString('id-ID');
            },

            proceedToCheckout() {
                const selectedIds = this.getSelectedIds();
                
                if (selectedIds.length === 0) {
                    alert('Silakan pilih minimal 1 item untuk checkout.');
                    return;
                }

                // Set item IDs ke hidden input
                document.getElementById('checkout-items').value = JSON.stringify(selectedIds);
                
                // Submit form
                document.getElementById('checkout-form').submit();
            },

            async deleteItem(id) {
                if (!confirm('Hapus item ini dari keranjang?')) return;

                try {
                    const url = '{{ route("cart.destroy", ":id") }}'.replace(':id', id);
                    console.log('Delete URL:', url);

                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                    });

                    const data = await res.json();

                    if (res.ok) {
                        const container = document.querySelector(`.item-container[data-item-id="${id}"]`);
                        if (container) {
                            container.remove();
                        }
                        this.recalculateTotal();
                        
                        if (document.querySelectorAll('.item-container').length === 0) {
                            location.reload();
                        }
                    } else {
                        console.error('Error response:', data);
                        alert('Gagal menghapus item: ' + (data.message || 'Unknown error'));
                    }
                } catch (e) {
                    console.error('Error:', e);
                    alert('Terjadi kesalahan saat menghapus item.');
                }
            },

            async deleteSelected() {
                const ids = this.getSelectedIds();
                if (ids.length === 0) {
                    alert('Tidak ada item yang dipilih.');
                    return;
                }
                if (!confirm('Hapus semua item yang dipilih?')) return;

                try {
                    const url = '{{ route("cart.bulkDelete") }}';
                    console.log('Bulk delete URL:', url);
                    console.log('Selected IDs:', ids);

                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ items: ids }),
                    });

                    if (res.ok) {
                        ids.forEach(id => {
                            const container = document.querySelector(`.item-container[data-item-id="${id}"]`);
                            if (container) {
                                container.remove();
                            }
                        });
                        this.recalculateTotal();
                        
                        if (document.querySelectorAll('.item-container').length === 0) {
                            location.reload();
                        }
                    } else {
                        const data = await res.json();
                        console.error('Error response:', data);
                        alert('Gagal menghapus item terpilih.');
                    }
                } catch (e) {
                    console.error('Error:', e);
                    alert('Terjadi kesalahan saat menghapus item.');
                }
            },

            async changeQty(id, action) {
                console.log('=== Change Qty Start ===');
                console.log('Item ID:', id);
                console.log('Action:', action);
                
                try {
                    const url = '{{ route("cart.update", ":id") }}'.replace(':id', id);
                    console.log('URL:', url);
                    
                    const res = await fetch(url, {
                        method: 'POST', // ✅ Route support POST saja
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ 
                            action: action  // ✅ Hapus _method: 'PATCH'
                        }),
                    });

                    console.log('Response status:', res.status);
                    console.log('Response OK:', res.ok);

                    const data = await res.json();
                    console.log('Response data:', data);

                    if (res.ok && data.success) {
                        const qtyEl = document.querySelector(`.item-qty[data-id="${id}"]`);
                        
                        if (qtyEl) {
                            if (data.qty && data.qty > 0) {
                                qtyEl.textContent = data.qty;
                                console.log('Updated qty to:', data.qty);
                            } else {
                                const container = document.querySelector(`.item-container[data-item-id="${id}"]`);
                                if (container) {
                                    container.remove();
                                    console.log('Item removed from DOM');
                                }
                            }

                            this.recalculateTotal();
                        }
                    } else {
                        console.error('Server error:', data);
                        alert('Gagal mengubah jumlah: ' + (data.message || data.error || 'Unknown error'));
                    }
                } catch (e) {
                    console.error('Fetch error:', e);
                    alert('Terjadi kesalahan saat mengubah jumlah: ' + e.message);
                }
                
                console.log('=== Change Qty End ===');
            }
        }
    }
</script>

</body>
</html>
