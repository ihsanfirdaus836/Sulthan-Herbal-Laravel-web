<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign Up | Sulthan Herbal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />
    
    @vite('resources/css/app.css')
</head>
<body class="bg-[#dad7cd] min-h-screen">

    <div class="min-h-screen flex">
        
        <!-- ========== LEFT SIDE: FORM SIGNUP ========== -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">

                <!-- Logo/Brand -->
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-[#344e41] mb-2">Sulthan Herbal</h1>
                    <p class="text-gray-600">Buat akun baru Anda</p>
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg" role="alert">
                        <p class="font-semibold">{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                        <p class="font-semibold">{{ session('error') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                        <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Signup Form -->
                <form method="POST" action="{{ route('signup.store') }}" class="space-y-6">
                    @csrf

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-semibold text-[#344e41] mb-2">
                            Username
                        </label>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}"
                               placeholder="Pilih username unik"
                               required
                               class="w-full px-4 py-3 border-2 bg-white border-gray-300 rounded-lg focus:border-[#4caf50] focus:ring-2 focus:ring-[#4caf50] focus:ring-opacity-20 transition-colors @error('username') border-red-500 @enderror">
                        @error('username')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#344e41] mb-2">
                            Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="nama@example.com"
                               required
                               class="w-full px-4 py-3 border-2 bg-white border-gray-300 rounded-lg focus:border-[#4caf50] focus:ring-2 focus:ring-[#4caf50] focus:ring-opacity-20 transition-colors @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#344e41] mb-2">
                            Password
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               placeholder="••••••••"
                               required
                               class="w-full px-4 py-3 border-2 bg-white border-gray-300 rounded-lg focus:border-[#4caf50] focus:ring-2 focus:ring-[#4caf50] focus:ring-opacity-20 transition-colors @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-[#344e41] mb-2">
                            Konfirmasi Password
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               placeholder="••••••••"
                               required
                               class="w-full px-4 py-3 border-2 bg-white border-gray-300 rounded-lg focus:border-[#4caf50] focus:ring-2 focus:ring-[#4caf50] focus:ring-opacity-20 transition-colors">
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" 
                                   name="terms" 
                                   required
                                   class="w-4 h-4 text-[#4caf50] border-gray-300 rounded focus:ring-[#4caf50]">
                            <span class="ml-2 text-sm text-gray-700">
                                Saya setuju dengan 
                                <a href="#" class="text-[#4caf50] hover:text-[#3d8b40] font-semibold">
                                    Syarat & Ketentuan
                                </a>
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-[#4caf50] text-white font-semibold py-3 px-4 rounded-lg hover:bg-[#3d8b40] focus:outline-none focus:ring-4 focus:ring-[#4caf50] focus:ring-opacity-30 transition-all duration-200 transform hover:scale-[1.02]">
                        Daftar Sekarang
                    </button>

                    <!-- Login Link -->
                    <p class="text-center text-sm text-gray-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-[#4caf50] hover:text-[#3d8b40] font-semibold">
                            Masuk di sini
                        </a>
                    </p>
                </form>

            </div>
        </div>

        <!-- ========== RIGHT SIDE: DECORATIVE ========== -->
        <div class="hidden lg:flex lg:w-1/2 bg-[#588157] items-center justify-center relative overflow-hidden">
            
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grid)" />
                </svg>
            </div>

            <!-- Content -->
            <div class="relative z-10 text-center px-12">
                
                <!-- Decorative Branch Image -->
                <div class="mb-8 flex justify-center">
                    <img src="{{ asset('storage/images/sulthanherbal.jpeg') }}" class="w-35 h-35 rounded-full object-cover" alt="Sulthan Herbal Logo">
                </div>

                <!-- Text Content -->
                <h2 class="text-4xl font-bold text-white mb-4">
                    Bergabunglah Dengan Kami!
                </h2>
                <p class="text-white text-lg opacity-90 mb-8">
                    Dapatkan akses ke produk herbal terbaik
                </p>

                <!-- Feature List -->
                <div class="space-y-4 text-left max-w-sm mx-auto">
                    <div class="flex items-center gap-3 text-white">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-sm">100% Produk Herbal Alami</span>
                    </div>
                    <div class="flex items-center gap-3 text-white">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-sm">Kualitas Terjamin & Bersertifikat</span>
                    </div>
                    <div class="flex items-center gap-3 text-white">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-sm">Pengiriman Cepat ke Seluruh Indonesia</span>
                    </div>
                </div>

                <!-- Decorative Elements -->
                <div class="absolute top-10 right-10 w-32 h-32 bg-white opacity-5 rounded-full"></div>
                <div class="absolute bottom-10 left-10 w-24 h-24 bg-white opacity-5 rounded-full"></div>
            </div>

        </div>

    </div>

</body>
</html>
