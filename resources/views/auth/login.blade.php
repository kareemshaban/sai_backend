
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="icon" type="image/png" href="{{ asset('logo_v2.png') }}">
	<title>{{ trans('dashboard.title') }}</title>

	<!-- Global stylesheets -->
	<link href="{{ asset('dashboard-assets/global_assets/fonts/inter/inter.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('dashboard-assets/global_assets/icons/phosphor/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ app()->getLocale() == "en" ? asset('dashboard-assets/assets/css/ltr/all.min.css') : asset('dashboard-assets/assets/css/rtl/all.min.css') }}" id="stylesheet" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<!-- Core JS files -->
    <script src="{{ asset('dashboard-assets/global_assets/demo/demo_configurator.js') }}"></script>
    <script src="{{ asset('dashboard-assets/global_assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script src="{{ asset('dashboard-assets/assets/js/app.js') }}"></script>
	<!-- /theme JS files -->
   <style>
       .form-check-input:checked[type=checkbox]{
           background-color: #557DB6!important;
       }
   </style>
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
				<a href="index.html" class="d-inline-flex align-items-center">
					<img src="{{ asset('logo_v2.png') }}" style="width: 61px;
                    height: 50px;" alt="">
	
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
                            <span class="flex-1">{{ trans('dashboard.lang') }}</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end w-100 w-lg-auto" style="">
                            <a href="{{ route('switch.lang','en') }}" class="dropdown-item">
                                {{ trans('dashboard.english') }}
                            </a>
                            <a href="{{ route('switch.lang','ar') }}" class="dropdown-item">
                                {{ trans('dashboard.arabic') }}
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

					<!-- Login form -->
					<form class="login-form" action="{{ route('admin.login.post') }}" method="POST">
                        @csrf
                        <div class="card mb-0">
							<div class="card-body">
								<div class="text-center mb-3">
									<div class="d-inline-flex align-items-center justify-content-center mb-4 mt-2">
										<img src="{{ asset('logo_v2.png') }}" class="" alt="" style="height:164px!important; width:206px;">
									</div>
									<h5 class="mb-0" style="margin-top: -13%;">{{ trans('dashboard.login') }}</h5>
									<span class="d-block text-muted">{{ trans('dashboard.credentials') }}</span>
								</div>

								<div class="mb-3">
									<label class="form-label">{{ trans('dashboard.email') }}</label>
									<div class="form-control-feedback form-control-feedback-start">
										<input name="email" type="email" class="form-control" placeholder="example@domain.com" required>
										<div class="form-control-feedback-icon">
											<i class="ph-user-circle text-muted"></i>
										</div>
									</div>
								</div>

								<div class="mb-3">
									<label class="form-label">{{ trans('dashboard.password') }}</label>
									<div class="form-control-feedback form-control-feedback-start">
										<input name="password" type="password" class="form-control" placeholder="•••••••••••" required>
										<div class="form-control-feedback-icon">
											<i class="ph-lock text-muted"></i>
										</div>
									</div>
								</div>
								
								
								<div class="d-flex align-items-center mb-3">
									<label class="form-check">
										<input type="checkbox" name="remember" class="form-check-input" checked>
										<span class="form-check-label">Remember</span>
									</label>
								</div>

								<div class="mb-3">
									<button type="submit" class="btn btn-primary w-100" style="background-color:#557DB6!important; border:none;">{{ trans('dashboard.sign_in') }}</button>
								</div>

							</div>
						</div>
					</form>
					<!-- /login form -->

				</div>
				<!-- /content area -->


			    @include('includes.footer')

			</div>
			<!-- /inner content -->

		</div>
		<!-- /main content -->

	</div>
	<!-- /page content -->




</body>
</html>
