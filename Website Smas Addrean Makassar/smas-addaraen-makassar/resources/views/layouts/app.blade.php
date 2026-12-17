<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SMAS Addaraen Makassar | SMA Swasta Unggul di Jl. Sultan Alauddin Makassar</title>
  <meta name="description" content="Website Resmi SMAS Addaraen Makassar (NPSN: 40310209). SMA Swasta di Jalan Sultan Alauddin Makassar di bawah naungan Yayasan Addaraen Makassar. Informasi PPDB Online, Profil Sekolah, Akademik, dan Berita Terbaru." />
  <meta name="keywords" content="SMA Swasta di Makassar, SMA di Jalan Sultan Alauddin Makassar, SMA Addaraen Makassar, PPDB SMA Swasta Makassar, Yayasan Addaraen Makassar" />
  <meta name="author" content="SMAS Addaraen Makassar" />
  <meta name="robots" content="index, follow" />

  <!-- NFR-04: JSON-LD Schema.org HighSchool untuk SEO Lokal -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "HighSchool",
    "name": "SMAS Addaraen Makassar",
    "alternateName": "SMA Addaraen Makassar",
    "identifier": {
      "@type": "PropertyValue",
      "propertyID": "NPSN",
      "value": "40310209"
    },
    "parentOrganization": {
      "@type": "Organization",
      "name": "Yayasan Addaraen Makassar"
    },
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Jl. Sultan Alauddin No. 305 A, Kel. Gunung Sari",
      "addressLocality": "Kec. Rappocini, Kota Makassar",
      "addressRegion": "Sulawesi Selatan",
      "postalCode": "90221",
      "addressCountry": "ID"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": -5.1874,
      "longitude": 119.4420
    },
    "telephone": "+62-411-867305",
    "email": "info@smasaddaraen-mks.sch.id",
    "openingHours": "Mo-Sa 07:15-15:30"
  }
  </script>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            brand: {
              green: '#0B6B3A',
              greenLight: '#15803D',
              greenDark: '#064E29',
              gold: '#D97706',
              goldLight: '#F59E0B',
            }
          }
        }
      }
    }
  </script>

  <style>
    @media print {
      body * {
        visibility: hidden;
      }
      #printable-area, #printable-area * {
        visibility: visible;
      }
      #printable-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        background: white !important;
        color: black !important;
        box-shadow: none !important;
      }
      .no-print {
        display: none !important;
      }
    }
    .tab-fade {
      animation: fadeIn 0.25s ease-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-[#0B6B3A] selection:text-white flex flex-col min-h-screen">

  <!-- Toast Notification Container -->
  <div id="toast-container" class="fixed top-20 right-4 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <!-- Top Info Bar -->
  <div class="bg-[#064E29] text-emerald-50 text-xs py-2 px-4 border-b border-emerald-800 no-print">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
      <div class="flex items-center gap-4 flex-wrap">
        <span><i class="fa-solid fa-id-card text-amber-400 mr-1.5"></i>NPSN: <strong>40310209</strong></span>
        <span class="hidden sm:inline"><i class="fa-solid fa-award text-amber-400 mr-1.5"></i>Akreditasi: <strong>C</strong></span>
        <span class="hidden md:inline"><i class="fa-solid fa-location-dot text-amber-400 mr-1.5"></i>Jl. Sultan Alauddin No. 305 A, Kec. Rappocini, Makassar</span>
      </div>
      <div class="flex items-center gap-3 ml-auto">
        <span class="hidden sm:inline text-emerald-200"><i class="fa-regular fa-clock mr-1"></i>Senin - Sabtu: 07.15 - 15.30 WITA</span>
        <button onclick="navigateTo('admin')" class="bg-[#D97706] hover:bg-amber-600 text-white font-semibold px-3 py-1 rounded-full transition flex items-center gap-1.5 shadow-sm">
          <i class="fa-solid fa-user-shield"></i>
          <span id="top-admin-label">Login Admin</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Sticky Main Navigation Header -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16 sm:h-20">
        <!-- Brand Logo Yayasan Addaraen Makassar -->
        <button onclick="navigateTo('home')" class="flex items-center gap-3 text-left group focus:outline-none">
          <div id="header-logo-wrap" class="w-11 h-11 sm:w-13 sm:h-13 rounded-xl bg-white p-0.5 shadow-sm border border-emerald-200 flex items-center justify-center overflow-hidden shrink-0 group-hover:scale-105 transition">
            <img src="Gemini_Generated_Image_vxft80vxft80vxft.jpeg"
                 alt="Logo Yayasan Addaraen Makassar"
                 class="w-full h-full object-contain"
                 onerror="renderLogoFallback(this.parentElement, 'w-10 h-10')" />
          </div>
          <div>
            <div class="flex items-center gap-1.5">
              <span class="font-extrabold text-base sm:text-lg text-[#0B6B3A] tracking-tight leading-none">SMAS ADDARAEN</span>
            </div>
            <p class="text-[11px] sm:text-xs font-semibold text-slate-600 mt-1">Yayasan Addaraen • Makassar</p>
          </div>
        </button>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-1">
          <button onclick="navigateTo('home')" data-nav="home" class="nav-link px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-[#0B6B3A] hover:bg-emerald-50 transition">Beranda</button>

          <!-- Dropdown Profil Sekolah -->
          <div class="relative group">
            <button onclick="navigateTo('profil', 'sejarah')" data-nav="profil" class="nav-link px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-[#0B6B3A] hover:bg-emerald-50 transition flex items-center gap-1">
              Profil Sekolah <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </button>
            <div class="absolute left-0 mt-1 w-64 bg-white rounded-xl shadow-xl border border-slate-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
              <button onclick="navigateTo('profil', 'sejarah')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Tentang Kami & Sejarah</button>
              <button onclick="navigateTo('profil', 'visimisi')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Visi & Misi</button>
              <button onclick="navigateTo('profil', 'legalitas')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Identitas & Legalitas</button>
              <button onclick="navigateTo('profil', 'gtk')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Struktur & Direktori GTK</button>
              <button onclick="navigateTo('profil', 'sarpras')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Sarana & Prasarana</button>
            </div>
          </div>

          <!-- Dropdown Akademik -->
          <div class="relative group">
            <button onclick="navigateTo('akademik', 'kurikulum')" data-nav="akademik" class="nav-link px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-[#0B6B3A] hover:bg-emerald-50 transition flex items-center gap-1">
              Akademik <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </button>
            <div class="absolute left-0 mt-1 w-60 bg-white rounded-xl shadow-xl border border-slate-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
              <button onclick="navigateTo('akademik', 'kurikulum')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Kurikulum & Sistem Belajar</button>
              <button onclick="navigateTo('akademik', 'ekskul')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Ekstrakurikuler</button>
              <button onclick="navigateTo('akademik', 'kalender')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Kalender Akademik</button>
            </div>
          </div>

          <!-- Dropdown PPDB -->
          <div class="relative group">
            <button onclick="navigateTo('ppdb', 'info')" data-nav="ppdb" class="nav-link px-3 py-2 rounded-lg text-sm font-semibold text-[#0B6B3A] bg-emerald-50 hover:bg-emerald-100 transition flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-[#D97706] animate-ping"></span>
              PPDB Online <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </button>
            <div class="absolute left-0 mt-1 w-60 bg-white rounded-xl shadow-xl border border-slate-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
              <button onclick="navigateTo('ppdb', 'info')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Informasi & Syarat PPDB</button>
              <button onclick="navigateTo('ppdb', 'daftar')" class="w-full text-left px-4 py-2 text-sm font-bold text-[#0B6B3A] hover:bg-emerald-50">Formulir Pendaftaran Online</button>
              <button onclick="navigateTo('ppdb', 'cek')" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A]">Cek Status Pendaftaran</button>
            </div>
          </div>

          <button onclick="navigateTo('berita')" data-nav="berita" class="nav-link px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-[#0B6B3A] hover:bg-emerald-50 transition">Berita & Galeri</button>
          <button onclick="navigateTo('kontak')" data-nav="kontak" class="nav-link px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-[#0B6B3A] hover:bg-emerald-50 transition">Kontak</button>
        </nav>

        <!-- Desktop CTA + Mobile Hamburger -->
        <div class="flex items-center gap-2">
          <button onclick="navigateTo('ppdb', 'daftar')" class="hidden sm:inline-flex items-center gap-2 bg-[#0B6B3A] hover:bg-[#15803D] text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
            <i class="fa-solid fa-file-signature"></i>
            <span>Daftar PPDB</span>
          </button>
          <button id="mobile-menu-btn" onclick="toggleMobileDrawer()" class="lg:hidden p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none" aria-label="Buka Menu">
            <i class="fa-solid fa-bars text-xl"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div id="mobile-drawer" class="fixed inset-0 z-50 hidden no-print">
    <div onclick="toggleMobileDrawer()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
    <div class="fixed right-0 top-0 bottom-0 w-80 max-w-[85vw] bg-white shadow-2xl flex flex-col overflow-y-auto">
      <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-[#064E29] text-white">
        <div class="flex items-center gap-2.5">
          <div class="w-10 h-10 rounded-xl bg-white p-0.5 flex items-center justify-center overflow-hidden">
            <img src="Gemini_Generated_Image_vxft80vxft80vxft.jpeg"
                 alt="Logo Yayasan Addaraen"
                 class="w-full h-full object-contain"
                 onerror="renderLogoFallback(this.parentElement, 'w-8 h-8')" />
          </div>
          <div>
            <p class="font-bold text-sm">SMAS Addaraen</p>
            <p class="text-[11px] text-emerald-200">NPSN: 40310209</p>
          </div>
        </div>
        <button onclick="toggleMobileDrawer()" class="p-2 rounded-lg hover:bg-emerald-800 text-white" aria-label="Tutup Menu">
          <i class="fa-solid fa-xmark text-lg"></i>
        </button>
      </div>

      <div class="p-4 space-y-1 flex-1">
        <button onclick="mobileNav('home')" class="w-full text-left px-3 py-3 rounded-xl font-semibold text-slate-700 hover:bg-emerald-50 hover:text-[#0B6B3A] flex items-center gap-3">
          <i class="fa-solid fa-house w-5 text-[#0B6B3A]"></i> Beranda
        </button>

        <div class="pt-2 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Profil Sekolah</div>
        <button onclick="mobileNav('profil', 'sejarah')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-landmark w-5 text-[#15803D]"></i> Tentang & Sejarah
        </button>
        <button onclick="mobileNav('profil', 'visimisi')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-bullseye w-5 text-[#15803D]"></i> Visi & Misi
        </button>
        <button onclick="mobileNav('profil', 'legalitas')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-certificate w-5 text-[#15803D]"></i> Identitas & Legalitas
        </button>
        <button onclick="mobileNav('profil', 'gtk')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-users w-5 text-[#15803D]"></i> Direktori GTK
        </button>
        <button onclick="mobileNav('profil', 'sarpras')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-building w-5 text-[#15803D]"></i> Sarana & Prasarana
        </button>

        <div class="pt-2 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Akademik & Kesiswaan</div>
        <button onclick="mobileNav('akademik', 'kurikulum')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-book-open w-5 text-[#15803D]"></i> Kurikulum & Sistem Belajar
        </button>
        <button onclick="mobileNav('akademik', 'ekskul')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-futbol w-5 text-[#15803D]"></i> Ekstrakurikuler
        </button>
        <button onclick="mobileNav('akademik', 'kalender')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-calendar-days w-5 text-[#15803D]"></i> Kalender Akademik
        </button>

        <div class="pt-2 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#D97706]">Portal PPDB / SPMB Online</div>
        <button onclick="mobileNav('ppdb', 'info')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-circle-info w-5 text-[#D97706]"></i> Informasi & Syarat PPDB
        </button>
        <button onclick="mobileNav('ppdb', 'daftar')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-bold text-[#0B6B3A] bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-pen-to-square w-5 text-[#0B6B3A]"></i> Formulir Pendaftaran Online
        </button>
        <button onclick="mobileNav('ppdb', 'cek')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-magnifying-glass w-5 text-[#D97706]"></i> Cek Status Pendaftaran
        </button>

        <div class="pt-2 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi Lainnya</div>
        <button onclick="mobileNav('berita')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-newspaper w-5 text-[#15803D]"></i> Berita & Galeri
        </button>
        <button onclick="mobileNav('kontak')" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 flex items-center gap-3">
          <i class="fa-solid fa-phone w-5 text-[#15803D]"></i> Kontak & Lokasi
        </button>
      </div>

      <div class="p-4 border-t border-slate-100 bg-slate-50">
        <button onclick="mobileNav('admin')" class="w-full py-2.5 px-4 rounded-xl bg-[#D97706] hover:bg-amber-700 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow">
          <i class="fa-solid fa-lock"></i> Panel Admin / CMS
        </button>
      </div>
    </div>
  </div>

  <!-- MAIN CONTENT VIEWPORT -->
  <main id="app-content" class="flex-1"></main>

  <!-- FOOTER -->
  <footer class="bg-slate-900 text-slate-300 pt-12 pb-8 border-t-4 border-[#D97706] mt-12 no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-slate-800">
        <!-- Kolom 1: Identitas + Logo Yayasan Addaraen -->
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-white p-1 flex items-center justify-center overflow-hidden shrink-0 shadow">
              <img src="Gemini_Generated_Image_vxft80vxft80vxft.jpeg"
                   alt="Logo Yayasan Addaraen Makassar"
                   class="w-full h-full object-contain"
                   onerror="renderLogoFallback(this.parentElement, 'w-10 h-10')" />
            </div>
            <div>
              <h3 class="font-bold text-white text-base">SMAS Addaraen Makassar</h3>
              <p class="text-xs text-emerald-400">NPSN: 40310209 • Akreditasi C</p>
            </div>
          </div>
          <p class="text-sm text-slate-400 leading-relaxed mb-4">
            Satuan pendidikan menengah atas swasta di bawah naungan <strong>Yayasan Addaraen Makassar</strong> yang berkomitmen mencetak generasi berakhlak mulia, cerdas, dan berdaya saing.
          </p>
          <div class="flex items-center gap-3">
            <a href="https://wa.me/6281241003050?text=Assalamualaikum%20Admin%20PPDB%20SMAS%20Addaraen%20Makassar" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-[#0B6B3A] text-white flex items-center justify-center transition" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
            <button onclick="navigateTo('berita')" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-red-600 text-white flex items-center justify-center transition" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></button>
            <button onclick="navigateTo('kontak')" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-[#D97706] text-white flex items-center justify-center transition" aria-label="Lokasi"><i class="fa-solid fa-location-dot"></i></button>
          </div>
        </div>

        <!-- Kolom 2: Tautan Cepat -->
        <div>
          <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-4">Profil & Akademik</h4>
          <ul class="space-y-2.5 text-sm">
            <li><button onclick="navigateTo('profil', 'sejarah')" class="hover:text-amber-400 transition">Tentang & Sejarah Sekolah</button></li>
            <li><button onclick="navigateTo('profil', 'visimisi')" class="hover:text-amber-400 transition">Visi, Misi & Tujuan</button></li>
            <li><button onclick="navigateTo('profil', 'gtk')" class="hover:text-amber-400 transition">Direktori Guru & Staf (GTK)</button></li>
            <li><button onclick="navigateTo('akademik', 'kurikulum')" class="hover:text-amber-400 transition">Kurikulum 6 Hari Belajar</button></li>
            <li><button onclick="navigateTo('akademik', 'kalender')" class="hover:text-amber-400 transition">Kalender Akademik</button></li>
          </ul>
        </div>

        <!-- Kolom 3: Portal PPDB -->
        <div>
          <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-4">Portal PPDB Online</h4>
          <ul class="space-y-2.5 text-sm">
            <li><button onclick="navigateTo('ppdb', 'info')" class="hover:text-amber-400 transition">Jadwal & Jalur Pendaftaran</button></li>
            <li><button onclick="navigateTo('ppdb', 'daftar')" class="hover:text-amber-400 transition font-semibold text-emerald-400">Formulir Pendaftaran Siswa Baru</button></li>
            <li><button onclick="navigateTo('ppdb', 'cek')" class="hover:text-amber-400 transition">Cek Status & Cetak Bukti</button></li>
            <li><button onclick="navigateTo('berita')" class="hover:text-amber-400 transition">Pengumuman Resmi Sekolah</button></li>
          </ul>
        </div>

        <!-- Kolom 4: Kontak -->
        <div>
          <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-4">Kontak & Lokasi</h4>
          <ul class="space-y-3 text-sm text-slate-400">
            <li class="flex items-start gap-2.5">
              <i class="fa-solid fa-location-dot text-amber-400 mt-1"></i>
              <span>Jl. Sultan Alauddin No. 305 A, Kec. Rappocini, Kota Makassar, Sulawesi Selatan</span>
            </li>
            <li class="flex items-center gap-2.5">
              <i class="fa-solid fa-phone text-amber-400"></i>
              <span>(0411) 867305 / 0812-4100-3050</span>
            </li>
            <li class="flex items-center gap-2.5">
              <i class="fa-solid fa-envelope text-amber-400"></i>
              <span>info@smasaddaraen-mks.sch.id</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
        <p>&copy; 2026 SMAS Addaraen Makassar — Yayasan Addaraen Makassar. Seluruh Hak Cipta Dilindungi.</p>
        <p>SMA Swasta di Jalan Sultan Alauddin Makassar • Kec. Rappocini</p>
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp Button (FR-06) -->
  <a href="https://wa.me/6281241003050?text=Assalamualaikum%20Warahmatullahi%20Wabarakatuh%20Admin%20PPDB%20SMAS%20Addaraen%20Makassar,%20saya%20ingin%20bertanya%20mengenai%20informasi%20pendaftaran%20siswa%20baru."
     target="_blank" rel="noopener"
     class="fixed bottom-5 right-5 z-40 group flex items-center gap-2.5 bg-[#0B6B3A] hover:bg-[#15803D] text-white px-4 py-3 rounded-full shadow-xl border-2 border-white transition-all duration-300 hover:scale-105 no-print"
     aria-label="Hubungi WhatsApp Admin PPDB">
    <i class="fa-brands fa-whatsapp text-2xl"></i>
    <span class="text-xs sm:text-sm font-bold pr-1 hidden sm:inline">Tanya Admin PPDB</span>
  </a>

  <!-- MODAL CONTAINER -->
  <div id="global-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/75 backdrop-blur-xs overflow-y-auto">
    <div id="global-modal-box" class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-slate-200 my-auto"></div>
  </div>

  <!-- JAVASCRIPT APPLICATION LOGIC -->
  <script>
    // =========================================================================
    // 0. ASSET CONSTANTS & SVG FALLBACKS (Untuk Logo & Gedung Sekolah)
    // =========================================================================
    const LOGO_YAYASAN_SRC = 'Gemini_Generated_Image_vxft80vxft80vxft.jpeg';
    const GEDUNG_SEKOLAH_SRC = 'Gemini_Generated_Image_k7pmgyk7pmgyk7pm.jpeg';

    // Fallback SVG Pentagon Hijau Yayasan Addaraen Makassar jika file gambar gagal dimuat
    function getLogoFallbackSVG(sizeClass = 'w-10 h-10') {
      return `
        <svg viewBox="0 0 120 120" class="${sizeClass}" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Lambang Yayasan Addaraen Makassar">
          <polygon points="60,6 112,44 92,108 28,108 8,44" fill="#FFFFFF" stroke="#0B6B3A" stroke-width="6"/>
          <polygon points="60,30 64,41 76,41 66,48 70,59 60,52 50,59 54,48 44,41 56,41" fill="#0B6B3A"/>
          <path d="M35,74 Q60,66 85,74 L85,88 Q60,80 35,88 Z" fill="#E2E8F0" stroke="#0B6B3A" stroke-width="2.5"/>
          <rect x="40" y="91" width="40" height="8" rx="2" fill="#0B6B3A"/>
        </svg>
      `;
    }

    function renderLogoFallback(containerEl, sizeClass = 'w-10 h-10') {
      if (containerEl) {
        containerEl.innerHTML = getLogoFallbackSVG(sizeClass);
      }
    }

    function renderBuildingFallback(containerEl) {
      if (containerEl) {
        containerEl.innerHTML = `
          <div class="w-full h-full bg-gradient-to-br from-[#0B6B3A] via-[#15803D] to-[#064E29] flex flex-col items-center justify-center p-6 text-center text-white">
            <i class="fa-solid fa-school-flag text-5xl text-amber-300 mb-3"></i>
            <p class="font-extrabold text-base sm:text-lg">Kampus Utama SMAS Addaraen Makassar</p>
            <p class="text-xs text-emerald-100 mt-1">Jl. Sultan Alauddin No. 305 A, Kec. Rappocini, Makassar</p>
          </div>
        `;
      }
    }

    // =========================================================================
    // 1. STATE & DATA APLIKASI
    // =========================================================================
    const STORAGE_KEY = 'smas_addaraen_mks_v2';

    const defaultData = {
      schoolProfile: {
        name: "SMAS Addaraen Makassar",
        npsn: "40310209",
        akreditasi: "C",
        skPendirian: "421.3/1842/DP/2004",
        skOperasional: "421.3/2105/DISDIK/2005",
        yayasan: "Yayasan Addaraen Makassar",
        alamat: "Jl. Sultan Alauddin No. 305 A, Kel. Gunung Sari, Kec. Rappocini, Kota Makassar, Sulawesi Selatan 90221",
        koordinat: "-5.1874, 119.4420",
        telepon: "(0411) 867305 / 0812-4100-3050",
        email: "info@smasaddaraen-mks.sch.id",
        sejarah: "SMAS Addaraen Makassar didirikan oleh Yayasan Addaraen Makassar sebagai wujud pengabdian dalam menyediakan layanan pendidikan menengah atas yang bermutu, berkarakter Islami, dan terjangkau bagi masyarakat di kawasan strategis Jalan Sultan Alauddin, Kecamatan Rappocini, Kota Makassar. Dengan gedung kampus berlantai dua bernuansa hijau-krem yang asri, SMAS Addaraen memadukan kurikulum nasional dengan pembinaan akhlak mulia, literasi Al-Qur'an, dan penguasaan teknologi informasi untuk menyiapkan lulusan yang siap kuliah maupun terjun ke masyarakat.",
        visi: "Terwujudnya peserta didik yang beriman, bertakwa, berakhlak mulia, unggul dalam prestasi akademik dan non-akademik, serta berwawasan lingkungan.",
        misi: [
          "Menyelenggarakan pembelajaran aktif, inovatif, dan menyenangkan berbasis penguatan karakter Islami.",
          "Membiasakan budaya religius seperti shalat berjamaah, tadarus Al-Qur'an, dan pembinaan akhlakul karimah dalam keseharian sekolah.",
          "Mengembangkan potensi minat dan bakat peserta didik melalui kegiatan ekstrakurikuler akademik, olahraga, seni, dan keagamaan.",
          "Meningkatkan kompetensi pendidik dan tenaga kependidikan serta pemanfaatan teknologi digital dalam layanan pendidikan.",
          "Menjalin sinergi harmonis antara sekolah, orang tua, Yayasan Addaraen Makassar, dan masyarakat sekitar."
        ],
        sambutanKepsek: {
          nama: "Dra. Hj. St. Aminah, M.Pd.",
          jabatan: "Kepala SMAS Addaraen Makassar",
          pesan: "Assalamualaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi SMAS Addaraen Makassar. Kami berkomitmen menghadirkan lingkungan belajar yang aman, religius, dan mendukung setiap potensi unik putra-putri Bapak/Ibu. Mari bergabung bersama keluarga besar SMAS Addaraen untuk masa depan yang gemilang."
        },
        sambutanYayasan: {
          nama: "H. Muhammad Yusuf Addaraen, S.Ag., M.M.",
          jabatan: "Ketua Yayasan Addaraen Makassar",
          pesan: "Yayasan Addaraen Makassar senantiasa mendukung penuh peningkatan mutu fasilitas dan kualitas pembelajaran di SMAS Addaraen. Bagi lulusan SMP Addaraen maupun SMP/MTs sederajat di Makassar, kami membuka pintu seluas-luasnya melalui jalur khusus dan reguler."
        },
        ppdbInfo: {
          tahunAjaran: "2026 / 2027",
          gelombang1: "1 Maret – 31 Mei 2026",
          gelombang2: "1 Juni – 15 Juli 2026",
          syarat: [
            "Mengisi Formulir Pendaftaran Online atau langsung di Sekretariat PPDB SMAS Addaraen.",
            "Fotokopi / Scan Kartu Keluarga (KK) terbaru.",
            "Fotokopi / Scan Akta Kelahiran calon peserta didik.",
            "Fotokopi / Scan Ijazah SMP/MTs atau Surat Keterangan Lulus (SKL) yang dilegalisir.",
            "Pas Foto berwarna terbaru ukuran 3x4 (latar merah/biru).",
            "Khusus lulusan SMP Addaraen mendapatkan bebas biaya formulir & prioritas Jalur Khusus Yayasan."
          ]
        }
      },
      gtk: [
        { id: 1, nama: "Dra. Hj. St. Aminah, M.Pd.", jabatan: "Kepala Sekolah", mapel: "Manajemen Pendidikan", warna: "green" },
        { id: 2, nama: "Ahmad Fauzi, S.Pd., M.Pd.", jabatan: "Wakasek Kurikulum", mapel: "Matematika", warna: "gold" },
        { id: 3, nama: "Nurul Hidayah, S.Pd.", jabatan: "Wakasek Kesiswaan", mapel: "Bahasa Indonesia", warna: "green" },
        { id: 4, nama: "Ust. Rahmatullah, S.Pd.I., M.Ag.", jabatan: "Koordinator Keagamaan", mapel: "PAI & Tahfidz Al-Qur'an", warna: "gold" },
        { id: 5, nama: "Siti Rahmawati, S.Si.", jabatan: "Kepala Laboratorium IPA", mapel: "Biologi & Kimia", warna: "green" },
        { id: 6, nama: "Muh. Ilham Akbar, S.Kom.", jabatan: "Kepala Lab Komputer & Operator", mapel: "Informatika / TIK", warna: "gold" },
        { id: 7, nama: "Andi Tenri Uleng, S.Pd.", jabatan: "Wali Kelas X", mapel: "Bahasa Inggris", warna: "green" },
        { id: 8, nama: "Khaeruddin, S.E.", jabatan: "Kepala Tata Usaha", mapel: "Administrasi & Keuangan", warna: "gold" }
      ],
      sarpras: [
        { id: 1, nama: "Gedung Utama & Ruang Kelas Representatif", jumlah: "2 Lantai / 9 Ruang", icon: "fa-school", image: GEDUNG_SEKOLAH_SRC, deskripsi: "Gedung utama kampus SMAS Addaraen dengan halaman luas, pencahayaan baik, sirkulasi udara optimal, dan proyektor pembelajaran." },
        { id: 2, nama: "Laboratorium Komputer & Multimedia", jumlah: "1 Unit (25 PC)", icon: "fa-computer", deskripsi: "Mendukung pembelajaran Informatika, pelaksanaan ANBK berbasis komputer, dan literasi digital siswa." },
        { id: 3, nama: "Laboratorium IPA Terpadu", jumlah: "1 Unit", icon: "fa-flask-vial", deskripsi: "Sarana praktikum Fisika, Kimia, dan Biologi dengan peralatan standar laboratorium sekolah menengah." },
        { id: 4, nama: "Perpustakaan Addaraen", jumlah: "1 Unit", icon: "fa-book-open-reader", deskripsi: "Koleksi buku pelajaran Kurikulum Nasional, referensi keislaman, karya sastra, dan ruang baca tenang." },
        { id: 5, nama: "Musholla & Pusat Pembinaan Ibadah", jumlah: "1 Unit", icon: "fa-mosque", deskripsi: "Pusat kegiatan shalat Dhuhur berjamaah, tadarus pagi, dan pembinaan tahfidz Al-Qur'an." },
        { id: 6, nama: "Halaman Upacara & Lapangan Olahraga", jumlah: "1 Area Luas", icon: "fa-basketball", deskripsi: "Area halaman depan sekolah yang asri untuk upacara bendera, futsal, bola voli, dan kegiatan kesiswaan." }
      ],
      berita: [
        {
          id: 101,
          judul: "Pembukaan PPDB SMAS Addaraen Makassar Tahun Ajaran 2026/2027 Resmi Dibuka",
          kategori: "Pengumuman Resmi",
          tanggal: "2026-03-02",
          penulis: "Panitia PPDB",
          ringkasan: "SMAS Addaraen Makassar membuka pendaftaran peserta didik baru melalui Jalur Khusus Lulusan SMP Addaraen dan Jalur Reguler Umum secara online maupun tatap muka.",
          konten: "Assalamualaikum Warahmatullahi Wabarakatuh.\n\nDiberitahukan kepada seluruh calon peserta didik lulusan SMP/MTs sederajat di Kota Makassar dan sekitarnya bahwa Penerimaan Peserta Didik Baru (PPDB) SMAS Addaraen Makassar Tahun Ajaran 2026/2027 telah resmi dibuka.\n\nTersedia dua jalur penerimaan:\n1. Jalur Khusus Lulusan SMP Addaraen (Bebas biaya formulir & prioritas beasiswa Yayasan Addaraen Makassar).\n2. Jalur Reguler / Umum untuk seluruh lulusan SMP/MTs negeri maupun swasta.\n\nPendaftaran dapat dilakukan langsung melalui menu Portal PPDB Online pada website ini dengan mengunggah KK, Akta Kelahiran, SKL/Ijazah, dan Pas Foto terbaru."
        },
        {
          id: 102,
          judul: "Siswa SMAS Addaraen Raih Juara 2 Lomba Tilawah & Ceramah Islami Tingkat Kecamatan Rappocini",
          kategori: "Prestasi",
          tanggal: "2026-02-18",
          penulis: "Wakasek Kesiswaan",
          ringkasan: "Kontingen ekstrakurikuler Rohis SMAS Addaraen kembali mengharumkan nama sekolah pada ajang Gebyar Pendidikan Islam se-Kecamatan Rappocini.",
          konten: "Alhamdulillah, kabar membanggakan datang dari tim pembinaan keagamaan SMAS Addaraen Makassar. Pada ajang Gebyar Pendidikan Islam tingkat SMA se-Kecamatan Rappocini, ananda Muhammad Fajar (Kelas XI) berhasil meraih Juara 2 cabang Tilawah Al-Qur'an dan ananda Aisyah Putri meraih Juara Harapan 1 Lomba Ceramah Islami.\n\nKepala Sekolah mengapresiasi dedikasi pembina Rohis dan semangat berlatih para siswa yang konsisten mengikuti pembinaan rutin setiap pekan."
        },
        {
          id: 103,
          judul: "Pelaksanaan Simulasi Asesmen Nasional Berbasis Komputer (ANBK) Berjalan Lancar",
          kategori: "Berita Sekolah",
          tanggal: "2026-02-05",
          penulis: "Tim Kurikulum & IT",
          ringkasan: "Bertempat di Laboratorium Komputer SMAS Addaraen, seluruh peserta didik kelas XI mengikuti simulasi ANBK dengan jaringan stabil dan pendampingan proktor.",
          konten: "SMAS Addaraen Makassar sukses menyelenggarakan simulasi Asesmen Nasional Berbasis Komputer (ANBK) di Laboratorium Komputer sekolah. Kegiatan ini bertujuan membiasakan siswa dengan format soal literasi membaca, numerasi, serta survei karakter.\n\nProktor dan teknisi sekolah memastikan seluruh perangkat komputer dan koneksi internet berjalan optimal tanpa kendala teknis."
        },
        {
          id: 104,
          judul: "Jadwal Penilaian Tengah Semester (PTS) Genap & Pembagian Kartu Ujian",
          kategori: "Pengumuman Resmi",
          tanggal: "2026-01-24",
          penulis: "Tata Usaha",
          ringkasan: "Informasi jadwal pelaksanaan PTS Genap serta syarat pengambilan kartu ujian di bagian Tata Usaha SMAS Addaraen Makassar.",
          konten: "Kepada seluruh siswa kelas X, XI, dan XII SMAS Addaraen Makassar, diinformasikan bahwa Penilaian Tengah Semester (PTS) Genap akan dilaksanakan mulai tanggal 9 Maret 2026. Siswa diharapkan melengkapi administrasi dan mengambil kartu peserta ujian di ruang Tata Usaha paling lambat 3 hari sebelum ujian dimulai."
        }
      ],
      galeri: [
        { id: 1, judul: "Gedung Utama & Halaman Kampus SMAS Addaraen", kategori: "Fasilitas", image: GEDUNG_SEKOLAH_SRC, warna: "from-[#0B6B3A] to-[#064E29]", icon: "fa-school", desc: "Tampak depan gedung utama & halaman asri SMAS Addaraen di Jl. Sultan Alauddin No. 305 A Makassar." },
        { id: 2, judul: "Praktikum Laboratorium Komputer", kategori: "Fasilitas", warna: "from-slate-700 to-slate-900", icon: "fa-desktop", desc: "Suasana pembelajaran Informatika dan persiapan Asesmen Nasional (ANBK)." },
        { id: 3, judul: "Tadarus Pagi & Pembinaan Akhlak", kategori: "Kegiatan Siswa", warna: "from-[#D97706] to-amber-800", icon: "fa-book-quran", desc: "Pembiasaan membaca Al-Qur'an sebelum jam pelajaran pertama dimulai." },
        { id: 4, judul: "Upacara Bendera di Halaman Sekolah", kategori: "Kegiatan Siswa", warna: "from-[#15803D] to-teal-800", icon: "fa-flag", desc: "Penanaman nilai kedisiplinan dan nasionalisme di halaman utama SMAS Addaraen." },
        { id: 5, judul: "Perpustakaan & Pojok Literasi", kategori: "Fasilitas", warna: "from-cyan-700 to-blue-900", icon: "fa-book-open", desc: "Siswa memanfaatkan waktu istirahat untuk membaca koleksi buku." },
        { id: 6, judul: "Latihan Ekstrakurikuler Futsal", kategori: "Ekstrakurikuler", warna: "from-orange-600 to-red-800", icon: "fa-futbol", desc: "Pembinaan bakat olahraga siswa setiap hari Sabtu sore." }
      ],
      pendaftar: [
        {
          noPendaftaran: "PPDB-2026-1001",
          tanggalDaftar: "2026-03-04",
          jalur: "Jalur Khusus SMP Addaraen",
          nama: "Muhammad Arfan Pratama",
          nisn: "0114589231",
          nik: "7371091205110002",
          tempatLahir: "Makassar",
          tanggalLahir: "2011-05-12",
          jenisKelamin: "Laki-laki",
          agama: "Islam",
          alamat: "Jl. Sultan Alauddin Lr. 4 No. 12, Kec. Rappocini, Makassar",
          noHp: "085299112233",
          asalSekolah: "SMP Addaraen Makassar",
          namaAyah: "Abd. Rahman",
          namaIbu: "Hasnah",
          pekerjaanOrtu: "Wiraswasta",
          pendidikanOrtu: "SMA / Sederajat",
          noHpOrtu: "085244556677",
          status: "Diterima",
          catatanPanitia: "Berkas lengkap dan valid. Selamat, Anda dinyatakan DITERIMA melalui Jalur Khusus Lulusan SMP Addaraen. Silakan melakukan daftar ulang di Tata Usaha.",
          dokumen: {
            kk: "KK_Arfan_Pratama.pdf",
            akta: "Akta_Arfan_Pratama.jpg",
            skl: "SKL_SMP_Addaraen_Arfan.pdf",
            foto: "PasFoto_Arfan_3x4.jpg"
          }
        },
        {
          noPendaftaran: "PPDB-2026-1002",
          tanggalDaftar: "2026-03-06",
          jalur: "Jalur Reguler / Umum",
          nama: "Nurul Aulia Ramadhani",
          nisn: "0118923410",
          nik: "7371095508110004",
          tempatLahir: "Gowa",
          tanggalLahir: "2011-08-15",
          jenisKelamin: "Perempuan",
          agama: "Islam",
          alamat: "Jl. Mannuruki 2 No. 45, Kec. Tamalate, Makassar",
          noHp: "082188776655",
          asalSekolah: "SMP Negeri 21 Makassar",
          namaAyah: "Syamsuddin",
          namaIbu: "Rahmawati",
          pekerjaanOrtu: "Pegawai Swasta",
          pendidikanOrtu: "S1",
          noHpOrtu: "081342119988",
          status: "Berkas Perlu Perbaikan",
          catatanPanitia: "Scan SKL / Ijazah SMP terlihat buram pada bagian nilai. Mohon unggah ulang atau bawa fotokopi legalisir ke panitia PPDB.",
          dokumen: {
            kk: "KK_NurulAulia.pdf",
            akta: "Akta_NurulAulia.pdf",
            skl: "SKL_Buram_Nurul.jpg",
            foto: "Foto_Nurul.png"
          }
        },
        {
          noPendaftaran: "PPDB-2026-1003",
          tanggalDaftar: "2026-03-08",
          jalur: "Jalur Reguler / Umum",
          nama: "Andi Muh. Rizky",
          nisn: "0112233445",
          nik: "7371090302110001",
          tempatLahir: "Makassar",
          tanggalLahir: "2011-02-03",
          jenisKelamin: "Laki-laki",
          agama: "Islam",
          alamat: "Jl. Talasalapang No. 18, Rappocini, Makassar",
          noHp: "089655443322",
          asalSekolah: "MTs Negeri 1 Makassar",
          namaAyah: "Andi Baso",
          namaIbu: "St. Fatimah",
          pekerjaanOrtu: "PNS / ASN",
          pendidikanOrtu: "S1",
          noHpOrtu: "081241998877",
          status: "Menunggu Verifikasi",
          catatanPanitia: "Berkas pendaftaran telah diterima sistem dan sedang dalam antrean verifikasi panitia PPDB.",
          dokumen: {
            kk: "KK_AndiRizky.pdf",
            akta: "Akta_AndiRizky.jpg",
            skl: "SKL_MTsN1_Rizky.pdf",
            foto: "PasFoto_Rizky.jpg"
          }
        }
      ],
      operators: [
        { id: 1, nama: "Dra. Hj. St. Aminah, M.Pd.", username: "superadmin", role: "Super Admin", jabatan: "Kepala Sekolah / Yayasan", aktif: true },
        { id: 2, nama: "Muh. Ilham Akbar, S.Kom.", username: "operator", role: "Operator Sekolah", jabatan: "Staf TU & Panitia PPDB", aktif: true }
      ]
    };

    let appState = JSON.parse(localStorage.getItem(STORAGE_KEY)) || JSON.parse(JSON.stringify(defaultData));
    function saveState() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(appState));
    }

    let currentRoute = { page: 'home', sub: null };
    let currentUser = null;
    let adminTab = 'ppdb';
    let ppdbFilterStatus = 'Semua';
    let ppdbFilterJalur = 'Semua';
    let ppdbSearchQuery = '';
    let beritaFilterKategori = 'Semua';
    let beritaSearchQuery = '';
    let galeriFilterKategori = 'Semua';
    let uploadedFilesTemp = { kk: null, akta: null, skl: null, foto: null };

    // =========================================================================
    // 2. UTILITY FUNCTIONS
    // =========================================================================
    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      const colors = {
        success: 'bg-[#0B6B3A] border-emerald-400 text-white',
        error: 'bg-red-700 border-red-400 text-white',
        warning: 'bg-[#D97706] border-amber-300 text-white',
        info: 'bg-slate-800 border-slate-500 text-white'
      };
      const icons = {
        success: 'fa-circle-check',
        error: 'fa-circle-exclamation',
        warning: 'fa-triangle-exclamation',
        info: 'fa-circle-info'
      };
      const toast = document.createElement('div');
      toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border-l-4 text-sm font-medium transition-all duration-300 ${colors[type] || colors.info}`;
      toast.innerHTML = `<i class="fa-solid ${icons[type]} text-base"></i><span class="flex-1">${message}</span>`;
      container.appendChild(toast);
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        setTimeout(() => toast.remove(), 300);
      }, 3800);
    }

    function openModal(htmlContent, maxWidthClass = 'max-w-2xl') {
      const modal = document.getElementById('global-modal');
      const box = document.getElementById('global-modal-box');
      box.className = `bg-white rounded-2xl shadow-2xl ${maxWidthClass} w-full max-h-[90vh] overflow-y-auto border border-slate-200 my-auto`;
      box.innerHTML = htmlContent;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeModal() {
      const modal = document.getElementById('global-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function toggleMobileDrawer() {
      const drawer = document.getElementById('mobile-drawer');
      drawer.classList.toggle('hidden');
    }

    function mobileNav(page, sub = null) {
      toggleMobileDrawer();
      navigateTo(page, sub);
    }

    function navigateTo(page, sub = null) {
      currentRoute = { page, sub };
      window.scrollTo({ top: 0, behavior: 'smooth' });
      updateActiveNav();
      renderApp();
    }

    function updateActiveNav() {
      document.querySelectorAll('.nav-link').forEach(el => {
        const target = el.getAttribute('data-nav');
        if (target === currentRoute.page) {
          el.classList.add('bg-emerald-50', 'text-[#0B6B3A]');
        } else {
          el.classList.remove('bg-emerald-50', 'text-[#0B6B3A]');
        }
      });
      const adminLabel = document.getElementById('top-admin-label');
      if (adminLabel) {
        adminLabel.textContent = currentUser ? `Panel ${currentUser.role}` : 'Login Admin';
      }
    }

    function formatTanggalIndo(dateStr) {
      if (!dateStr) return '-';
      const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      const parts = dateStr.split('-');
      if (parts.length !== 3) return dateStr;
      return `${parseInt(parts[2], 10)} ${bulan[parseInt(parts[1], 10) - 1]} ${parts[0]}`;
    }

    function copyTextFallback(text, label = 'Tautan') {
      const temp = document.createElement('textarea');
      temp.value = text;
      document.body.appendChild(temp);
      temp.select();
      try {
        document.execCommand('copy');
        showToast(`${label} berhasil disalin ke clipboard!`, 'success');
      } catch (e) {
        showToast('Gagal menyalin teks.', 'error');
      }
      document.body.removeChild(temp);
    }

    function getStatusBadge(status) {
      switch (status) {
        case 'Diterima':
          return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-[#0B6B3A] border border-emerald-200"><i class="fa-solid fa-circle-check"></i> Diterima</span>';
        case 'Berkas Perlu Perbaikan':
          return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200"><i class="fa-solid fa-triangle-exclamation"></i> Berkas Perlu Perbaikan</span>';
        case 'Tidak Diterima':
          return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200"><i class="fa-solid fa-circle-xmark"></i> Tidak Diterima</span>';
        default:
          return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200"><i class="fa-solid fa-clock"></i> Menunggu Verifikasi</span>';
      }
    }

    // =========================================================================
    // 3. HALAMAN BERANDA (FR-01) — Menggunakan Foto Gedung & Logo Yayasan
    // =========================================================================
    function renderHome() {
      const p = appState.schoolProfile;
      const latestNews = appState.berita.slice(0, 4);
      const galeriPreview = appState.galeri.slice(0, 4);

      return `
        <div class="tab-fade">
          <!-- HERO BANNER DENGAN FOTO GEDUNG SEKOLAH & LOGO YAYASAN ADDARAEN -->
          <section class="relative bg-gradient-to-br from-[#064E29] via-[#0B6B3A] to-[#15803D] text-white overflow-hidden">
            <!-- Latar belakang foto gedung halaman sekolah dengan overlay kontras -->
            <div class="absolute inset-0 pointer-events-none">
              <img src="${GEDUNG_SEKOLAH_SRC}" alt="Gedung SMAS Addaraen Makassar" class="w-full h-full object-cover opacity-20 mix-blend-luminosity" onerror="this.style.display='none'" />
              <div class="absolute inset-0 bg-gradient-to-r from-[#064E29]/95 via-[#0B6B3A]/90 to-[#064E29]/80"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 relative z-10">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Kolom Kiri: Identitas, Logo & CTA -->
                <div class="lg:col-span-7 space-y-5">
                  <div class="flex items-center gap-3.5">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-white p-1 shadow-lg border-2 border-amber-400 flex items-center justify-center overflow-hidden shrink-0">
                      <img src="${LOGO_YAYASAN_SRC}"
                           alt="Logo Resmi Yayasan Addaraen Makassar"
                           class="w-full h-full object-contain"
                           onerror="renderLogoFallback(this.parentElement, 'w-12 h-12')" />
                    </div>
                    <div class="inline-flex items-center gap-2 bg-emerald-950/70 border border-amber-400/50 text-amber-300 text-xs sm:text-sm font-semibold px-4 py-1.5 rounded-full">
                      <i class="fa-solid fa-star"></i>
                      <span>PPDB Online TA ${p.ppdbInfo.tahunAjaran} Telah Dibuka!</span>
                    </div>
                  </div>

                  <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Membentuk Generasi <span class="text-amber-400">Berakhlak Mulia</span>, Cerdas & Mandiri
                  </h1>
                  <p class="text-base sm:text-lg text-emerald-50 leading-relaxed max-w-2xl">
                    Selamat datang di <strong>SMAS Addaraen Makassar</strong> (NPSN: ${p.npsn}). Sekolah Menengah Atas swasta strategis di Jl. Sultan Alauddin Makassar di bawah naungan <strong>Yayasan Addaraen Makassar</strong> yang memadukan keunggulan akademik dan pembinaan karakter Islami.
                  </p>
                  <div class="flex flex-col sm:flex-row gap-3.5 pt-2">
                    <button onclick="navigateTo('ppdb', 'daftar')" class="px-6 py-4 rounded-xl bg-[#D97706] hover:bg-amber-500 text-white font-extrabold text-sm sm:text-base shadow-lg shadow-amber-950/30 transition flex items-center justify-center gap-2.5">
                      <i class="fa-solid fa-file-signature text-lg"></i>
                      <span>Daftar PPDB Sekarang</span>
                    </button>
                    <button onclick="navigateTo('profil', 'sejarah')" class="px-6 py-4 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 text-white font-bold text-sm sm:text-base backdrop-blur-xs transition flex items-center justify-center gap-2.5">
                      <i class="fa-solid fa-school"></i>
                      <span>Lihat Profil Sekolah</span>
                    </button>
                  </div>
                </div>

                <!-- Kolom Kanan: Foto Halaman & Gedung Utama SMAS Addaraen Makassar -->
                <div class="lg:col-span-5">
                  <div class="bg-white/10 backdrop-blur-md border border-white/25 rounded-3xl p-4 sm:p-5 shadow-2xl">
                    <div class="aspect-4/3 rounded-2xl overflow-hidden border-2 border-amber-400/70 relative shadow-lg bg-[#064E29]">
                      <img src="${GEDUNG_SEKOLAH_SRC}"
                           alt="Gedung dan Halaman Sekolah SMAS Addaraen Makassar"
                           class="w-full h-full object-cover object-center"
                           onerror="renderBuildingFallback(this.parentElement)" />
                      <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/45 to-transparent p-4 text-white">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold bg-[#D97706] text-white px-2.5 py-0.5 rounded-full mb-1">
                          <i class="fa-solid fa-location-dot"></i> Kampus SMAS Addaraen
                        </span>
                        <p class="text-xs sm:text-sm font-bold leading-snug">Jl. Sultan Alauddin No. 305 A, Kec. Rappocini, Makassar</p>
                      </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-4">
                      <button onclick="navigateTo('ppdb', 'cek')" class="p-3 rounded-xl bg-[#064E29]/80 hover:bg-[#064E29] border border-emerald-600/60 text-left transition">
                        <p class="text-[11px] text-emerald-200">Sudah Mendaftar?</p>
                        <p class="text-xs sm:text-sm font-bold text-white flex items-center justify-between mt-0.5">
                          Cek Status PPDB <i class="fa-solid fa-arrow-right text-amber-400"></i>
                        </p>
                      </button>
                      <button onclick="navigateTo('kontak')" class="p-3 rounded-xl bg-[#064E29]/80 hover:bg-[#064E29] border border-emerald-600/60 text-left transition">
                        <p class="text-[11px] text-emerald-200">Kunjungi Kampus</p>
                        <p class="text-xs sm:text-sm font-bold text-white flex items-center justify-between mt-0.5">
                          Peta & Lokasi <i class="fa-solid fa-map-location-dot text-amber-400"></i>
                        </p>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- PANEL STATISTIK & IDENTITAS CEPAT -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
              <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#0B6B3A] flex items-center justify-center text-xl shrink-0">
                  <i class="fa-solid fa-id-badge"></i>
                </div>
                <div>
                  <p class="text-xs text-slate-500 font-medium">NPSN Resmi</p>
                  <p class="text-lg sm:text-xl font-extrabold text-slate-900">${p.npsn}</p>
                </div>
              </div>
              <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-[#D97706] flex items-center justify-center text-xl shrink-0">
                  <i class="fa-solid fa-award"></i>
                </div>
                <div>
                  <p class="text-xs text-slate-500 font-medium">Status Akreditasi</p>
                  <p class="text-lg sm:text-xl font-extrabold text-slate-900">Terakreditasi ${p.akreditasi}</p>
                </div>
              </div>
              <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#0B6B3A] flex items-center justify-center text-xl shrink-0">
                  <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                  <p class="text-xs text-slate-500 font-medium">Pendidik & Staf</p>
                  <p class="text-lg sm:text-xl font-extrabold text-slate-900">${appState.gtk.length}+ GTK Aktif</p>
                </div>
              </div>
              <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-[#D97706] flex items-center justify-center text-xl shrink-0">
                  <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                  <p class="text-xs text-slate-500 font-medium">Lokasi Strategis</p>
                  <p class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">Jl. Sultan Alauddin</p>
                </div>
              </div>
            </div>
          </section>

          <!-- SAMBUTAN PIMPINAN -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="text-center max-w-2xl mx-auto mb-10">
              <span class="text-xs font-bold uppercase tracking-wider text-[#0B6B3A] bg-emerald-100 px-3 py-1 rounded-full">Pimpinan Lembaga</span>
              <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Sambutan Kepala Sekolah & Ketua Yayasan</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                  <div class="flex items-center gap-4 mb-5">
                    <div class="w-16 h-16 rounded-2xl bg-[#0B6B3A] text-amber-300 flex items-center justify-center text-2xl font-bold shadow shrink-0">
                      <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                      <h3 class="font-bold text-lg text-slate-900">${p.sambutanKepsek.nama}</h3>
                      <p class="text-xs sm:text-sm font-semibold text-[#0B6B3A]">${p.sambutanKepsek.jabatan}</p>
                    </div>
                  </div>
                  <blockquote class="text-sm sm:text-base text-slate-600 leading-relaxed italic border-l-4 border-[#0B6B3A] pl-4">
                    "${p.sambutanKepsek.pesan}"
                  </blockquote>
                </div>
              </div>

              <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                  <div class="flex items-center gap-4 mb-5">
                    <div class="w-16 h-16 rounded-2xl bg-white p-1 border-2 border-[#D97706] flex items-center justify-center overflow-hidden shadow shrink-0">
                      <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-12 h-12')" />
                    </div>
                    <div>
                      <h3 class="font-bold text-lg text-slate-900">${p.sambutanYayasan.nama}</h3>
                      <p class="text-xs sm:text-sm font-semibold text-[#D97706]">${p.sambutanYayasan.jabatan}</p>
                    </div>
                  </div>
                  <blockquote class="text-sm sm:text-base text-slate-600 leading-relaxed italic border-l-4 border-[#D97706] pl-4">
                    "${p.sambutanYayasan.pesan}"
                  </blockquote>
                </div>
              </div>
            </div>
          </section>

          <!-- HIGHLIGHT BERITA & PENGUMUMAN TERBARU -->
          <section class="bg-white py-14 border-y border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
              <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
                <div>
                  <span class="text-xs font-bold uppercase tracking-wider text-amber-800 bg-amber-100 px-3 py-1 rounded-full">Kabar Terkini</span>
                  <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Berita & Pengumuman Sekolah</h2>
                </div>
                <button onclick="navigateTo('berita')" class="inline-flex items-center gap-2 text-sm font-bold text-[#0B6B3A] hover:text-[#064E29]">
                  Lihat Semua Berita <i class="fa-solid fa-arrow-right"></i>
                </button>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                ${latestNews.map(item => `
                  <article class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    <div>
                      <div class="h-36 bg-gradient-to-br ${item.kategori === 'Prestasi' ? 'from-[#D97706] to-amber-800' : item.kategori === 'Pengumuman Resmi' ? 'from-[#0B6B3A] to-[#064E29]' : 'from-[#15803D] to-slate-800'} p-4 flex flex-col justify-between text-white">
                        <span class="self-start text-[11px] font-bold bg-black/25 backdrop-blur-xs px-2.5 py-1 rounded-full">${item.kategori}</span>
                        <i class="fa-solid ${item.kategori === 'Prestasi' ? 'fa-trophy' : item.kategori === 'Pengumuman Resmi' ? 'fa-bullhorn' : 'fa-newspaper'} text-3xl text-white/80 self-end"></i>
                      </div>
                      <div class="p-5">
                        <p class="text-xs text-slate-400 mb-1.5"><i class="fa-regular fa-calendar mr-1"></i>${formatTanggalIndo(item.tanggal)}</p>
                        <h3 class="font-bold text-base text-slate-900 line-clamp-2 mb-2">${item.judul}</h3>
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">${item.ringkasan}</p>
                      </div>
                    </div>
                    <div class="px-5 pb-5">
                      <button onclick="openBeritaModal(${item.id})" class="w-full py-2 px-3 rounded-xl bg-white hover:bg-[#0B6B3A] text-[#0B6B3A] hover:text-white border border-emerald-200 text-xs font-bold transition">
                        Baca Selengkapnya
                      </button>
                    </div>
                  </article>
                `).join('')}
              </div>
            </div>
          </section>

          <!-- CUPLIKAN GALERI FASILITAS & KEGIATAN -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
              <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#0B6B3A] bg-emerald-100 px-3 py-1 rounded-full">Lingkungan Belajar</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Fasilitas & Kegiatan Siswa</h2>
              </div>
              <button onclick="navigateTo('berita')" class="inline-flex items-center gap-2 text-sm font-bold text-[#0B6B3A] hover:text-[#064E29]">
                Buka Galeri Lengkap <i class="fa-solid fa-images"></i>
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
              ${galeriPreview.map(g => `
                <div onclick="openGaleriLightbox(${g.id})" class="cursor-pointer group rounded-2xl overflow-hidden shadow-sm border border-slate-200 bg-white hover:shadow-md transition">
                  ${g.image ? `
                    <div class="h-44 relative overflow-hidden bg-slate-900">
                      <img src="${g.image}" alt="${g.judul}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.parentElement.innerHTML='<div class=\\'h-44 bg-gradient-to-br ${g.warna} p-5 flex items-center justify-center text-white\\'><i class=\\'fa-solid ${g.icon} text-4xl\\'></i></div>'" />
                      <span class="absolute top-3 left-3 text-[11px] font-bold bg-black/60 text-white px-2.5 py-0.5 rounded-full">${g.kategori}</span>
                    </div>
                  ` : `
                    <div class="h-44 bg-gradient-to-br ${g.warna} p-5 flex flex-col justify-between text-white relative">
                      <span class="self-start text-[11px] font-semibold bg-white/20 px-2.5 py-0.5 rounded-full">${g.kategori}</span>
                      <i class="fa-solid ${g.icon} text-4xl text-white/90 group-hover:scale-110 transition-transform self-center my-auto"></i>
                    </div>
                  `}
                  <div class="p-4">
                    <h3 class="font-bold text-sm text-slate-900">${g.judul}</h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">${g.desc}</p>
                  </div>
                </div>
              `).join('')}
            </div>
          </section>
        </div>
      `;
    }

    // =========================================================================
    // 4. HALAMAN PROFIL SEKOLAH (FR-02)
    // =========================================================================
    function renderProfil() {
      const sub = currentRoute.sub || 'sejarah';
      const p = appState.schoolProfile;

      const tabs = [
        { id: 'sejarah', label: 'Tentang & Sejarah', icon: 'fa-landmark' },
        { id: 'visimisi', label: 'Visi & Misi', icon: 'fa-bullseye' },
        { id: 'legalitas', label: 'Identitas & Legalitas', icon: 'fa-certificate' },
        { id: 'gtk', label: 'Direktori GTK', icon: 'fa-users' },
        { id: 'sarpras', label: 'Sarana & Prasarana', icon: 'fa-building' }
      ];

      let contentHtml = '';
      if (sub === 'sejarah') {
        contentHtml = `
          <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
              <div class="w-12 h-12 rounded-xl bg-white p-1 border border-emerald-200 flex items-center justify-center overflow-hidden shrink-0">
                <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-10 h-10')" />
              </div>
              <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Tentang Kami & Sejarah Pendirian</h2>
                <p class="text-xs sm:text-sm text-slate-500">Perjalanan Yayasan Addaraen Makassar & SMAS Addaraen</p>
              </div>
            </div>

            <!-- Foto Gedung Utama Sekolah di Halaman Sejarah -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
              <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm aspect-4/3 bg-slate-100">
                  <img src="${GEDUNG_SEKOLAH_SRC}" alt="Gedung dan Halaman SMAS Addaraen Makassar" class="w-full h-full object-cover" onerror="renderBuildingFallback(this.parentElement)" />
                </div>
                <p class="text-[11px] text-slate-500 mt-2 text-center italic">Gedung Utama & Halaman Kampus SMAS Addaraen Makassar di Jl. Sultan Alauddin No. 305 A</p>
              </div>
              <div class="lg:col-span-7 space-y-4">
                <p class="text-slate-700 leading-relaxed text-sm sm:text-base">${p.sejarah}</p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
              <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                <h4 class="font-bold text-[#064E29] text-sm mb-1"><i class="fa-solid fa-mosque mr-1.5 text-[#0B6B3A]"></i>Nafas Pendidikan Islam</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Integrasi nilai-nilai keislaman dalam pembiasaan ibadah harian dan pembentukan akhlak siswa.</p>
              </div>
              <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                <h4 class="font-bold text-amber-900 text-sm mb-1"><i class="fa-solid fa-map-pin mr-1.5 text-[#D97706]"></i>Akses Strategis</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Terletak di poros utama Jl. Sultan Alauddin Makassar, mudah dijangkau transportasi umum dari seluruh penjuru kota.</p>
              </div>
              <div class="p-4 rounded-xl bg-slate-100 border border-slate-200">
                <h4 class="font-bold text-slate-900 text-sm mb-1"><i class="fa-solid fa-handshake-angle mr-1.5 text-[#0B6B3A]"></i>Sinergi Yayasan</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Bernaung di bawah Yayasan Addaraen Makassar yang juga mengelola jenjang SMP Addaraen.</p>
              </div>
            </div>
          </div>
        `;
      } else if (sub === 'visimisi') {
        contentHtml = `
          <div class="space-y-6">
            <div class="bg-gradient-to-br from-[#0B6B3A] to-[#064E29] text-white rounded-2xl p-6 sm:p-8 shadow-md">
              <span class="text-xs font-bold uppercase tracking-wider bg-[#D97706] text-white px-3 py-1 rounded-full">Visi Sekolah</span>
              <h2 class="text-xl sm:text-2xl font-extrabold mt-4 leading-relaxed">"${p.visi}"</h2>
            </div>
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
              <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-[#0B6B3A]"></i> Misi SMAS Addaraen Makassar
              </h3>
              <ul class="space-y-3">
                ${p.misi.map((m, idx) => `
                  <li class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="w-7 h-7 rounded-lg bg-[#0B6B3A] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">${idx + 1}</span>
                    <span class="text-sm sm:text-base text-slate-700 leading-relaxed">${m}</span>
                  </li>
                `).join('')}
              </ul>
            </div>
          </div>
        `;
      } else if (sub === 'legalitas') {
        contentHtml = `
          <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
            <div class="flex items-center gap-4 mb-6 pb-4 border-b border-slate-100">
              <div class="w-14 h-14 rounded-2xl bg-white p-1 border border-slate-200 shadow-xs flex items-center justify-center overflow-hidden shrink-0">
                <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen Makassar" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-11 h-11')" />
              </div>
              <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Tabel Identitas & Legalitas Sekolah</h2>
                <p class="text-xs sm:text-sm text-slate-500">Data pokok resmi SMAS Addaraen Makassar di bawah Yayasan Addaraen Makassar.</p>
              </div>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-sm text-left border-collapse">
                <tbody class="divide-y divide-slate-200">
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 w-1/3 bg-slate-50">Nama Satuan Pendidikan</th><td class="py-3.5 px-4 font-bold text-slate-900">${p.name}</td></tr>
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 bg-slate-50">NPSN</th><td class="py-3.5 px-4 font-extrabold text-[#0B6B3A]">${p.npsn}</td></tr>
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 bg-slate-50">Status Sekolah / Akreditasi</th><td class="py-3.5 px-4">Swasta / <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-xs">Terakreditasi ${p.akreditasi}</span></td></tr>
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 bg-slate-50">Naungan Yayasan</th><td class="py-3.5 px-4 font-semibold text-slate-800">${p.yayasan}</td></tr>
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 bg-slate-50">SK Pendirian Sekolah</th><td class="py-3.5 px-4">${p.skPendirian}</td></tr>
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 bg-slate-50">SK Izin Operasional</th><td class="py-3.5 px-4">${p.skOperasional}</td></tr>
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 bg-slate-50">Alamat Lengkap</th><td class="py-3.5 px-4">${p.alamat}</td></tr>
                  <tr class="hover:bg-slate-50"><th class="py-3.5 px-4 font-semibold text-slate-600 bg-slate-50">Koordinat Geografis</th><td class="py-3.5 px-4 font-mono text-xs">${p.koordinat}</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        `;
      } else if (sub === 'gtk') {
        contentHtml = `
          <div class="space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Struktur & Direktori Guru dan Tenaga Kependidikan (GTK)</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Tenaga pendidik berdedikasi yang membimbing siswa SMAS Addaraen Makassar.</p>
              </div>
              <span class="self-start sm:self-center px-3.5 py-1.5 rounded-full bg-emerald-100 text-[#0B6B3A] font-bold text-xs">Total: ${appState.gtk.length} GTK Aktif</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
              ${appState.gtk.map(g => `
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 text-center hover:shadow-md transition flex flex-col items-center">
                  <div class="w-20 h-20 rounded-2xl ${g.warna === 'gold' ? 'bg-amber-100 text-[#D97706] border-amber-200' : 'bg-emerald-100 text-[#0B6B3A] border-emerald-200'} border-2 flex items-center justify-center text-3xl mb-4">
                    <i class="fa-solid fa-user-tie"></i>
                  </div>
                  <h3 class="font-bold text-sm sm:text-base text-slate-900 leading-snug">${g.nama}</h3>
                  <span class="mt-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold ${g.warna === 'gold' ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-[#0B6B3A]'}">${g.jabatan}</span>
                  <p class="text-xs text-slate-500 mt-2"><i class="fa-solid fa-book mr-1 text-slate-400"></i>${g.mapel}</p>
                </div>
              `).join('')}
            </div>
          </div>
        `;
      } else if (sub === 'sarpras') {
        contentHtml = `
          <div class="space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
              <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Sarana & Prasarana Sekolah</h2>
              <p class="text-xs sm:text-sm text-slate-500 mt-1">Fasilitas penunjang kegiatan belajar mengajar dan pembinaan karakter di SMAS Addaraen Makassar.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              ${appState.sarpras.map(s => `
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200 hover:border-emerald-300 transition flex flex-col">
                  ${s.image ? `
                    <div class="h-44 overflow-hidden bg-slate-100 relative">
                      <img src="${s.image}" alt="${s.nama}" class="w-full h-full object-cover" onerror="this.parentElement.style.display='none'" />
                      <span class="absolute top-3 right-3 text-xs font-bold px-3 py-1 rounded-full bg-black/70 text-white">${s.jumlah}</span>
                    </div>
                  ` : ''}
                  <div class="p-6 flex-1">
                    ${!s.image ? `
                      <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-[#0B6B3A] text-amber-300 flex items-center justify-center text-xl">
                          <i class="fa-solid ${s.icon}"></i>
                        </div>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-700">${s.jumlah}</span>
                      </div>
                    ` : ''}
                    <h3 class="font-bold text-base text-slate-900 mb-2">${s.nama}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">${s.deskripsi}</p>
                  </div>
                </div>
              `).join('')}
            </div>
          </div>
        `;
      }

      return `
        <div class="tab-fade max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
          <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-wider text-[#0B6B3A]">Profil Institusi</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">SMAS Addaraen Makassar</h1>
          </div>

          <div class="flex gap-2 overflow-x-auto pb-3 mb-6">
            ${tabs.map(t => `
              <button onclick="navigateTo('profil', '${t.id}')"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition flex items-center gap-2 ${sub === t.id ? 'bg-[#0B6B3A] text-white shadow' : 'bg-white text-slate-700 border border-slate-200 hover:bg-emerald-50'}">
                <i class="fa-solid ${t.icon}"></i> ${t.label}
              </button>
            `).join('')}
          </div>

          ${contentHtml}
        </div>
      `;
    }

    // =========================================================================
    // 5. HALAMAN AKADEMIK & KESISWAAN (FR-03)
    // =========================================================================
    function renderAkademik() {
      const sub = currentRoute.sub || 'kurikulum';
      const tabs = [
        { id: 'kurikulum', label: 'Kurikulum & Sistem Belajar', icon: 'fa-book-open' },
        { id: 'ekskul', label: 'Ekstrakurikuler', icon: 'fa-futbol' },
        { id: 'kalender', label: 'Kalender Akademik', icon: 'fa-calendar-days' }
      ];

      let contentHtml = '';
      if (sub === 'kurikulum') {
        contentHtml = `
          <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-6">
            <div>
              <span class="px-3 py-1 rounded-full bg-emerald-100 text-[#0B6B3A] text-xs font-bold">Penyelenggaraan 6 Hari Sekolah</span>
              <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-3">Struktur Kurikulum & Sistem Pembelajaran</h2>
              <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                SMAS Addaraen Makassar menerapkan <strong>Kurikulum Nasional SMA</strong> yang diperkaya dengan muatan lokal keislaman dan penguatan literasi digital. Kegiatan belajar mengajar diselenggarakan selama <strong>6 hari kerja (Senin s.d. Sabtu)</strong> dengan pendekatan aktif dan pendampingan wali kelas secara intensif.
              </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 class="font-bold text-base text-[#064E29] mb-3"><i class="fa-solid fa-layer-group mr-2 text-[#0B6B3A]"></i>Kelompok Mata Pelajaran</h3>
                <ul class="space-y-2 text-sm text-slate-700">
                  <li>• <strong>Mata Pelajaran Umum:</strong> Pendidikan Agama Islam & Budi Pekerti, Pendidikan Pancasila, Bahasa Indonesia, Matematika, Bahasa Inggris, PJOK, Seni Budaya, Informatika.</li>
                  <li>• <strong>Kelompok Peminatan / Pilihan:</strong> Fisika, Kimia, Biologi, Ekonomi, Sosiologi, Geografi, dan Sejarah Tingkat Lanjut.</li>
                  <li>• <strong>Muatan Khas Yayasan:</strong> Tahsin & Tahfidz Al-Qur'an serta Praktik Ibadah.</li>
                </ul>
              </div>

              <div class="p-5 rounded-2xl bg-amber-50/60 border border-amber-200">
                <h3 class="font-bold text-base text-amber-900 mb-3"><i class="fa-regular fa-clock mr-2 text-[#D97706]"></i>Jadwal Harian Sekolah (6 Hari)</h3>
                <ul class="space-y-2 text-sm text-slate-700">
                  <li>• <strong>07.15 – 07.30 WITA:</strong> Apel Pagi & Tadarus Al-Qur'an Bersama</li>
                  <li>• <strong>07.30 – 12.00 WITA:</strong> Kegiatan Belajar Mengajar (Sesi I)</li>
                  <li>• <strong>12.00 – 12.45 WITA:</strong> Istirahat & Shalat Dhuhur Berjamaah di Musholla</li>
                  <li>• <strong>12.45 – 14.30 WITA:</strong> Kegiatan Belajar Mengajar (Sesi II)</li>
                  <li>• <strong>Sabtu (10.00 – 14.00):</strong> Kokurikuler & Pembinaan Ekstrakurikuler</li>
                </ul>
              </div>
            </div>
          </div>
        `;
      } else if (sub === 'ekskul') {
        const ekskulList = [
          { nama: "Rohis & Tahfidz Al-Qur'an", kategori: "Keagamaan", icon: "fa-book-quran", jadwal: "Rabu & Sabtu", desc: "Pembinaan baca tulis Al-Qur'an, hafalan juz 30 & surat pilihan, ceramah Islami, dan peringatan hari besar Islam." },
          { nama: "Pramuka Gugus Depan Addaraen", kategori: "Kepanduan", icon: "fa-compass", jadwal: "Sabtu", desc: "Membentuk karakter disiplin, kepemimpinan, kemandirian, dan keterampilan kepramukaan." },
          { nama: "Futsal & Bola Voli", kategori: "Olahraga", icon: "fa-futbol", jadwal: "Jumat & Sabtu", desc: "Pengembangan bakat olahraga tim, kebugaran jasmani, dan persiapan turnamen antar-SMA se-Makassar." },
          { nama: "Kelompok Ilmiah Remaja (KIR) & IT", kategori: "Akademik", icon: "fa-microscope", jadwal: "Kamis", desc: "Pelatihan karya tulis ilmiah, eksperimen sains sederhana, serta desain grafis dan perkantoran." },
          { nama: "Seni Tari Tradisional & Nasyid", kategori: "Seni & Budaya", icon: "fa-music", jadwal: "Sabtu", desc: "Pelestarian seni budaya Sulawesi Selatan serta seni vokal Islami (Nasyid & Marawis)." },
          { nama: "Palang Merah Remaja (PMR)", kategori: "Kemanusiaan", icon: "fa-kit-medical", jadwal: "Sabtu", desc: "Pelatihan pertolongan pertama, kesehatan remaja, dan bakti sosial lingkungan sekolah." }
        ];
        contentHtml = `
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            ${ekskulList.map(e => `
              <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                  <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-[#0B6B3A]">${e.kategori}</span>
                    <i class="fa-solid ${e.icon} text-2xl text-[#D97706]"></i>
                  </div>
                  <h3 class="font-bold text-lg text-slate-900 mb-2">${e.nama}</h3>
                  <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">${e.desc}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-semibold text-slate-500">
                  <i class="fa-regular fa-calendar-check text-[#0B6B3A] mr-1.5"></i>Jadwal Latihan: ${e.jadwal}
                </div>
              </div>
            `).join('')}
          </div>
        `;
      } else if (sub === 'kalender') {
        const agenda = [
          { bulan: "Juli 2026", kegiatan: "Masa Pengenalan Lingkungan Sekolah (MPLS) & Awal Semester Ganjil", ket: "Wajib Siswa Baru" },
          { bulan: "Agustus 2026", kegiatan: "Peringatan HUT RI ke-81 & Lomba Antar Kelas", ket: "Kegiatan Kesiswaan" },
          { bulan: "September 2026", kegiatan: "Penilaian Tengah Semester (PTS) Ganjil & ANBK Kelas XI", ket: "Evaluasi Akademik" },
          { bulan: "Desember 2026", kegiatan: "Penilaian Akhir Semester (PAS) Ganjil & Pembagian Rapor", ket: "Akhir Semester 1" },
          { bulan: "Januari 2027", kegiatan: "Awal Masuk Semester Genap TA 2026/2027", ket: "Semester 2" },
          { bulan: "Maret – April 2027", kegiatan: "Amaliyah Ramadhan, Pesantren Kilat & Ujian Sekolah Kelas XII", ket: "Keagamaan & Ujian" },
          { bulan: "Juni 2027", kegiatan: "Penilaian Akhir Tahun (PAT) & Kenaikan Kelas", ket: "Akhir Tahun Ajaran" }
        ];
        contentHtml = `
          <div id="printable-area" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-white p-0.5 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                  <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-9 h-9')" />
                </div>
                <div>
                  <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Kalender Akademik TA 2026/2027</h2>
                  <p class="text-xs sm:text-sm text-slate-500 mt-0.5">SMAS Addaraen Makassar — Semester Ganjil & Genap</p>
                </div>
              </div>
              <button onclick="window.print()" class="no-print px-4 py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white text-xs sm:text-sm font-bold flex items-center gap-2 self-start shadow">
                <i class="fa-solid fa-file-pdf"></i> Unduh / Cetak PDF Kalender
              </button>
            </div>
            <div class="overflow-x-auto mt-6">
              <table class="w-full text-sm text-left border-collapse">
                <thead>
                  <tr class="bg-[#064E29] text-white">
                    <th class="py-3 px-4 rounded-tl-xl">Waktu / Bulan</th>
                    <th class="py-3 px-4">Agenda Kegiatan Akademik & Kesiswaan</th>
                    <th class="py-3 px-4 rounded-tr-xl">Keterangan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                  ${agenda.map(a => `
                    <tr class="hover:bg-slate-50">
                      <td class="py-3.5 px-4 font-bold text-[#0B6B3A] whitespace-nowrap">${a.bulan}</td>
                      <td class="py-3.5 px-4 text-slate-800">${a.kegiatan}</td>
                      <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">${a.ket}</span></td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>
        `;
      }

      return `
        <div class="tab-fade max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
          <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-wider text-[#0B6B3A]">Akademik & Kesiswaan</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pembelajaran & Pengembangan Diri</h1>
          </div>
          <div class="flex gap-2 overflow-x-auto pb-3 mb-6">
            ${tabs.map(t => `
              <button onclick="navigateTo('akademik', '${t.id}')"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition flex items-center gap-2 ${sub === t.id ? 'bg-[#0B6B3A] text-white shadow' : 'bg-white text-slate-700 border border-slate-200 hover:bg-emerald-50'}">
                <i class="fa-solid ${t.icon}"></i> ${t.label}
              </button>
            `).join('')}
          </div>
          ${contentHtml}
        </div>
      `;
    }

    // =========================================================================
    // 6. PORTAL PPDB / SPMB ONLINE (FR-04)
    // =========================================================================
    function renderPPDB() {
      const sub = currentRoute.sub || 'info';
      const info = appState.schoolProfile.ppdbInfo;

      const tabs = [
        { id: 'info', label: 'Informasi & Syarat PPDB', icon: 'fa-circle-info' },
        { id: 'daftar', label: 'Formulir Pendaftaran Online', icon: 'fa-file-signature' },
        { id: 'cek', label: 'Cek Status Pendaftaran', icon: 'fa-magnifying-glass' }
      ];

      let contentHtml = '';
      if (sub === 'info') {
        contentHtml = `
          <div class="space-y-6">
            <div class="bg-gradient-to-r from-[#0B6B3A] to-[#064E29] text-white rounded-2xl p-6 sm:p-8 shadow-md flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
              <div>
                <span class="px-3 py-1 rounded-full bg-[#D97706] text-white font-extrabold text-xs">SPMB / PPDB TA ${info.tahunAjaran}</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold mt-3">Penerimaan Peserta Didik Baru</h2>
                <p class="text-emerald-100 text-sm sm:text-base mt-2 max-w-2xl">
                  Bergabunglah bersama SMAS Addaraen Makassar. Pendaftaran mudah dari rumah melalui formulir online atau dibantu langsung oleh panitia di sekolah.
                </p>
              </div>
              <button onclick="navigateTo('ppdb', 'daftar')" class="px-6 py-3.5 rounded-xl bg-[#D97706] hover:bg-amber-500 text-white font-extrabold text-sm shadow-lg shrink-0 flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i> Isi Formulir Sekarang
              </button>
            </div>

            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
              <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-6">Alur Pendaftaran Online (Step-by-Step)</h3>
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                  <span class="w-8 h-8 rounded-full bg-[#0B6B3A] text-white font-bold text-sm flex items-center justify-center mb-3">1</span>
                  <h4 class="font-bold text-sm text-slate-900">Isi Biodata Online</h4>
                  <p class="text-xs text-slate-600 mt-1">Lengkapi data calon siswa, asal sekolah (SMP Addaraen / Umum), dan data orang tua.</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                  <span class="w-8 h-8 rounded-full bg-[#0B6B3A] text-white font-bold text-sm flex items-center justify-center mb-3">2</span>
                  <h4 class="font-bold text-sm text-slate-900">Unggah Berkas</h4>
                  <p class="text-xs text-slate-600 mt-1">Unggah scan/foto KK, Akta Kelahiran, SKL/Ijazah SMP, dan Pas Foto (PDF/JPG/PNG maks 2MB).</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                  <span class="w-8 h-8 rounded-full bg-[#0B6B3A] text-white font-bold text-sm flex items-center justify-center mb-3">3</span>
                  <h4 class="font-bold text-sm text-slate-900">Cetak Bukti Daftar</h4>
                  <p class="text-xs text-slate-600 mt-1">Sistem otomatis menerbitkan Nomor Pendaftaran unik & Kartu Bukti Pendaftaran PDF.</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                  <span class="w-8 h-8 rounded-full bg-[#D97706] text-white font-bold text-sm flex items-center justify-center mb-3">4</span>
                  <h4 class="font-bold text-sm text-slate-900">Verifikasi & Hasil</h4>
                  <p class="text-xs text-slate-600 mt-1">Panitia memverifikasi berkas dan hasil kelulusan dapat dicek melalui menu Cek Status.</p>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-4">
                <h3 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                  <i class="fa-solid fa-route text-[#0B6B3A]"></i> Jalur & Jadwal Pendaftaran
                </h3>
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                  <div class="flex items-center justify-between">
                    <h4 class="font-bold text-[#064E29] text-sm">1. Jalur Khusus Lulusan SMP Addaraen</h4>
                    <span class="text-[11px] font-bold bg-[#0B6B3A] text-white px-2.5 py-0.5 rounded-full">Prioritas Yayasan</span>
                  </div>
                  <p class="text-xs text-slate-700 mt-1.5">Diperuntukkan bagi alumni SMP Addaraen Makassar. Mendapatkan bebas biaya formulir pendaftaran dan prioritas beasiswa pembinaan Yayasan Addaraen.</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                  <h4 class="font-bold text-amber-900 text-sm">2. Jalur Reguler / Umum</h4>
                  <p class="text-xs text-slate-700 mt-1.5">Terbuka untuk seluruh lulusan SMP / MTs Negeri maupun Swasta dari Kota Makassar dan daerah lainnya.</p>
                </div>
                <div class="grid grid-cols-2 gap-3 pt-2">
                  <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-[11px] font-bold text-slate-500">GELOMBANG I</p>
                    <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">${info.gelombang1}</p>
                  </div>
                  <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-[11px] font-bold text-slate-500">GELOMBANG II</p>
                    <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">${info.gelombang2}</p>
                  </div>
                </div>
              </div>

              <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
                <h3 class="text-lg font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                  <i class="fa-solid fa-folder-open text-[#D97706]"></i> Persyaratan Dokumen
                </h3>
                <ul class="space-y-2.5 text-sm text-slate-700">
                  ${info.syarat.map(s => `
                    <li class="flex items-start gap-2.5">
                      <i class="fa-solid fa-circle-check text-[#15803D] mt-1 shrink-0"></i>
                      <span>${s}</span>
                    </li>
                  `).join('')}
                </ul>
              </div>
            </div>
          </div>
        `;
      } else if (sub === 'daftar') {
        contentHtml = `
          <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 max-w-4xl mx-auto">
            <div class="border-b border-slate-200 pb-5 mb-6 flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-white p-0.5 border border-emerald-200 flex items-center justify-center overflow-hidden shrink-0">
                <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-10 h-10')" />
              </div>
              <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#0B6B3A] bg-emerald-50 px-3 py-1 rounded-full">Formulir Elektronik</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1.5">Formulir Pendaftaran Siswa Baru (PPDB Online)</h2>
              </div>
            </div>

            <form id="ppdb-form" onsubmit="handlePPDBSubmit(event)" class="space-y-8">
              <!-- BAGIAN A -->
              <div class="bg-emerald-50/70 p-5 rounded-2xl border border-emerald-200 space-y-4">
                <h3 class="font-bold text-base text-[#064E29] flex items-center gap-2">
                  <span class="w-6 h-6 rounded-full bg-[#0B6B3A] text-white text-xs flex items-center justify-center">A</span>
                  Pilihan Jalur & Asal Sekolah (SMP/MTs)
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jalur Pendaftaran *</label>
                    <select id="ppdb-jalur" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none">
                      <option value="Jalur Reguler / Umum">Jalur Reguler / Umum</option>
                      <option value="Jalur Khusus SMP Addaraen">Jalur Khusus Lulusan SMP Addaraen</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Sekolah (SMP / MTs) *</label>
                    <div class="flex gap-2">
                      <input type="text" id="ppdb-asal" required placeholder="Contoh: SMP Negeri 21 Makassar" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                      <button type="button" onclick="setAsalSMPAddaraen()" class="px-3 py-2 rounded-xl bg-[#D97706] hover:bg-amber-600 text-white font-bold text-xs whitespace-nowrap shadow-xs transition" title="Klik jika lulusan SMP Addaraen">
                        <i class="fa-solid fa-bolt mr-1"></i>SMP Addaraen
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- BAGIAN B -->
              <div class="space-y-4">
                <h3 class="font-bold text-base text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-2">
                  <span class="w-6 h-6 rounded-full bg-[#0B6B3A] text-white text-xs flex items-center justify-center">B</span>
                  Data Lengkap Calon Peserta Didik
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap (Sesuai Akta/Ijazah) *</label>
                    <input type="text" id="ppdb-nama" required placeholder="Masukkan nama lengkap calon siswa" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NISN (10 Digit) *</label>
                    <input type="text" id="ppdb-nisn" required pattern="[0-9]{10}" maxlength="10" placeholder="Contoh: 0114589231" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (16 Digit Sesuai KK) *</label>
                    <input type="text" id="ppdb-nik" required pattern="[0-9]{16}" maxlength="16" placeholder="Contoh: 7371091205110002" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir *</label>
                    <input type="text" id="ppdb-tempat-lahir" required placeholder="Contoh: Makassar" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir *</label>
                    <input type="date" id="ppdb-tgl-lahir" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin *</label>
                    <select id="ppdb-jk" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none">
                      <option value="Laki-laki">Laki-laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Agama *</label>
                    <select id="ppdb-agama" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none">
                      <option value="Islam">Islam</option>
                      <option value="Kristen">Kristen</option>
                      <option value="Katolik">Katolik</option>
                      <option value="Hindu">Hindu</option>
                      <option value="Buddha">Buddha</option>
                    </select>
                  </div>
                  <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. HP / WhatsApp Aktif Siswa *</label>
                    <input type="tel" id="ppdb-hp" required placeholder="Contoh: 085299112233" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap Domisili *</label>
                    <textarea id="ppdb-alamat" rows="2" required placeholder="Nama jalan, lorong, nomor rumah, kelurahan, kecamatan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none"></textarea>
                  </div>
                </div>
              </div>

              <!-- BAGIAN C -->
              <div class="space-y-4">
                <h3 class="font-bold text-base text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-2">
                  <span class="w-6 h-6 rounded-full bg-[#0B6B3A] text-white text-xs flex items-center justify-center">C</span>
                  Data Orang Tua / Wali
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Ayah Kandung *</label>
                    <input type="text" id="ppdb-ayah" required placeholder="Nama lengkap ayah" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Ibu Kandung *</label>
                    <input type="text" id="ppdb-ibu" required placeholder="Nama lengkap ibu" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pekerjaan Orang Tua / Wali *</label>
                    <input type="text" id="ppdb-pekerjaan" required placeholder="Contoh: Wiraswasta / PNS / Karyawan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pendidikan Terakhir Orang Tua *</label>
                    <select id="ppdb-pendidikan-ortu" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none">
                      <option value="SD / Sederajat">SD / Sederajat</option>
                      <option value="SMP / Sederajat">SMP / Sederajat</option>
                      <option value="SMA / Sederajat" selected>SMA / Sederajat</option>
                      <option value="D3">Diploma (D3)</option>
                      <option value="S1">Sarjana (S1)</option>
                      <option value="S2 / S3">Pascasarjana (S2 / S3)</option>
                    </select>
                  </div>
                  <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp Orang Tua / Wali *</label>
                    <input type="tel" id="ppdb-hp-ortu" required placeholder="Contoh: 081241003050" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                </div>
              </div>

              <!-- BAGIAN D: UNGGAH DOKUMEN -->
              <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-2 gap-1">
                  <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-[#0B6B3A] text-white text-xs flex items-center justify-center">D</span>
                    Unggah Dokumen Persyaratan
                  </h3>
                  <span class="text-xs font-semibold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-lg">Format: PDF / JPG / PNG • Maksimal 2MB per file</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  ${[
                    { key: 'kk', label: '1. Kartu Keluarga (KK) *', accept: '.pdf,.jpg,.jpeg,.png' },
                    { key: 'akta', label: '2. Akta Kelahiran *', accept: '.pdf,.jpg,.jpeg,.png' },
                    { key: 'skl', label: '3. Ijazah / SKL SMP *', accept: '.pdf,.jpg,.jpeg,.png' },
                    { key: 'foto', label: '4. Pas Foto Terbaru (3x4) *', accept: '.jpg,.jpeg,.png,.pdf' }
                  ].map(doc => `
                    <div class="p-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 hover:border-[#0B6B3A] transition">
                      <label class="block text-xs font-bold text-slate-800 mb-2">${doc.label}</label>
                      <input type="file" id="file-${doc.key}" accept="${doc.accept}" required onchange="validateFileUpload(this, '${doc.key}')"
                        class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0B6B3A] file:text-white hover:file:bg-[#15803D] cursor-pointer" />
                      <div id="status-file-${doc.key}" class="mt-2 text-xs text-slate-500">Belum ada file dipilih.</div>
                    </div>
                  `).join('')}
                </div>
              </div>

              <!-- Verifikasi Keamanan -->
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between flex-wrap gap-3">
                <label class="flex items-center gap-3 cursor-pointer select-none">
                  <input type="checkbox" id="ppdb-captcha" required class="w-5 h-5 rounded text-[#0B6B3A] focus:ring-[#0B6B3A]" />
                  <span class="text-xs sm:text-sm font-semibold text-slate-700">Saya menyatakan data yang diisi adalah benar & bukan robot (Proteksi reCAPTCHA).</span>
                </label>
                <span class="text-[11px] text-slate-400 font-mono"><i class="fa-solid fa-shield-halved text-[#15803D] mr-1"></i>SSL & File Guard Aktif</span>
              </div>

              <div class="pt-2 flex flex-col sm:flex-row gap-3 justify-end">
                <button type="reset" onclick="resetFilePreviews()" class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 font-bold text-sm hover:bg-slate-100">Reset Formulir</button>
                <button type="submit" class="px-7 py-3.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-extrabold text-sm shadow-lg flex items-center justify-center gap-2">
                  <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran & Cetak Bukti
                </button>
              </div>
            </form>
          </div>
        `;
      } else if (sub === 'cek') {
        contentHtml = `
          <div class="max-w-3xl mx-auto space-y-6">
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
              <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Cek Status Pendaftaran PPDB</h2>
              <p class="text-xs sm:text-sm text-slate-500 mt-1">Masukkan <strong>Nomor Pendaftaran</strong> (contoh: <code class="bg-slate-100 px-1.5 py-0.5 rounded font-bold text-[#0B6B3A]">PPDB-2026-1001</code>) atau <strong>NISN</strong> (contoh: <code class="bg-slate-100 px-1.5 py-0.5 rounded font-bold text-[#0B6B3A]">0118923410</code>) untuk melihat hasil verifikasi.</p>

              <form onsubmit="handleCekStatus(event)" class="mt-5 flex flex-col sm:flex-row gap-3">
                <input type="text" id="cek-query-input" required placeholder="Ketik Nomor Pendaftaran atau NISN..."
                  class="flex-1 px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-sm shadow flex items-center justify-center gap-2">
                  <i class="fa-solid fa-magnifying-glass"></i> Cek Status
                </button>
              </form>

              <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-400 font-medium">Uji cepat data contoh:</span>
                ${appState.pendaftar.slice(0, 3).map(p => `
                  <button type="button" onclick="quickCekStatus('${p.noPendaftaran}')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-100 text-slate-700 hover:text-[#0B6B3A] font-mono font-semibold transition">
                    ${p.noPendaftaran}
                  </button>
                `).join('')}
              </div>
            </div>

            <div id="cek-status-result"></div>
          </div>
        `;
      }

      return `
        <div class="tab-fade max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
          <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-wider text-[#D97706]">SPMB / PPDB Online</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Portal Penerimaan Peserta Didik Baru</h1>
          </div>
          <div class="flex gap-2 overflow-x-auto pb-3 mb-6">
            ${tabs.map(t => `
              <button onclick="navigateTo('ppdb', '${t.id}')"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition flex items-center gap-2 ${sub === t.id ? 'bg-[#0B6B3A] text-white shadow' : 'bg-white text-slate-700 border border-slate-200 hover:bg-emerald-50'}">
                <i class="fa-solid ${t.icon}"></i> ${t.label}
              </button>
            `).join('')}
          </div>
          ${contentHtml}
        </div>
      `;
    }

    function setAsalSMPAddaraen() {
      const asalInput = document.getElementById('ppdb-asal');
      const jalurSelect = document.getElementById('ppdb-jalur');
      if (asalInput) asalInput.value = 'SMP Addaraen Makassar';
      if (jalurSelect) jalurSelect.value = 'Jalur Khusus SMP Addaraen';
      showToast('Asal sekolah diatur ke SMP Addaraen Makassar (Jalur Khusus).', 'info');
    }

    function validateFileUpload(inputEl, key) {
      const statusEl = document.getElementById(`status-file-${key}`);
      const file = inputEl.files && inputEl.files[0];
      if (!file) {
        uploadedFilesTemp[key] = null;
        statusEl.innerHTML = 'Belum ada file dipilih.';
        return;
      }

      const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
      const maxSizeBytes = 2 * 1024 * 1024;

      if (!allowedTypes.includes(file.type)) {
        inputEl.value = '';
        uploadedFilesTemp[key] = null;
        statusEl.innerHTML = `<span class="text-red-600 font-bold"><i class="fa-solid fa-circle-xmark mr-1"></i>Format ditolak! Hanya menerima PDF, JPG, atau PNG.</span>`;
        showToast(`Format file ${file.name} tidak valid (harus PDF/JPG/PNG).`, 'error');
        return;
      }

      if (file.size > maxSizeBytes) {
        inputEl.value = '';
        uploadedFilesTemp[key] = null;
        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        statusEl.innerHTML = `<span class="text-red-600 font-bold"><i class="fa-solid fa-circle-xmark mr-1"></i>Ukuran terlalu besar (${sizeMB} MB). Maksimal 2 MB!</span>`;
        showToast(`Ukuran file ${file.name} melebihi batas 2MB.`, 'error');
        return;
      }

      const sizeKB = Math.round(file.size / 1024);
      uploadedFilesTemp[key] = `${file.name} (${sizeKB} KB)`;
      statusEl.innerHTML = `<span class="text-[#0B6B3A] font-bold"><i class="fa-solid fa-circle-check mr-1"></i>Valid: ${file.name} (${sizeKB} KB)</span>`;
    }

    function resetFilePreviews() {
      uploadedFilesTemp = { kk: null, akta: null, skl: null, foto: null };
      ['kk', 'akta', 'skl', 'foto'].forEach(k => {
        const el = document.getElementById(`status-file-${k}`);
        if (el) el.innerHTML = 'Belum ada file dipilih.';
      });
    }

    function handlePPDBSubmit(e) {
      e.preventDefault();
      if (!uploadedFilesTemp.kk || !uploadedFilesTemp.akta || !uploadedFilesTemp.skl || !uploadedFilesTemp.foto) {
        showToast('Harap unggah seluruh 4 dokumen persyaratan yang valid (maks 2MB).', 'error');
        return;
      }

      const randomNum = Math.floor(1004 + Math.random() * 8995);
      const noReg = `PPDB-2026-${randomNum}`;
      const today = new Date().toISOString().split('T')[0];

      const newRegistrant = {
        noPendaftaran: noReg,
        tanggalDaftar: today,
        jalur: document.getElementById('ppdb-jalur').value,
        nama: document.getElementById('ppdb-nama').value.trim(),
        nisn: document.getElementById('ppdb-nisn').value.trim(),
        nik: document.getElementById('ppdb-nik').value.trim(),
        tempatLahir: document.getElementById('ppdb-tempat-lahir').value.trim(),
        tanggalLahir: document.getElementById('ppdb-tgl-lahir').value,
        jenisKelamin: document.getElementById('ppdb-jk').value,
        agama: document.getElementById('ppdb-agama').value,
        alamat: document.getElementById('ppdb-alamat').value.trim(),
        noHp: document.getElementById('ppdb-hp').value.trim(),
        asalSekolah: document.getElementById('ppdb-asal').value.trim(),
        namaAyah: document.getElementById('ppdb-ayah').value.trim(),
        namaIbu: document.getElementById('ppdb-ibu').value.trim(),
        pekerjaanOrtu: document.getElementById('ppdb-pekerjaan').value.trim(),
        pendidikanOrtu: document.getElementById('ppdb-pendidikan-ortu').value,
        noHpOrtu: document.getElementById('ppdb-hp-ortu').value.trim(),
        status: 'Menunggu Verifikasi',
        catatanPanitia: 'Pendaftaran online berhasil diterima. Menunggu verifikasi kelengkapan berkas oleh panitia PPDB SMAS Addaraen.',
        dokumen: { ...uploadedFilesTemp }
      };

      appState.pendaftar.unshift(newRegistrant);
      saveState();
      resetFilePreviews();
      e.target.reset();

      showToast(`Pendaftaran berhasil! Nomor Anda: ${noReg}`, 'success');
      showBuktiPendaftaranModal(newRegistrant);
    }

    // Kartu Bukti Pendaftaran Resmi dengan Logo Yayasan Addaraen Makassar
    function showBuktiPendaftaranModal(data) {
      openModal(`
        <div id="printable-area" class="p-6 sm:p-8">
          <div class="flex items-center justify-between border-b-2 border-[#0B6B3A] pb-4 mb-5">
            <div class="flex items-center gap-3.5">
              <div class="w-14 h-14 rounded-xl bg-white p-0.5 border border-emerald-200 flex items-center justify-center overflow-hidden shrink-0">
                <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen Makassar" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-12 h-12')" />
              </div>
              <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#0B6B3A]">Yayasan Addaraen Makassar</p>
                <h3 class="font-extrabold text-base sm:text-lg text-slate-900">KARTU BUKTI PENDAFTARAN PPDB</h3>
                <p class="text-xs text-slate-600">SMAS ADDARAEN MAKASSAR (NPSN: 40310209)</p>
                <p class="text-[11px] text-slate-500">Jl. Sultan Alauddin No. 305 A, Kec. Rappocini, Makassar</p>
              </div>
            </div>
            <button onclick="closeModal()" class="no-print p-2 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
              <i class="fa-solid fa-xmark text-lg"></i>
            </button>
          </div>

          <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
              <p class="text-xs text-[#0B6B3A] font-semibold">Nomor Pendaftaran Resmi:</p>
              <p class="text-xl font-extrabold font-mono text-[#064E29]">${data.noPendaftaran}</p>
            </div>
            <div class="sm:text-right">
              <p class="text-xs text-slate-500">Tanggal Daftar: <strong>${formatTanggalIndo(data.tanggalDaftar)}</strong></p>
              <div class="mt-1">${getStatusBadge(data.status)}</div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl p-4">
            <div><span class="text-slate-500">Nama Lengkap:</span> <strong class="block text-slate-900">${data.nama}</strong></div>
            <div><span class="text-slate-500">NISN / NIK:</span> <strong class="block text-slate-900">${data.nisn} / ${data.nik}</strong></div>
            <div><span class="text-slate-500">Tempat, Tgl Lahir:</span> <strong class="block text-slate-900">${data.tempatLahir}, ${formatTanggalIndo(data.tanggalLahir)}</strong></div>
            <div><span class="text-slate-500">Jenis Kelamin / Agama:</span> <strong class="block text-slate-900">${data.jenisKelamin} / ${data.agama}</strong></div>
            <div><span class="text-slate-500">Asal Sekolah:</span> <strong class="block text-slate-900">${data.asalSekolah}</strong></div>
            <div><span class="text-slate-500">Jalur Pendaftaran:</span> <strong class="block text-[#0B6B3A]">${data.jalur}</strong></div>
            <div><span class="text-slate-500">Nama Orang Tua (Ayah / Ibu):</span> <strong class="block text-slate-900">${data.namaAyah} / ${data.namaIbu}</strong></div>
            <div><span class="text-slate-500">No. WA Siswa / Ortu:</span> <strong class="block text-slate-900">${data.noHp} / ${data.noHpOrtu}</strong></div>
          </div>

          <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
            <p class="font-bold text-slate-700 mb-1.5">Dokumen Terunggah:</p>
            <div class="grid grid-cols-2 gap-1.5 text-slate-600">
              <span><i class="fa-solid fa-check text-[#15803D] mr-1"></i>KK: ${data.dokumen.kk}</span>
              <span><i class="fa-solid fa-check text-[#15803D] mr-1"></i>Akta: ${data.dokumen.akta}</span>
              <span><i class="fa-solid fa-check text-[#15803D] mr-1"></i>SKL/Ijazah: ${data.dokumen.skl}</span>
              <span><i class="fa-solid fa-check text-[#15803D] mr-1"></i>Pas Foto: ${data.dokumen.foto}</span>
            </div>
          </div>

          <div class="mt-6 flex flex-wrap justify-end gap-3 no-print">
            <button onclick="copyTextFallback('${data.noPendaftaran}', 'Nomor Pendaftaran')" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-bold text-xs hover:bg-slate-50">
              <i class="fa-regular fa-copy mr-1"></i> Salin No. Pendaftaran
            </button>
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-xs shadow flex items-center gap-2">
              <i class="fa-solid fa-print"></i> Cetak / Simpan PDF Bukti
            </button>
          </div>
        </div>
      `);
    }

    function quickCekStatus(noReg) {
      const input = document.getElementById('cek-query-input');
      if (input) {
        input.value = noReg;
        renderCekStatusResult(noReg);
      }
    }

    function handleCekStatus(e) {
      e.preventDefault();
      const q = document.getElementById('cek-query-input').value.trim();
      renderCekStatusResult(q);
    }

    function renderCekStatusResult(query) {
      const container = document.getElementById('cek-status-result');
      const found = appState.pendaftar.find(p =>
        p.noPendaftaran.toLowerCase() === query.toLowerCase() || p.nisn === query
      );

      if (!found) {
        container.innerHTML = `
          <div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center">
            <i class="fa-solid fa-circle-xmark text-3xl text-red-600 mb-2"></i>
            <h3 class="font-bold text-base text-red-900">Data Pendaftaran Tidak Ditemukan</h3>
            <p class="text-xs sm:text-sm text-red-700 mt-1">Nomor Pendaftaran atau NISN <strong>"${query}"</strong> tidak terdaftar. Pastikan penulisan sudah benar.</p>
          </div>
        `;
        return;
      }

      container.innerHTML = `
        <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md border-2 border-[#0B6B3A] space-y-5 tab-fade">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
              <span class="text-xs font-mono font-bold text-[#0B6B3A]">${found.noPendaftaran}</span>
              <h3 class="text-xl font-extrabold text-slate-900">${found.nama}</h3>
              <p class="text-xs text-slate-500">NISN: ${found.nisn} • Asal: ${found.asalSekolah}</p>
            </div>
            <div>${getStatusBadge(found.status)}</div>
          </div>

          <div class="p-4 rounded-xl ${found.status === 'Diterima' ? 'bg-emerald-50 border-emerald-200 text-[#064E29]' : found.status === 'Berkas Perlu Perbaikan' ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-slate-50 border-slate-200 text-slate-800'} border">
            <p class="text-xs font-bold uppercase tracking-wider mb-1"><i class="fa-solid fa-comment-dots mr-1.5"></i>Catatan Panitia PPDB:</p>
            <p class="text-sm leading-relaxed">${found.catatanPanitia}</p>
          </div>

          <div class="flex flex-wrap justify-between items-center gap-3 pt-2">
            <span class="text-xs text-slate-500">Jalur: <strong>${found.jalur}</strong></span>
            <button onclick='showBuktiPendaftaranModal(${JSON.stringify(found).replace(/'/g, "&#39;")})' class="px-4 py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-xs flex items-center gap-2">
              <i class="fa-solid fa-id-card"></i> Lihat & Cetak Kartu Bukti
            </button>
          </div>
        </div>
      `;
    }

    // =========================================================================
    // 7. HALAMAN BERITA, PENGUMUMAN & GALERI (FR-05)
    // =========================================================================
    function renderBerita() {
      const filteredBerita = appState.berita.filter(b => {
        const matchKat = beritaFilterKategori === 'Semua' || b.kategori === beritaFilterKategori;
        const matchSearch = b.judul.toLowerCase().includes(beritaSearchQuery.toLowerCase()) ||
                            b.ringkasan.toLowerCase().includes(beritaSearchQuery.toLowerCase());
        return matchKat && matchSearch;
      });

      const filteredGaleri = appState.galeri.filter(g =>
        galeriFilterKategori === 'Semua' || g.kategori === galeriFilterKategori
      );

      return `
        <div class="tab-fade max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-14">
          <!-- ARTIKEL & PENGUMUMAN -->
          <section>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
              <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#0B6B3A]">Publikasi Sekolah</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Berita, Prestasi & Pengumuman Resmi</h1>
              </div>

              <div class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative">
                  <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                  <input type="text" value="${beritaSearchQuery}" oninput="updateBeritaSearch(this.value)" placeholder="Cari judul berita..."
                    class="pl-9 pr-4 py-2 rounded-xl border border-slate-300 bg-white text-sm w-full sm:w-60 focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                </div>
                <select onchange="updateBeritaKategori(this.value)" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none">
                  <option value="Semua" ${beritaFilterKategori === 'Semua' ? 'selected' : ''}>Semua Kategori</option>
                  <option value="Berita Sekolah" ${beritaFilterKategori === 'Berita Sekolah' ? 'selected' : ''}>Berita Sekolah</option>
                  <option value="Prestasi" ${beritaFilterKategori === 'Prestasi' ? 'selected' : ''}>Prestasi</option>
                  <option value="Pengumuman Resmi" ${beritaFilterKategori === 'Pengumuman Resmi' ? 'selected' : ''}>Pengumuman Resmi</option>
                </select>
              </div>
            </div>

            ${filteredBerita.length === 0 ? `
              <div class="bg-white rounded-2xl p-10 text-center border border-slate-200 text-slate-500">
                Tidak ada artikel yang sesuai dengan pencarian Anda.
              </div>
            ` : `
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                ${filteredBerita.map(b => `
                  <article class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                      <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold ${b.kategori === 'Prestasi' ? 'bg-amber-100 text-amber-800' : b.kategori === 'Pengumuman Resmi' ? 'bg-emerald-100 text-[#0B6B3A]' : 'bg-slate-100 text-slate-700'}">${b.kategori}</span>
                        <span class="text-xs text-slate-400"><i class="fa-regular fa-calendar mr-1"></i>${formatTanggalIndo(b.tanggal)}</span>
                      </div>
                      <h2 class="text-lg font-extrabold text-slate-900 mb-2 leading-snug">${b.judul}</h2>
                      <p class="text-sm text-slate-600 leading-relaxed mb-4">${b.ringkasan}</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                      <button onclick="openBeritaModal(${b.id})" class="px-4 py-2 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white text-xs font-bold transition">
                        Baca Artikel Lengkap
                      </button>
                      <div class="flex items-center gap-2">
                        <a href="https://wa.me/?text=${encodeURIComponent(b.judul + ' - SMAS Addaraen Makassar')}" target="_blank" rel="noopener"
                          class="p-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#0B6B3A] text-xs font-bold" title="Bagikan ke WhatsApp">
                          <i class="fa-brands fa-whatsapp text-base"></i>
                        </a>
                        <button onclick="copyTextFallback(window.location.href, 'Tautan artikel')" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs" title="Salin Tautan">
                          <i class="fa-solid fa-share-nodes"></i>
                        </button>
                      </div>
                    </div>
                  </article>
                `).join('')}
              </div>
            `}
          </section>

          <!-- GALERI FOTO & VIDEO YOUTUBE SEKOLAH -->
          <section class="pt-6 border-t border-slate-200">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
              <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#D97706]">Dokumentasi Visual</p>
                <h2 class="text-2xl font-extrabold text-slate-900">Galeri Foto & Video Kegiatan</h2>
              </div>
              <div class="flex gap-2 flex-wrap">
                ${['Semua', 'Fasilitas', 'Kegiatan Siswa', 'Ekstrakurikuler'].map(kat => `
                  <button onclick="updateGaleriKategori('${kat}')"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition ${galeriFilterKategori === kat ? 'bg-[#0B6B3A] text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-emerald-50'}">
                    ${kat}
                  </button>
                `).join('')}
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
              ${filteredGaleri.map(g => `
                <div onclick="openGaleriLightbox(${g.id})" class="cursor-pointer group bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200 hover:shadow-md transition">
                  ${g.image ? `
                    <div class="h-52 relative overflow-hidden bg-slate-900">
                      <img src="${g.image}" alt="${g.judul}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.parentElement.innerHTML='<div class=\\'h-52 bg-gradient-to-br ${g.warna} p-6 flex items-center justify-center text-white\\'><i class=\\'fa-solid ${g.icon} text-5xl\\'></i></div>'" />
                      <span class="absolute top-3 left-3 text-xs font-bold bg-black/60 text-white px-3 py-1 rounded-full">${g.kategori}</span>
                      <span class="absolute bottom-3 right-3 text-xs font-bold bg-white/90 text-slate-900 px-2.5 py-1 rounded-lg"><i class="fa-solid fa-expand mr-1"></i>Perbesar</span>
                    </div>
                  ` : `
                    <div class="h-52 bg-gradient-to-br ${g.warna} p-6 flex flex-col justify-between text-white">
                      <span class="self-start text-xs font-bold bg-black/25 px-3 py-1 rounded-full">${g.kategori}</span>
                      <i class="fa-solid ${g.icon} text-5xl text-white/90 group-hover:scale-110 transition-transform self-center my-auto"></i>
                    </div>
                  `}
                  <div class="p-5">
                    <h3 class="font-bold text-base text-slate-900">${g.judul}</h3>
                    <p class="text-xs text-slate-600 mt-1">${g.desc}</p>
                  </div>
                </div>
              `).join('')}
            </div>

            <!-- Embed Video Profil Kanal YouTube Sekolah -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
              <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-xl">
                  <i class="fa-brands fa-youtube"></i>
                </div>
                <div>
                  <h3 class="font-extrabold text-lg text-slate-900">Video Profil & Dokumentasi Kanal YouTube SMAS Addaraen</h3>
                  <p class="text-xs text-slate-500">Cuplikan aktivitas pembelajaran, ekstrakurikuler, dan lingkungan kampus.</p>
                </div>
              </div>
              <div class="aspect-video max-w-3xl mx-auto rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 relative flex flex-col items-center justify-center text-white p-6 text-center">
                <img src="${GEDUNG_SEKOLAH_SRC}" alt="Sampul Video SMAS Addaraen" class="absolute inset-0 w-full h-full object-cover opacity-30" onerror="this.style.display='none'" />
                <div class="relative z-10 flex flex-col items-center">
                  <i class="fa-brands fa-youtube text-6xl text-red-500 mb-3 drop-shadow"></i>
                  <h4 class="font-bold text-lg">Profil SMAS Addaraen Makassar — Membangun Generasi Qur'ani & Berprestasi</h4>
                  <p class="text-xs text-slate-200 max-w-md mt-1 mb-4">Kanal Resmi Yayasan Addaraen Makassar • Jl. Sultan Alauddin No. 305 A</p>
                  <a href="https://www.youtube.com/results?search_query=SMA+Addaraen+Makassar" target="_blank" rel="noopener"
                    class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs flex items-center gap-2 shadow">
                    <i class="fa-solid fa-play"></i> Tonton di Kanal YouTube Sekolah
                  </a>
                </div>
              </div>
            </div>
          </section>
        </div>
      `;
    }

    function openGaleriLightbox(id) {
      const g = appState.galeri.find(item => item.id === id);
      if (!g) return;
      openModal(`
        <div class="p-4 sm:p-6">
          <div class="flex items-center justify-between mb-3">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-[#0B6B3A]">${g.kategori}</span>
            <button onclick="closeModal()" class="p-2 rounded-lg text-slate-400 hover:bg-slate-100"><i class="fa-solid fa-xmark text-lg"></i></button>
          </div>
          ${g.image ? `
            <div class="rounded-xl overflow-hidden bg-slate-900 mb-4">
              <img src="${g.image}" alt="${g.judul}" class="w-full max-h-[60vh] object-contain mx-auto" onerror="renderBuildingFallback(this.parentElement)" />
            </div>
          ` : `
            <div class="h-60 rounded-xl bg-gradient-to-br ${g.warna} flex items-center justify-center text-white mb-4">
              <i class="fa-solid ${g.icon} text-6xl"></i>
            </div>
          `}
          <h3 class="font-extrabold text-lg text-slate-900">${g.judul}</h3>
          <p class="text-sm text-slate-600 mt-1">${g.desc}</p>
        </div>
      `, 'max-w-3xl');
    }

    function updateBeritaSearch(val) {
      beritaSearchQuery = val;
      renderApp();
    }
    function updateBeritaKategori(val) {
      beritaFilterKategori = val;
      renderApp();
    }
    function updateGaleriKategori(val) {
      galeriFilterKategori = val;
      renderApp();
    }

    function openBeritaModal(id) {
      const b = appState.berita.find(item => item.id === id);
      if (!b) return;
      openModal(`
        <div class="p-6 sm:p-8">
          <div class="flex items-center justify-between gap-2 mb-4">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-[#0B6B3A]">${b.kategori}</span>
            <button onclick="closeModal()" class="p-2 rounded-lg text-slate-400 hover:bg-slate-100"><i class="fa-solid fa-xmark text-lg"></i></button>
          </div>
          <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug mb-2">${b.judul}</h2>
          <p class="text-xs text-slate-500 mb-6 pb-4 border-b border-slate-100">
            <i class="fa-regular fa-calendar mr-1"></i>${formatTanggalIndo(b.tanggal)} • Oleh: <strong>${b.penulis}</strong>
          </p>
          <div class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line mb-6">${b.konten}</div>
          <div class="pt-4 border-t border-slate-100 flex flex-wrap justify-between items-center gap-3">
            <a href="https://wa.me/?text=${encodeURIComponent(b.judul + '\n\n' + b.ringkasan)}" target="_blank" rel="noopener"
              class="px-4 py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-xs flex items-center gap-2">
              <i class="fa-brands fa-whatsapp text-base"></i> Bagikan ke WhatsApp
            </a>
            <button onclick="closeModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">Tutup</button>
          </div>
        </div>
      `);
    }

    // =========================================================================
    // 8. HALAMAN KONTAK & LOKASI (FR-06)
    // =========================================================================
    function renderKontak() {
      const p = appState.schoolProfile;
      return `
        <div class="tab-fade max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
          <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0B6B3A]">Hubungi Kami</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Kontak, Lokasi & Layanan Informasi</h1>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-6">
              <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-emerald-100 text-[#0B6B3A] flex items-center justify-center shrink-0"><i class="fa-solid fa-location-dot"></i></div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Alamat Sekolah</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">${p.alamat}</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-amber-100 text-[#D97706] flex items-center justify-center shrink-0"><i class="fa-brands fa-whatsapp"></i></div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Telepon & WhatsApp TU</h3>
                    <p class="text-xs text-slate-600 mt-1">${p.telepon}</p>
                    <a href="https://wa.me/6281241003050?text=Assalamualaikum%20Admin%20SMAS%20Addaraen%20Makassar" target="_blank" rel="noopener" class="inline-block mt-1 text-xs font-bold text-[#0B6B3A] hover:underline">Chat WhatsApp Langsung →</a>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-emerald-100 text-[#0B6B3A] flex items-center justify-center shrink-0"><i class="fa-solid fa-envelope"></i></div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Email Resmi</h3>
                    <p class="text-xs text-slate-600 mt-1">${p.email}</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-amber-100 text-[#D97706] flex items-center justify-center shrink-0"><i class="fa-regular fa-clock"></i></div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Jam Operasional Layanan</h3>
                    <p class="text-xs text-slate-600 mt-1">Senin – Sabtu: 07.15 – 15.30 WITA</p>
                  </div>
                </div>
              </div>

              <!-- Peta Lokasi Interaktif Koordinat -5.1874, 119.4420 -->
              <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-2">
                  <div>
                    <h3 class="font-bold text-base text-slate-900">Peta Lokasi SMAS Addaraen Makassar</h3>
                    <p class="text-xs text-slate-500">Titik Koordinat: <code>-5.1874, 119.4420</code> (Jl. Sultan Alauddin, Rappocini)</p>
                  </div>
                  <a href="https://www.google.com/maps/dir/?api=1&destination=-5.1874,119.4420" target="_blank" rel="noopener"
                    class="px-4 py-2 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-xs inline-flex items-center gap-2 self-start">
                    <i class="fa-solid fa-diamond-turn-right"></i> Petunjuk Arah (Google Maps)
                  </a>
                </div>
                <div class="rounded-xl overflow-hidden border border-slate-200 h-72 bg-slate-100">
                  <iframe
                    title="Peta Lokasi SMAS Addaraen Makassar"
                    width="100%" height="100%" frameborder="0" style="border:0"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=119.4350%2C-5.1920%2C119.4490%2C-5.1825&layer=mapnik&marker=-5.1874%2C119.4420"
                    allowfullscreen>
                  </iframe>
                </div>
              </div>
            </div>

            <div class="lg:col-span-5">
              <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
                <h2 class="text-xl font-extrabold text-slate-900 mb-1">Kirim Pesan / Pertanyaan</h2>
                <p class="text-xs sm:text-sm text-slate-500 mb-6">Pesan Anda akan diteruskan langsung ke Tata Usaha & Panitia PPDB SMAS Addaraen.</p>
                <form onsubmit="handleKontakSubmit(event)" class="space-y-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" required placeholder="Nama Anda" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / Telepon *</label>
                    <input type="tel" required placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Subjek Pertanyaan *</label>
                    <select required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none">
                      <option value="Informasi PPDB">Informasi PPDB / Pendaftaran Siswa Baru</option>
                      <option value="Mutasi Siswa">Mutasi / Pindahan Siswa</option>
                      <option value="Administrasi & Legalitas">Administrasi & Tata Usaha</option>
                      <option value="Lainnya">Lainnya</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pesan *</label>
                    <textarea rows="4" required placeholder="Tuliskan pertanyaan Anda di sini..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none"></textarea>
                  </div>
                  <label class="flex items-center gap-2.5 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" required class="rounded text-[#0B6B3A]" />
                    <span>Verifikasi keamanan anti-spam (Saya bukan bot).</span>
                  </label>
                  <button type="submit" class="w-full py-3 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-sm shadow transition">
                    <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Pesan Sekarang
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    function handleKontakSubmit(e) {
      e.preventDefault();
      e.target.reset();
      showToast('Terima kasih! Pesan Anda telah terkirim ke Tata Usaha SMAS Addaraen Makassar.', 'success');
    }

    // =========================================================================
    // 9. MODUL BACK-END: LOGIN ADMIN & PANEL CMS (FR-07, FR-08, FR-09)
    // =========================================================================
    function renderAdmin() {
      if (!currentUser) {
        return renderAdminLogin();
      }
      return renderAdminDashboard();
    }

    function renderAdminLogin() {
      return `
        <div class="tab-fade max-w-md mx-auto px-4 py-14">
          <div class="bg-white rounded-3xl p-7 sm:p-8 shadow-xl border border-slate-200">
            <div class="text-center mb-6">
              <div class="w-16 h-16 rounded-2xl bg-white p-1 border-2 border-[#0B6B3A] flex items-center justify-center overflow-hidden mx-auto mb-3 shadow">
                <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen Makassar" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-12 h-12')" />
              </div>
              <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Login Panel Admin / CMS</h1>
              <p class="text-xs text-slate-500 mt-1">SMAS Addaraen Makassar • Akses Terbatas Pengelola</p>
            </div>

            <form onsubmit="handleAdminLogin(event)" class="space-y-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Username / Email</label>
                <input type="text" id="login-username" required placeholder="Masukkan username"
                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                <input type="password" id="login-password" required placeholder="••••••••"
                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
              </div>
              <button type="submit" class="w-full py-3 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-sm shadow-md transition">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Masuk ke Panel CMS
              </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100">
              <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 text-center mb-3">Akses Cepat Uji Coba (RBAC):</p>
              <div class="grid grid-cols-2 gap-2.5">
                <button type="button" onclick="quickLogin('superadmin')" class="p-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-left transition">
                  <p class="text-xs font-extrabold text-amber-900">Super Admin</p>
                  <p class="text-[10px] text-amber-700">Kepsek / Ketua Yayasan</p>
                </button>
                <button type="button" onclick="quickLogin('operator')" class="p-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-left transition">
                  <p class="text-xs font-extrabold text-[#064E29]">Operator Sekolah</p>
                  <p class="text-[10px] text-[#0B6B3A]">Staf TU / Panitia PPDB</p>
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    function quickLogin(roleKey) {
      if (roleKey === 'superadmin') {
        currentUser = { username: 'superadmin', nama: 'Dra. Hj. St. Aminah, M.Pd.', role: 'Super Admin' };
      } else {
        currentUser = { username: 'operator', nama: 'Muh. Ilham Akbar, S.Kom.', role: 'Operator Sekolah' };
      }
      adminTab = 'ppdb';
      updateActiveNav();
      showToast(`Berhasil login sebagai ${currentUser.role} (${currentUser.nama})`, 'success');
      renderApp();
    }

    function handleAdminLogin(e) {
      e.preventDefault();
      const user = document.getElementById('login-username').value.trim().toLowerCase();
      if (user === 'superadmin' || user === 'admin') {
        quickLogin('superadmin');
      } else if (user === 'operator' || user === 'tu') {
        quickLogin('operator');
      } else {
        showToast('Username tidak dikenali. Gunakan tombol akses cepat Super Admin atau Operator Sekolah.', 'error');
      }
    }

    function handleAdminLogout() {
      currentUser = null;
      updateActiveNav();
      showToast('Anda telah keluar dari Panel Admin.', 'info');
      navigateTo('home');
    }

    function setAdminTab(tab) {
      adminTab = tab;
      renderApp();
    }

    function renderAdminDashboard() {
      const isSuperAdmin = currentUser.role === 'Super Admin';
      const menuTabs = [
        { id: 'ppdb', label: 'Manajemen PPDB', icon: 'fa-user-graduate' },
        { id: 'berita', label: 'Berita & Pengumuman', icon: 'fa-newspaper' },
        { id: 'statis', label: 'Profil & Syarat PPDB', icon: 'fa-file-pen' },
        { id: 'gtk_galeri', label: 'Direktori GTK & Galeri', icon: 'fa-users-gear' }
      ];
      if (isSuperAdmin) {
        menuTabs.push({ id: 'users', label: 'Akun Operator & Backup (Super Admin)', icon: 'fa-user-lock' });
      }

      let tabBody = '';
      if (adminTab === 'ppdb') tabBody = renderAdminPPDB();
      else if (adminTab === 'berita') tabBody = renderAdminBerita();
      else if (adminTab === 'statis') tabBody = renderAdminStatis();
      else if (adminTab === 'gtk_galeri') tabBody = renderAdminGtkGaleri();
      else if (adminTab === 'users' && isSuperAdmin) tabBody = renderAdminUsers();

      return `
        <div class="tab-fade max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <div class="bg-[#064E29] text-white rounded-2xl p-5 sm:p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
            <div class="flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-white p-0.5 flex items-center justify-center overflow-hidden shrink-0">
                <img src="${LOGO_YAYASAN_SRC}" alt="Logo Yayasan Addaraen" class="w-full h-full object-contain" onerror="renderLogoFallback(this.parentElement, 'w-10 h-10')" />
              </div>
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <h1 class="font-extrabold text-lg sm:text-xl">Panel CMS SMAS Addaraen</h1>
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${isSuperAdmin ? 'bg-[#D97706] text-white' : 'bg-emerald-500 text-white'}">${currentUser.role}</span>
                </div>
                <p class="text-xs text-emerald-100 mt-0.5">Selamat datang, <strong>${currentUser.nama}</strong></p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <button onclick="navigateTo('home')" class="px-3.5 py-2 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-xs font-semibold text-emerald-100 border border-emerald-700">
                <i class="fa-solid fa-globe mr-1"></i> Lihat Web Publik
              </button>
              <button onclick="handleAdminLogout()" class="px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-xs font-bold text-white">
                <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
              </button>
            </div>
          </div>

          <div class="flex gap-2 overflow-x-auto pb-3 mb-6">
            ${menuTabs.map(t => `
              <button onclick="setAdminTab('${t.id}')"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition flex items-center gap-2 ${adminTab === t.id ? 'bg-[#0B6B3A] text-white shadow' : 'bg-white text-slate-700 border border-slate-200 hover:bg-emerald-50'}">
                <i class="fa-solid ${t.icon}"></i> ${t.label}
              </button>
            `).join('')}
          </div>

          ${tabBody}
        </div>
      `;
    }

    function renderAdminPPDB() {
      const total = appState.pendaftar.length;
      const jalurAddaraen = appState.pendaftar.filter(p => p.jalur.includes('Addaraen')).length;
      const jalurUmum = total - jalurAddaraen;
      const diterima = appState.pendaftar.filter(p => p.status === 'Diterima').length;
      const menunggu = appState.pendaftar.filter(p => p.status === 'Menunggu Verifikasi').length;

      const filtered = appState.pendaftar.filter(p => {
        const matchStatus = ppdbFilterStatus === 'Semua' || p.status === ppdbFilterStatus;
        const matchJalur = ppdbFilterJalur === 'Semua' || p.jalur === ppdbFilterJalur;
        const matchQ = p.nama.toLowerCase().includes(ppdbSearchQuery.toLowerCase()) ||
                       p.nisn.includes(ppdbSearchQuery) ||
                       p.noPendaftaran.toLowerCase().includes(ppdbSearchQuery.toLowerCase());
        return matchStatus && matchJalur && matchQ;
      });

      return `
        <div class="space-y-6">
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
              <p class="text-xs text-slate-500 font-semibold">Total Pendaftar Online</p>
              <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">${total} <span class="text-xs font-normal text-slate-400">Siswa</span></p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
              <p class="text-xs text-slate-500 font-semibold">Jalur SMP Addaraen vs Umum</p>
              <p class="text-xl sm:text-2xl font-extrabold text-[#0B6B3A] mt-1">${jalurAddaraen} <span class="text-xs font-medium text-slate-500">Addaraen</span> / ${jalurUmum} <span class="text-xs font-medium text-slate-500">Umum</span></p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
              <p class="text-xs text-slate-500 font-semibold">Menunggu Verifikasi</p>
              <p class="text-2xl sm:text-3xl font-extrabold text-[#D97706] mt-1">${menunggu}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
              <p class="text-xs text-slate-500 font-semibold">Siswa Diterima</p>
              <p class="text-2xl sm:text-3xl font-extrabold text-[#15803D] mt-1">${diterima}</p>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
              <div class="flex flex-col sm:flex-row gap-2.5 flex-1">
                <input type="text" value="${ppdbSearchQuery}" oninput="ppdbSearchQuery=this.value; renderApp()" placeholder="Cari Nama, NISN, atau No. Daftar..."
                  class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm sm:w-64 focus:ring-2 focus:ring-[#0B6B3A] focus:outline-none" />
                <select onchange="ppdbFilterStatus=this.value; renderApp()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold">
                  <option value="Semua" ${ppdbFilterStatus === 'Semua' ? 'selected' : ''}>Semua Status</option>
                  <option value="Menunggu Verifikasi" ${ppdbFilterStatus === 'Menunggu Verifikasi' ? 'selected' : ''}>Menunggu Verifikasi</option>
                  <option value="Berkas Perlu Perbaikan" ${ppdbFilterStatus === 'Berkas Perlu Perbaikan' ? 'selected' : ''}>Berkas Perlu Perbaikan</option>
                  <option value="Diterima" ${ppdbFilterStatus === 'Diterima' ? 'selected' : ''}>Diterima</option>
                  <option value="Tidak Diterima" ${ppdbFilterStatus === 'Tidak Diterima' ? 'selected' : ''}>Tidak Diterima</option>
                </select>
                <select onchange="ppdbFilterJalur=this.value; renderApp()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold">
                  <option value="Semua" ${ppdbFilterJalur === 'Semua' ? 'selected' : ''}>Semua Jalur</option>
                  <option value="Jalur Khusus SMP Addaraen" ${ppdbFilterJalur === 'Jalur Khusus SMP Addaraen' ? 'selected' : ''}>Jalur SMP Addaraen</option>
                  <option value="Jalur Reguler / Umum" ${ppdbFilterJalur === 'Jalur Reguler / Umum' ? 'selected' : ''}>Jalur Reguler / Umum</option>
                </select>
              </div>

              <button onclick="exportDapodikCSV()" class="px-4 py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-xs flex items-center justify-center gap-2 shadow shrink-0">
                <i class="fa-solid fa-file-excel"></i> Ekspor Data Format Dapodik (.CSV)
              </button>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-sm text-left border-collapse">
                <thead>
                  <tr class="bg-slate-100 text-slate-700 text-xs uppercase">
                    <th class="py-3 px-3 rounded-tl-xl">No. Daftar</th>
                    <th class="py-3 px-3">Nama Calon Siswa</th>
                    <th class="py-3 px-3">Asal SMP & Jalur</th>
                    <th class="py-3 px-3">Status Verifikasi</th>
                    <th class="py-3 px-3 rounded-tr-xl text-right">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                  ${filtered.map(p => `
                    <tr class="hover:bg-slate-50">
                      <td class="py-3 px-3 font-mono text-xs font-bold text-[#0B6B3A] whitespace-nowrap">${p.noPendaftaran}</td>
                      <td class="py-3 px-3">
                        <p class="font-bold text-slate-900">${p.nama}</p>
                        <p class="text-xs text-slate-500">NISN: ${p.nisn} • WA: ${p.noHp}</p>
                      </td>
                      <td class="py-3 px-3">
                        <p class="text-xs font-semibold text-slate-800">${p.asalSekolah}</p>
                        <span class="text-[11px] text-[#0B6B3A]">${p.jalur}</span>
                      </td>
                      <td class="py-3 px-3 whitespace-nowrap">${getStatusBadge(p.status)}</td>
                      <td class="py-3 px-3 text-right whitespace-nowrap">
                        <button onclick="openVerifikasiModal('${p.noPendaftaran}')" class="px-3 py-1.5 rounded-lg bg-[#D97706] hover:bg-amber-600 text-white font-bold text-xs transition">
                          <i class="fa-solid fa-eye mr-1"></i> Periksa & Verifikasi
                        </button>
                      </td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      `;
    }

    function openVerifikasiModal(noPendaftaran) {
      const p = appState.pendaftar.find(item => item.noPendaftaran === noPendaftaran);
      if (!p) return;

      openModal(`
        <div class="p-6 sm:p-8 space-y-5">
          <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
              <span class="text-xs font-mono font-bold text-[#0B6B3A]">${p.noPendaftaran}</span>
              <h3 class="text-xl font-extrabold text-slate-900">Verifikasi Berkas Calon Siswa</h3>
            </div>
            <button onclick="closeModal()" class="p-2 rounded-lg text-slate-400 hover:bg-slate-100"><i class="fa-solid fa-xmark text-lg"></i></button>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div><span class="text-slate-500">Nama:</span> <strong class="text-slate-900">${p.nama}</strong></div>
            <div><span class="text-slate-500">NISN / NIK:</span> <strong class="text-slate-900">${p.nisn} / ${p.nik}</strong></div>
            <div><span class="text-slate-500">Asal Sekolah:</span> <strong class="text-slate-900">${p.asalSekolah}</strong></div>
            <div><span class="text-slate-500">Jalur:</span> <strong class="text-[#0B6B3A]">${p.jalur}</strong></div>
            <div><span class="text-slate-500">Orang Tua:</span> <strong class="text-slate-900">${p.namaAyah} & ${p.namaIbu}</strong></div>
            <div><span class="text-slate-500">WA Siswa / Ortu:</span> <strong class="text-slate-900">${p.noHp} / ${p.noHpOrtu}</strong></div>
          </div>

          <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Pratinjau Dokumen Unggahan:</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
              <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between bg-white">
                <span><i class="fa-solid fa-file-pdf text-red-600 mr-1.5"></i><strong>KK:</strong> ${p.dokumen.kk}</span>
                <span class="text-[10px] bg-emerald-100 text-[#0B6B3A] px-2 py-0.5 rounded font-bold">Valid</span>
              </div>
              <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between bg-white">
                <span><i class="fa-solid fa-file-image text-blue-600 mr-1.5"></i><strong>Akta:</strong> ${p.dokumen.akta}</span>
                <span class="text-[10px] bg-emerald-100 text-[#0B6B3A] px-2 py-0.5 rounded font-bold">Valid</span>
              </div>
              <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between bg-white">
                <span><i class="fa-solid fa-file-lines text-[#D97706] mr-1.5"></i><strong>SKL/Ijazah:</strong> ${p.dokumen.skl}</span>
                <span class="text-[10px] bg-emerald-100 text-[#0B6B3A] px-2 py-0.5 rounded font-bold">Valid</span>
              </div>
              <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between bg-white">
                <span><i class="fa-solid fa-image text-[#15803D] mr-1.5"></i><strong>Pas Foto:</strong> ${p.dokumen.foto}</span>
                <span class="text-[10px] bg-emerald-100 text-[#0B6B3A] px-2 py-0.5 rounded font-bold">Valid</span>
              </div>
            </div>
          </div>

          <form onsubmit="saveVerifikasiPPDB(event, '${p.noPendaftaran}')" class="space-y-4 pt-2 border-t border-slate-200">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Ubah Status Kelulusan / Verifikasi *</label>
              <select id="verif-status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold">
                <option value="Menunggu Verifikasi" ${p.status === 'Menunggu Verifikasi' ? 'selected' : ''}>Menunggu Verifikasi</option>
                <option value="Berkas Perlu Perbaikan" ${p.status === 'Berkas Perlu Perbaikan' ? 'selected' : ''}>Berkas Perlu Perbaikan</option>
                <option value="Diterima" ${p.status === 'Diterima' ? 'selected' : ''}>Diterima</option>
                <option value="Tidak Diterima" ${p.status === 'Tidak Diterima' ? 'selected' : ''}>Tidak Diterima</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Panitia (Tampil di Halaman Cek Status Siswa) *</label>
              <textarea id="verif-catatan" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">${p.catatanPanitia}</textarea>
            </div>
            <div class="flex justify-end gap-2.5">
              <button type="button" onclick="closeModal()" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Batal</button>
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white text-xs font-bold shadow">
                <i class="fa-solid fa-check mr-1"></i> Simpan Hasil Verifikasi
              </button>
            </div>
          </form>
        </div>
      `);
    }

    function saveVerifikasiPPDB(e, noPendaftaran) {
      e.preventDefault();
      const idx = appState.pendaftar.findIndex(item => item.noPendaftaran === noPendaftaran);
      if (idx !== -1) {
        appState.pendaftar[idx].status = document.getElementById('verif-status').value;
        appState.pendaftar[idx].catatanPanitia = document.getElementById('verif-catatan').value.trim();
        saveState();
        closeModal();
        showToast(`Status pendaftar ${noPendaftaran} diperbarui & tersinkron ke portal publik!`, 'success');
        renderApp();
      }
    }

    function exportDapodikCSV() {
      const headers = [
        "No_Pendaftaran", "Nama_Lengkap", "NISN", "NIK", "Jenis_Kelamin",
        "Tempat_Lahir", "Tanggal_Lahir", "Agama", "Alamat_Jalan", "No_HP_Siswa",
        "Sekolah_Asal", "Jalur_PPDB", "Nama_Ayah", "Nama_Ibu",
        "Pekerjaan_Ortu", "Pendidikan_Ortu", "No_HP_Ortu", "Status_Verifikasi"
      ];

      const rows = appState.pendaftar.map(p => [
        p.noPendaftaran, p.nama, `'${p.nisn}`, `'${p.nik}`, p.jenisKelamin,
        p.tempatLahir, p.tanggalLahir, p.agama, p.alamat, `'${p.noHp}`,
        p.asalSekolah, p.jalur, p.namaAyah, p.namaIbu,
        p.pekerjaanOrtu, p.pendidikanOrtu, `'${p.noHpOrtu}`, p.status
      ].map(val => `"${String(val).replace(/"/g, '""')}"`).join(','));

      const csvContent = "\uFEFF" + [headers.join(','), ...rows].join('\n');
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `Data_PPDB_Dapodik_SMAS_Addaraen_${new Date().toISOString().slice(0,10)}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      showToast('File CSV format Dapodik berhasil diunduh!', 'success');
    }

    function renderAdminBerita() {
      return `
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200 shadow-xs h-fit">
            <h3 class="font-extrabold text-lg text-slate-900 mb-4"><i class="fa-solid fa-pen-nib text-[#0B6B3A] mr-2"></i>Tulis Berita / Pengumuman Baru</h3>
            <form onsubmit="handleAddBerita(event)" class="space-y-3.5">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Artikel *</label>
                <input type="text" id="cms-berita-judul" required placeholder="Judul berita atau pengumuman..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select id="cms-berita-kategori" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                  <option value="Berita Sekolah">Berita Sekolah</option>
                  <option value="Pengumuman Resmi">Pengumuman Resmi</option>
                  <option value="Prestasi">Prestasi</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat *</label>
                <textarea id="cms-berita-ringkasan" rows="2" required placeholder="Ringkasan untuk kartu beranda..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konten Lengkap (Editor Visual) *</label>
                <div class="flex gap-1.5 bg-slate-100 p-1.5 rounded-t-xl border border-b-0 border-slate-300">
                  <button type="button" onclick="insertTagBerita('**Teks Tebal**')" class="px-2.5 py-1 rounded bg-white text-xs font-bold border border-slate-200">B</button>
                  <button type="button" onclick="insertTagBerita('\n• Poin daftar')" class="px-2.5 py-1 rounded bg-white text-xs border border-slate-200"><i class="fa-solid fa-list-ul"></i></button>
                  <button type="button" onclick="insertTagBerita('\nAssalamualaikum Warahmatullahi Wabarakatuh.\n')" class="px-2.5 py-1 rounded bg-white text-xs border border-slate-200">Salam Pembuka</button>
                </div>
                <textarea id="cms-berita-konten" rows="5" required placeholder="Tulis isi berita lengkap di sini..." class="w-full px-3.5 py-2 rounded-b-xl border border-slate-300 text-sm"></textarea>
              </div>
              <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-sm shadow">
                <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Publikasikan ke Website
              </button>
            </form>
          </div>

          <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200 shadow-xs">
            <h3 class="font-extrabold text-lg text-slate-900 mb-4">Daftar Artikel Terpublikasi (${appState.berita.length})</h3>
            <div class="space-y-3">
              ${appState.berita.map(b => `
                <div class="p-4 rounded-xl border border-slate-200 flex items-start justify-between gap-4 hover:bg-slate-50">
                  <div>
                    <div class="flex items-center gap-2 mb-1">
                      <span class="px-2 py-0.5 rounded bg-emerald-100 text-[#0B6B3A] text-[11px] font-bold">${b.kategori}</span>
                      <span class="text-xs text-slate-400">${formatTanggalIndo(b.tanggal)}</span>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">${b.judul}</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-1">${b.ringkasan}</p>
                  </div>
                  <button onclick="deleteBerita(${b.id})" class="p-2 rounded-lg text-red-600 hover:bg-red-50 shrink-0" title="Hapus Artikel">
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                </div>
              `).join('')}
            </div>
          </div>
        </div>
      `;
    }

    function insertTagBerita(snippet) {
      const ta = document.getElementById('cms-berita-konten');
      if (ta) {
        ta.value += snippet;
        ta.focus();
      }
    }

    function handleAddBerita(e) {
      e.preventDefault();
      const newPost = {
        id: Date.now(),
        judul: document.getElementById('cms-berita-judul').value.trim(),
        kategori: document.getElementById('cms-berita-kategori').value,
        tanggal: new Date().toISOString().split('T')[0],
        penulis: currentUser.nama,
        ringkasan: document.getElementById('cms-berita-ringkasan').value.trim(),
        konten: document.getElementById('cms-berita-konten').value.trim()
      };
      appState.berita.unshift(newPost);
      saveState();
      e.target.reset();
      showToast('Berita baru berhasil dipublikasikan ke Beranda & Halaman Berita!', 'success');
      renderApp();
    }

    function deleteBerita(id) {
      appState.berita = appState.berita.filter(b => b.id !== id);
      saveState();
      showToast('Artikel berhasil dihapus.', 'info');
      renderApp();
    }

    function renderAdminStatis() {
      const p = appState.schoolProfile;
      return `
        <form onsubmit="saveAdminStatis(event)" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
          <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
              <h3 class="font-extrabold text-lg text-slate-900">Pengaturan Konten Statis Website</h3>
              <p class="text-xs text-slate-500">Perubahan langsung tampil di halaman Beranda, Profil Sekolah, dan Portal PPDB.</p>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B6B3A] hover:bg-[#15803D] text-white font-bold text-xs shadow">
              <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Perubahan
            </button>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Visi Sekolah</label>
              <textarea id="cms-visi" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">${p.visi}</textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Sambutan Kepala Sekolah (${p.sambutanKepsek.nama})</label>
              <textarea id="cms-sambutan-kepsek" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">${p.sambutanKepsek.pesan}</textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Jadwal PPDB Gelombang I</label>
              <input type="text" id="cms-gel1" value="${p.ppdbInfo.gelombang1}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Jadwal PPDB Gelombang II</label>
              <input type="text" id="cms-gel2" value="${p.ppdbInfo.gelombang2}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
          </div>
        </form>
      `;
    }

    function saveAdminStatis(e) {
      e.preventDefault();
      appState.schoolProfile.visi = document.getElementById('cms-visi').value.trim();
      appState.schoolProfile.sambutanKepsek.pesan = document.getElementById('cms-sambutan-kepsek').value.trim();
      appState.schoolProfile.ppdbInfo.gelombang1 = document.getElementById('cms-gel1').value.trim();
      appState.schoolProfile.ppdbInfo.gelombang2 = document.getElementById('cms-gel2').value.trim();
      saveState();
      showToast('Konten statis sekolah berhasil diperbarui!', 'success');
    }

    function renderAdminGtkGaleri() {
      return `
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4">
            <h3 class="font-extrabold text-lg text-slate-900">Kelola Direktori GTK (${appState.gtk.length})</h3>
            <form onsubmit="handleAddGTK(event)" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
              <input type="text" id="cms-gtk-nama" required placeholder="Nama & Gelar" class="px-3 py-2 rounded-xl border border-slate-300 text-xs" />
              <input type="text" id="cms-gtk-jabatan" required placeholder="Jabatan" class="px-3 py-2 rounded-xl border border-slate-300 text-xs" />
              <div class="flex gap-1.5">
                <input type="text" id="cms-gtk-mapel" required placeholder="Mapel" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs" />
                <button type="submit" class="px-3 py-2 rounded-xl bg-[#0B6B3A] text-white font-bold text-xs shrink-0">+ Tambah</button>
              </div>
            </form>
            <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
              ${appState.gtk.map(g => `
                <div class="py-2.5 flex items-center justify-between text-xs">
                  <div>
                    <p class="font-bold text-slate-900">${g.nama}</p>
                    <p class="text-slate-500">${g.jabatan} • ${g.mapel}</p>
                  </div>
                  <button onclick="deleteGTK(${g.id})" class="text-red-600 hover:bg-red-50 p-1.5 rounded"><i class="fa-solid fa-trash"></i></button>
                </div>
              `).join('')}
            </div>
          </div>

          <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4">
            <h3 class="font-extrabold text-lg text-slate-900">Kelola Album Galeri (${appState.galeri.length})</h3>
            <form onsubmit="handleAddGaleri(event)" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
              <input type="text" id="cms-gal-judul" required placeholder="Judul Foto Kegiatan" class="px-3 py-2 rounded-xl border border-slate-300 text-xs" />
              <select id="cms-gal-kat" class="px-3 py-2 rounded-xl border border-slate-300 text-xs">
                <option value="Fasilitas">Fasilitas</option>
                <option value="Kegiatan Siswa">Kegiatan Siswa</option>
                <option value="Ekstrakurikuler">Ekstrakurikuler</option>
              </select>
              <div class="flex gap-1.5">
                <input type="text" id="cms-gal-desc" required placeholder="Deskripsi singkat" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs" />
                <button type="submit" class="px-3 py-2 rounded-xl bg-[#D97706] text-white font-bold text-xs shrink-0">+ Tambah</button>
              </div>
            </form>
            <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
              ${appState.galeri.map(g => `
                <div class="py-2.5 flex items-center justify-between text-xs">
                  <div>
                    <p class="font-bold text-slate-900">${g.judul} <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded">${g.kategori}</span></p>
                    <p class="text-slate-500">${g.desc}</p>
                  </div>
                  <button onclick="deleteGaleri(${g.id})" class="text-red-600 hover:bg-red-50 p-1.5 rounded"><i class="fa-solid fa-trash"></i></button>
                </div>
              `).join('')}
            </div>
          </div>
        </div>
      `;
    }

    function handleAddGTK(e) {
      e.preventDefault();
      appState.gtk.push({
        id: Date.now(),
        nama: document.getElementById('cms-gtk-nama').value.trim(),
        jabatan: document.getElementById('cms-gtk-jabatan').value.trim(),
        mapel: document.getElementById('cms-gtk-mapel').value.trim(),
        warna: 'green'
      });
      saveState();
      showToast('Data GTK berhasil ditambahkan.', 'success');
      renderApp();
    }
    function deleteGTK(id) {
      appState.gtk = appState.gtk.filter(g => g.id !== id);
      saveState();
      renderApp();
    }

    function handleAddGaleri(e) {
      e.preventDefault();
      appState.galeri.unshift({
        id: Date.now(),
        judul: document.getElementById('cms-gal-judul').value.trim(),
        kategori: document.getElementById('cms-gal-kat').value,
        desc: document.getElementById('cms-gal-desc').value.trim(),
        warna: 'from-[#0B6B3A] to-teal-900',
        icon: 'fa-camera-retro'
      });
      saveState();
      showToast('Item galeri baru ditambahkan.', 'success');
      renderApp();
    }
    function deleteGaleri(id) {
      appState.galeri = appState.galeri.filter(g => g.id !== id);
      saveState();
      renderApp();
    }

    function renderAdminUsers() {
      return `
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
              <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">Hak Akses Super Admin</span>
              <h3 class="font-extrabold text-lg text-slate-900 mt-1">Manajemen Akun Operator & Backup Database</h3>
            </div>
            <button onclick="downloadBackupJSON()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs flex items-center gap-2 self-start">
              <i class="fa-solid fa-database"></i> Unduh Backup Database (.JSON)
            </button>
          </div>
          <form onsubmit="handleAddOperator(event)" class="grid grid-cols-1 sm:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <input type="text" id="op-nama" required placeholder="Nama Lengkap Staf" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white" />
            <input type="text" id="op-username" required placeholder="Username Login" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white" />
            <input type="text" id="op-jabatan" required placeholder="Jabatan (mis: Panitia PPDB)" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white" />
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B6B3A] text-white font-bold text-xs">+ Buat Akun Operator</button>
          </form>
          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead>
                <tr class="bg-slate-100 text-xs uppercase text-slate-600">
                  <th class="py-2.5 px-3">Nama Pengelola</th>
                  <th class="py-2.5 px-3">Username</th>
                  <th class="py-2.5 px-3">Level Peran (RBAC)</th>
                  <th class="py-2.5 px-3">Jabatan</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">
                ${appState.operators.map(op => `
                  <tr>
                    <td class="py-3 px-3 font-bold text-slate-900">${op.nama}</td>
                    <td class="py-3 px-3 font-mono text-xs">${op.username}</td>
                    <td class="py-3 px-3"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold ${op.role === 'Super Admin' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-[#0B6B3A]'}">${op.role}</span></td>
                    <td class="py-3 px-3 text-xs text-slate-600">${op.jabatan}</td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        </div>
      `;
    }

    function downloadBackupJSON() {
      const dataStr = JSON.stringify(appState, null, 2);
      const blob = new Blob([dataStr], { type: 'application/json' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `Backup_CMS_SMAS_Addaraen_${new Date().toISOString().slice(0,10)}.json`;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      showToast('Backup database JSON berhasil diunduh.', 'success');
    }

    function handleAddOperator(e) {
      e.preventDefault();
      appState.operators.push({
        id: Date.now(),
        nama: document.getElementById('op-nama').value.trim(),
        username: document.getElementById('op-username').value.trim().toLowerCase(),
        role: 'Operator Sekolah',
        jabatan: document.getElementById('op-jabatan').value.trim(),
        aktif: true
      });
      saveState();
      e.target.reset();
      showToast('Akun Operator Sekolah baru berhasil dibuat.', 'success');
      renderApp();
    }

    // =========================================================================
    // 10. MAIN RENDER DISPATCHER
    // =========================================================================
    function renderApp() {
      const container = document.getElementById('app-content');
      switch (currentRoute.page) {
        case 'profil':
          container.innerHTML = renderProfil();
          break;
        case 'akademik':
          container.innerHTML = renderAkademik();
          break;
        case 'ppdb':
          container.innerHTML = renderPPDB();
          break;
        case 'berita':
          container.innerHTML = renderBerita();
          break;
        case 'kontak':
          container.innerHTML = renderKontak();
          break;
        case 'admin':
          container.innerHTML = renderAdmin();
          break;
        default:
          container.innerHTML = renderHome();
      }
    }

    window.addEventListener('DOMContentLoaded', () => {
      updateActiveNav();
      renderApp();
    });
  </script>
</body>
</html>