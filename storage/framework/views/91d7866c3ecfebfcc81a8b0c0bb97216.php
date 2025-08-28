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
                <a href="<?php echo e(route('admin.premium.category.privilges',["id"=>$category->id])); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.privileges')); ?></a>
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
                    <form id="tag-form" action="<?php echo e(route('admin.update.privilge',['category_id'=>$category->id,'privilege_id'=>$privileg_id])); ?>" method="POST" enctype="multipart/form-data">

                        <?php echo csrf_field(); ?>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                            <textarea name="description_ar" id="description_ar" class="form-control"    >
                                <?php echo e($privileg_category->getTranslation('description','ar')); ?>

                            </textarea>
                        </div>


                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.description_en')); ?></label>
                            <textarea name="description_en" id="description_en" class="form-control"  >
                                <?php echo e($privileg_category->getTranslation('description','en')); ?>

                            </textarea>
                        </div>


                       <?php if($privileg_id == '3'): ?>
                        <div class="mb-3">
                                <div>
                                    <div class="fw-bold border-bottom pb-2 mb-2"><?php echo e(trans('dashboard.color')); ?></div>

                                    <input name="privilege_value" type="text" class="form-control colorpicker-basic" data-show-initial="true" data-show-input="true" data-show-alpha="true" data-allow-empty="true" data-preferred-format="hex" value=" <?php echo e($privileg_category->value != null ? $privileg_category->value : '#E63E3E'); ?>" required>
                                </div>
                        </div>

                       <?php elseif($privileg_id == '6'): ?>
                        <div class="mb-3">
                            <div>
                                <div class="fw-bold border-bottom pb-2 mb-2"><?php echo e(trans('dashboard.friends_count')); ?></div>

                                <input name="privilege_value" type="number" value="<?php echo e($privileg_category->value != null ? $privileg_category->value : ''); ?>" min=1 class="form-control" required>
                            </div>
                        </div>
                       <?php else: ?>

                       <?php endif; ?>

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

                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\yalla\privileges\color-name.blade.php ENDPATH**/ ?>