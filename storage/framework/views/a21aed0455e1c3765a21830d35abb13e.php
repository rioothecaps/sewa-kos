<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Kos Reservation</title>
    <link rel="icon" href="/assets/img/uin.png" type="image/png">
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
</head>
<body class="bg-blue-500">

    <div class="min-h-screen flex items-center justify-center">
        <!-- Register Container -->
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg space-y-6">
            <?php if(session('status')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mt-4" role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline"><?php echo e(session('status')); ?></span>
                </div>
            <?php endif; ?>

            <!-- Logo -->
            <div class="text-center">
                <img src="/assets/img/uin.png" alt="Kos Logo" class="w-20 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-gray-800">Membuat Akun</h1>
            </div>

            <!-- Form -->
            <form method="POST" action="<?php echo e(route('register')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required autocomplete="name" class="block w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <!-- Error message for name -->
                    <?php if($errors->has('name')): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo e($errors->first('name')); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div class="space-y-2 mt-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autocomplete="email" class="block w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <!-- Error message for email -->
                    <?php if($errors->has('email')): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo e($errors->first('email')); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="space-y-2 mt-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" class="block w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <!-- Error message for password -->
                    <?php if($errors->has('password')): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo e($errors->first('password')); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2 mt-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="block w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <!-- Error message for password confirmation -->
                    <?php if($errors->has('password_confirmation')): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo e($errors->first('password_confirmation')); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <button type="submit" class="w-full py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-300">Register</button>
                </div>
            </form>

            <!-- Login Link -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Sudah mempunyai akun?
                <a href="<?php echo e(route('login')); ?>" class="text-blue-600 hover:underline">Login</a>
            </p>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/auth/register.blade.php ENDPATH**/ ?>