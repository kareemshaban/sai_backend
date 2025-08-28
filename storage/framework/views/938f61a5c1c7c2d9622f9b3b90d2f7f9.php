
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?php echo e(trans('dashboard.title')); ?></title>

    <script src="<?php echo e(asset('dashboard-assets/global_assets/js/jquery/jquery.min.js')); ?>"></script>

	<!-- Global stylesheets -->
	<link href="<?php echo e(asset('dashboard-assets/global_assets/fonts/inter/inter.css')); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo e(asset('dashboard-assets/global_assets/icons/phosphor/styles.min.css')); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo e(app()->getLocale() == "en" ? asset('dashboard-assets/assets/css/ltr/all.min.css') : asset('dashboard-assets/assets/css/rtl/all.min.css')); ?>" id="stylesheet" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<!-- Core JS files -->
    <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/demo_configurator.js')); ?>"></script>
    <script src="<?php echo e(asset('dashboard-assets/global_assets/js/bootstrap/bootstrap.bundle.min.js')); ?>"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script src="<?php echo e(asset('dashboard-assets/assets/js/app.js')); ?>"></script>
    <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/form_validation_styles.js')); ?>"></script>
	<!-- /theme JS files -->

    <script src="<?php echo e(asset('dashboard-assets/global_assets/js/vendor/notifications/noty.min.js')); ?>"></script>
    <script src="<?php echo e(asset('dashboard-assets/global_assets/demo/pages/extra_noty.js')); ?>"></script>

   <style>
       .form-check-input:checked[type=checkbox]{
           background-color: #DCBC6C!important;
       }
       .navbar-dark{
         background-color: #252B36!important;
       }

       .card-body{
           background-image: url('/images/login-back.svg');
           background-repeat: no-repeat;
       }

   </style>

<script>
    $(document).ready(function() {

            var has_session_success = "<?php echo e(Session::has('success')); ?>";
            var has_session_fail = "<?php echo e(Session::has('fail')); ?>";

            if(has_session_success)
            {
                var message = "<?php echo e(Session::get('success')); ?>";

                new Noty({
                    text: message,
                    type: 'success'
                }).show();
            }

            if(has_session_fail){

                var message = "<?php echo e(Session::get('fail')); ?>";

                new Noty({
                    text: message,
                    type: 'error',
                }).show();
            }
    });


</script>

</head>

<body>

	<!-- Main navbar -->
    <div class="navbar navbar-dark navbar-expand-lg navbar-static border-bottom border-bottom-white border-opacity-10">
		<div class="container-fluid">
			<div class="d-flex d-lg-none me-2">
				<button type="button" class="navbar-toggler sidebar-mobile-main-toggle rounded">
					<i class="ph-list"></i>
				</button>
			</div>

			<div class="navbar-brand">
				<a href="" class="d-inline-flex align-items-center">
					<img src="<?php echo e(asset('images/Fabric-white.svg')); ?>" style="width: 65px;
                    height: 37px;" alt="">

				</a>
			</div>

			<div class="d-lg-none ms-2">
				<button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-mobile" aria-expanded="false">
					<i class="ph-squares-four"></i>
				</button>
			</div>


			<ul class="nav  gap-sm-2 order-1 order-lg-2 ms-auto" >

                <li class="nav-item dropdown">

                    <div class="dropdown ms-lg-3">
                        <a href="#" class="d-flex align-items-center text-body dropdown-toggle py-2" data-bs-toggle="dropdown" aria-expanded="false" style="color: white!important;">
                            <span class="flex-1"><?php echo e(trans('dashboard.lang')); ?></span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end w-100 w-lg-auto" style="">
                            <a href="<?php echo e(route('switch.lang','en')); ?>" class="dropdown-item">
                                <?php echo e(trans('dashboard.english')); ?>

                            </a>
                            <a href="<?php echo e(route('switch.lang','ar')); ?>" class="dropdown-item">
                                <?php echo e(trans('dashboard.arabic')); ?>

                            </a>

                        </div>
                    </div>

                </li>


				<li class="nav-item nav-item-dropdown-lg dropdown">

				</li>
			</ul>
		</div>
	</div>


	<!-- /main navbar -->


	<!-- Page content -->
	<div class="page-content">

		<!-- Main content -->
		<div class="content-wrapper">

			<!-- Inner content -->
			<div class="content-inner">

				<!-- Content area -->
				<div class="content d-flex justify-content-center align-items-center">

					<!-- Login card -->
					<form class="login-form needs-validation" method="POST" action="<?php echo e(route('market.login.post',['slug'=> $market->slug ])); ?>" novalidate>
                        <?php echo csrf_field(); ?>

						<div class="card mb-0">
							<div class="card-body">
								<div class="text-center mb-3">
									<div class="d-inline-flex align-items-center justify-content-center mt-2" style="
                                    border-radius: 100%; width: 30%; height: 108px;">
										<img src="<?php echo e(getImagePath($market->logo)); ?>" class="" alt="" style="height: 100% !important;
                                        margin-top: 15%; border-radius: 100%;">

									</div>
									<h5 class="mb-0"><?php echo e(trans('dashboard.login')); ?></h5>
									<span class="d-block text-muted"><?php echo e(trans('dashboard.credentials')); ?></span>
								</div>

								<div class="mb-3">
									<label class="form-label"><?php echo e(trans('dashboard.email')); ?></label>
									<div class="form-control-feedback form-control-feedback-start">
										<input name="email" type="text" class="form-control" placeholder="john@doe.com" required>
										<div class="invalid-feedback">Enter your username</div>
										<div class="form-control-feedback-icon">
											<i class="ph-user-circle text-muted"></i>
										</div>
									</div>
								</div>

								<div class="mb-3">
									<label class="form-label"><?php echo e(trans('dashboard.password')); ?></label>
									<div class="form-control-feedback form-control-feedback-start">
										<input name="password" type="password" class="form-control" placeholder="•••••••••••" required>
										<div class="invalid-feedback">Enter your username</div>
										<div class="form-control-feedback-icon">
											<i class="ph-lock text-muted"></i>
										</div>
									</div>
									<div class="invalid-feedback">Enter your password</div>
								</div>

								<div class="d-flex align-items-center mb-3">
									<label class="form-check">
										<input type="checkbox" name="remember" class="form-check-input" checked>
										<span class="form-check-label"><?php echo e(trans('dashboard.remember_me')); ?></span>
									</label>


								</div>

								<div class="mb-3">
									<button type="submit" class="btn w-100" style="background-color: #DCBC6C!important;">Sign in</button>
								</div>

							</div>
						</div>

					</form>
					<!-- /login card -->

				</div>
				<!-- /content area -->


			<?php echo $__env->make('include.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

			</div>
			<!-- /inner content -->

		</div>
		<!-- /main content -->

	</div>
	<!-- /page content -->




</body>
</html>
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\auth\login.blade.php ENDPATH**/ ?>