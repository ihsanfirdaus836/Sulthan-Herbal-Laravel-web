<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reset Password | Sulthan Herbal</title>
    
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
                    <h1 class="text-4xl font-bold text-[#344e41] mb-2">Reset Password</h1>
                    <p class="text-gray-600">Masukkan password baru Anda</p>
                </div>

                <!-- Flash Messages -->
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
                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#344e41] mb-2">
                            Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', request()->email) }}"
                               required
                               class="w-full px-4 py-3 border-2 bg-white border-gray-300 rounded-lg focus:border-[#4caf50] focus:ring-2 focus:ring-[#4caf50] focus:ring-opacity-20 transition-colors">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#344e41] mb-2">
                            Password Baru
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               placeholder="••••••••"
                               required
                               class="w-full px-4 py-3 border-2 bg-white border-gray-300 rounded-lg focus:border-[#4caf50] focus:ring-2 focus:ring-[#4caf50] focus:ring-opacity-20 transition-colors">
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

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-[#4caf50] text-white font-semibold py-3 px-4 rounded-lg hover:bg-[#3d8b40] focus:outline-none focus:ring-4 focus:ring-[#4caf50] focus:ring-opacity-30 transition-all duration-200 transform hover:scale-[1.02]">
                        Reset Password
                    </button>
                </form>

            </div>
        </div>

        <!-- RIGHT SIDE: DECORATIVE -->
        <div class="hidden lg:flex lg:w-1/2 bg-[#588157] items-center justify-center relative overflow-hidden">
            <!-- Same as forgot password page -->
        </div>

    </div>

</body>
</html>
