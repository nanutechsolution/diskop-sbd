@extends('layouts.public')

@section('title', 'Portal Resmi Terpadu')

@section('content')
<section class="bg-gradient-to-b from-gov-blue to-[#0f2152] text-white py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="absolute right-0 top-0 h-full w-1/2 transform translate-x-1/3" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon points="50,0 100,0 50,100 0,100"></polygon></svg>
    </div>
    
    <div class="container mx-auto px-4 text-center relative z-10">
        <span class="inline-block py-1 px-3 rounded-full bg-blue-800 text-blue-200 text-xs font-bold tracking-widest uppercase mb-6 border border-blue-700">Sistem Informasi Eksekutif Daerah</span>
        <h2 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight tracking-tight">Mewujudkan Ekonomi Kerakyatan<br><span class="text-gov-gold">Sumba Barat Daya</span> yang Mandiri</h2>
        <p class="text-lg md:text-xl text-blue-100 max-w-3xl mx-auto mb-12 leading-relaxed">Pusat data terintegrasi untuk pembinaan, pendataan, dan pengawasan Koperasi serta Usaha Kecil Menengah secara transparan dan akuntabel di Kabupaten Sumba Barat Daya.</p>
        
        <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
            <a href="#statistik" class="bg-gov-gold text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-yellow-600 transition-all shadow-lg hover:shadow-xl w-full sm:w-auto">Lihat Data Statistik</a>
            <a href="/admin" class="bg-transparent border border-blue-400 text-blue-100 px-8 py-4 rounded-lg font-bold text-lg hover:bg-blue-800 transition-all w-full sm:w-auto">Masuk Sistem (Pegawai)</a>
        </div>
    </div>
</section>

<section id="statistik" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h3 class="text-3xl font-extrabold text-slate-800 mb-4">Statistik Makro Daerah</h3>
            <div class="w-16 h-1.5 bg-gov-gold mx-auto rounded-full"></div>
            <p class="text-slate-500 mt-6 max-w-2xl mx-auto">Visualisasi pergerakan aktivitas ekonomi secara real-time yang tersinkronisasi langsung dengan sistem pendataan lapangan Dinas Koperasi dan UKM.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="bg-blue-50/50 p-8 rounded-2xl text-center shadow-sm border border-blue-100 hover:-translate-y-1 hover:shadow-md transition duration-300">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-gov-blue rounded-full mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="text-6xl font-black text-gov-blue mb-2">{{ number_format($stats['cooperatives']) }}</div>
                <div class="text-lg font-bold text-slate-700 uppercase tracking-wide">Koperasi Aktif</div>
            </div>
            
            <div class="bg-amber-50/50 p-8 rounded-2xl text-center shadow-sm border border-amber-100 hover:-translate-y-1 hover:shadow-md transition duration-300">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-amber-100 text-gov-gold rounded-full mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <div class="text-6xl font-black text-gov-gold mb-2">{{ number_format($stats['smes']) }}</div>
                <div class="text-lg font-bold text-slate-700 uppercase tracking-wide">UMKM Terbina</div>
            </div>
            
            <div class="bg-emerald-50/50 p-8 rounded-2xl text-center shadow-sm border border-emerald-100 hover:-translate-y-1 hover:shadow-md transition duration-300">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <div class="text-6xl font-black text-emerald-600 mb-2">{{ number_format($stats['sectors']) }}</div>
                <div class="text-lg font-bold text-slate-700 uppercase tracking-wide">Sektor Usaha</div>
            </div>
        </div>
    </div>
</section>

<section id="sektor" class="py-20 bg-slate-50 border-t border-slate-200">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h3 class="text-3xl font-extrabold text-slate-800 mb-4">Pemetaan Potensi Sektor Usaha</h3>
            <div class="w-16 h-1.5 bg-gov-blue mx-auto rounded-full"></div>
            <p class="text-slate-500 mt-6 max-w-2xl mx-auto">Distribusi klasifikasi usaha mikro dan kecil berdasarkan pilar penggerak industri di Sumba Barat Daya.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            @foreach($sectors as $sector)
            <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 hover:shadow-lg transition duration-300 flex flex-col h-full group">
                <h4 class="text-xl font-bold text-slate-800 group-hover:text-gov-blue transition-colors mb-3">{{ $sector->name }}</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">{{ $sector->description }}</p>
                <div class="flex justify-between items-center border-t border-slate-100 pt-5">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kapasitas Sektor</span>
                    <span class="bg-blue-50 text-gov-blue text-sm font-extrabold px-4 py-1.5 rounded-full border border-blue-100">{{ $sector->smes_count }} UMKM</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection