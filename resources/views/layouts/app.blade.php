<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') SMP NEGERI 34 SAMARINDA</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50">

    <header class="w-full bg-white py-4 shadow-sm">
        <div class="max-w-[1100px] mx-auto px-4 flex justify-between items-center">

            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo-smpn34samarinda.png') }}" 
                    class="h-16"
                    alt="Logo SMPN 34">
            </div>

            <div class="flex items-center space-x-10">

                <div class="flex items-center space-x-2">
                    <i class="fas fa-phone text-blue-700 text-xl"></i>
                    <div>
                        <p class="text-sm text-gray-500">Telepon</p>
                        <p class="font-bold">0541–206783</p>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <i class="fas fa-envelope text-blue-700 text-xl"></i>
                    <div>
                        <p class="text-sm text-gray-500">Alamat Email</p>
                        <p class="font-bold">info@smpn34samarinda.sch.id</p>
                    </div>
                </div>

                <div class="flex space-x-4 text-xl text-blue-700">
                    <i class="fab fa-whatsapp text-green-500"></i>
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-twitter text-blue-400"></i>
                    <i class="fab fa-instagram text-red-500"></i>
                    <i class="fab fa-youtube text-red-500"></i>
                    <i class="fab fa-tiktok text-black"></i>
                </div>

            </div>
        </div>
    </header>

    <nav class="bg-white text-black">
        <div class="max-w-[1100px] mx-auto px-4">

            <div class="flex justify-between items-center py-4">

                <div class="md:hidden">
                    <button id="menu-toggle">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>

                <div class="hidden md:flex space-x-8 font-semibold">
                     <a href="{{ route('home') }}" class="hover:text-blue-800">Beranda</a>
                    <a href="{{ route('profil.index') }}" class="hover:text-blue-800">Profil Kami</a>
                    <a href="{{ route('guru.index') }}" class="hover:text-blue-800">Unit Kerja</a>
                    <a href="{{ route('siswa.index') }}" class="hover:text-blue-800">Siswa</a>
                    <a href="{{ route('berita.index') }}" class="hover:text-blue-800">Informasi</a>
                    <a href="{{ route('agenda.index') }}" class="hover:text-blue-800">Agenda</a>
                    <a href="{{ route('fasilitas.index') }}" class="hover:text-blue-800">Fasilitas</a>
                    <a href="{{ route('ekstrakulikuler.index') }}" class="hover:text-blue-800">Ekstrakulikuler</a>
                    <a href="{{ route('arsip.index') }}" class="hover:text-blue-800">Arsip</a>
                    <a href="{{ route('absensi.index') }}" class="hover:text-blue-800">Absensi</a>
                    <a href="{{ route('kelulusan.index') }}" class="hover:text-blue-800">Kelulusan</a>
                    <a href="{{ route('bk.index') }}" class="hover:text-blue-800">Bimbingan Konseling</a>
                </div>


                <div id="mobile-menu" class="hidden flex-col space-y-2 pb-4 md:hidden">
                    <a href="{{ route('home') }}" class="block py-1">Beranda</a>
                    <a href="{{ route('profil.index') }}" class="block py-1">Profil Kami</a>
                    <a href="{{ route('guru.index') }}" class="block py-1">Unit Kerja</a>
                    <a href="{{ route('siswa.index') }}" class="block py-1">Siswa</a>
                    <a href="{{ route('berita.index') }}" class="block py-1">Informasi</a>
                    <a href="{{ route('agenda.index') }}" class="block py-1">Agenda</a>
                    <a href="{{ route('fasilitas.index') }}" class="block py-1">Fasilitas</a>
                    <a href="{{ route('ekstrakulikuler.index') }}" class="block py-1">Ekstrakulikuler</a>
                    <a href="{{ route('arsip.index') }}" class="block py-1">Arsip</a>
                    <a href="{{ route('absensi.index') }}" class="block py-1">Absensi</a>
                    <a href="{{ route('kelulusan.index') }}" class="block py-1">Kelulusan</a>
                    <a href="{{ route('bk.index') }}" class="block py-1">Bimbingan Konseling</a>
                </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-black text-white pt-4 pb-2 mt-10">
        <div class="max-w-[1100px] mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                <div class="space-y-4">
                     <div class="flex items-center space-x-4">
                        <img src="{{ asset('images/logo-smpn34samarinda.png') }}" 
                        class="h-16"
                        alt="Logo SMPN 34">
                    </div>
                    <p class="text-sm text-gray-400">Menjadi Lembaga Pendidikan Yang Menghasilkan Generasi Yang Berilmu, Beriman, Dan Bertaqwa Serta Berwawasan Global.</p>
                    
                    <h4 class="text-lg font-semibold mt-4">Sosial Media</h4>
                    <div class="flex space-x-3 text-2xl">
                        <a href="#" class="text-green-500 hover:text-green-400 transition"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="text-blue-600 hover:text-blue-400 transition"><i class="fab fa-facebook-square"></i></a>
                        <a href="#" class="text-blue-400 hover:text-blue-300 transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-red-600 hover:text-red-400 transition"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="text-pink-500 hover:text-pink-400 transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white hover:text-gray-300 transition"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-xl font-bold mb-4">Profil Sekolah</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Profil Sekolah</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Staf Tenaga Kependidikan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Staf Pengajar</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Arsip</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Fasilitas</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xl font-bold mb-4">Link Penting</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Dapodikdasmen</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Informasi GTK</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Informasi NISN</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Verifikasi PTK</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Verifikasi PD</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">PMP</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Absensi Online</a></li>
                    </ul>
                </div>



                <div>
                    <h4 class="text-xl font-bold mb-4">Peta Sekolah</h4>
                    <div class="relative overflow-hidden h-48 w-full rounded shadow-lg"> 
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6672324901424!2d117.15368807447854!3d-0.4986286352714498!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df67f73c3e4bc97%3A0xe19d4dc88a6bc123!2sSMP%20Negeri%2034%20Samarinda!5e0!3m2!1sid!2sid!4v1764435400806!5m2!1sid!2sid" 
                        width="600" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                        </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-4 text-center">
                <p class="text-sm text-gray-400">&copy; 2025 SMP NEGERI 34 SAMARINDA. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

</body>

</html>