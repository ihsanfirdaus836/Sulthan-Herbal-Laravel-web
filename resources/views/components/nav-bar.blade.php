<nav class="" style="background-color: #344E41">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            
            <!-- Logo -->
            <div class="md:flex md:items-center justify-between md:gap-12">
                <a class="block" style="color: white" href="{{ route('home') }}">
                    <span class="sr-only">Home</span>
                    <img src="{{ asset('storage/images/sulthanherbal.jpeg') }}" class="w-10 h-10 rounded-full object-cover" alt="Sulthan Herbal Logo">
                </a>
                <h2 class="font-bold text-white">Sulthan Herbal</h2>
            </div>

            <!-- Middle Menu (Search + Navigation) -->
            <div class="hidden md:block">
                <nav aria-label="Global">
                    <ul class="flex items-center gap-6 text-sm">
                        
                        <!-- Search Form (Only for Users/Guests, NOT for Admin) -->
                        @if(!auth()->check() || !auth()->user()->is_admin)
                            <li class="flex-1"> 
                                <form action="{{ route('home') }}" method="GET" class="w-[400px]">  
                                    <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only">Search</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                                            </svg>
                                        </div>
                                        <input type="text" 
                                               name="search" 
                                               id="search"
                                               value="{{ request('search') }}"
                                               placeholder="Cari produk..."
                                               class="block w-full p-3 ps-10 bg-gray-200 border border-gray-300 text-gray-800 text-sm rounded-md focus:ring-green-500 focus:border-green-500 shadow-sm" />
                                        <button type="submit" 
                                                class="absolute end-1.5 bottom-1.5 text-white bg-[#4caf50] hover:bg-[#84dd63] box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">
                                            Search
                                        </button>
                                    </div>
                                </form>
                            </li>
                        @endif

                        <!-- About Us -->
                        <li>
                            <a class="text-white transition hover:text-gray-300" href="{{ route('about') }}">About Us</a>
                        </li>

                        <!-- Menu Berbeda untuk Admin vs User -->
                        @auth
                            @if(auth()->user()->is_admin)
                                {{-- ADMIN MENU --}}
                                <li>
                                    <a class="text-white transition hover:text-gray-300" href="{{ route('admin.orders.index') }}">Pesanan</a>
                                </li>
                                <li>
                                    <a class="text-white transition hover:text-gray-300" href="{{ route('admin.products.index') }}">Stok</a>
                                </li>
                            @else
                                {{-- USER MENU --}}
                                <li>
                                    <a class="text-white transition hover:text-gray-300" href="{{ route('orders.index') }}">Pesanan</a>
                                </li>
                                <li>
                                    <a href="{{ route('cart.index') }}" class="text-white transition hover:text-gray-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                            <path d="M2.25 2.25a.75.75 0 0 0 0 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 0 0-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 0 0 0-1.5H5.378A2.25 2.25 0 0 1 7.5 15h11.218a.75.75 0 0 0 .674-.421 60.358 60.358 0 0 0 2.96-7.228.75.75 0 0 0-.525-.965A60.864 60.864 0 0 0 5.68 4.509l-.232-.867A1.875 1.875 0 0 0 3.636 2.25H2.25ZM3.75 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM16.5 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z" />
                                        </svg>
                                    </a>
                                </li>
                            @endif
                        @else
                            {{-- GUEST MENU (hanya About + Search) --}}
                        @endauth

                    </ul>
                </nav>
            </div>

            <!-- Right Side (User Info / Login) -->
            
            @auth
    <div class="flex items-center gap-2">
        <!-- Clickable Avatar & Name → ke Profile -->
        <a href="{{ route('profile.show') }}" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
            <div class="w-8 h-8 rounded-full bg-green-600 flex items-center justify-center flex-shrink-0">
                <span class="text-white text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </span>
            </div>

            <span class="font-medium text-white">
                {{ auth()->user()->name }}
            </span>
        </a>
    </div>
@endauth



            @guest
                <div class="flex items-center gap-4">
                    <div class="sm:flex sm:gap-4">
                        <a class="rounded-md bg-teal-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-teal-700 transition-colors" 
                           href="{{ route('login') }}">
                            Login
                        </a>

                        <div class="hidden sm:flex">
                            <a class="rounded-md bg-gray-100 px-5 py-2.5 text-sm font-medium text-teal-600 hover:bg-gray-200 transition-colors" 
                               href="{{ route('signup') }}">
                                Register
                            </a>
                        </div>
                    </div>

                    <div class="block md:hidden">
                        <button class="rounded-sm bg-gray-100 p-2 text-gray-600 transition hover:text-gray-600/75">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endguest
            
        </div>
    </div>
</nav>
