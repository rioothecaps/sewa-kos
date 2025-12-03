<?php $__env->startSection('title', 'Data Jadwal Kos | Kos'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex bg-[#d1f7f5] min-h-screen p-6">
    <?php echo $__env->make('components.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="w-full flex-grow">
        <h1 class="text-3xl text-gray-800 font-bold pb-6">Data Jadwal Kos</h1>

        <div class="mb-4">
            <a href="<?php echo e(route('admin.schedules.create')); ?>"
               class="inline-flex items-center bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition-colors duration-300">
                <i class="fas fa-plus mr-2"></i> Tambah Jadwal
            </a>
        </div>

        <div class="w-full mt-6">
            <div class="overflow-auto mx-auto rounded-xl shadow-lg" style="max-width: 1200px;">

                <table class="min-w-full text-center border-collapse">
                    <thead class="bg-gradient-to-r from-green-300 to-green-400 text-white">
                        <tr>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Kos</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Durasi Sewa</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Tanggal Pemesanan</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Berulang</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Ketersediaan</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        <?php $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b hover:bg-green-100 transition-colors duration-300">

                            <!-- Nama Kos -->
                            <td class="py-3 px-4 font-medium"><?php echo e($schedule->field->name); ?></td>

                            <!-- Durasi Sewa -->
                            <td class="py-3 px-4">
                                <?php if($schedule->day == 'Senin'): ?>
                                    1 Bulan
                                <?php elseif($schedule->day == 'Selasa'): ?>
                                    6 Bulan
                                <?php elseif($schedule->day == 'Rabu'): ?>
                                    1 Tahun
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            <!-- Tanggal Pemesanan -->
                            <td class="py-3 px-4">
                                <?php if($schedule->date): ?>
                                    <?php echo e(\Carbon\Carbon::parse($schedule->date)->format('d M Y')); ?>

                                <?php else: ?>
                                    <span class="text-red-500 font-semibold">Belum Ditetapkan</span>
                                <?php endif; ?>
                            </td>

                            <!-- Jadwal berulang -->
                            <td class="py-3 px-4">
                                <?php if($schedule->is_recurring): ?>
                                    <span class="text-green-600 font-semibold">Ya</span>
                                <?php else: ?>
                                    <span class="text-red-500 font-semibold">Tidak</span>
                                <?php endif; ?>
                            </td>

                            <!-- Status Ketersediaan -->
                            <td class="py-3 px-4">
                                <?php if($schedule->is_available): ?>
                                    <span class="text-green-600 font-semibold">Tersedia</span>
                                <?php else: ?>
                                    <span class="text-red-500 font-semibold">Tidak Tersedia</span>
                                <?php endif; ?>
                            </td>

                            <!-- Aksi -->
                            <td class="py-3 px-4 flex justify-center space-x-2">
                                <a href="<?php echo e(route('admin.schedules.show', $schedule->id)); ?>"
                                   class="text-white bg-blue-500 px-3 py-1 rounded hover:bg-blue-600 transition duration-200">
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>

                                <a href="<?php echo e(route('admin.schedules.edit', $schedule->id)); ?>"
                                   class="text-white bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500 transition duration-200">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>

                                <form action="<?php echo e(route('admin.schedules.destroy', $schedule->id)); ?>"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-white bg-red-500 px-3 py-1 rounded hover:bg-red-600 transition duration-200">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php if($schedules->isEmpty()): ?>
                        <tr>
                            <td colspan="6" class="py-10 text-gray-600 font-semibold">Belum ada jadwal.</td>
                        </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/admin/schedules/index.blade.php ENDPATH**/ ?>