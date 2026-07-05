<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Resmi Dinas Koperasi, UKM, Perdagangan dan Perindustrian Kabupaten Sumba Barat Daya. Portal informasi layanan publik, pendataan Koperasi, dan pembinaan UMKM secara digital.">
    <meta name="keywords" content="Diskop UKM SBD, Pemerintah Sumba Barat Daya, Koperasi Sumba, UMKM Sumba, Tambolaka">
    <meta name="author" content="Pemerintah Kabupaten Sumba Barat Daya">
    <title>@yield('title', 'Beranda') | Diskop UKM SBD</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased flex flex-col min-h-screen">
    
    <header class="bg-gov-blue text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <svg class="w-10 h-10 text-gov-gold group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                </svg>
                <div>
                    <h1 class="text-xl font-bold leading-tight tracking-wide">DISKOP UKM</h1>
                    <p class="text-xs text-blue-200 tracking-wider uppercase">Kab. Sumba Barat Daya</p>
                </div>
            </a>
            
            <nav class="hidden md:flex items-center space-x-8 font-semibold text-sm">
                <a href="{{ route('home') }}" class="hover:text-gov-gold transition-colors duration-200">Beranda</a>
                <a href="{{ route('peta') }}" class="hover:text-gov-gold transition-colors duration-200">Peta GIS UMKM</a>
                <a href="{{ route('pendaftaran') }}" class="hover:text-gov-gold transition-colors duration-200">Pendaftaran Mandiri</a>
                
                <a href="/admin" class="bg-gov-gold text-white px-5 py-2.5 rounded-md hover:bg-yellow-600 transition-colors shadow-sm inline-flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span>Login Pegawai</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300 py-12 border-t-4 border-gov-gold">
        <div class="container mx-auto px-4 text-center text-xs text-slate-500">
            Hak Cipta &copy; {{ date('Y') }} Pemerintah Kabupaten Sumba Barat Daya.
        </div>
    </footer>
</body>
</html>