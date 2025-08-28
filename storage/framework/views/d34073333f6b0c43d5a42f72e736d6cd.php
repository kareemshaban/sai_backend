<?php $__env->startSection('content'); ?>

<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                <?php echo e($page_name); ?>

            </h4>

            <a href="#page_header" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

    </div>

    <div class="page-header-content d-lg-flex border-top">
        <div class="d-flex">
            <div class="breadcrumb py-2">
                <a href="index.html" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="#" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                <a href="<?php echo e(route('admin.settings.index')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.settings')); ?></a>
                <span class="breadcrumb-item active-page"><?php echo e($page_name); ?></span>
            </div>

            <a href="#breadcrumb_elements" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

        <div class="collapse d-lg-block ms-lg-auto" id="breadcrumb_elements">

        </div>
    </div>
</div>
<!-- /page header -->

<div class="content">
    <div class="row">
        <div class="col-lg-10">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><?php echo e($page_name); ?></h5>
                </div>

                <div class="card-body">
                    <form id="tag-form" action="<?php echo e(route('admin.update.unit.banner')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="mt-3">

                            <label><?php echo e(trans('dashboard.image')); ?><span class="text-danger">*</span></label>

                            <div class="row">
                                <div class="col-lg-1">
                                    <div class="mb-3">
                                        <a href="<?php echo e(getImagePath($banner_img)); ?>" target="__blanck">
                                            <img src="<?php echo e(getImagePath($banner_img)); ?>" width="50" height="50"  alt="">
                                        </a>
                                    </div>
                                </div>

                                <div class="col-lg-11">
                                    <div class="mb-3">
                                        <input type="file" name="banner_img" class="form-control" accept="image/png, image/jpg, image/jpeg"  value="<?php echo e(getImagePath($banner_img)); ?>">
                                        <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.url')); ?><span class="text-danger">*</span></label>
                            <input type="text" name="url" value="<?php echo e($url); ?>" class="form-control" required>
                        </div>

                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" class="form-check-input form-check-input-secondary" id="sc_r_secondary" <?php echo e($active == 1 ? "checked" : ''); ?> name="active" value="<?php echo e($active); ?>" >
                            <label class="form-check-label" for="sc_r_secondary">Active</label>
                        </div>


                        <div class="text-right mb-3">
                            <button type="submit" class="btn submit-btn"><?php echo e(trans('dashboard.submit')); ?> <i class="icon-paperplane ml-2"></i></button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize
    $(document).ready(function() {
        $('#tag-form').validate({
                ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
                errorClass: 'validation-invalid-label',
                successClass: 'validation-valid-label',
                validClass: 'validation-valid-label',
                highlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                unhighlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                success: function(label) {
                    label.addClass('validation-valid-label').text('Success.'); // remove to hide Success message
                },

                // Different components require proper error label placement
                errorPlacement: function(error, element) {

                    // Unstyled controls
                    if (element.parents().hasClass('form-check')) {
                        error.appendTo( element.closest('.form-check').parent() );
                    }

                    // Input with icons and Select2
                    else if (element.parents().hasClass('form-group-feedback') || element.hasClass('select2-hidden-accessible')) {
                        error.appendTo( element.parent() );
                    }

                    // Input group and custom controls
                    else if (element.parent().is('.custom-file, .custom-control') || element.parents().hasClass('input-group')) {
                        error.appendTo( element.parent().parent() );
                    }

                    // Other elements
                    else {
                        error.insertAfter(element);
                    }
                },
                rules: {
                    gold_value: {
                        required: true,
                        min: 0,
                        maxlength: 6,
                    },
                    unit_value: {
                        required: true,
                        min: 0,
                        maxlength: 6,
                    },

                },
                messages: {

                    gold_value:{
                        required: 'this field is required',
                        min: 'min number is 0',
                        maxlength: 'max length of number is 6 number',
                    },
                    unit_value:{
                        required: 'this field is required',
                        min: 'min number is 0',
                        maxlength: 'max length of number is 6 number',
                    },
                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\settings\edit-banner.blade.php ENDPATH**/ ?>