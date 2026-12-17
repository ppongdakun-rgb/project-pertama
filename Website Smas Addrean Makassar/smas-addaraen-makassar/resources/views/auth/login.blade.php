@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-12 px-4 bg-slate-50 relative overflow-hidden">
    <!-- Subtle Background Elements -->
    <div class="absolute inset-0 opacity-5 bg-[radial-gradient(#006644_1.5px,transparent_1.5px)] [background-size:24px_24px]"></div>

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-8 relative z-10">
        <!-- Header Panel -->
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-emerald-800 text-white rounded-2xl mx-auto flex items-center justify-center shadow-lg shadow-emerald-800/20 mb-4">
                <i class="fas fa-user-shield text-2xl text-amber-400"></i>
            </div>
            <h2 class="text-xl font-extrabold text-slate-900">Login Panel Admin / CMS</h2>
            <p class="text-xs text-slate-500 mt-1">SMAS Addaraen Makassar • Akses Terbatas Pengelola</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Username / Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="far fa-envelope"></i>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition placeholder-slate-400"
                        placeholder="Masukkan username atau email">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password" required
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition placeholder-slate-400"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#006644] hover:bg-[#005034] text-white font-bold py-3 px-4 rounded-lg text-sm flex items-center justify-center gap-2 transition shadow-md shadow-emerald-800/10">
                <i class="fas fa-sign-in-alt"></i> Masuk ke Panel CMS
            </button>
        </form>

        <!-- Quick Access / RBAC Helper (Sesuai mockup 0d853c-2-original.png) -->
        <div class="mt-6 border-t border-slate-100 pt-5">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider text-center mb-3">Akses Cepat Uji Coba (RBAC):</p>
            <div class="grid grid-cols-2 gap-2">
                <div onclick="document.getElementById('email').value='admin@smasaddaraen.sch.id'; document.getElementById('password').value='password123';"
                     class="bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg p-2.5 text-left cursor-pointer transition">
                    <p class="text-xs font-bold text-amber-800">Super Admin</p>
                    <p class="text-[9px] text-amber-700">Kepsek / Ketua Yayasan</p>
                </div>
                <div onclick="document.getElementById('email').value='operator@smasaddaraen.sch.id'; document.getElementById('password').value='password123';"
                     class="bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg p-2.5 text-left cursor-pointer transition">
                    <p class="text-xs font-bold text-emerald-800">Operator Sekolah</p>
                    <p class="text-[9px] text-emerald-700">Staf TU / Panitia PPDB</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection