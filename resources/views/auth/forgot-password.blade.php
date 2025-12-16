<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lupa Password | Sulthan Herbal</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />
    
    @vite('resources/css/app.css')
</head>
<body class="bg-[#dad7cd] min-h-screen">

    <div class="min-h-screen flex">
        
        <!-- LEFT SIDE: FORM -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">

                <!-- Logo/Brand -->
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-[#344e41] mb-2">Lupa Password?</h1>
                    <p class="text-gray-600">Masukkan email Anda untuk reset password</p>
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg">
                        <p class="font-semibold">{{ session('success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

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
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-[#4caf50] text-white font-semibold py-3 px-4 rounded-lg hover:bg-[#3d8b40] focus:outline-none focus:ring-4 focus:ring-[#4caf50] focus:ring-opacity-30 transition-all duration-200 transform hover:scale-[1.02]">
                        Kirim Link Reset Password
                    </button>

                    <!-- Back to Login -->
                    <p class="text-center text-sm text-gray-600">
                        Ingat password Anda? 
                        <a href="{{ route('login') }}" class="text-[#4caf50] hover:text-[#3d8b40] font-semibold">
                            Kembali ke login
                        </a>
                    </p>
                </form>

            </div>
        </div>

        <!-- RIGHT SIDE: DECORATIVE (sama seperti login) -->
        <div class="hidden lg:flex lg:w-1/2 bg-[#588157] items-center justify-center relative overflow-hidden">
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

            <div class="relative z-10 text-center px-12">
                <div class="mb-8 flex justify-center">
                    <img src="{{ asset('storage/images/sulthanherbal.jpeg') }}" class="w-35 h-35 rounded-full object-cover" alt="Logo">
                </div>

                <h2 class="text-4xl font-bold text-white mb-4">
                    Reset Password Anda
                </h2>
                <p class="text-white text-lg opacity-90">
                    Kami akan mengirimkan link reset password ke email Anda
                </p>
            </div>
        </div>

    </div>

</body>
</html>
