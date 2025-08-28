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
                <span class="breadcrumb-item"><?php echo e($product->market_category->name); ?></span>
                <span class="breadcrumb-item"><?php echo e("#".$product->id); ?></span>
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

            <form id="country-form" action="<?php echo e(route('admin.update.product',["id"=>$product->id])); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="market_category_id" id="market_category_id" value="<?php echo e($product->market_category_id); ?>">
                <input type="hidden" name="market_subcategory_id" id="market_subcategory_id" value="<?php echo e($product->market_sub_category_id); ?>">


                <?php if( $product->market_category_id != '4' ): ?>
                    <div id="sub-div" class="mb-3">

                        <label class="mb-1"><?php echo e(trans('dashboard.subcategories')); ?></label>

                        <select id="subcategories_select_list" name="subcategories_list" class="form-control" >
                            <option value='<?php echo e($product->market_sub_category_id); ?>' selected> <?php echo e($product->market_sub_category->name); ?> </option>
                        </select>

                    </div>
                <?php endif; ?>

                <?php if( $product->market_category_id == '5' || $product->market_category_id == '6' ): ?>


                    <div id="pattern-div" class="mb-3">
                        <label class="mb-1"><?php echo e(trans('dashboard.patterns')); ?></label>
                        <select id="patterns-list" name="patterns_list" class="form-control">
                        <option value='<?php echo e($product->market_sub_category_model_id); ?>' selected> <?php echo e($product->market_sub_category_model->name); ?> </option>
                        </select>
                    </div>

                <?php endif; ?>

                <div class="mb-3">
                    <label class="mb-1"><?php echo e(trans('dashboard.gold_price')); ?><span class="text-danger">*</span></label>
                    <input type="number" name="gold_price" value="<?php echo e($product->gold_price); ?>" class="form-control" required>
                    <?php if($errors->has('gold_price')): ?>
                    <div class="form-text text-danger"><?php echo e($errors->first('gold_price')); ?></div>
                    <?php endif; ?>
                </div>


                <?php if($product->market_category_id == '3'): ?>

                    <div id="name-en-div" class="mb-3" >
                        <label class="mb-1"><?php echo e(trans('dashboard.name_en')); ?><span class="text-danger">*</span></label>
                        <input type="text" id="name_en" name="name_en" value="<?php echo e($product->getTranslation('name','en')); ?>" class="form-control" >
                        <?php if($errors->has('name_en')): ?>
                        <div class="form-text text-danger"><?php echo e($errors->first('name_en')); ?></div>
                        <?php endif; ?>
                    </div>

                    <div id="name-ar-div" class="mb-3">
                        <label class="mb-1"><?php echo e(trans('dashboard.name_ar')); ?><span class="text-danger">*</span></label>
                        <input type="text" id="name_ar" name="name_ar" value="<?php echo e($product->getTranslation('name','ar')); ?>" class="form-control" >
                        <?php if($errors->has('name_ar')): ?>
                        <div class="form-text text-danger"><?php echo e($errors->first('name_ar')); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-lg-1">
                            <div class="mb-3">
                                <a href="<?php echo e($product->image); ?>" target="__blanck">
                                    <img src="<?php echo e($product->image); ?>" width="50" height="50"  alt="">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-11">
                            <div class="mb-3">
                                <input type="file" id="img-inp" name="image" class="form-control" accept="image/png, image/jpg, image/jpeg"  value="<?php echo e($product->image); ?>">
                                <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                            </div>
                        </div>
                    </div>



                    <div id="expired-div" class="mb-3">
                        <label><?php echo e(trans('dashboard.duration')); ?><span class="text-danger">*</span></label>
                        <input type="number" id="background_duration" name="background_duration" value="<?php echo e($product->duration); ?>"  class="form-control" >
                        <div class="form-text text-muted"><?php echo e(trans('dashboard.in_days')); ?></div>
                    </div>

                <?php endif; ?>


                <?php if( $product->market_category_id == '5' || $product->market_category_id == '6' ): ?>

                    <div id="ID-div" class="mb-3">
                        <label class="mb-1"><?php echo e(trans('dashboard.ID')); ?><span class="text-danger">*</span></label>
                        <input type="text" id="ID" name="ID" value="<?php echo e($product->product_id); ?>" class="form-control" >
                        <?php if($errors->has('ID')): ?>
                        <div class="form-text text-danger"><?php echo e($errors->first('ID')); ?></div>
                        <?php endif; ?>
                    </div>

                <?php endif; ?>


                <?php if( $product->market_category_id == '4' ): ?>

                    <div id="lock-div" class="form-group mb-3">
                        <label><?php echo e(trans('dashboard.lock_duration')); ?><span class="text-danger">*</span></label>
                        <input type="number" name="lock_duration" id="lock_duration" value="<?php echo e($product->duration); ?>"  class="form-control" >
                        <div class="form-text text-muted"><?php echo e(trans('dashboard.in_month')); ?></div>
                    </div>

                <?php endif; ?>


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



        var base_url = '<?php echo url('/'); ?>';
            $("#subcategories_select_list").select2({
                placeholder: '<?php echo e(trans('dashboard.subcategories')); ?>',
                allowClear: true,
                ajax: {
                    url: base_url+'/admin/subcategory-list/'+$('#market_category_id').val(),
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1
                        }
                    },
                    cache: true
                }
            });


            //$("#subcategories_select_list").val($('#market_subcategory_id').val()).trigger('change');
    });

</script>

<script>
    $(document).ready(function() {
        $('#subcategories_select_list').on('change',function(){

            if($('#market_category_id').val() == '5' || $('#market_category_id').val() == '6'){

                $.ajax({
                    type: "GET",
                    url: base_url+'/admin/patterns-list/'+$(this).val(),
                    dataType: 'json',
                    success: function(data)
                    {
                        if(data != '')
                        {
                            $('#pattern-div').show();
                            $('#patterns-list').html(data);
                        }
                        else{
                            $('#pattern-div').hide();
                        }
                    }
                });
                //  $("#patterns_select_list").select2({
                //     placeholder: '<?php echo e(trans('dashboard.patterns')); ?>',
                //     allowClear: true,
                //     ajax: {
                //         url: base_url+'/admin/patterns-list/'+$(this).val(),
                //         dataType: 'json',
                //         delay: 250,
                //         data: function(params) {


                //             return {
                //                 term: params.term || '',
                //                 page: params.page || 1
                //             }
                //         },
                //         cache: true
                //     }
                // });
            }
            else{
                $('#pattern-div').hide();
            }

        });
    });
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\products\edit.blade.php ENDPATH**/ ?>