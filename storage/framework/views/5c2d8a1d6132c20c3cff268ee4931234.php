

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
                <a href="<?php echo e(route('admin.categories',['type'=>$type])); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.categories')); ?></a>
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
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><?php echo e($page_name); ?></h5>
                </div>

                <div class="card-body">
                    <form id="tag-form" action="<?php echo e(route('admin.category.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        
                        <input type="hidden" name="type" value="<?php echo e($type); ?>" >
                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.name_en')); ?><span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="<?php echo e(old('name_en')); ?>" class="form-control" required>
                            <?php if($errors->has('name_en')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_en')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.name_ar')); ?><span class="text-danger">*</span></label>
                            <input type="text" name="name_ar" value="<?php echo e(old('name_ar')); ?>" class="form-control" required>
                            <?php if($errors->has('name_ar')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_ar')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.sort_order')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" <?php echo e(old('sort_order')); ?> min="0" value="0" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><?php echo e(trans('dashboard.image')); ?>   </label>
                            <input type="file" name="image" class="form-control" accept="image/png, image/jpg, image/jpeg" required>
                            <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.description_en')); ?></label>
                            <textarea name="description_en" id="description_en" class="form-control"  value="<?php echo e(old('description_en')); ?>" style="width:800px; height:300px" >
                            </textarea>
                        </div>
                        
                         <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                            <textarea name="description_ar" id="description_ar" class="form-control"  value="<?php echo e(old('description_ar')); ?>" style="width:800px; height:300px" >
                            </textarea>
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
                    name_en: {
                        required: true,
                        minlength: 2,
                    },
                    name_ar: {
                        required: true,
                        minlength: 2,
                    },
                    image: {
                         required: true,
                         filesize: 2,
                    }

                },
                messages: {

                    name_ar:{
                        required: 'this field is required',
                        minlength: 'min length is 2 char',
                    },
                    name_en:{
                        required: 'this field is required',
                        minlength: 'min length is 2 char',
                    },
                   image: {
                         required: 'this field is required',
                         filesize: 'max file size is 2 mega',
                    }
                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market-categories\create.blade.php ENDPATH**/ ?>