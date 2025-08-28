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
                <a href="<?php echo e(route('admin.roles.index')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.roles')); ?></a>
                <span class="breadcrumb-item"><?php echo e($page_name); ?></span>
                <span class="breadcrumb-item active-page"><?php echo e($role->name); ?></span>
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
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><?php echo e($page_name); ?></h5>
                    </div>

                    <div class="card-body">
                        <form action="<?php echo e(route('admin.roles.update',$role->id)); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            <div class="form-group mb-3">
                                <label><?php echo e(trans('dashboard.role')); ?></label>
                                <input name="name" id="name" type="text" class="form-control" value="<?php echo e($role->name); ?>" required>
                                <?php if($errors->has('name')): ?>
                                <div class="form-text text-danger"><?php echo e($errors->first('name')); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="form-group mb-3">
                                <label> <?php echo e(trans('dashboard.permissions')); ?> </label>

                                <select data-placeholder="select a permissions..." id="permissions" name="permissions[]" class="form-control select" multiple data-fouc>

                                    <optgroup label="<?php echo e(trans('dashboard.categories')); ?>">

                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "category" ): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </optgroup>


                                    <optgroup label="<?php echo e(trans('dashboard.tags')); ?>">

                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "tag" ): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </optgroup>
                                    
                                    
                                    <optgroup label="<?php echo e(trans('dashboard.pereferences')); ?>">

                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "pereference" ): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </optgroup>
                                    
                                    
                                   <optgroup label="<?php echo e(trans('dashboard.chatrooms')); ?>">

                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "chatroom" ): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </optgroup>
                                    
                                    <optgroup label="<?php echo e(trans('dashboard.gifts')); ?>">

                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "gift" ): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.country')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "country"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                  


                                     <optgroup label="<?php echo e(trans('dashboard.units')); ?>">

                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "unit" ): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </optgroup>
                                    
                                    <optgroup label="<?php echo e(trans('dashboard.replacement_codes')); ?>">

                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "code" ): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </optgroup>


                                    <optgroup label="<?php echo e(trans('dashboard.settings')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "setting"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.pages')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "page"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>


                                     <optgroup label="<?php echo e(trans('dashboard.coupons')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "coupon"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>


                                    <optgroup label="<?php echo e(trans('dashboard.admin-managment')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "admin"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.role-managment')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "role"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.user-managment')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "user"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>


                                    <optgroup label="<?php echo e(trans('dashboard.admin-managment')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "admin"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.notifications')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "notification"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.statistics')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "statistics"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.banners')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "banner"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>

                                    <optgroup label="<?php echo e(trans('dashboard.profile')); ?>">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if( explode("-",$permission->name)[1] == "email"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>

                                            <?php if( explode("-",$permission->name)[1] == "password"): ?>
                                                <option value="<?php echo e($permission->id); ?>" <?php echo e(in_array($permission->id, $rolePermissions) ? 'selected' : ''); ?>><?php echo e(trans('dashboard.'.$permission->name)); ?></option>
                                            <?php endif; ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>


                                </select>
                                <?php if($errors->has('permissions')): ?>
                                <div class="form-text text-danger"><?php echo e($errors->first('permissions')); ?></div>
                                <?php endif; ?>

                                <div class="custom-control custom-checkbox text-left mb-2 mt-2">
                                    <input  type="checkbox" class="custom-control-input" id="cc_lss_c">
                                    <label class="custom-control-label" for="cc_lss_c"><?php echo e(trans('dashboard.select-all')); ?></label>
                                </div>

                            </div>

                            <div class="text-right mb-3">
                                <button type="submit" class="btn btn-primary"><?php echo e(trans('dashboard.submit')); ?><i class="icon-paperplane ml-2"></i></button>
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
        // Clickable optgroups
        $(document).ready(function() {

        $("#permissions").select2({
            multiple: true,
            placeholder: "اختر الصلاحيات",
            minimumResultsForSearch: Infinity
        });

        $(document).on("click", ".select2-results__group", function(){


            var groupName = $(this).html();
            var options = $('#permissions option');

            $.each(options, function(key, value){

                if($(value)[0].parentElement.label.indexOf(groupName) >= 0){
                    $(value).prop("selected","selected");
                }

            });

            $("#permissions").trigger("change");
            $("#permissions").select2('close');

        });
    });

    $(document).ready(function() {
            $("#cc_lss_c").click(function(){
                if($("#cc_lss_c").is(':checked') ){ //select all
                    console.log("chickeed");
                    $("#permissions").find('option').prop("selected",true);
                    $("#permissions").trigger('change');
                } else { //deselect all
                    $("#permissions").find('option').prop("selected",false);
                    $("#permissions").trigger('change');
                }
           });
        });
    </script>

    <script>
        // Initialize
        $(document).ready(function() {

            $('#add-admin-form').validate({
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
                        name: {
                            required: true,
                            minlength: 2,
                        },
                        email: {
                            required: true,
                            checkemail: $('#email').val(),
                        },
                        password:{
                            required: true,
                            pwcheck: $('#password').val(),
                        }

                    },

            });

            $.validator.addMethod("checkemail",
            function(email) {
                var pattern = /^([a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+(\.[a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+)*|"((([ \t]*\r\n)?[ \t]+)?([\x01-\x08\x0b\x0c\x0e-\x1f\x7f\x21\x23-\x5b\x5d-\x7e\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|\\[\x01-\x09\x0b\x0c\x0d-\x7f\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))*(([ \t]*\r\n)?[ \t]+)?")@(([a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.)+([a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.?$/i;
                return pattern.test(email);
            });

            $.validator.addMethod("pwcheck",
            function(password) {
                return password.length >= 8;
            });

        });

    </script>

    <script>
        $(document).ready(function() {
            $('.custom-control-input').val('open');
            $('.custom-radio').on("change",'.custom-control-input',function(){
                $("input[name=statue]").val($(this).attr('id'));
                // not(this).val($(this).attr('id'));
            });
        });
    </script>

<?php $__env->stopPush(); ?>




<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\roles\edit.blade.php ENDPATH**/ ?>