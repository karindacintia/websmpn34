@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="relative h-[550px] rounded-lg shadow-xl overflow-hidden">
        <img src="{{ asset('images/homede.jpg') }}" alt="Hero Background" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        
        <div class="absolute inset-0 flex items-start pt-20 p-8 md:p-16">
            <div class="text-white w-full md:w-1/2">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4 leading-tight">Membangun Generasi Unggul dan Berkarakter</h2>
                <p class="text-lg mb-6 line-clamp-3">SMP Negeri 34 Samarinda berkomitmen mengembangkan potensi setiap siswa melalui pembelajaran inovatif, pembinaan karakter yang kuat, dan lingkungan yang kondusif untuk mencapai prestasi akademik maupun non-akademik.</p>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-100 transition shadow-lg">
                    Selengkapnya →
                </a>
                
                <div class="mt-4 flex space-x-2">
                    <button class="w-10 h-10 rounded-full border border-white text-white hover:bg-white hover:text-blue-600 transition"><i class="fas fa-arrow-left"></i></button>
                    <button class="w-10 h-10 rounded-full border border-white text-white hover:bg-white hover:text-blue-600 transition"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative -mt-32 mb-8 px-4 md:px-8 max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-2xl p-8 grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            
            <div class="col-span-1 lg:col-span-2 border-r lg:border-gray-200 lg:pr-8">
                <div class="flex items-start space-x-6">
                    <img src="/images/kepalasekolah34.jpg" alt="Kepala Sekolah" class="w-32 h-32 rounded-full object-cover shadow-lg shrink-0">
                    
                    <div class="grow">
                        <h3 class="text-xl font-extrabold text-gray-800 mb-1">Sambutan Kepala Sekolah</h3>
                        <p class="text-base font-medium text-gray-800 mb-2">Basuki Rakhmad, S.Pd.</p>
                        <p class="text-sm text-gray-600 mb-3 line-clamp-3">Assalamu'alaikum warahmatullahi wabarakatuh. Puji syukur kita panjatkan ke hadirat Allah SWT, karena atas rahmat dan karunia-Nya, SMP Negeri 34 Samarinda dapat...</p>
                        <a href="{{ route('profil.index') }}" class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-semibold hover:bg-blue-700 transition shadow-md mt-2">
                            Selengkapnya →
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-span-1 border-t pt-6 lg:pt-0 lg:border-t-0 lg:pl-8">
                <h3 class="text-xl font-extrabold text-gray-800 mb-4 text-center">Statistik Data Sekolah</h3>
                <div class="flex justify-around text-center space-x-4">
                    <div>
                        <p class="text-4xl font-extrabold text-gray-800">48</p>
                        <p class="text-sm text-gray-500">GURU & STAF</p>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-gray-800">620</p>
                        <p class="text-sm text-gray-500">SISWA</p>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-gray-800">20</p>
                        <p class="text-sm text-gray-500">ROMBEL</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="pt-8">
        <hr class="my-10">
    </div>
    
    <div class="mb-12">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Agenda</h2>
                <p class="text-gray-600">Agenda kegiatan dan aktifitas sesuai dengan kalender pendidikan</p>
            </div>
            <a href="{{ route('agenda.index') }}" class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                Selengkapnya →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-lg p-6 border-t-4 border-blue-500">
                <div class="flex items-center mb-3">
                    <i class="fas fa-calendar-check text-2xl text-blue-500 mr-3"></i>
                    <p class="text-sm font-medium text-gray-500">28 Oktober 2025</p>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 border-t pt-3 mt-3">Peringatan Sumpah Pemuda</h4>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-6 border-t-4 border-green-500">
                <div class="flex items-center mb-3">
                    <i class="fas fa-calendar-alt text-2xl text-green-500 mr-3"></i>
                    <p class="text-sm font-medium text-gray-500">01-05 Desember 2025</p>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 border-t pt-3 mt-3">Jadwal Asesmen Sumatif Semester Ganjil 2025/2026</h4>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-6 border-t-4 border-red-500">
                <div class="flex items-center mb-3">
                    <i class="fas fa-calendar-day text-2xl text-red-500 mr-3"></i>
                    <p class="text-sm font-medium text-gray-500">10 November 2025</p>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 border-t pt-3 mt-3">Peringatan Hari Pahlawan</h4>
            </div>
        </div>
    </div>
    
    <hr class="my-10">

    <div class="mb-12">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Berita, Artikel & Informasi</h2>
                <p class="text-gray-600">Berita, artikel & informasi sekolah kami</p>
            </div>
            <a href="{{ route('berita.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-lg flex items-center">
                Selengkapnya →
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($beritaTerbaru as $berita)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden transition transform hover:scale-[1.02] hover:shadow-xl">
                <img src="/images/berita-{{ $loop->index + 1 }}.jpg" alt="{{ $berita->judul }}" class="w-full h-48 object-cover">
                <div class="p-4">
                    <p class="text-xs text-gray-500 mb-2">{{ $berita->created_at?->format('d F Y') ?? 'Tanggal Tidak Tersedia' }}</p>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">{{ $berita->judul }}</h3>
                    <a href="{{ route('berita.show', $berita) }}" class="text-blue-600 font-medium text-sm hover:text-blue-800">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <hr class="my-10">

    <div class="mb-12">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Fasilitas Sekolah</h2>
                <p class="text-gray-600">Fasilitas sekolah yang kami miliki</p>
            </div>
            <a href="{{ route('fasilitas.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-lg flex items-center">
                Selengkapnya →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="relative overflow-hidden rounded-lg shadow-lg group">
                <img src="https://tse4.mm.bing.net/th/id/OIP.hDmFUQ-H1QyukIE1C2pjvAHaD4?pid=Api&P=0&h=220" alt="Laboratorium IPA" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="flex items-center justify-center p-4">
                    <h3 class="text-3xl font-bold text-black">Laboratorium IPA</h3>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-lg shadow-lg group">
                <img src="https://tse2.mm.bing.net/th/id/OIP.A5nO8Oxb2tzYOLThDPG67wHaET?pid=Api&P=0&h=220" alt="Laboratorium Komputer" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="flex items-center justify-center p-4">
                    <h3 class="text-3xl font-bold text-black">Laboratorium Komputer</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection