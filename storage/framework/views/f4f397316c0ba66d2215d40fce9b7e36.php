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
                <a href="<?php echo e(route('admin.roles.index')); ?>" class="breadcrumb-item"> <?php echo e($role->name); ?> </a>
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
            <div class="py-2 mb-3">
                <h5 class="mb-0">Add new role</h5>
            </div>



            <div class="card">
                <form action="<?php echo e(route('admin.new.update.role',["id"=>$role->id])); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>



                <div class="card-body">
                    <div class="row">


                    <div class="form-group mb-3">
                        <label class="mb-3">Role name <span class="text-danger">*</span> </label>
                        <input type="text" name="name" class="form-control" value="<?php echo e($role->name); ?>" required>
                    </div>

                    <?php $__currentLoopData = $permission_groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="col-lg-4">
                            <div class="mb-4 div-<?php echo e($group->id); ?>">

                                    <div class="fw-bold border-bottom pb-2 mt-1 mb-2">


                                        <div class="form-check me-2">
                                            <input type="checkbox" class="form-check-input" id="group-<?php echo e($group->id); ?>" onchange="return checkedGroup(<?php echo e($group->id); ?>)" >
                                            <label class="form-check-label" for="group-<?php echo e($group->id); ?>">  <?php echo e(trans('role.'.$group->name)); ?>  </label>
                                        </div>

                                    </div>

                                    <div class="list-group list-group-sm list-group-borderless">

                                    <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <?php if($p->parent_id == $group->id): ?>

                                            <a href="#" class="check-group list-group-item list-group-item-action d-flex align-items-center rounded">
                                                <div class="form-check me-2">
                                                    <input type="checkbox"  name="arr[<?php echo e($p->id); ?>]" class="form-check-input g-<?php echo e($group->id); ?>" id="g-<?php echo e($group->id); ?>-p-<?php echo e($p->id); ?>" <?php echo e(in_array($p->id, $rolePermissions) ? 'checked=""' : ''); ?> >
                                                    <label class="form-check-label" for="g-<?php echo e($group->id); ?>-p-<?php echo e($p->id); ?>"> <?php echo e(trans('role.'.$p->name)); ?>  </label>
                                                </div>
                                            </a>
                                        <?php endif; ?>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </div>

                            </div>
                        </div>


                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

                <div class="text-right mb-3">
                    <button type="submit" class="btn btn-primary"><?php echo e(trans('dashboard.submit')); ?><i class="icon-paperplane ml-2"></i></button>
                </div>

               </form>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
    //$('.abc:checked').length == $('.abc').length

    $(document).ready(function() {
        // $('')
        // console.log(('.check-group:checked').length == $('.check-group').length);
    });

</script>

<script>
    function checkedGroup(group_id)
    {
        var d = $('#group-'+group_id).data(); // access the data object of the button
        $('.g-'+group_id).prop('checked', !d.checked); // set all checkboxes 'checked' property using '.prop()'
        d.checked = !d.checked;
    }
</script>

    <script>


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

    <script>
          // Clickable optgroups
        $('.select').select2({
            minimumResultsForSearch: Infinity,
            multiple: true,
        });
    </script>



<?php $__env->stopPush(); ?>



<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\roles\edit-table.blade.php ENDPATH**/ ?>