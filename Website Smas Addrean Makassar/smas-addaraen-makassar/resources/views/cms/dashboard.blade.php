@extends('layouts.app')

@section('content')
<div class="bg-[#004D34] text-white py-12 md:py-20 px-4 md:px-12 relative overflow-hidden">
    <!-- Background pattern subtle -->
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
        <!-- Hero Left -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 bg-emerald-900/60 border border-emerald-600/50 px-3 py-1.5 rounded-full text-xs font-semibold text-amber-300">
                <i class="fas fa-star text-amber-400"></i> Penerimaan Peserta Didik Baru (PPDB) TA 2026 / 2027 Dibuka!
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">
                Membentuk Generasi <br>
                <span class="text-amber-400">Berakhlak Mulia</span>, Cerdas & Mandiri
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-xl leading-relaxed">
                Selamat datang di <strong>SMAS Addaraen Makassar</strong> (NPSN: 40310209). Sekolah Menengah Atas swasta strategis di Jl. Sultan Alauddin Makassar di bawah naungan Yayasan Addaraen yang memadukan keunggulan akademik dan pembinaan karakter Islami.
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="#" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold px-6 py-3 rounded-lg shadow-md transition flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Daftar PPDB Sekarang
                </a>
                <a href="#" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold px-6 py-3 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-school"></i> Lihat Profil Sekolah
                </a>
            </div>
        </div>

        <!-- Hero Right (Card Kampus) -->
        <div class="lg:col-span-5">
            <div class="bg-[#003825] border border-emerald-700/60 rounded-2xl p-6 shadow-2xl space-y-4">
                <div class="text-center">
                    <div class="bg-white w-16 h-16 mx-auto rounded-full p-2 flex items-center justify-center shadow-inner mb-3">
                        <img src="/public/assets/images/logo.png" alt="Logo" class="h-12 w-12 object-contain onerror='this.src=\"https://via.placeholder.com/40\"'">
                    </div>
                    <h3 class="font-bold text-lg text-white">Kampus SMAS Addaraen</h3>
                    <p class="text-xs text-emerald-300">Jl. Sultan Alauddin No. 305 A, Kec. Rappocini, Makassar</p>
                    <span class="inline-block mt-2 bg-emerald-900/80 text-amber-300 text-[10px] font-bold px-3 py-1 rounded-full border border-emerald-700">
                        <i class="fas fa-map-signs mr-1"></i> Jalur Khusus Lulusan SMP Addaraen Tersedia
                    </span>
                </div>

                <div class="overflow-hidden rounded-xl border border-emerald-700/50">
                    <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=600&auto=format&fit=crop" alt="Gedung Sekolah" class="w-full h-48 object-cover">
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="#" class="bg-emerald-950 hover:bg-emerald-900 border border-emerald-800 rounded-lg p-3 text-left transition block">
                        <p class="text-[10px] text-slate-400">Sudah Mendaftar?</p>
                        <p class="font-bold text-xs text-white flex items-center justify-between">
                            Cek Status PPDB <i class="fas fa-arrow-right text-emerald-400 text-[10px]"></i>
                        </p>
                    </a>
                    <a href="#" class="bg-emerald-950 hover:bg-emerald-900 border border-emerald-800 rounded-lg p-3 text-left transition block">
                        <p class="text-[10px] text-slate-400">Kunjungi Sekolah</p>
                        <p class="font-bold text-xs text-white flex items-center justify-between">
                            Peta & Lokasi <i class="fas fa-map-marked-alt text-amber-400 text-[10px]"></i>
                        </p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Section -->
<div class="max-w-7xl mx-auto px-4 md:px-12 -mt-8 relative z-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl shadow-md border border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600 text-xl font-bold">
                <i class="fas fa-fingerprint"></i>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold">NPSN Resmi</p>
                <p class="font-bold text-slate-800 text-lg">40310209</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-md border border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-amber-600 text-xl">
                <i class="fas fa-award"></i>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold">Status Akreditasi</p>
                <p class="font-bold text-slate-800 text-lg">Terakreditasi C</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-md border border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600 text-xl">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold">Pendidik & Staf</p>
                <p class="font-bold text-slate-800 text-lg">8+ GTK Profesional</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-md border border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-amber-600 text-xl">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold">Lokasi Strategis</p>
                <p class="font-bold text-slate-800 text-sm">Jl. Sultan Alauddin</p>
            </div>
        </div>
    </div>
</div>

<!-- Section Sambutan & Info Singkat -->
<div class="max-w-7xl mx-auto px-4 md:px-12 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-2xl font-bold text-emerald-900">Kenapa Memilih SMAS Addaraen?</h2>
        <p class="text-slate-500 text-sm mt-2">Menyiapkan masa depan generasi muda yang berilmu, berakhlak mulia, dan berkarakter Islami.</p>
    </div>
    <!-- Grid info tambahan dapat ditambahkan di sini -->
</div>
@endsection