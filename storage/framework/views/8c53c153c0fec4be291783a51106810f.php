	<!-- Main navbar -->
	<div class="navbar navbar-dark navbar-expand-lg navbar-static border-bottom border-bottom-white border-opacity-10">
		<div class="container-fluid">
			<div class="d-flex d-lg-none me-2">
				<button type="button" class="navbar-toggler sidebar-mobile-main-toggle rounded-pill">
					<i class="ph-list"></i>
				</button>
			</div>

			<div class="navbar-brand flex-1 flex-lg-0">
				<a href="#" class="d-inline-flex align-items-center">
					<img src="<?php echo e(asset('images/Fabric-gold.svg')); ?>" style="height: 33px;" alt="">
				</a>
			</div>

			<ul class="nav flex-row">
				<li class="nav-item d-lg-none">
					<a href="#navbar_search" class="navbar-nav-link navbar-nav-link-icon rounded-pill" data-bs-toggle="collapse">
						<i class="ph-magnifying-glass"></i>
					</a>
				</li>
			</ul>

			<div class="navbar-collapse justify-content-center flex-lg-1 order-2 order-lg-1 collapse" id="navbar_search">

			</div>

			<ul class="nav flex-row justify-content-end order-1 order-lg-2">
				<li class="nav-item ms-lg-2">
					<a href="#" class="navbar-nav-link navbar-nav-link-icon rounded-pill" data-bs-toggle="offcanvas" data-bs-target="#notifications">
						<i class="ph-bell"></i>
						<span id="master-counter" class="badge bg-yellow text-black position-absolute top-0 end-0 translate-middle-top zindex-1 rounded-pill mt-1 me-1">0</span>
					</a>
				</li>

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

				<li class="nav-item nav-item-dropdown-lg dropdown ms-lg-2">
					<a href="#" class="navbar-nav-link align-items-center rounded-pill p-1" data-bs-toggle="dropdown">
						<div class="status-indicator-container">
							<img src="<?php echo e(getImagePath(auth()->user()->profile_img)); ?>" class="w-32px h-32px rounded-pill" alt="">
							<span class="status-indicator bg-success"></span>
						</div>
						<span class="d-none d-lg-inline-block mx-lg-2"><?php echo e(Auth::user()->name); ?></span>
					</a>

					<div class="dropdown-menu dropdown-menu-end">
						<a href="<?php echo e(route('master.profile')); ?>" class="dropdown-item">
							<i class="ph-user-circle me-2"></i>
						    <?php echo e(trans('dashboard.my_profile')); ?>

						</a>

						<div class="dropdown-divider"></div>
						<a href="#" class="dropdown-item">
							<i class="ph-gear me-2"></i>
							<?php echo e(trans('dashboard.settings')); ?>

						</a>
						<a href="<?php echo e(route('logout')); ?>" class="dropdown-item">
							<i class="ph-sign-out me-2"></i>
							<?php echo e(trans('dashboard.logout')); ?>

						</a>
					</div>
				</li>
			</ul>
		</div>
	</div>
	<!-- /main navbar -->
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\includes\navbar.blade.php ENDPATH**/ ?>