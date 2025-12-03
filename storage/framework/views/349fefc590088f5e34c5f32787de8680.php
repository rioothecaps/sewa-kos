<?php $__env->startSection('title', 'Data kos | Kos'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex">
        <?php echo $__env->make('components.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <!-- Sidebar -->

        <!-- Content Wrapper -->
        <div class="w-full flex-grow p-6">
            <h1 class="text-3xl text-black pb-6">Data kos</h1>

            <div class="mb-4">
                <a href="<?php echo e(route('admin.fields.create')); ?>" class="inline-flex items-center bg-[#5ae8f2] text-white px-4 py-2 rounded hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i> Tambah kos
                </a>
            </div>

            <div class="w-full mt-6">
                <div class="bg-white overflow-auto rounded-lg shadow">
                    <table class="min-w-full bg-white text-center">
                        <thead class="bg-[#5ae8f2] text-white">
                            <tr>
                                <th class="w-1/6 py-3 px-4 uppercase font-semibold text-sm">Nama</th>
                                
                                <th class="w-1/6 py-3 px-4 uppercase font-semibold text-sm">Deskripsi</th>
                                <th class="w-1/6 py-3 px-4 uppercase font-semibold text-sm">Foto</th>
                                <th class="w-1/6 py-3 px-4 uppercase font-semibold text-sm">Harga (per tahun)</th>
                                <th class="w-1/6 py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b">
                                <td class="py-3 px-4 text-center align-middle"><?php echo e($field->name); ?></td>
                                
                                <td class="py-3 px-4 text-center align-middle"><?php echo e($field->description); ?></td>
                                <td class="py-3 px-4 text-center align-middle">

                                    <img src="<?php echo e(asset('storage/' . $field->photo)); ?>" alt="<?php echo e($field->photo); ?>" class="w-20 h-20 object-cover mx-auto">
                                </td>
                                <td class="py-3 px-4 text-center align-middle"><?php echo e(number_format($field->price_per_year, 0, ',', '.')); ?></td>
                                <td class="py-3 px-4 text-center align-middle">
                                    <div class="flex justify-center space-x-2">
                                        <a href="<?php echo e(route('admin.fields.show', $field->id)); ?>" class="text-indigo-600 hover:text-indigo-900 inline-flex items-center">
                                            <i class="fas fa-eye mr-2"></i> View
                                        </a>
                                        <a href="<?php echo e(route('admin.fields.edit', $field->id)); ?>" class="text-indigo-600 hover:text-indigo-900 inline-flex items-center">
                                            <i class="fas fa-edit mr-2"></i> Edit
                                        </a>
                                        <form action="<?php echo e(route('admin.fields.destroy', $field->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kos ini?');" class="inline">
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
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/admin/fields/index.blade.php ENDPATH**/ ?>