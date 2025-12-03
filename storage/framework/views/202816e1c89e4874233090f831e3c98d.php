<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="relative w-64 hidden sm:block shadow-xl flex-shrink-0"
        style="background:#5AE8F2;">
        <div class="p-6">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="text-white text-3xl font-semibold uppercase hover:text-gray-200">
                Admin
            </a>
        </div>

        <nav class="text-white text-base font-semibold pt-3">

            <!-- Dashboard -->
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="flex items-center py-4 pl-6 nav-item
               <?php echo e(request()->routeIs('admin.dashboard') ? 'active-nav-link' : 'opacity-80 hover:opacity-100'); ?>"
               style="<?php echo e(request()->routeIs('admin.dashboard') ? 'background:#36C6D0' : ''); ?>">
                <i class="fas fa-chart-line mr-3"></i>
                Dashboard
            </a>

            <!-- Tabel User -->
            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="flex items-center py-4 pl-6 nav-item
               <?php echo e(request()->routeIs('admin.users.index') ? 'active-nav-link' : 'opacity-80 hover:opacity-100'); ?>"
               style="<?php echo e(request()->routeIs('admin.users.index') ? 'background:#36C6D0' : ''); ?>">
                <i class="fas fa-users mr-3"></i>
                Tabel User
            </a>

            <!-- Tabel Kos -->
            <a href="<?php echo e(route('admin.fields.index')); ?>"
               class="flex items-center py-4 pl-6 nav-item
               <?php echo e(request()->routeIs('admin.fields.index') ? 'active-nav-link' : 'opacity-80 hover:opacity-100'); ?>"
               style="<?php echo e(request()->routeIs('admin.fields.index') ? 'background:#36C6D0' : ''); ?>">
                <i class="fas fa-house mr-3"></i>
                Tabel Kos
            </a>

            <!-- Tabel Jadwal -->
            <a href="<?php echo e(route('admin.schedules.index')); ?>"
               class="flex items-center py-4 pl-6 nav-item
               <?php echo e(request()->routeIs('admin.schedules.index') ? 'active-nav-link' : 'opacity-80 hover:opacity-100'); ?>"
               style="<?php echo e(request()->routeIs('admin.schedules.index') ? 'background:#36C6D0' : ''); ?>">
                <i class="fas fa-calendar-check mr-3"></i>
                Tabel Jadwal
            </a>

            <!-- Tabel Booking -->
            <a href="<?php echo e(route('admin.bookings.index')); ?>"
               class="flex items-center py-4 pl-6 nav-item
               <?php echo e(request()->routeIs('admin.bookings.index') ? 'active-nav-link' : 'opacity-80 hover:opacity-100'); ?>"
               style="<?php echo e(request()->routeIs('admin.bookings.index') ? 'background:#36C6D0' : ''); ?>">
                <i class="fas fa-clipboard-check mr-3"></i>
                Tabel Booking
            </a>

            <!-- Tabel Pembayaran -->
            <a href="<?php echo e(route('admin.payments.index')); ?>"
               class="flex items-center py-4 pl-6 nav-item
               <?php echo e(request()->routeIs('admin.payments.index') ? 'active-nav-link' : 'opacity-80 hover:opacity-100'); ?>"
               style="<?php echo e(request()->routeIs('admin.payments.index') ? 'background:#36C6D0' : ''); ?>">
                <i class="fas fa-wallet mr-3"></i>
                Tabel Pembayaran
            </a>

            <!-- Logout -->
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="absolute w-full bottom-0">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        class="w-full flex items-center justify-center py-4 text-white font-bold"
                        style="background:#36C6D0;">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    Log Out
                </button>
            </form>
        </nav>
    </aside>

    <main class="flex-1 p-6 bg-gray-100">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
<?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/components/sidebar.blade.php ENDPATH**/ ?>