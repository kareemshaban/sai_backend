<?php $__env->startSection('content'); ?>
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex" style="    margin-top: 10px;">

                <h4 class="page-title mb-0" style="margin-top: -8px;">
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
                    <a href="<?php echo e(route('market.home',["slug"=>$market->slug])); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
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
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">
                            <?php echo e($page_name); ?>

                                <?php if($user->active == '0'): ?>
                                <span class="badge badge-danger"><?php echo e(trans('dashboard.blocked')); ?></span>
                                <?php else: ?>
                                <span class="badge badge-primary"><?php echo e(trans('dashboard.active')); ?></span>
                                <?php endif; ?>
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="row">


                            <div class="col-4">

                                <div class="card card-body text-center">
                                    <div class="svg-center position-relative" id="progress_icon_two">
                                        <img src="<?php echo e(asset('all_orders.gif')); ?>" class="image_statics_today">
                                    </div>
                                    <h4 class="pt-1 mt-2 mb-1"><?php echo e(trans('dashboard.all_orders')); ?></h4>

                                    <div class="fs-sm text-muted"><?php echo e($all_orders); ?></div>
                                </div>

                            </div>

                            <div class="col-4">
                                <div class="card card-body text-center">
                                    <div class="svg-center position-relative" id="progress_icon_two">
                                        <img src="<?php echo e(asset('new_orders.gif')); ?>" class="image_statics_today">
                                    </div>
                                    <h4 class="pt-1 mt-2 mb-1"><?php echo e(trans('dashboard.new_orders')); ?></h4>

                                    <div class="fs-sm text-muted"><?php echo e($new_orders); ?></div>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="card card-body text-center">
                                    <div class="svg-center position-relative" id="progress_icon_two">
                                        <img src="<?php echo e(asset('finished_orders2.gif')); ?>" class="image_statics_today">
                                    </div>
                                    <h4 class="pt-1 mt-2 mb-1"><?php echo e(trans('dashboard.finished_orders')); ?></h4>

                                    <div class="fs-sm text-muted"><?php echo e($finished_orders); ?></div>
                                </div>
                            </div>


                        </div>

                        <div class="card">
								<div class="card-body bg-teal text-white text-center card-img-top" style="background-image: url(../../../../global_assets/images/backgrounds/panel_bg.png); background-size: contain;">
									<div class="card-img-actions d-inline-block mb-3">
										<img class="img-fluid rounded-circle" src="<?php echo e($user->profile_img); ?>" width="170" height="170" alt="">
										<div class="card-img-actions-overlay card-img rounded-circle">
											<a href="<?php echo e(getImagePath($user->profile_img)); ?>" class="btn btn-outline-white border-2 btn-icon rounded-pill ml-2">
												<i class="icon-link"></i>
											</a>
										</div>
									</div>

									<h6 class="font-weight-semibold mb-0"><?php echo e($user->name); ?></h6>
									<span class="d-block opacity-75"><?php echo e($user->type); ?></span>

									<ul class="list-inline list-inline-condensed mt-3 mb-0">
										<li class="list-inline-item">
											<a class="btn btn-outline-white btn-icon border-2 rounded-pill">

												<i class="icon-bag"></i>

											</a>
											<p>0</p>
										</li>
										<li class="list-inline-item">
											<a  class="btn btn-outline-white btn-icon border-2 rounded-pill">
												<i class="icon-star-full2"></i>
											</a>
											<p>0</p>
										</li>

										<li class="list-inline-item">
											<a  class="btn btn-outline-white btn-icon border-2 rounded-pill">
												<i class="icon-people"></i>
											</a>
											<p>0</p>
										</li>

									</ul>
								</div>

								<div class="card-body border-top-0">

									<div class="d-sm-flex flex-sm-wrap mb-3">
										<div class="font-weight-bold"><?php echo e(trans('dashboard.name'). ' : '); ?></div>
										<div class="ml-sm-auto mt-2 mt-sm-0"><?php echo e($user->name); ?></div>
									</div>

									<div class="d-sm-flex flex-sm-wrap mb-3">
										<div class="font-weight-bold"><strong><?php echo e(trans('dashboard.phone'). ' : '); ?></strong></div>
										<div class="ml-sm-auto mt-2 mt-sm-0"><?php echo e($user->phone); ?></div>
									</div>

                                    <div class="d-sm-flex flex-sm-wrap mb-3">
										<div class="font-weight-bold"><?php echo e(trans('dashboard.email'). ' : '); ?></div>
										<div class="ml-sm-auto mt-2 mt-sm-0"><?php echo e($user->email); ?></div>
									</div>


									<div class="d-sm-flex flex-sm-wrap mb-3">
										<div class="font-weight-bold"><?php echo e(trans('dashboard.created_at'). ' : '); ?></div>
										<div class="ml-sm-auto mt-2 mt-sm-0"> <?php echo e($user->created_at->format('y-m-d H:i:s a')); ?> </div>
									</div>

								</div>


							</div>



                        </div>


                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

    <script>
    $(document).ready(function(){
        $('#roles').select2();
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


<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\customers\view.blade.php ENDPATH**/ ?>