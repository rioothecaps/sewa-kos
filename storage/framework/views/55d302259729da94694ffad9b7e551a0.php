 <!-- Menyambung ke layout admin -->

<?php $__env->startSection('title', 'Data User | Admin Dashboard'); ?> <!-- Menentukan title halaman -->

<?php $__env->startSection('content'); ?>
    <div class="flex">
        <?php echo $__env->make('components.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <!-- Memanggil Sidebar -->

        <!-- Konten utama -->
        <div class="w-full flex-grow p-6">
            <h1 class="text-3xl text-black pb-6">Data User</h1>

            <!-- Tabel Data User -->
            <div class="bg-white shadow-md rounded-lg overflow-auto">
                <table class="min-w-full table-auto text-center"> <!-- Menambahkan text-center -->
                    <thead class="bg-[#5ae8f2] text-white">
                        <tr>
                            <th class="w-1/3 py-3 px-4 uppercase font-semibold text-sm">Nama</th>
                            <th class="w-1/3 py-3 px-4 uppercase font-semibold text-sm">Email</th>
                            <th class="w-1/3 py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b">
                            <td class="w-1/3 py-3 px-4"><?php echo e($user->name); ?></td>
                            <td class="w-1/3 py-3 px-4"><?php echo e($user->email); ?></td>
                            <td class="w-1/3 py-3 px-4">
                                <div class="flex justify-center space-x-4"> <!-- Menambahkan justify-center -->
                                    <!-- Tombol View -->
                                    <a href="<?php echo e(route('admin.users.show', $user->id)); ?>" class="text-indigo-600 hover:text-indigo-900 inline-flex items-center">
                                        <i class="fas fa-eye mr-2"></i> View
                                    </a>
                                    
                                    <!-- Tombol Edit -->
                                    <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" class="text-indigo-600 hover:text-indigo-900 inline-flex items-center">
                                        <i class="fas fa-edit mr-2"></i> Edit
                                    </a>
                                    
                                    <!-- Tombol Hapus dengan konfirmasi -->
                                    <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-600 hover:text-red-900 inline-flex items-center">
                                            <i class="fas fa-trash-alt mr-2"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/admin/users/index.blade.php ENDPATH**/ ?>