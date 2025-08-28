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
                <a href="<?php echo e(route('admin.market.home')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                <a href="<?php echo e(route('admin.market.banners')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.banners')); ?></a>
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
    <div class="card">
        <div class="card-body border-top">
            <form id="banner-form" action="<?php echo e(route('admin.market.banners.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label"><?php echo e(trans('dashboard.sort_order')); ?></label>
                    <input type="number" class="form-control" name="sort_order" required>
                        <?php if($errors->has('sort_order')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('sort_order')); ?></div>
                        <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label><?php echo e(trans('dashboard.expired_at')); ?><span class="text-danger">*</span></label>

                    <div class="input-group">
                        <span class="input-group-text"><i class="ph-calendar"></i></span>
                        <input type="text" class="form-control  datepicker-date-min datepicker-input in-edit" name="expired_at">

                        <?php if($errors->has('expired_at')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('expired_at')); ?></div>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><?php echo e(trans('dashboard.image')); ?></label>
                    <input type="file" name="banner_img" class="form-control" accept="image/png, image/jpg, image/jpeg" required>
                    <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                </div>

                <div class="mb-3">
                    <label><?php echo e(trans('dashboard.type')); ?></label>

                    <select id="type" name="type" class="form-control" required>
                        <option value="link"> <?php echo e(trans('dashboard.link')); ?> </option>
                        <option value="product" > <?php echo e(trans('dashboard.product')); ?> </option>
                        <option value="category" > <?php echo e(trans('dashboard.category')); ?> </option>
                        <option value="none" > <?php echo e(trans('dashboard.none')); ?> </option>
                    </select>

                </div>

                <div id="link-input" class="mb-3" style="display:none;">
                    <label><?php echo e(trans('dashboard.link')); ?></label>
                    <div class="form-group form-group-feedback form-group-feedback-left">
                        <input type="link" id="link" name="link" class="form-control form-control-sm" >
                        <div class="form-control-feedback form-control-feedback-sm">
                            <i class="icon-link"></i>
                        </div>
                    </div>
                </div>

               <div id="category-input"  class="form-group mb-3" style="display:none;">

                    <label><?php echo e(trans('dashboard.categories')); ?></label>

                    <select id="categories_select_list" name="category_id" class="form-control">

                    </select>

               </div>

               <div id="market-input"  class="form-group mb-3" style="display:none;">

                <label><?php echo e(trans('dashboard.markets')); ?></label>

                <select id="market_list" name="market_id" class="form-control">

                </select>

               </div>

               <div id="product-input"  class="form-group mb-3" style="display:none;">

                <label><?php echo e(trans('dashboard.products')); ?></label>

                <select id="product_list" name="product_id" class="form-control">

                </select>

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
        $('#banner-form').validate({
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
                        extension: "jpg,jpeg,png",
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
    $(document).ready(function() {
        $('#type').on('change',function(){

            var type = $(this).val();

            console.log(type);
            if(type == "link")
            {
                console.log("ggggggg");

                $('#link').prop('required',true);
                $('#link-input').show();

                $('#categories_select_list').prop('required',false);
                $('#category-input').hide();

                $('#market_list').prop('required',false);
                $('#market-input').hide();

                $('#product_list').prop('required',false);
                $('#product-input').hide();
            }
            else if(type == "category")
            {

                $('#category-input').show();
                $('#categories_select_list').prop('required',true);

                $('#link').prop('required',false);
                $('#link-input').hide();

                $('#market_list').prop('required',false);
                $('#market-input').hide();

                $('#product_list').prop('required',false);
                $('#product-input').hide();

            }
            else if(type == "market")
            {
                $('#category-input').hide();
                $('#categories_select_list').prop('required',false);

                $('#link').prop('required',false);
                $('#link-input').hide();

                $('#market_list').prop('required',true);
                $('#market-input').show();

                $('#product_list').prop('required',false);
                $('#product-input').hide();

            }
            else if(type == "product")
            {
                $('#category-input').hide();
                $('#categories_select_list').prop('required',false);

                $('#link').prop('required',false);
                $('#link-input').hide();

                $('#market_list').prop('required',false);
                $('#market-input').hide();

                $('#product_list').prop('required',true);
                $('#product-input').show();

            }
            else //none
            {
                $('#category-input').hide();
                $('#categories_select_list').prop('required',false);

                $('#link').prop('required',false);
                $('#link-input').hide();

                $('#market_list').prop('required',false);
                $('#market-input').hide();

                $('#product_list').prop('required',false);
                $('#product-input').hide();
            }

        });
    });
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\banners\create.blade.php ENDPATH**/ ?>