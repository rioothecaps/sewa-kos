<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?></title>
    <link rel="icon" href="/assets/img/uin.png" type="image/png">
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>

    <!-- Tailwind -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">

    <!-- Font Awesome 6 (FIX ikon hilang) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css?family=Karla:400,700&display=swap');
        .font-family-karla { font-family: karla; }
        .bg-sidebar { background: #5ae8f2; }
        .cta-btn { color: #5ae8f2; }
        .upgrade-btn { background: #5ae8f2; }
        .upgrade-btn:hover { background: #038ba3; }
        .active-nav-link { background: #0ab2d8; }
        .nav-item:hover { background: #0fd3da; }
        .account-link:hover { background: #169eb3; }
    </style>
</head>
<body class="bg-gray-100 font-family-karla">
    <?php echo $__env->yieldContent('content'); ?>

    <!-- AlpineJS -->
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>

    <!-- ChartJS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\booking-kos\resources\views/layouts/admin.blade.php ENDPATH**/ ?>