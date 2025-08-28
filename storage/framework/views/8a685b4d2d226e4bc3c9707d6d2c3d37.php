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
        <div class="card-body">

            <form id="banner-form" action="<?php echo e(route('admin.market.banners.update',$banner->id)); ?>" method="POST" enctype="multipart/form-data">

                <?php echo csrf_field(); ?>


                <div class="mb-3">
                    <label><?php echo e(trans('dashboard.sort_order')); ?><span class="text-danger">*</span></label>
                    <input type="number" name="sort_order" value="<?php echo e($banner->sort_order); ?>" min="0" value="0" class="form-control" required>
                </div>


                <div class="mb-3">
                    <label><?php echo e(trans('dashboard.expired_at')); ?><span class="text-danger">*</span></label>

                    <div class="input-group">
                        <span class="input-group-text"><i class="ph-calendar"></i></span>
                        <input type="text" class="form-control  datepicker-date-min datepicker-input in-edit" name="expired_at" value="<?php echo e($banner->expired_at); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label><?php echo e(trans('dashboard.type')); ?></label>
                    <select id="type" name="type" class="form-control mb-3" required>
                        <option value="link"  <?php echo e($banner->type == "link" ? 'selected' : ''); ?> > <?php echo e(trans('dashboard.link')); ?> </option>
                        <option value="market" <?php echo e($banner->type == "market" ? 'selected' : ''); ?>> <?php echo e(trans('dashboard.markets')); ?> </option>
                        <option value="category" <?php echo e($banner->type == "category" ? 'selected' : ''); ?>> <?php echo e(trans('dashboard.categories')); ?> </option>
                        <option value="product" <?php echo e($banner->type == "product" ? 'selected' : ''); ?>> <?php echo e(trans('dashboard.products')); ?> </option>
                        <option value="none" <?php echo e($banner->type == "none" ? 'selected' : ''); ?>> <?php echo e(trans('dashboard.none')); ?> </option>
                    </select>
                </div>

                <div id="link-input" class="form-group mb-3" style="<?php echo e($banner->type == 'link' ? '' : 'display:none;'); ?>" >
                    <label><?php echo e(trans('dashboard.link')); ?></label>
                    <div class="form-group form-group-feedback form-group-feedback-left">
                        <input type="link" id="link" name="link" value="<?php echo e($banner->type == "link" ? $banner->type_val : old('link')); ?>" class="form-control form-control-sm" <?php echo e($banner->type == "link" ? 'required' : ''); ?>>
                        <div class="form-control-feedback form-control-feedback-sm">
                            <i class="icon-link"></i>
                        </div>
                    </div>
                </div>

                <div id="category-input" class="form-group" style="<?php echo e($banner->type == "category" ? '' : 'display:none;'); ?>" <?php echo e($banner->type == "category" ? 'required' : ''); ?>>

                        <label><?php echo e(trans('dashboard.categories')); ?></label>

                            <select id="category_list" name="category_id" class="form-control">
                                <option value="<?php echo e($banner->type == "category" ? $banner->type_val : '-1'); ?>" selected><?php echo e($banner->type == "category" ? App\Models\Market\ProductCategory::where('id',$banner->type_val)->first()->name : "select category"); ?></option>
                            </select>

                </div>


                <div id="product-input" class="form-group" style="<?php echo e($banner->type == "product" ? '' : 'display:none;'); ?>" <?php echo e($banner->type == "product" ? 'required' : ''); ?>>

                    <label><?php echo e(trans('dashboard.products')); ?></label>

                        <select id="product_list" name="product_id" class="form-control">
                            <option value="<?php echo e($banner->type == "product" ? $banner->type_val : '-1'); ?>" selected><?php echo e($banner->type == "product" ? App\Models\Market\Product::where('id',$banner->type_val)->first()->name : "select product"); ?></option>
                        </select>

                </div>



                <div class="mt-3">

                    <label><?php echo e(trans('dashboard.image')); ?><span class="text-danger">*</span></label>

                    <div class="row">
                        <div class="col-lg-1">
                            <div class="mb-3">
                                <a href="<?php echo e($banner->image); ?>" target="__blanck">
                                    <img src="<?php echo e($banner->image); ?>" width="50" height="50"  alt="">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-11">
                            <div class="mb-3">
                                <input type="file" name="banner_img" class="form-control" accept="image/png, image/jpg, image/jpeg"  value="<?php echo e($banner->image); ?>">
                                <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn submit-btn"><?php echo e(trans('dashboard.submit')); ?> <i class="icon-paperplane ml-2"></i></button>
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

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\banners\edit.blade.php ENDPATH**/ ?>