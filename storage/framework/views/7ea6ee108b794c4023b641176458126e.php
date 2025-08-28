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
                <a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="<?php echo e(route('admin.home')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                <a href="<?php echo e(route('admin.countries.index')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.countries')); ?></a>
                <span class="breadcrumb-item"><?php echo e($page_name); ?></span>
                <span class="breadcrumb-item active-page"><?php echo e($country->name); ?></span>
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
    <div class="card">
        <div class="card-body border-top">

            <form id="country-form" action="<?php echo e(route('admin.countries.update',["country"=>$country->id])); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label class="form-label"><?php echo e(trans('dashboard.name_en')); ?></label>
                    <input type="text" class="form-control" name="name_en" value="<?php echo e($country->getTranslation('name','en')); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><?php echo e(trans('dashboard.name_ar')); ?></label>
                    <input type="text" class="form-control" name="name_ar" value="<?php echo e($country->getTranslation('name','ar')); ?>" required>
                </div>


                <div class="mb-3">
                    <label class="form-label"><?php echo e(trans('dashboard.sort_order')); ?></label>
                    <input type="number" class="form-control" value="<?php echo e($country->sort_order); ?>" name="sort_order" required>
                </div>


                <div class="mt-3">

                    <label><?php echo e(trans('dashboard.image')); ?>  <strong> <?php echo e(trans('dashboard.Ratio')); ?> <span id="img_size">1:1</span></strong> <span class="text-danger">*</span></label>

                    <div class="row">
                        <div class="col-lg-1">
                            <div class="mb-3">
                                <a href="<?php echo e($country->image); ?>" target="__blanck">
                                    <img src="<?php echo e($country->image); ?>" width="50" height="50"  alt="">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-11">
                            <div class="mb-3">
                                <input type="file" name="image" class="form-control"   value="<?php echo e($country->image); ?>">
                                <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                            </div>
                        </div>

                    </div>


                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?php echo e(trans('dashboard.submit')); ?><i class="ph-paper-plane-tilt ms-2"></i></button>
                </div>

            </form>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize
    $(document).ready(function() {
        $('#country-form').validate({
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
                    image: {
                        extension: "jpg,jpeg,png,svg",
                        filesize: 2,
                    },

                },
                messages: {

                    image: {
                        extension: "type of file not correct",
                        filesize: "file size more than 2 mega",
                    },

                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>

<script>


    //limit-quantity
    $(document).ready(function() {

        $("#is_featured").val("0");

        $("#is_featured").on('change',function(){


            if($(this).is(":checked"))
            {
                   console.log($(this).val());
                    $(this).val("1");
                    $("#img_size").html("2:1");

            }
            else{
                    console.log($(this).val());
                    $(this).val("0");
                    $("#img_size").html("1:1");

            }

        });
    });

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\countries\edit.blade.php ENDPATH**/ ?>