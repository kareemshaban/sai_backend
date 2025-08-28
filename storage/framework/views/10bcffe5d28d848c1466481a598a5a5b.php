

<?php $__env->startSection('content'); ?>

<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                Home - <span class="fw-normal">Dashboard</span>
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
                <a href="#" class="breadcrumb-item">Home</a>
                <span class="breadcrumb-item active-page">Dashboard</span>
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

            <form id="banner-form" action="<?php echo e(route('admin.banners.update',$banner->id)); ?>" method="POST" enctype="multipart/form-data">
                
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
                        <option value="ad" <?php echo e($banner->type == "ad" ? 'selected' : ''); ?>> <?php echo e(trans('dashboard.ads')); ?> </option>
                        <option value="none" <?php echo e($banner->type == "none" ? 'selected' : ''); ?>> <?php echo e(trans('dashboard.none')); ?> </option>
                    </select>
                </div>

                <div id="link-input" class="form-group mb-3" style="<?php echo e($banner->type == "link" ? '' : 'display:none;'); ?>" >
                    <label><?php echo e(trans('dashboard.link')); ?></label>
                    <div class="form-group form-group-feedback form-group-feedback-left">
                        <input type="link" id="link" name="link" value="<?php echo e($banner->type == "link" ? $banner->type_value : old('link')); ?>" class="form-control form-control-sm" <?php echo e($banner->type == "link" ? 'required' : ''); ?>>
                        <div class="form-control-feedback form-control-feedback-sm">
                            <i class="icon-link"></i>
                        </div>
                    </div>
                </div>
                
                   <div id="ad-input" class="form-group" style="<?php echo e($banner->type == "ad" ? '' : 'display:none;'); ?>" <?php echo e($banner->type == "ad" ? 'required' : ''); ?>>
    
                        <label><?php echo e(trans('dashboard.ads')); ?></label>
    
                            <select id="ads_list" name="ad_id" class="form-control">
                                <option value="<?php echo e($banner->type == "ad" ? $banner->type_value : '-1'); ?>" selected><?php echo e($banner->type == "ad" ? App\Models\Advertisment::where('id',$banner->type_value)->first()->name : "select ad"); ?></option>
                            </select>
    
                    </div>

                <div class="mt-3">

                    <label><?php echo e(trans('dashboard.image')); ?><span class="text-danger">*</span></label>

                    <div class="row">
                        <div class="col-lg-1">
                            <div class="mb-3">
                                <a href="<?php echo e($banner->banner_img); ?>" target="__blanck">
                                    <img src="<?php echo e($banner->banner_img); ?>" width="50" height="50"  alt="">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-11">
                            <div class="mb-3">
                                <input type="file" name="banner_img" class="form-control" accept="image/png, image/jpg, image/jpeg"  value="<?php echo e($banner->banner_img); ?>">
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
            if(type == "link")
            {
                $('#link-input').show();
                $('#link').prop('required',true);
                $('#ads_list').prop('required',false);
                $('#ad-input').hide();
            }
            if(type == "none")
            {
                $('#link-input').hide();
                $('#link').prop('required',false);
                $('#ads_list').prop('required',false);

                $('#ad-input').hide();
            }
            if(type == "ad")
            {
                $('#link-input').hide();
                $('#link').prop('required',false);
                $('#ad-input').show();
                $('#ads_list').prop('required',true);

            }
        });  
    });
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\banners\edit.blade.php ENDPATH**/ ?>