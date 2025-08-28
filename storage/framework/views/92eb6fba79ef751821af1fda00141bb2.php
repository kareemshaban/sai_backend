<html lang="<?php echo e($lang == 'en' ? 'en' : 'ar'); ?> " dir="<?php echo e($lang == 'en' ? 'ltr' : 'rtl'); ?>" >

    <head>
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
            <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

            <link rel="icon" type="image/png" href="<?php echo e(asset('images/Sai - Logo-01.png')); ?>">

            <title> <?php echo e($lang == 'en' ? 'Privacy policy' : 'سياسة الخصوصية'); ?> </title>
            <!-- Global stylesheets -->
            <link href="<?php echo e(asset('dashboard-assets/global_assets/fonts/inter/inter.css')); ?>" rel="stylesheet" type="text/css">
            <link href="<?php echo e(asset('dashboard-assets/global_assets/icons/phosphor/styles.min.css')); ?>" rel="stylesheet" type="text/css">
            <link href="<?php echo e(app()->getLocale() == "en" ? asset('dashboard-assets/assets/css/ltr/all.min.css') : asset('dashboard-assets/assets/css/rtl/all.min.css')); ?>" id="stylesheet" rel="stylesheet" type="text/css">
            <!-- /global stylesheets -->


            <!--custom css -->
            <link href="<?php echo e(asset('dashboard-assets/css/custom-new.css')); ?>" rel="stylesheet" type="text/css">

            <!-- /custom css -->

        <style>
        @-moz-document url-prefix() {
            .file-drop-zone {
                height: 304px;
            }
        }
        .center-txt{
        text-align: center;
        }

        .badge-blue{
            background-color: #21D0B3!important;
        }

        </style>

    </head>
<body style="overflow: scroll;">
    <div class="content">

    <div class="card">
		<div class="card-header">
			<h6 class="mb-0"><?php echo e($lang == 'en' ? 'Privacy policy' : 'سياسة الخصوصية'); ?></h6>
		</div>

		<div class="card-body">
			<h6 class="hstack gap-2 mb-1">


			</h6>
			<div class="text-muted">
                  
            <?php if($lang == 'en'): ?>
            <?php echo $page->getTranslation('content','en'); ?>

            <?php else: ?>
            <?php echo $page->getTranslation('content','ar'); ?>

            <?php endif; ?>
                

			</div>
		</div>
    </div>
    </div>
</body>

</html>
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\privacy.blade.php ENDPATH**/ ?>