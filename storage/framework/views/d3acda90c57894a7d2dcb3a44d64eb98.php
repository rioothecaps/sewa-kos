<?php $__env->startSection('title', 'Landing Page'); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('components.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Hero Section -->
    <div class="relative bg-cover bg-center h-screen" style="background-image: url('/assets/img/Kos.jpg');" id="beranda">
        <!-- Weather Bar -->

        

        <div class="flex items-center justify-center h-full bg-black bg-opacity-50">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-6xl font-bold mb-4">KOST BAROKAH</h1>
                <p class="text-lg md:text-xl mb-6">Pesan kos dengan mudah, cepat, dan aman.</p>
                <a href="#fields" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-full text-lg">Lihat kos</a>
            </div>
        </div>
    </div>


    <!-- ======================== FASILITAS SECTION ======================== -->
<section class="py-16 bg-[#c6f7ff]" id="fasilitas">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-20">Fasilitas Kost Barokah</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-16 text-center">

            <!-- WiFi -->
            <div class="flex flex-col items-center mb-6">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-3 shadow-md">
                    <img src="/assets/img/wifi.jpg" alt="Wifi" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-lg mb-2">Wifi Gratis</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Internet cepat 24 jam untuk belajar dan bekerja.</p>
            </div>

            <!-- Lemari -->
            <div class="flex flex-col items-center mb-6">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-3 shadow-md">
                    <img src="/assets/img/Lemari.jpg" alt="Lemari" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-lg mb-2">Lemari</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Setiap kamar sudah dilengkapi lemari.</p>
            </div>

            <!-- Kasur -->
            <div class="flex flex-col items-center mb-6">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-3 shadow-md">
                    <img src="/assets/img/kasur.jpg" alt="Kasur" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-lg mb-2">Kasur</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Termasuk kasur nyaman untuk istirahat.</p>
            </div>

            <!-- AC/Kipas -->
            <div class="flex flex-col items-center mb-6">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-3 shadow-md">
                    <img src="/assets/img/AC.jpg" alt="AC/Kipas" class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-lg mb-2">AC / Kipas</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Tersedia pilihan kamar AC atau kipas angin.</p>
            </div>

        </div>
    </div>
</section>

    <!-- about us -->
    <section class="bg-gray-100" id="aboutus">
        <div class="container mx-auto py-16 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-8">
                <div class="max-w-lg">
                    <h2 class="text-3xl font-extrabold text-gray-800 mb-8 text-center">Tentang Kami</h2>
                    <p class="mt-4 text-gray-600 text-lg text-justify leading-relaxed">
                        Kost ini dirancang dengan sentuhan minimalis dan suasana yang hangat, menghadirkan hunian yang nyaman, rapi, dan menenangkan. Setiap kamar dibuat dengan pencahayaan yang lembut, ventilasi yang baik, serta tata ruang estetik yang memberi kesan luas dan bersih. Berada di lingkungan yang aman dan tenang, kost ini menawarkan kenyamanan yang mendukung produktivitas sekaligus menjadi tempat terbaik untuk beristirahat setelah aktivitas sehari-hari. Hunian ini menjadi pilihan ideal bagi kamu yang mencari ruang tinggal yang cozy, modern, dan penuh ketenangan.
                    </p>
                </div>
                <div class="mt-12 md:mt-0">
                    <div class="relative w-full h-96 rounded-lg shadow-md overflow-hidden">
                        <img src="/assets/img/rumah.jpg" alt="Tentang Kami" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- kos Tersedia -->
    <div class="container mx-auto py-12">
        <h2 class="text-3xl font-extrabold text-center mb-12" id="fields">Kos Tersedia</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if(isset($fields) && $fields->isNotEmpty()): ?>
                <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden flex flex-col h-full">
                        <div class="relative w-full h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                            <?php
                                $images = [
                                    'kamar ac besar.jpg',
                                    'kamar ac kecil.jpg',
                                    'kamar kipas besar.jpg',
                                    'kamar kipas kecil.jpg'
                                ];
                                $imageIndex = ($loop->index % count($images));
                                $image = $images[$imageIndex];
                            ?>
                            <img src="/assets/img/<?php echo e($image); ?>" alt="<?php echo e($field->name); ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-bold mb-2"><?php echo e($field->name); ?></h3>
                            <p class="text-gray-600 text-sm text-justify mb-4 line-clamp-3 flex-grow"><?php echo e($field->description); ?></p>
                            <p class="text-blue-600 font-bold mt-4">Rp <?php echo e(number_format($field->price_per_year, 0, ',', '.')); ?> / tahun</p>
                            
                            <?php if(auth()->guard()->check()): ?>
                            <button
                                onclick="openModal(<?php echo e($field->id); ?>, '<?php echo e($field->name); ?>', '<?php echo e($field->price_per_hour); ?>')"
                                class="mt-auto pt-4 block bg-blue-500 hover:bg-blue-700 text-white text-center font-bold py-2 px-4 rounded">
                                Pesan Sekarang
                            </button>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="mt-auto pt-4 block bg-blue-500 hover:bg-blue-700 text-white text-center font-bold py-2 px-4 rounded">
                                    Pesan Sekarang
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <p>Tidak ada kos yang tersedia.</p>
            <?php endif; ?>
        </div>
    </div>



    <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 overflow-y-auto max-h-screen">
            <h2 class="text-2xl font-bold mb-6 text-center">Pesan Kos</h2>

            <form action="<?php echo e(route('user.bookings.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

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
                    class="w-full bg-blue-500 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition">
                    Konfirmasi Pesanan
                </button>
            </form>

            <button onclick="closeModal()" class="mt-4 w-full text-red-500 font-medium py-2 px-4 rounded-lg">
                Batal
            </button>
        </div>
    </div>

    <!-- Visit us section -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:py-20 lg:px-8">
            <div class="max-w-2xl lg:max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-extrabold text-gray-900" id="contactUs">Lokasi Kami</h2>
                
            </div>
            <div class="mt-8 lg:mt-20">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <div class="max-w-full mx-auto rounded-lg overflow-hidden">
                            <div class="border-t border-gray-200 px-6 py-4">
                                <h3 class="text-lg font-bold text-gray-900">Kontak</h3>
                                <p class="mt-1 font-bold text-gray-600"><a href="tel:+123">Phone: 082178241034</a></p>
                                <a class="flex m-1" href="tel:+999999999999">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="flex items-center justify-between h-10 w-30 rounded-md bg-blue-500 hover:bg-blue-700 text-white p-2">
                                            <!-- Heroicon name: phone -->
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                            </svg>
                                            Hubungi Sekarang
                                        </div>
                                    </div>

                                </a>
                            </div>
                            <div class="border-t border-gray-200 px-6 py-4">
                                <h3 class="text-lg font-medium text-gray-900">Alamat Kami</h3>
                                <p class="mt-1 text-gray-600">Blok E komplek perumahan jaka permai, Jl. Gub H Bastari No.11, 8 Ulu, Kecamatan Seberang Ulu I, Kota Palembang, Sumatera Selatan 30267</p>
                            </div>
                            <div class="border-t border-gray-200 px-6 py-4">
                                <h3 class="text-lg font-medium text-gray-900">Jam Operasional</h3>
                                <p class="mt-1 text-gray-600">Senin - Minggu : 07.00 Pagi - 22.00 Malam</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-lg overflow-hidden order-none sm:order-first">
                        <iframe
                            src="https://maps.google.com/maps?q=-3.0074072,104.7759864&z=17&output=embed"
                            width="600" height="450" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            class="w-full h-96">
                        </iframe>

                    </div>

                </div>
            </div>
        </div>
    </section>

      <!-- Informasi Layanan -->
   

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
<?php if($showPopup ?? false): ?>
    <!-- Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-50 z-40"></div>

    <!-- Popup -->
    <div class="fixed inset-0 flex items-center justify-center z-50">
        <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-lg">
            
        </div>
    </div>
<?php endif; ?>


    <!-- Footer -->
    <?php echo $__env->make('components.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\booking-kos\resources\views/landing-page/index.blade.php ENDPATH**/ ?>