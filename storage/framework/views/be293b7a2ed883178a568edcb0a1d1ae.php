<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kos Reservation</title>
    <link rel="icon" href="/assets/img/uin.png" type="image/png">
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>

    <style>
        /* Warna sama dengan dashboard */
        .mint-bg { background-color: #5AE8F2; }
        .mint-btn { background-color: #5AE8F2; }
        .mint-btn:hover { background-color: #36C6D0; }
        .mint-text { color: #36C6D0; }
    </style>
</head>

<body class="mint-bg">

    <div class="min-h-screen flex items-center justify-center">

        <!-- Login Card -->
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg space-y-6">
            
            <?php if(session('status')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mt-4" role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline"><?php echo e(session('status')); ?></span>
                </div>
            <?php endif; ?>

            <!-- LOGO -->
            <div class="text-center">
                <img src="/assets/img/uin.png" alt="Kos Logo" class="w-20 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-gray-800">WELCOME E-KOST BAROKAH</h1>
            </div>

            <!-- FORM -->
            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <!-- EMAIL -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autocomplete="email"
                        class="block w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#36C6D0] focus:border-[#36C6D0]">

                    <?php if($errors->has('email')): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo e($errors->first('email')); ?></p>
                    <?php endif; ?>
                </div>

                <!-- PASSWORD -->
                <div class="space-y-2 mt-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="block w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#36C6D0] focus:border-[#36C6D0]">

                    <?php if($errors->has('password')): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo e($errors->first('password')); ?></p>
                    <?php endif; ?>
                </div>

                <!-- REMEMBER ME -->
                <div class="flex items-center justify-between mt-4">
                    <label class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox"
                            class="h-4 w-4 text-[#36C6D0] border-gray-300 rounded focus:ring-[#36C6D0]">
                        <span class="ml-2 text-sm text-gray-600">Ingat Password</span>
                    </label>

                    <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>" class="text-sm mint-text hover:underline">Forgot password?</a>
                    <?php endif; ?>
                </div>

                <!-- BUTTON -->
                <div class="mt-6">
                    <button type="submit"
                        class="w-full py-3 mint-btn text-white font-semibold rounded-lg transition duration-300">
                        Login
                    </button>
                </div>
            </form>

            <!-- SIGN UP -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Tidak punya akun?
                <a href="<?php echo e(route('register')); ?>" class="mint-text hover:underline">Sign up</a>
            </p>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/auth/login.blade.php ENDPATH**/ ?>