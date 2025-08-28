<?php $__env->startSection('content'); ?>

    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    <?php echo e($page_name); ?>

                </h4>

                <a href="#page_header"
                    class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto"
                    data-bs-toggle="collapse">
                    <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
                </a>
            </div>

        </div>

        <div class="page-header-content d-lg-flex border-top">
            <div class="d-flex">
                <div class="breadcrumb py-2">
                    <a href="<?php echo e(route('admin.market.home')); ?>" class="breadcrumb-item"><i
                            class="ph-house"></i></a>
                    <a href="<?php echo e(route('admin.market.home')); ?>"
                        class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                        <a href="<?php echo e(route('admin.market.coupon.all')); ?>"
                            class="breadcrumb-item"><?php echo e(trans('dashboard.coupons')); ?></a>
                    <span class="breadcrumb-item active-page"><?php echo e($page_name); ?></span>
                </div>

                <a href="#breadcrumb_elements"
                    class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto"
                    data-bs-toggle="collapse">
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


                <div class="card-body">
                    <form id="coupon-form" action="<?php echo e(route('admin.market.coupon.update',["id"=>$coupon->id])); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.name')); ?></label>
                            <input type="text" name="code" value="<?php echo e($coupon->code); ?>" class="form-control" required>
                        </div>


                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.percent')); ?></label>
                            <input type="number" name="percent" value="<?php echo e($coupon->percent); ?>" min="0" max="100" pattern="^[\d]+$" placeholder="in percent" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <div class="fw-bold border-bottom pb-2 mb-2"><?php echo e(trans('dashboard.expired_at')); ?></div>

                            <div class="input-group">
                                <span class="input-group-text"><i class="ph-calendar"></i></span>
                                <input id="expired-at" type="text" class="form-control daterange-single" value="<?php echo e($coupon->expired_at); ?>" name="expired_at">
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary add-btn" style="border: none"><?php echo e(trans('dashboard.submit')); ?> <i class="icon-paperplane ml-2"></i></button>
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
    $(document).ready(function() {

        var has_session_success = "<?php echo e($errors->has('name')); ?>";

        if(has_session_success)
        {
            var message = "<?php echo e($errors->first('name')); ?>";
            new PNotify({
                text: message,
                addclass: 'bg-danger border-danger text-white'
            });
        }

    });
</script>

<script>
    // Initialize
    $(document).ready(function() {

        var mindate = new Date();
        mindate.setDate(mindate.getDate());
        var maxdate = new Date();
        maxdate.setDate(maxdate.getDate() - 1);

        $('#expired-at').daterangepicker({
            singleDatePicker: true,
            format: 'yyyy-mm-dd',
            startDate: new Date(),
            minDate: mindate,
            autoclose: true,
            multipleDates: true,
            multipleDatesSeparator: " - ",
        });

        $('#coupon-form').validate({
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
                    percent: {
                        required: true,

                    },
                    expired_at: {
                        required: true,
                    }

                },

        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });



</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\coupones\edit.blade.php ENDPATH**/ ?>