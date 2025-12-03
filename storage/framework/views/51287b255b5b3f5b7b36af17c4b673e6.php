<?php $__env->startSection('title', 'Dashboard Admin | Kos'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex min-h-screen bg-[#5ae8f2] p-6">

    <?php echo $__env->make('components.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="w-full flex-grow">
        <h1 class="text-3xl text-white font-bold mb-8 drop-shadow-lg">Dashboard Admin</h1>

        <!-- Grid Statistik: 2 kolom di desktop -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Total Pengguna -->
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 p-6 rounded-xl shadow-xl transform transition hover:scale-105 hover:shadow-2xl text-white">
                <div class="flex items-center">
                    <div class="bg-white bg-opacity-20 p-4 rounded-full">
                        <i class="fas fa-users text-white text-3xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold">Total Pengguna</h3>
                        <p class="text-3xl font-bold"><?php echo e($users); ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Kos -->
            <div class="bg-gradient-to-r from-green-400 via-green-500 to-green-600 p-6 rounded-xl shadow-xl transform transition hover:scale-105 hover:shadow-2xl text-white">
                <div class="flex items-center">
                    <div class="bg-white bg-opacity-20 p-4 rounded-full">
                        <i class="fas fa-home text-white text-3xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold">Total Kos</h3>
                        <p class="text-3xl font-bold"><?php echo e($fields); ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Jadwal -->
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-500 p-6 rounded-xl shadow-xl transform transition hover:scale-105 hover:shadow-2xl text-white">
                <div class="flex items-center">
                    <div class="bg-white bg-opacity-20 p-4 rounded-full">
                        <i class="fas fa-calendar-alt text-white text-3xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold">Total Jadwal</h3>
                        <p class="text-3xl font-bold"><?php echo e($schedules); ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Booking -->
            <div class="bg-gradient-to-r from-purple-400 to-purple-600 p-6 rounded-xl shadow-xl transform transition hover:scale-105 hover:shadow-2xl text-white">
                <div class="flex items-center">
                    <div class="bg-white bg-opacity-20 p-4 rounded-full">
                        <i class="fas fa-clipboard-list text-white text-3xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold">Total Booking</h3>
                        <p class="text-3xl font-bold"><?php echo e(is_array($bookings) ? array_sum($bookings) : $bookings); ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Payment -->
            <div class="bg-gradient-to-r from-green-300 via-green-400 to-green-500 p-6 rounded-xl shadow-xl transform transition hover:scale-105 hover:shadow-2xl text-white">
                <div class="flex items-center">
                    <div class="bg-white bg-opacity-20 p-4 rounded-full">
                        <i class="fas fa-money-check-alt text-white text-3xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold">Total Payment</h3>
                        <p class="text-3xl font-bold">Rp<?php echo e(number_format($totalPayments, 0, ',', '.')); ?></p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Statistik Payment -->
        <div class="mt-12">
            <h2 class="text-2xl font-semibold text-white mb-6 drop-shadow-lg">Statistik Payment</h2>
            <div class="bg-white bg-opacity-90 p-6 rounded-xl shadow-xl">
                <canvas id="paymentChart" class="w-full"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const paymentCtx = document.getElementById('paymentChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'bar',
        data: {
            labels: ['Pending', 'Paid', 'Failed'],
            datasets: [{
                label: 'Payments',
                data: [
                    <?php echo e($payments['pending'] ?? 0); ?>,
                    <?php echo e($payments['paid'] ?? 0); ?>,
                    <?php echo e($payments['failed'] ?? 0); ?>

                ],
                backgroundColor: ['#FFD700', '#32CD32', '#FF4500'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Payments', font: { size:14, weight:'bold' }, color:'#4A5568' } },
                x: { title: { display: true, text:'Status', font:{ size:14, weight:'bold' }, color:'#4A5568' } }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>