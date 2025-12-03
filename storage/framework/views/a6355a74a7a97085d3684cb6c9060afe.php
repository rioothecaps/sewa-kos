<?php $__env->startSection('title', 'Tambah Jadwal kos | Kos'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex">
        <?php echo $__env->make('components.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <!-- Sidebar -->

        <div class="w-full flex-grow p-6">
            <h1 class="text-3xl text-black pb-6">Tambah Jadwal kos</h1>

            <form action="<?php echo e(route('admin.schedules.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="bg-white p-6 rounded-lg shadow-md">

<div class="mb-4">
    <label for="field_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Kos:</label>
    <select name="field_id" id="field_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        <option value="">-- Pilih Kos --</option>
        <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($field->id); ?>"><?php echo e($field->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="mb-4">
    <label for="day" class="block text-gray-700 text-sm font-bold mb-2">Penyewaan </label>
    <select name="day" id="day" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        <option value="">-- Pilih Hari --</option>
        <option value="Senin">1 Bulan</option>
        <option value="Selasa">6 Bulan</option>
        <option value="Rabu">1 Tahun</option>
    </select>
</div>

<div class="mb-4">
    <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Pemesanan:</label>
    <input type="date" name="date" id="date" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
</div>

<div class="mb-4">
    <label for="is_recurring">Jadwal Berulang:</label>
    <input type="checkbox" name="is_recurring" id="is_recurring" value="1">
</div>

<div class="mb-4">
    <label for="is_available" class="block text-gray-700 text-sm font-bold mb-2">Ketersediaan:</label>
    <select name="is_available" id="is_available" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        <option value="1">Tersedia</option>
        <option value="0">Tidak Tersedia</option>
    </select>
</div>




                    <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/admin/schedules/create.blade.php ENDPATH**/ ?>