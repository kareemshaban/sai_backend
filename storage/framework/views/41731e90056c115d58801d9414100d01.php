<html lang="<?php echo e((app()->getLocale() == 'en' ? 'en' : 'ar')); ?>" dir="<?php echo e((app()->getLocale() == 'en' ? 'ltr' : 'rtl')); ?>" >
    <head>
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
            <meta id="csrf-token" name="csrf-token" content="<?php echo e(csrf_token()); ?>" />

            <link rel="icon" type="image/png" href="">

            <title><?php echo e(trans('dashboard.title')); ?></title>


            <!-- Global stylesheets -->
            <link href="<?php echo e(asset('dashboard-assets/global_assets/fonts/inter/inter.css')); ?>" rel="stylesheet" type="text/css">
            <link href="<?php echo e(asset('dashboard-assets/global_assets/icons/phosphor/styles.min.css')); ?>" rel="stylesheet" type="text/css">
            <link href="<?php echo e(app()->getLocale() == "en" ? asset('dashboard-assets/assets/css/ltr/all.min.css') : asset('dashboard-assets/assets/css/rtl/all.min.css')); ?>" id="stylesheet" rel="stylesheet" type="text/css">
            <!-- /global stylesheets -->


            <!--custom css -->
            <link href="<?php echo e(asset('dashboard-assets/css/market.css')); ?>" rel="stylesheet" type="text/css">

            <!-- /custom css -->


            <!--Echarts -->
            <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/visualization/echarts/echarts.min.js')); ?>"></script>
            <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/charts/echarts/lines/area_zoom.js')); ?>"></script>
            <!-- /Echarts -->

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

        body{
            zoom: 0.9;
        }

        .modal-backdrop{
            zoom: 1.9!important;
        }

        </style>

    </head>

    <body>
            <!-- Page content -->
            <?php echo $__env->make('includes.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>



            <div class="page-content">
                <?php echo $__env->make('market.includes.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <!-- Main content -->
                <div class="content-wrapper">
                    <div class="content-inner">
                        <?php echo $__env->yieldContent('content'); ?>
                        <?php echo $__env->make('includes.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </div>
            </div>
            <input type="hidden" id="lang" value="<?php echo e(app()->getLocale()); ?>">

                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/jquery/jquery.min.js')); ?>"></script>
                <!-- Core JS files -->
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/demo_configurator.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/bootstrap/bootstrap.bundle.min.js')); ?>"></script>

                <!-- /core JS files -->

                <!-- Theme JS files -->
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/visualization/d3/d3.min.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/visualization/d3/d3_tooltip.js')); ?>"></script>

                <script src="<?php echo e(asset('dashboard-assets/assets/js/app.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/dashboard.js')); ?>"></script>
                <!-- /theme JS files -->

                <!-- Datatables -->
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/tables/datatables/datatables.min.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/tables/datatables/extensions/buttons.min.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/datatables_extension_buttons_init.js')); ?>"></script>
                <!-- Datatables -->

                <!-- Notification -->
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/notifications/noty.min.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/extra_noty.js')); ?>"></script>


                <!--validation-->
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
                <script src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/additional-methods.js"></script>
                <!-- validation -->

                <!--DatePicker -->
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/ui/moment/moment.min.js')); ?>" ></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/pickers/datepicker.min.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/pickers/daterangepicker.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/picker_date.js')); ?>"></script>
                <!---DatePricker-->


                <!--Select 2 -->
                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/forms/selects/select2.min.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/form_select2.js')); ?>"></script>
                <!--Select 2 -->


                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/media/glightbox.min.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/blog_single.js')); ?>"></script>


                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/editors/ckeditor/ckeditor_classic.js')); ?>"></script>
                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/ckeditor_file.js')); ?>"></script>

                <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/notifications/bootbox.min.js')); ?>"></script>

                <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/components_modals.js')); ?>"></script>



            

            <!-- Theme JS files -->

            <!-- /theme JS files -->

            <!---animations -->

            <!---datatables--->


            <!-- notifications -->

            <!-- validation -->
            
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>


            <!--file upload -->


            <!--ckeditor-->


            <!--Time picker-->


            <!--bootstrap multiselect-->


            <!--Date picker newww with asset and css link-->

            <!--Date picker-->


            <!--summernote-->

            <!--summernote-->



            <!--visualization-->




            <!--Color picker-->





            <!--modal-->


            <!--Picker location-->

            <!-- Form wizard-->

           <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/forms/wizards/steps.min.js')); ?>"></script>
           <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/forms/validation/validate.min.js')); ?>"></script>
            <script src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/additional-methods.js"></script>
           <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/form_wizard.js')); ?>"></script>

           <!--File input-->
           <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/uploaders/fileinput/fileinput.min.js')); ?>"></script>
           <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/uploaders/fileinput/plugins/sortable.min.js')); ?>"></script>
           <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/uploader_bootstrap.js')); ?>"></script>

            <!-- The core Firebase JS SDK is always required and must be listed first -->
            <script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js"></script>
            <script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js"></script>

            <script src="https://cdn.jsdelivr.net/npm/svgaplayerweb@2.3.1/build/svga.min.js"></script>

            <script type="text/javascript" src="https://maps.google.com/maps/api/js?sensor=false&libraries=places"></script>
            <script type="text/javascript" src="https://rawgit.com/Logicify/jquery-locationpicker-plugin/master/dist/locationpicker.jquery.js"></script>

            <?php echo $__env->make('market.layout.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->yieldPushContent('scripts'); ?>
    </body>

</html>

<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views/market/layout/app.blade.php ENDPATH**/ ?>