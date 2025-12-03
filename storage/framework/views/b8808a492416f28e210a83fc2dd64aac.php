<?php $__env->startSection('title', 'Riwayat Booking | Kos'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('components.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Background Gradasi Halaman -->
<div class="min-h-screen p-6 bg-gradient-to-r from-[#5ae8f2] to-[#2fc9a6]">

    <h1 class="text-4xl font-bold text-white mb-8 text-center drop-shadow-lg">Riwayat Booking</h1>

    <?php if($bookings->isEmpty()): ?>
        <div class="text-center text-white text-lg">
            Belum ada riwayat booking yang tersedia.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white bg-opacity-90 rounded-xl shadow-lg p-5 transition-transform transform hover:scale-105 hover:shadow-2xl">
                <!-- Header -->
                <div class="mb-3">
                    <h2 class="text-xl font-semibold text-gray-800"><?php echo e($booking->field->name); ?></h2>
                    <p class="text-gray-600 text-sm">
                        Tanggal Mulai: <?php echo e(\Carbon\Carbon::parse($booking->date)->translatedFormat('d F Y')); ?><br>
                        Durasi Sewa: <?php echo e($booking->duration); ?> Hari
                    </p>
                </div>

                <!-- Detail -->
                <div class="mb-4 space-y-1">
                    <p class="text-gray-700"><span class="font-medium">Nama:</span> <?php echo e($booking->booking_name); ?></p>
                    <p class="text-gray-700"><span class="font-medium">Telepon:</span> <?php echo e($booking->phone_number); ?></p>
                    <p class="text-gray-700"><span class="font-medium">Harga / Hari:</span> Rp<?php echo e(number_format($booking->field->price_per_hour,0,',','.')); ?></p>
                    <p class="text-gray-700"><span class="font-medium">Total:</span> Rp<?php echo e(number_format($booking->total_price,0,',','.')); ?></p>
                    <p class="text-gray-700"><span class="font-medium">Batas Pembayaran:</span> <span id="countdown_<?php echo e($booking->id); ?>"><?php echo e(\Carbon\Carbon::parse($booking->expired_at)->diffForHumans()); ?></span></p>
                    <p class="text-gray-700"><span class="font-medium">Status:</span>
                        <?php if($booking->payment && $booking->payment->status == 'paid'): ?>
                            <span class="text-green-600 font-semibold">Sudah Dibayar</span>
                        <?php elseif($booking->payment && $booking->payment->status == 'failed'): ?>
                            <span class="text-red-500 font-semibold">Gagal</span>
                        <?php elseif($booking->payment && $booking->payment->status == 'checked'): ?>
                            <span class="text-blue-500 font-semibold">Mengecek</span>
                        <?php elseif(is_null($booking->payment)): ?>
                            <span class="text-red-500 font-semibold">Dibatalkan</span>
                        <?php else: ?>
                            <span class="text-yellow-500 font-semibold">Menunggu</span>
                        <?php endif; ?>
                    </p>
                </div>

                <!-- Tombol Bayar / Batalkan -->
                <div class="space-y-2">
                    <?php if($booking->status == 'pending' && (!$booking->payment || $booking->payment->status=='pending')): ?>
                    <button onclick="openPaymentModal(<?php echo e($booking->id); ?>)" class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg font-semibold transition-all duration-300">
                        Bayar Sekarang
                    </button>
                    <form action="<?php echo e(route('user.bookings.cancel', $booking->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg font-semibold transition-all duration-300 mt-1">
                            Batalkan Booking
                        </button>
                    </form>
                    <?php elseif($booking->payment && $booking->payment->status=='checked'): ?>
                        <button disabled class="w-full bg-gray-300 text-gray-600 py-2 rounded-lg cursor-not-allowed">Menunggu Konfirmasi</button>
                    <?php elseif($booking->status=='canceled'): ?>
                        <button disabled class="w-full bg-gray-300 text-gray-600 py-2 rounded-lg cursor-not-allowed">Booking Dibatalkan</button>
                    <?php elseif($booking->payment && $booking->payment->status=='paid'): ?>
                        <button disabled class="w-full bg-gray-300 text-gray-600 py-2 rounded-lg cursor-not-allowed">Sudah Dibayar</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Pembayaran -->
<div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden transition-opacity duration-300">
    <div class="bg-white rounded-xl p-6 w-96 transform scale-90 transition-transform duration-300 shadow-lg">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Pilih Metode Pembayaran</h2>
        <form action="<?php echo e(route('user.payments.store', ':id')); ?>" method="POST" enctype="multipart/form-data" id="paymentForm">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="booking_id" id="booking_id">

            <div class="mb-3">
                <label for="payment_method" class="block text-gray-700 font-medium">Metode</label>
                <select name="payment_method" id="payment_method" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none">
                    <option value="cash">Cash (Bayar Langsung)</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>

            <div id="bank_details_section" class="mb-3 hidden">
                <p class="text-gray-800 font-medium">Transfer Bank BNI</p>
                <p class="text-gray-600">No. Rekening: 123-456-789</p>
                <label for="payment_proof" class="block text-gray-700 mt-2">Upload Bukti</label>
                <input type="file" name="payment_proof" id="payment_proof" accept="image/*" class="mt-1 block w-full">
            </div>

            <div class="flex justify-end space-x-2 mt-4">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300">Simpan</button>
                <button type="button" onclick="closePaymentModal()" class="bg-gray-400 hover:bg-gray-500 text-white py-2 px-4 rounded-lg transition-all duration-300">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Modal
    function openPaymentModal(bookingId){
        const form = document.getElementById('paymentForm');
        form.setAttribute('action', form.getAttribute('action').replace(':id', bookingId));
        document.getElementById('booking_id').value = bookingId;
        const modal = document.getElementById('paymentModal');
        modal.classList.remove('hidden');
        setTimeout(()=>{ modal.querySelector('div').classList.add('scale-100'); }, 10);
    }

    function closePaymentModal(){
        const modal = document.getElementById('paymentModal');
        modal.querySelector('div').classList.remove('scale-100');
        setTimeout(()=>{ modal.classList.add('hidden'); }, 200);
    }

    // Toggle bank details
    document.querySelectorAll('select[name="payment_method"]').forEach(el=>{
        el.addEventListener('change',function(){
            const bankDetails = document.getElementById('bank_details_section');
            if(this.value==='transfer') bankDetails.classList.remove('hidden');
            else bankDetails.classList.add('hidden');
        });
    });

    // SweetAlert
    document.querySelectorAll('form').forEach(form=>{
        form.addEventListener('submit', function(event){
            if(form.querySelector('button').innerText.includes('Batalkan')){
                event.preventDefault();
                Swal.fire({
                    title:'Batalkan Pesanan?',
                    icon:'warning',
                    showCancelButton:true,
                    confirmButtonText:'Ya, Batalkan',
                    cancelButtonText:'Batal',
                    customClass:{confirmButton:'bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded', cancelButton:'bg-gray-300 hover:bg-gray-400 text-black py-2 px-4 rounded'}
                }).then(result=>{ if(result.isConfirmed) form.submit(); });
            } else if(form.querySelector('button').innerText.includes('Simpan')){
                event.preventDefault();
                Swal.fire({
                    title:'Konfirmasi Pembayaran?',
                    icon:'info',
                    showCancelButton:true,
                    confirmButtonText:'Ya, Lanjutkan',
                    cancelButtonText:'Batal',
                    customClass:{confirmButton:'bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded', cancelButton:'bg-gray-300 hover:bg-gray-400 text-black py-2 px-4 rounded'}
                }).then(result=>{ if(result.isConfirmed) form.submit(); });
            }
        });
    });

    // Countdown
    function updateCountdown(bookingId, expiredAt, paymentStatus, bookingStatus){
        const el = document.getElementById('countdown_'+bookingId);
        if(bookingStatus==='canceled'){ el.textContent='Dibatalkan'; return; }
        if(paymentStatus==='paid' || paymentStatus==='checked'){ el.textContent='-'; return; }

        const expiredTime = new Date(expiredAt).getTime();
        const interval = setInterval(()=>{
            const now = new Date().getTime();
            const distance = expiredTime - now;
            if(distance<=0){ clearInterval(interval); el.textContent='Expired'; }
            else{
                const h=Math.floor((distance%(1000*60*60*24))/(1000*60*60));
                const m=Math.floor((distance%(1000*60*60))/(1000*60));
                const s=Math.floor((distance%(1000*60))/1000);
                el.textContent=`${h}h ${m}m ${s}s`;
            }
        },1000);
    }

    <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        updateCountdown(<?php echo e($booking->id); ?>, '<?php echo e(\Carbon\Carbon::parse($booking->expired_at)->toIso8601String()); ?>', '<?php echo e($booking->payment ? $booking->payment->status : "pending"); ?>', '<?php echo e($booking->status); ?>');
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</script>

<?php echo $__env->make('components.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/user/administration/index.blade.php ENDPATH**/ ?>