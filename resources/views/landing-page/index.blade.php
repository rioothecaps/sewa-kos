@extends('layouts.landing')

@section('title', 'Landing Page')

@section('content')
    @include('components.navbar')
<!-- Hero Section -->
<div class="relative h-screen overflow-hidden bg-cover bg-center" style="background-image: url('/assets/img/Kos.jpg');" id="beranda">

    <!-- Gradient overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#5ae8f2]/30 via-[#ffffff]/20 to-[#5ae8f2]/30 animate-gradient-move"></div>
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Decorative bubbles -->
    <div class="absolute top-10 left-1/4 w-24 h-24 bg-[#5ae8f2]/20 rounded-full animate-bubble-slow"></div>
    <div class="absolute top-1/3 right-1/4 w-32 h-32 bg-[#ffffff]/20 rounded-full animate-bubble-slow delay-500"></div>
    <div class="absolute bottom-1/4 left-1/3 w-20 h-20 bg-[#5ae8f2]/30 rounded-full animate-bubble-slow delay-1000"></div>

    <!-- Hero content -->
    <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-4">
        <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 opacity-0 slide-up">KOST BAROKAH</h1>
        <p class="text-lg md:text-xl text-white mb-6 opacity-0 slide-up delay-300">
            <span id="typing-text" class="border-r-2 border-white pr-1"></span>
        </p>
        <a href="#fields" class="mt-4 px-8 py-3 text-lg font-bold rounded-full text-white btn-glow ripple opacity-0 slide-up delay-600">
            Lihat Kos
        </a>
    </div>
</div>

<style>
/* Gradient overlay animation */
@keyframes gradientMove {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
.animate-gradient-move { background-size: 200% 200%; animation: gradientMove 20s ease infinite; }

/* Bubble animations */
@keyframes bubbleMoveSlow {
  0%, 100% { transform: translateY(0) scale(1); opacity: 0.6; }
  50% { transform: translateY(-25px) scale(1.05); opacity: 0.3; }
}
.animate-bubble-slow { animation: bubbleMoveSlow 12s ease-in-out infinite; }
.animate-bubble-slow.delay-500 { animation-delay: 0.5s; }
.animate-bubble-slow.delay-1000 { animation-delay: 1s; }

/* Fade + slide up animation */
@keyframes slideUp {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}
.slide-up { animation: slideUp 1s forwards; }
.slide-up.delay-300 { animation-delay: 0.3s; }
.slide-up.delay-600 { animation-delay: 0.6s; }

/* Button glow + ripple */
.btn-glow {
  background-color: #5ae8f2;
  box-shadow: 0 0 20px rgba(90,232,242,0.5);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}
.btn-glow:hover { transform: scale(1.05); box-shadow: 0 0 35px rgba(90,232,242,0.8); }
.btn-glow::after {
  content: "";
  position: absolute;
  width: 100%; height: 100%;
  top: 0; left: 0;
  background: rgba(255,255,255,0.2);
  opacity: 0;
  transition: opacity 0.3s;
}
.btn-glow:active::after { opacity: 1; transition: 0s; }

/* Typing effect */
#typing-text { display: inline-block; white-space: nowrap; overflow: hidden; border-right: 2px solid white; animation: blinkCursor 0.8s infinite; }
@keyframes blinkCursor { 0%,50%,100% { border-color: transparent; } 25%,75% { border-color: white; } }
</style>

<script>
// Typing effect
const textArray = ["Pesan kos dengan mudah!", "Cepat, nyaman, dan aman!", "Langsung booking online!"];
let typingIndex = 0, charIndex = 0;
const typingSpeed = 100, pause = 1500;
const typingElement = document.getElementById("typing-text");

function typeText() {
    if(charIndex < textArray[typingIndex].length) {
        typingElement.textContent += textArray[typingIndex].charAt(charIndex);
        charIndex++;
        setTimeout(typeText, typingSpeed);
    } else { setTimeout(eraseText, pause); }
}

function eraseText() {
    if(charIndex > 0) {
        typingElement.textContent = textArray[typingIndex].substring(0, charIndex-1);
        charIndex--;
        setTimeout(eraseText, 50);
    } else {
        typingIndex = (typingIndex + 1) % textArray.length;
        setTimeout(typeText, 500);
    }
}

document.addEventListener("DOMContentLoaded", typeText);
</script>



   <!-- ======================== FASILITAS SECTION ======================== -->
<section class="py-20 bg-gradient-to-b from-[#e0f7fa] via-[#c6f7ff] to-[#e0f7fa]" id="fasilitas">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-4xl font-extrabold text-center mb-16 text-gray-900">Fasilitas Kost Barokah</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- WiFi -->
            <div class="flex flex-col items-center mb-6 bg-white p-6 rounded-xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-4 border-[#5ae8f2] shadow-inner">
                    <img src="/assets/img/wifi.jpg" alt="Wifi" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-xl mb-2 text-[#5ae8f2]">Wifi Gratis</h3>
                <p class="text-sm text-gray-700 leading-relaxed text-center">Internet cepat 24 jam untuk belajar dan bekerja.</p>
            </div>

            <!-- Lemari -->
            <div class="flex flex-col items-center mb-6 bg-white p-6 rounded-xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-4 border-[#5ae8f2] shadow-inner">
                    <img src="/assets/img/Lemari.jpg" alt="Lemari" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-xl mb-2 text-[#5ae8f2]">Lemari</h3>
                <p class="text-sm text-gray-700 leading-relaxed text-center">Setiap kamar sudah dilengkapi lemari untuk menyimpan barangmu dengan rapi.</p>
            </div>

            <!-- Kasur -->
            <div class="flex flex-col items-center mb-6 bg-white p-6 rounded-xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-4 border-[#5ae8f2] shadow-inner">
                    <img src="/assets/img/kasur.jpg" alt="Kasur" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-xl mb-2 text-[#5ae8f2]">Kasur Nyaman</h3>
                <p class="text-sm text-gray-700 leading-relaxed text-center">Kasur berkualitas untuk istirahat maksimal setiap hari.</p>
            </div>

            <!-- AC/Kipas -->
            <div class="flex flex-col items-center mb-6 bg-white p-6 rounded-xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-4 border-[#5ae8f2] shadow-inner">
                    <img src="/assets/img/AC.jpg" alt="AC/Kipas" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-xl mb-2 text-[#5ae8f2]">AC / Kipas</h3>
                <p class="text-sm text-gray-700 leading-relaxed text-center">Tersedia pilihan kamar AC atau kipas angin sesuai kebutuhanmu.</p>
            </div>

        </div>
    </div>
</section>


   <!-- About Us Modern & Menarik -->
<section class="bg-gradient-to-r from-gray-100 via-white to-gray-100" id="aboutus">
    <div class="container mx-auto py-20 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12">
            <!-- Teks Tentang Kami -->
            <div class="max-w-lg mx-auto md:mx-0">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-6 text-center md:text-left">Tentang Kami</h2>
                <p class="mt-4 text-gray-700 text-lg text-justify leading-relaxed">
                    Kost ini dirancang dengan sentuhan <span class="font-semibold text-[#5ae8f2]">minimalis</span> dan suasana yang hangat, menghadirkan hunian yang nyaman, rapi, dan menenangkan. 
                    Setiap kamar dilengkapi dengan pencahayaan lembut, ventilasi yang baik, serta tata ruang estetik yang memberi kesan luas dan bersih.
                </p>
                <p class="mt-4 text-gray-700 text-lg text-justify leading-relaxed">
                    Berada di lingkungan yang <span class="font-semibold text-[#5ae8f2]">aman dan tenang</span>, kost ini menawarkan kenyamanan yang mendukung produktivitas sekaligus menjadi tempat terbaik untuk beristirahat setelah aktivitas sehari-hari. 
                    Terletak strategis <span class="font-semibold text-[#5ae8f2]">dekat Kampus B UIN Jakabaring Palembang</span>, hunian ini memudahkan akses bagi mahasiswa dan staf.
                </p>
                <p class="mt-4 text-gray-700 text-lg text-justify leading-relaxed">
                    Kost ini menjadi pilihan ideal bagi kamu yang mencari ruang tinggal <span class="font-semibold text-[#5ae8f2]">cozy, modern, dan penuh ketenangan</span>, tanpa harus jauh dari kampus dan fasilitas pendidikan.
                </p>

                <!-- Highlight Fasilitas -->
                <div class="mt-6 grid grid-cols-2 gap-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-wifi text-[#5ae8f2]"></i>
                        <span class="text-gray-700">WiFi Cepat</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-fan text-[#5ae8f2]"></i>
                        <span class="text-gray-700">Kipas / AC</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-bed text-[#5ae8f2]"></i>
                        <span class="text-gray-700">Kamar Nyaman</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-shield-alt text-[#5ae8f2]"></i>
                        <span class="text-gray-700">Lingkungan Aman</span>
                    </div>
                </div>
            </div>

            <!-- Gambar Tentang Kami -->
            <div class="mt-12 md:mt-0">
                <div class="relative w-full h-96 rounded-3xl shadow-2xl overflow-hidden transform transition duration-500 hover:scale-105">
                    <img src="/assets/img/rumah.jpg" alt="Tentang Kami" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-20"></div>
                </div>
            </div>
        </div>
    </div>
</section>


   <!-- Kos Tersedia Modern & Interaktif -->
<section class="bg-gray-50 py-16" id="fields">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-extrabold text-center mb-12 text-gray-900">Kos Tersedia</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
            @if(isset($fields) && $fields->isNotEmpty())
                @foreach($fields as $field)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col h-full transform transition duration-300 hover:scale-105 hover:shadow-2xl">
                        <!-- Gambar Kamar -->
                        <div class="relative flex justify-center items-center w-full h-56 bg-gray-200 overflow-hidden">
                            @php
                                $images = [
                                    'kamar ac besar.jpg',
                                    'kamar ac kecil.jpg',
                                    'kamar kipas besar.jpg',
                                    'kamar kipas kecil.jpg'
                                ];
                                $imageIndex = ($loop->index % count($images));
                                $image = $images[$imageIndex];

                                // Badge tipe kamar
                                $badges = [
                                    'AC Besar', 'AC Kecil', 'Kipas Besar', 'Kipas Kecil'
                                ];
                                $badge = $badges[$imageIndex];
                            @endphp
                            <img src="/assets/img/{{ $image }}" alt="{{ $field->name }}" class="object-cover h-full w-auto transition-transform duration-500 hover:scale-110">

                            <!-- Badge AC/Kipas -->
                            <span class="absolute top-3 left-3 bg-[#5ae8f2] text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                {{ $badge }}
                            </span>
                        </div>

                        <!-- Konten Kamar -->
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-2xl font-bold mb-2 text-gray-900 text-center">{{ $field->name }}</h3>
                            <p class="text-gray-600 text-sm text-justify mb-4 line-clamp-3 flex-grow">{{ $field->description }}</p>

                            <!-- Harga & Tombol Pesan -->
                            <div class="mt-auto flex flex-col items-center space-y-3">
                                <span class="bg-gradient-to-r from-[#5ae8f2] to-[#3ad0d8] text-white font-bold px-4 py-1 rounded-full shadow-lg text-lg">
                                    Rp {{ number_format($field->price_per_year, 0, ',', '.') }} / tahun
                                </span>

                                @auth
                                    <button
                                        onclick="openModal({{ $field->id }}, '{{ $field->name }}', '{{ $field->price_per_hour }}')"
                                        class="bg-gradient-to-r from-[#3ad0d8] to-[#5ae8f2] hover:from-[#5ae8f2] hover:to-[#3ad0d8] text-white font-bold py-2 px-6 rounded-xl shadow-lg transition transform hover:scale-105 inline-flex items-center">
                                        <i class="fas fa-door-open mr-2"></i> Pesan Sekarang
                                    </button>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="bg-gradient-to-r from-[#3ad0d8] to-[#5ae8f2] hover:from-[#5ae8f2] hover:to-[#3ad0d8] text-white font-bold py-2 px-6 rounded-xl shadow-lg transition transform hover:scale-105 inline-flex items-center">
                                        <i class="fas fa-door-open mr-2"></i> Pesan Sekarang
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-center text-gray-500 col-span-full">Tidak ada kos yang tersedia.</p>
            @endif
        </div>
    </div>
</section>





    <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 overflow-y-auto max-h-screen">
            <h2 class="text-2xl font-bold mb-6 text-center">Pesan Kos</h2>

            <form action="{{ route('user.bookings.store') }}" method="POST">
                @csrf

                <!-- Field ID (Hidden) -->
                <input type="hidden" id="field_id" name="field_id">

                <!-- Nama Kos -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Kos</label>
                    <input type="text" id="field_name" readonly
                        class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100">
                </div>

                <!-- Tanggal Mulai -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" id="date" name="date" required
                        class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <!-- Harga per hari -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Harga per Hari</label>
                    <input type="text" id="price" readonly
                        class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100">
                </div>

                <!-- Pilih Penyewaan -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pilih Lama Sewa</label>
                    <select name="duration" id="duration" class="mt-1 block w-full border px-3 py-2 rounded-lg">
                        <option value="">Pilih Penyewaan</option>
                        <option value="30">1 Bulan (30 Hari)</option>
                        <option value="180">6 Bulan (180 Hari)</option>
                        <option value="365">1 Tahun (365 Hari)</option>
                    </select>
                </div>

                <!-- Total Harga -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Total Harga</label>
                    <span id="total_price"
                        class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">Rp 0</span>
                </div>

                <!-- Atas Nama -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Atas Nama</label>
                    <input type="text" name="booking_name" required
                        class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <!-- Telepon -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                    <input type="text" name="phone_number" required
                        class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <!-- Tombol -->
                <button type="submit"
                    class="w-full bg-[#5ae8f2] hover:bg-[#5ae8f2] text-white font-medium py-2 px-4 rounded-lg transition">
                    Konfirmasi Pesanan
                </button>
            </form>

            <button onclick="closeModal()" class="mt-4 w-full text-red-500 font-medium py-2 px-4 rounded-lg">
                Batal
            </button>
        </div>
    </div>

 <!-- Visit Us / Kontak Premium Section -->
<section class="bg-gradient-to-b from-gray-50 to-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900" id="contactUs">Lokasi & Kontak Kami</h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Kost Barokah dekat kampus B UIN Jakabaring Palembang. 
                Hubungi kami atau kunjungi langsung untuk mendapatkan informasi lengkap dan pemesanan kamar.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- Kontak Info Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col justify-between hover:shadow-2xl transition duration-300">
                <div class="space-y-4">
                    <h3 class="text-2xl font-bold text-gray-900">Hubungi Kami</h3>
                    
                    <!-- Telepon -->
                    <div class="flex items-center space-x-4">
                        <div class="bg-[#5ae8f2] p-3 rounded-full text-white shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a2 2 0 011.894 1.447l.72 2.88a2 2 0 01-.417 1.993L8.414 11.414a16 16 0 006.172 6.172l1.086-1.086a2 2 0 011.993-.417l2.88.72A2 2 0 0121 17.72V21a2 2 0 01-2 2h-1C7.163 23 1 16.837 1 9V8a2 2 0 012-2h0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-700 font-semibold">0821-7824-1034</p>
                            <p class="text-gray-500 text-sm">Telepon</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-center space-x-4">
                        <div class="bg-[#5ae8f2] p-3 rounded-full text-white shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0H4m4 0V8m0 4v4m12-4h-4m4 0V8m0 4v4m-6 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-700 font-semibold">info@kostbarokah.com</p>
                            <p class="text-gray-500 text-sm">Email</p>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="flex items-center space-x-4">
                        <div class="bg-[#5ae8f2] p-3 rounded-full text-white shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5 9 6.343 9 8s1.343 3 3 3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.6 14.6a8 8 0 1114.8 0L12 21l-7.4-6.4z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-700 font-semibold">Blok E Komplek Jaka Permai, Palembang</p>
                            <p class="text-gray-500 text-sm">Alamat</p>
                        </div>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="flex items-center space-x-4">
                        <div class="bg-[#5ae8f2] p-3 rounded-full text-white shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-700 font-semibold">Senin - Minggu: 07.00 - 22.00</p>
                            <p class="text-gray-500 text-sm">Jam Operasional</p>
                        </div>
                    </div>
                </div>

                <a href="tel:+6282178241034" class="mt-6 inline-flex items-center justify-center bg-[#5ae8f2] text-white font-bold py-3 px-6 rounded-lg shadow-md hover:bg-[#3ad0d8] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a2 2 0 011.894 1.447l.72 2.88a2 2 0 01-.417 1.993L8.414 11.414a16 16 0 006.172 6.172l1.086-1.086a2 2 0 011.993-.417l2.88.72A2 2 0 0121 17.72V21a2 2 0 01-2 2h-1C7.163 23 1 16.837 1 9V8a2 2 0 012-2h0z"/>
                    </svg>
                    Hubungi Sekarang
                </a>
            </div>

            <!-- Google Maps -->
            <div class="rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-300">
                <iframe src="https://maps.google.com/maps?q=-3.0074072,104.7759864&z=17&output=embed"
                    class="w-full h-96 border-0" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>


                                

      <!-- Informasi Layanan -->
   {{-- <div class="bg-gray-100 py-16">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl font-extrabold mb-8" id="layanan">Kenapa Pilih Kami?</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

                <!-- Mudah & Cepat -->
                <div class="p-10 bg-white shadow-lg rounded-lg transition-transform transform hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 text-blue-500"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8h13M3 12h16M3 16h9" />
                    </svg>
                    <h3 class="text-2xl font-bold mb-2">Mudah & Cepat</h3>
                    <p class="text-lg text-gray-600">Proses reservasi kos kami mudah dan cepat, hanya dengan beberapa klik.</p>
                </div>

                <!-- Jaminan Kos -->
                <div class="p-10 bg-white shadow-lg rounded-lg transition-transform transform hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 text-blue-500"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5 9 6.343 9 8s1.343 3 3 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.6 14.6a8 8 0 1114.8 0L12 21l-7.4-6.4z" />
                    </svg>
                    <h3 class="text-2xl font-bold mb-2">Jaminan Kos</h3>
                    <p class="text-lg text-gray-600">Kami menjamin kos yang dipesan tersedia sesuai waktu yang dipilih.</p>
                </div>

                <!-- Pembayaran Aman -->
                <div class="p-10 bg-white shadow-lg rounded-lg transition-transform transform hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 text-blue-500"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 2a10 10 0 100 20 10 10 0 000-20z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6l4 2" />
                    </svg>
                    <h3 class="text-2xl font-bold mb-2">Pembayaran Aman</h3>
                    <p class="text-lg text-gray-600">Kami menyediakan metode pembayaran yang aman dan tepercaya.</p>
                </div>

            </div>
        </div>
   </div> --}}

<script>
    /* ===== BATAS TANGGAL MINIMAL ===== */
    document.addEventListener('DOMContentLoaded', function () {
        const dateInput = document.getElementById('date');
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    });

    /* ===== HITUNG TOTAL HARGA ===== */
    document.getElementById('duration').addEventListener('change', function () {

        // Ambil lama sewa
        let days = parseInt(this.value);

        // Ambil harga dan pastikan hanya angka
        let priceText = document.getElementById('price').value;
        priceText = priceText.replace(/[^0-9]/g, ""); // Hapus semua kecuali angka

        let price = parseInt(priceText);

        if (!days || !price) {
            document.getElementById('total_price').textContent = "Rp 0";
            return;
        }

        let total = days * price;

        document.getElementById('total_price').textContent =
            "Rp " + total.toLocaleString('id-ID');
    });

    /* ===== OPEN MODAL ===== */
    function openModal(fieldId, fieldName, fieldPrice) {
        document.getElementById('field_id').value = fieldId;
        document.getElementById('field_name').value = fieldName;

        // Format harga
        let formattedPrice = parseFloat(fieldPrice).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });

        document.getElementById('price').value = `Rp ${formattedPrice}`;
        document.getElementById('bookingModal').classList.remove('hidden');
    }

    /* ===== CLOSE MODAL ===== */
    function closeModal() {
        document.getElementById('bookingModal').classList.add('hidden');
    }
</script>


<!-- FORM POPUP PESAN KOS -->
@if($showPopup ?? false)
    <!-- Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-50 z-40"></div>

    <!-- Popup -->
    <div class="fixed inset-0 flex items-center justify-center z-50">
        <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-lg">
            {{-- Isi Form --}}
        </div>
    </div>
@endif


    <!-- Footer -->
    @include('components.footer')

@endsection