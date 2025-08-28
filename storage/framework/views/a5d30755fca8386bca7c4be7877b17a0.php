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
                <a href="" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="<?php echo e(route('admin.home')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                <a href="<?php echo e(route('admin.premium.categories')); ?>" class="breadcrumb-item"><span class="breadcrumb-item"><?php echo e($category->name); ?></span></a>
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
                    <form id="tag-form" action="<?php echo e(route('admin.update.premium.category',["id"=>$category->id])); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.name_en')); ?><span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="<?php echo e($category->getTranslation('name','en')); ?>" class="form-control" required>
                            <?php if($errors->has('name_en')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_en')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.name_ar')); ?><span class="text-danger">*</span></label>
                            <input type="text" name="name_ar" value="<?php echo e($category->getTranslation('name','ar')); ?>" class="form-control" required>
                            <?php if($errors->has('name_ar')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_ar')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.sort_order')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" value="<?php echo e($category->sort_order); ?>" min="0"  class="form-control" required>
                        </div>

                        <div class="mt-3">

                            <label><?php echo e(trans('dashboard.badge')); ?>  <strong> <?php echo e(trans('dashboard.Ratio')); ?> <span id="img_size">1:1</span></strong> <span class="text-danger">*</span></label>

                            <div class="row">
                                <div class="col-lg-1">
                                    <div class="mb-3">
                                        <a href="<?php echo e($category->badge); ?>" target="__blanck">
                                            <img src="<?php echo e($category->badge); ?>" width="50" height="50"  alt="">
                                        </a>
                                    </div>
                                </div>

                                <div class="col-lg-11">
                                    <div class="mb-3">
                                        <input type="file" id="img-inp" name="badge" class="form-control" accept="image/png, image/gif, image/jpg, image/jpeg, image/gif, image/webp "  value="<?php echo e($category->badge); ?>">
                                        <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                                    </div>
                                </div>


                            </div>

                        </div>

                     

                        <div class="mb-3">
                            <label><?php echo e(trans('dashboard.activation_price')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="activation_price" value="<?php echo e($category->activation_price); ?>" class="form-control" required>

                            <?php if($errors->has('activation_price')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('activation_price')); ?></div>
                            <?php endif; ?>

                        </div>


                        <div class="mb-3">
                            <label><?php echo e(trans('dashboard.renewal_price')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="renewal_price" value="<?php echo e($category->renewal_price); ?>" class="form-control" required>
                            <?php if($errors->has('renewal_price')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('renewal_price')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                        <select data-placeholder="select a privileges..." id="privileges" name="privileges[]" class="form-control select" multiple data-fouc>
                            <?php $__currentLoopData = $privileges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p->id); ?>" <?php echo e(in_array($p->id, $old_privileges) ? 'selected' : ''); ?>><?php echo e($p->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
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
    $("#privileges").select2({
            multiple: true,
            placeholder: "اختر الامتيازات",
            minimumResultsForSearch: Infinity
        });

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
                    badge: {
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
                    badge: {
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

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\yalla\edit-category.blade.php ENDPATH**/ ?>