<nav class="flex flex-wrap items-center justify-between p-3 bg-[#5ae8f2]">
    <div class="flex items-center">
        <img src="/assets/img/uin.png" alt="Logo" class="h-10 mr-3">
        <div class="text-sm md:text-base text-white font-semibold">SmartKos</div>
    </div>
    <div class="flex md:hidden">
        <button id="hamburger">
            <img class="toggle block" src="https://img.icons8.com/fluent-systems-regular/2x/menu-squared-2.png" width="40" height="40" />
            <img class="toggle hidden" src="https://img.icons8.com/fluent-systems-regular/2x/close-window.png" width="40" height="40" />
        </button>
    </div>
    <div class="toggle hidden w-full md:w-auto md:flex text-right font-bold mt-5 md:mt-0 md:border-none">
        <a href="<?php echo e(url('/')); ?>#beranda" class="block md:inline-block hover:text-[#49c7d9] px-3 py-3 md:border-none text-white">Beranda</a>
        <a href="<?php echo e(url('/')); ?>#aboutus" class="block md:inline-block hover:text-[#49c7d9] px-3 py-3 md:border-none text-white">Tentang Kami</a>
        <a href="<?php echo e(url('/')); ?>#fields" class="block md:inline-block hover:text-[#49c7d9] px-3 py-3 md:border-none text-white">Pesan Kos</a>
        <a href="<?php echo e(url('/')); ?>#fasilitas" class="block md:inline-block hover:text-[#49c7d9] px-3 py-3 md:border-none text-white">Fasilitas</a>
        <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('user.administration.index')); ?>" class="block md:inline-block hover:text-[#49c7d9] px-3 py-3 md:border-none text-white">Administrasi</a>
        <?php endif; ?>
    </div>

    <div class="toggle w-full text-end hidden md:flex md:w-auto px-2 py-2 md:rounded">
        <?php if(auth()->guard()->check()): ?>
            <div class="flex items-center space-x-4">
                <span class="text-white font-medium">Hello, <?php echo e(Auth::user()->name); ?>!</span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center h-10 w-30 rounded-md bg-[#5ae8f2] hover:bg-[#49c7d9] text-white font-medium p-2">
                        Log Out
                    </button>
                </form>
            </div>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="flex items-center h-10 w-30 rounded-md bg-[#5ae8f2] hover:bg-[#49c7d9] text-white font-medium p-2">
                Log In
            </a>
        <?php endif; ?>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/components/navbar.blade.php ENDPATH**/ ?>