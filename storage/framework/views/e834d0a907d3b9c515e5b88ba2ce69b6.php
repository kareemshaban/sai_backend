<html lang="<?php echo e((app()->getLocale() == 'en' ? 'en' : 'ar')); ?>" dir="<?php echo e((app()->getLocale() == 'en' ? 'ltr' : 'rtl')); ?>">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Sailive</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('sai.svg')); ?>">
    <link rel="stylesheet" href="https://unpkg.com/flowbite@1.5.1/dist/flowbite.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.7/build/css/intlTelInput.css">


    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.7/build/js/intlTelInput.min.js"></script>
    <script src="https://unpkg.com/flowbite@1.5.1/dist/flowbite.js"></script>
    <!-- Global styleshets -->

    <style>
        @-moz-document url-prefix() {
            .file-drop-zone {
                height: 304px;
            }
        }

        .center-txt {
            text-align: center;
        }

        .badge-blue {
            background-color: #21D0B3 !important;
        }
    </style>

</head>


<body>

    <?php echo $__env->make('verification-pay.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldContent('content'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>

</html>
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\verification-pay\app.blade.php ENDPATH**/ ?>