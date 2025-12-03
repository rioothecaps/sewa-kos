<?php $__env->startSection('title', 'Data Pembayaran | Kos'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex">
        <?php echo $__env->make('components.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <!-- Sidebar -->

        <div class="w-full flex-grow p-6">
            <h1 class="text-3xl text-black pb-6">Data Pembayaran</h1>

            <div class="w-full mt-6">
                <div class="bg-white overflow-auto mx-auto rounded-lg" style="max-width: 1200px;">
                    <!-- Tabel Pembayaran -->
                    <table class="min-w-full bg-white mx-auto text-center">
                        <thead class="bg-[#5ae8f2] text-white">
                            <tr>
                                <th class="py-3 px-4 uppercase font-semibold text-sm">ID Pemesanan</th>
                                <th class="py-3 px-4 uppercase font-semibold text-sm">Jumlah</th>
                                <th class="py-3 px-4 uppercase font-semibold text-sm">Metode Pembayaran</th>
                                <th class="py-3 px-4 uppercase font-semibold text-sm">Status</th>
                                
                                <th class="py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b">
                                <td class="py-3 px-4"><?php echo e($payment->booking_id); ?></td>
                                <td class="py-3 px-4"><?php echo e(number_format($payment->amount, 2, ',', '.')); ?></td>
                                <td class="py-3 px-4"><?php echo e($payment->payment_method); ?></td>
                                <td class="py-3 px-4">
                                    <?php if($payment->status == 'paid'): ?>
                                        <span class="text-green-500 font-semibold">Paid</span>
                                    <?php elseif($payment->status == 'pending'): ?>
                                        <span class="text-yellow-500 font-semibold">Pending</span>
                                    <?php elseif($payment->status == 'checked'): ?>
                                        <span class="text-blue-500 font-semibold">Check</span>
                                    <?php else: ?>
                                        <span class="text-red-500 font-semibold">Failed</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Menampilkan Bukti Pembayaran -->
                                

                                <td class="py-3 px-4 flex justify-center space-x-2">
                                    <!-- Tombol View -->
                                    

                                    <a href="<?php echo e(route('admin.payments.edit', $payment->id)); ?>" class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-edit mr-2"></i> Edit
                                    </a>

                                    <!-- Tombol Hapus dengan konfirmasi -->
                                    <form action="<?php echo e(route('admin.payments.destroy', $payment->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash-alt mr-2"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>