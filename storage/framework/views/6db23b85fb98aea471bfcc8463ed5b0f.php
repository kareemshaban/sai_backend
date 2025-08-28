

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
                <a href="<?php echo e(route('admin.tags.index')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.tags')); ?></a>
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
                    <form id="tag-form" action="<?php echo e(route('admin.store.product',["cat_id"=>$cat_id])); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>


						<div class="mb-3">

                            <label class="mb-1"><?php echo e(trans('dashboard.categories')); ?></label>
                            <input type="hidden" name="market_category_id" id="market_category_id">
                              <input type="hidden" name="market_category_name" id="market_category_name">

                            <select id="market_categories_select_list" name="categories_list" class="form-control" >
                                <option value='-1'>- <?php echo e(trans('dashboard.categories')); ?> -</option>
                            </select>

                            <input type="hidden" id="old_categories_list" name="old_categories_list" value="<?php echo e(old('categories_list')); ?>">

                        </div>

						<div id="sub-div" class="mb-3" style="display:none;" >

                            <label class="mb-1"><?php echo e(trans('dashboard.subcategories')); ?></label>

                            <select id="subcategories_select_list" name="subcategories_list" class="form-control" >
                                <option value='-1'>- <?php echo e(trans('dashboard.subcategories')); ?> -</option>
                            </select>

                        </div>




                     	<div id="pattern-div" class="mb-3" style="display:none;">

						     <label class="mb-1"><?php echo e(trans('dashboard.patterns')); ?></label>

								<select id="patterns-list" name="patterns_list" class="form-control">


								</select>

						</div>


                        <div class="mb-3">
                            <label class="mb-1"><?php echo e(trans('dashboard.gold_price')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="gold_price" value="<?php echo e(old('gold_price')); ?>" class="form-control" required>
                            <?php if($errors->has('gold_price')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('gold_price')); ?></div>
                            <?php endif; ?>
                        </div>


                        <div id="name-en-div" class="mb-3" style="display:none">
                            <label class="mb-1"><?php echo e(trans('dashboard.name_en')); ?><span class="text-danger">*</span></label>
                            <input type="text" id="name_en" name="name_en" value="<?php echo e(old('name_en')); ?>" class="form-control" >
                            <?php if($errors->has('name_en')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_en')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div id="name-ar-div" class="mb-3" style="display:none">
                            <label class="mb-1"><?php echo e(trans('dashboard.name_ar')); ?><span class="text-danger">*</span></label>
                            <input type="text" id="name_ar" name="name_ar" value="<?php echo e(old('name_ar')); ?>" class="form-control" >
                            <?php if($errors->has('name_ar')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_ar')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div id="ID-div" class="mb-3" style="display:none">
                            <label class="mb-1"><?php echo e(trans('dashboard.ID')); ?><span class="text-danger">*</span></label>
                            <input type="text" id="ID" name="ID" value="<?php echo e(old('ID')); ?>" class="form-control" >
                            <?php if($errors->has('ID')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('ID')); ?></div>
                            <?php endif; ?>
                        </div>




                        <div id="img-div" class="mb-3" style="display:none">
                            <label class="form-label"><?php echo e(trans('dashboard.image') . '-'); ?> <strong> <?php echo e(trans('dashboard.size')); ?> 1:1</strong> <span class="text-danger">*</span>    </label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/png, image/jpg, image/jpeg" >
                            <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                        </div>

                        <div id="expired-div" class="mb-3" style="display:none">
                           <label><?php echo e(trans('dashboard.background_duration')); ?></label>
                            <input type="number" id="background_duration" name="background_duration" value="<?php echo e(old('background_duration')); ?>"  class="form-control" >
                            <div class="form-text text-muted"><?php echo e(trans('dashboard.in_days')); ?></div>
                        </div>


                        <div id="lock-div" class="form-group mb-3" style="display:none">
                            <label><?php echo e(trans('dashboard.lock_duration')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="lock_duration" id="lock_duration" value="<?php echo e(old('lock_duration')); ?>"  class="form-control" >
                            <div class="form-text text-muted"><?php echo e(trans('dashboard.in_month')); ?></div>
                        </div>


                        <div class="text-right mb-3">
                            <button type="submit" id="save-product" class="btn submit-btn" disabled><?php echo e(trans('dashboard.submit')); ?> <i class="icon-paperplane ml-2"></i></button>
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

                    gold_price:{
                        min: 0,
                    },
                    image:{

                        filesize: 2,
                    }
                },
                messages: {

                    gold_price:{
                        min: 'invalid number',
                    },
                    image:{

                        filesize: 'max file size is 2 mega',
                    }

                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

    $(document).ready(function(){

        $('#market_categories_select_list').on('change',function(){

            $('#save-product').prop('disabled',false);


            //$("#subcategories_select_list").select2("val", "-1");
            $("#subcategories_select_list").empty().trigger('change');

            var selected_op = $("#market_categories_select_list option:selected").val();
            console.log($("#market_categories_select_list option:selected").val());
            $('#market_category_name').val(selected_op);

           $('#market_category_id').val($(this).val());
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

            if(selected_op == "3")
            {
               $('#img-div').show();
               $('#image').prop('required',true);

               $('#expired-div').show();

               $('#lock-div').hide();
               $('#lock_duration').prop('required',false);

               $('#sub-div').show();
               $('#subcategories_select_list').prop('required',true);


               $('#name-ar-div').show();
               $('#name-en-div').show();
               $('#name_ar').prop('required',true);
               $('#name_en').prop('required',true);

               $('#ID-div').hide();
               $('#ID').prop('required',false);

            }
            else if(selected_op == "4")
            {
               $('#img-div').hide();
               $('#expired-div').hide();
               $('#image').prop('required',false);

               $('#lock-div').show();
               $('#lock_duration').prop('required',true);
               $('#patterns-list').prop('required',false);

               $('#sub-div').hide();
               $('#subcategories_select_list').prop('required',false);

               $('#name-ar-div').hide();
               $('#name-en-div').hide();
               $('#name_ar').prop('required',false);
               $('#name_en').prop('required',false);

               $('#ID-div').hide();
               $('#ID').prop('required',false);

            }
            else if(selected_op == "6" || selected_op == "5")
            {
               $('#img-div').hide();
               $('#expired-div').hide();
               $('#image').prop('required',false);

               $('#lock-div').hide();
               $('#lock_duration').prop('required',false);


               $('#name-ar-div').hide();
               $('#name-en-div').hide();
               $('#name_ar').prop('required',false);
               $('#name_en').prop('required',false);

               $('#sub-div').show();
               $('#subcategories_select_list').prop('required',true);

               $('#ID-div').show();
               $('#ID').prop('required',true);
            }
            else{

               //chat box
               $('#img-div').show();

               $('#image').prop('required',true);

               $('#lock-div').hide();
               $('#lock_duration').prop('required',false);

               $('#sub-div').hide();
               $('#subcategories_select_list').prop('required',false);


                $('#expired-div').show();


               $('#name-ar-div').hide();
               $('#name-en-div').hide();
               $('#name_ar').prop('required',false);
               $('#name_en').prop('required',false);

               $('#ID-div').hide();
               $('#ID').prop('required',false);


            }
        });

        $('#subcategories_select_list').on('change',function(){

            if($('#market_category_name').val() == '6' || $('#market_category_name').val() == '5'){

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

        $('#type-select').on('change',function(){
            console.log($(this).val());

            if($(this).val() == "background")
            {
               $('#img-div').show();
               $('#img-div').prop('required',true);

            }
            else if($(this).val() == "lock")
            {
               $('#img-div').hide();
               $('#img-div').prop('required',false);
            }
            else if($(this).val() == "room-id" || $(this).val() == "user-id")
            {
               $('#img-div').hide();
               $('#img-div').prop('required',false);
            }
            else{
                //chat box
               $('#img-div').show();
               $('#img-div').prop('required',true);
            }

       }) ;
    });

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views/products/create.blade.php ENDPATH**/ ?>