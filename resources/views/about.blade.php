<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | Sulthan Herbal</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-[#f8f9fa] to-[#e9ecef] min-h-screen">

    <!-- Navigation -->
    <x-navbar></x-navbar>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-[#588157] via-[#3a5a40] to-[#344e41] text-white py-24 overflow-hidden">
        
        <!-- Decorative Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="leaf-pattern" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse">
                        <path d="M50 10 Q30 30, 50 50 Q70 30, 50 10" fill="white" opacity="0.5"/>
                        <path d="M50 50 Q30 70, 50 90 Q70 70, 50 50" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#leaf-pattern)" />
            </svg>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-6 py-2 rounded-full mb-6">
                    <span class="text-2xl">🌿</span>
                    <span class="text-sm font-semibold tracking-wide">Tentang Kami</span>
                </div>
                
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    Sulthan Herbal
                </h1>
                
                <p class="text-xl md:text-2xl text-white/90 max-w-2xl mx-auto leading-relaxed">
                    Solusi Kesehatan Alami dari Alam untuk Indonesia Sehat
                </p>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-16 fill-[#f8f9fa]">
                <path d="M0,0 C150,100 350,0 600,50 C850,100 1050,0 1200,50 L1200,120 L0,120 Z"></path>
            </svg>
        </div>
    </section>

    <!-- Story Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto">
                
                <!-- Timeline Header -->
                <div class="text-center mb-16">
                    <span class="inline-block bg-[#a3b18a] text-white text-sm font-semibold px-4 py-2 rounded-full mb-4">
                        Perjalanan Kami
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-[#344e41] mb-4">
                        Berawal dari Kepedulian
                    </h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-[#4caf50] to-[#588157] mx-auto rounded-full"></div>
                </div>

                <!-- Story Content -->
                <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                    
                    <!-- Image -->
                    <div class="relative group">
                        <div class="absolute -inset-4 bg-gradient-to-r from-[#4caf50] to-[#588157] rounded-2xl opacity-20 group-hover:opacity-30 transition-opacity blur-xl"></div>
                        <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden border-4 border-white">
                            <img src="{{ asset('storage/images/sulthanherbal.jpeg') }}" 
                                 alt="Sulthan Herbal" 
                                 class="w-full h-96 object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <p class="text-sm font-semibold">📍 Sejak 2020</p>
                                <p class="text-2xl font-bold mt-1">Sulthan Herbal</p>
                            </div>
                        </div>
                    </div>

                    <!-- Story Text -->
                    <div class="space-y-6">
                        <div class="bg-gradient-to-br from-[#f1f8f4] to-white p-8 rounded-2xl border-l-4 border-[#4caf50] shadow-lg">
                            <div class="flex items-start gap-4 mb-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-[#4caf50] rounded-full flex items-center justify-center text-white text-xl font-bold">
                                    2020
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-[#344e41] mb-2">Awal Mula</h3>
                                    <p class="text-gray-700 leading-relaxed">
                                        Ditengah pandemi COVID-19 yang melanda dunia, <strong>Ibu Susiwiwati, S.E.</strong> melihat 
                                        kebutuhan masyarakat akan suplemen kesehatan alami yang semakin meningkat drastis.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                            <p class="text-gray-700 leading-relaxed mb-4">
                                Berangkat dari kepedulian mendalam terhadap kesehatan masyarakat Indonesia, 
                                <strong class="text-[#4caf50]">Sulthan Herbal</strong> didirikan dengan misi untuk 
                                menyediakan produk herbal berkualitas tinggi yang terjangkau dan mudah diakses.
                            </p>
                            <p class="text-gray-700 leading-relaxed">
                                Dengan latar belakang pendidikan ekonomi yang kuat, Ibu Susiwiwati mengkombinasikan 
                                pengetahuan bisnis dengan kearifan lokal dalam pengobatan herbal tradisional Indonesia.
                            </p>
                        </div>

                        <div class="flex items-center gap-4 bg-[#344e41] text-white p-6 rounded-2xl">
                            <span class="text-4xl">💡</span>
                            <p class="font-semibold italic">
                                "Kesehatan adalah investasi terbaik, dan alam telah menyediakan solusinya"
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-gradient-to-br from-[#f8f9fa] to-white">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto">
                
                <div class="text-center mb-16">
                    <span class="inline-block bg-[#588157] text-white text-sm font-semibold px-4 py-2 rounded-full mb-4">
                        Nilai-Nilai Kami
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-[#344e41] mb-4">
                        Komitmen Kami untuk Anda
                    </h2>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    
                    <!-- Value 1 -->
                    <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border-t-4 border-[#4caf50]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#4caf50] to-[#3a8b40] rounded-2xl flex items-center justify-center text-white text-3xl mb-6 group-hover:scale-110 transition-transform">
                            🌱
                        </div>
                        <h3 class="text-2xl font-bold text-[#344e41] mb-4">100% Alami</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Semua produk kami dibuat dari bahan herbal pilihan tanpa bahan kimia berbahaya, 
                            menjaga keaslian dan khasiat alami.
                        </p>
                    </div>

                    <!-- Value 2 -->
                    <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border-t-4 border-[#588157]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#588157] to-[#3a5a40] rounded-2xl flex items-center justify-center text-white text-3xl mb-6 group-hover:scale-110 transition-transform">
                            ✅
                        </div>
                        <h3 class="text-2xl font-bold text-[#344e41] mb-4">Kualitas Terjamin</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Setiap produk telah tersertifikasi BPOM dan Halal, serta melalui kontrol kualitas ketat 
                            untuk keamanan konsumen.
                        </p>
                    </div>

                    <!-- Value 3 -->
                    <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border-t-4 border-[#a3b18a]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#a3b18a] to-[#588157] rounded-2xl flex items-center justify-center text-white text-3xl mb-6 group-hover:scale-110 transition-transform">
                            ❤️
                        </div>
                        <h3 class="text-2xl font-bold text-[#344e41] mb-4">Peduli Kesehatan</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Kami tidak hanya menjual produk, tetapi juga berkomitmen mendampingi perjalanan 
                            kesehatan Anda dengan edukasi dan pelayanan terbaik.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-br from-[#588157] to-[#344e41] text-white relative overflow-hidden">
        
        <!-- Background Decoration -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-10 right-10 text-9xl">🌿</div>
            <div class="absolute bottom-10 left-10 text-9xl">🍃</div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-6xl mx-auto">
                
                <div class="text-center mb-12">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">
                        Pencapaian Kami
                    </h2>
                    <p class="text-xl text-white/90">
                        Dalam 5 tahun perjalanan, kami terus berkembang bersama kepercayaan Anda
                    </p>
                </div>

                <div class="grid md:grid-cols-4 gap-8">
                    
                    <div class="text-center">
                        <div class="text-5xl md:text-6xl font-bold mb-2">5+</div>
                        <p class="text-white/80 text-lg">Tahun Berpengalaman</p>
                    </div>

                    <div class="text-center">
                        <div class="text-5xl md:text-6xl font-bold mb-2">10K+</div>
                        <p class="text-white/80 text-lg">Pelanggan Setia</p>
                    </div>

                    <div class="text-center">
                        <div class="text-5xl md:text-6xl font-bold mb-2">50+</div>
                        <p class="text-white/80 text-lg">Varian Produk</p>
                    </div>

                    <div class="text-center">
                        <div class="text-5xl md:text-6xl font-bold mb-2">100%</div>
                        <p class="text-white/80 text-lg">Kepuasan Konsumen</p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto">
                
                <div class="grid md:grid-cols-2 gap-12">
                    
                    <!-- Vision -->
                    <div class="bg-gradient-to-br from-[#f1f8f4] to-white p-10 rounded-2xl shadow-xl border-l-4 border-[#4caf50]">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-14 h-14 bg-[#4caf50] rounded-full flex items-center justify-center text-white text-2xl">
                                👁️
                            </div>
                            <h3 class="text-3xl font-bold text-[#344e41]">Visi Kami</h3>
                        </div>
                        <p class="text-gray-700 text-lg leading-relaxed">
                            Menjadi perusahaan herbal terdepan di Indonesia yang dipercaya masyarakat 
                            sebagai solusi kesehatan alami yang aman, efektif, dan terjangkau untuk semua kalangan.
                        </p>
                    </div>

                    <!-- Mission -->
                    <div class="bg-gradient-to-br from-white to-[#f1f8f4] p-10 rounded-2xl shadow-xl border-l-4 border-[#588157]">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-14 h-14 bg-[#588157] rounded-full flex items-center justify-center text-white text-2xl">
                                🎯
                            </div>
                            <h3 class="text-3xl font-bold text-[#344e41]">Misi Kami</h3>
                        </div>
                        <ul class="space-y-3 text-gray-700 text-lg">
                            <li class="flex items-start gap-3">
                                <span class="text-[#4caf50] text-xl flex-shrink-0">✓</span>
                                <span>Menyediakan produk herbal berkualitas tinggi dan bersertifikat</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-[#4caf50] text-xl flex-shrink-0">✓</span>
                                <span>Mengedukasi masyarakat tentang manfaat pengobatan herbal</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-[#4caf50] text-xl flex-shrink-0">✓</span>
                                <span>Memberikan pelayanan terbaik dengan harga terjangkau</span>
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-[#4caf50] to-[#588157] text-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Mulai Hidup Sehat Bersama Kami
                </h2>
                <p class="text-xl mb-8 text-white/90">
                    Jelajahi berbagai produk herbal pilihan yang telah dipercaya ribuan pelanggan
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('home') }}" 
                       class="inline-block bg-white text-[#4caf50] font-semibold px-8 py-4 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                        🛒 Lihat Produk Kami
                    </a>
                    <a href="{{ route('home') }}#contact" 
                       class="inline-block bg-transparent border-2 border-white text-white font-semibold px-8 py-4 rounded-full hover:bg-white hover:text-[#4caf50] transition-all duration-300">
                        📞 Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    


</body>
</html>
