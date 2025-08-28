<div class="navbar navbar-dark navbar-expand-lg navbar-static border-bottom border-bottom-white border-opacity-10">
    <div class="container-fluid">
        <div class="d-flex d-lg-none me-2">
            <button type="button" class="navbar-toggler sidebar-mobile-main-toggle rounded-pill">
                <i class="ph-list"></i>
            </button>
        </div>

        <div class="navbar-brand flex-1 flex-lg-0">
            <a href="" class="d-inline-flex align-items-center">
                 <img src="<?php echo e(asset('logo_v2.png')); ?>" style="height: 49px;width: 65px;" alt="">
               <p style="
                color: white;
                font-weight: bold;
                margin-top: 10px;
            ">Sai Live</p>
            </a>
        </div>

        <ul class="nav flex-row">
            <li class="nav-item d-lg-none">
                <a href="#navbar_search" class="navbar-nav-link navbar-nav-link-icon rounded-pill" data-bs-toggle="collapse">
                    <i class="ph-magnifying-glass"></i>
                </a>
            </li>
            <li class="nav-item nav-item-dropdown-lg dropdown ms-lg-2">
                <a href="<?php echo e(route('admin.market.home')); ?>" class="navbar-nav-link navbar-nav-link-icon rounded-pill">
                    <i class="ph-shopping-cart"></i>
                    <span class="badge bg-yellow text-black position-absolute top-0 end-0 translate-middle-top zindex-1 rounded-pill mt-1 me-1"><?php echo e(App\Models\Market\Order::where('status','new_order')->count()); ?></span>
                </a>
            </li>
        </ul>

        <div class="navbar-collapse justify-content-center flex-lg-1 order-2 order-lg-1 collapse" id="navbar_search">
            <div class="navbar-search flex-fill position-relative mt-2 mt-lg-0 mx-lg-3">

            </div>
        </div>

        <ul class="nav flex-row justify-content-end order-1 order-lg-2">
            <li class="nav-item">
                <a href="<?php echo e(route('admin.all.notifications')); ?>" class="navbar-nav-link navbar-nav-link-icon rounded-pill">
                    <i class="ph-bell"></i>
                    <span id="notifi-counter" class="badge bg-yellow text-black position-absolute top-0 end-0 translate-middle-top zindex-1 rounded-pill mt-1 me-1"></span>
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
                        <img src="<?php echo e(Auth::user()->profile_img); ?>" class="w-32px h-32px rounded-pill" alt="">
                        <span class="status-indicator bg-success"></span>
                    </div>
                    <span class="d-none d-lg-inline-block mx-lg-2"><?php echo e(Auth::user()->name); ?></span>
                </a>

                <div class="dropdown-menu dropdown-menu-end">
                    <a href="<?php echo e(route('admin.profile')); ?>" class="dropdown-item">
                        <i class="ph-user-circle me-2"></i>
                        <?php echo e(trans('dashboard.my_profile')); ?>

                    </a>
                    <a href="<?php echo e(route('admin.logout')); ?>" class="dropdown-item">
                        <i class="ph-sign-out me-2"></i>
                        <?php echo e(trans('dashboard.logout')); ?>

                    </a>
                </div>




            </li>




        </ul>
    </div>
</div>
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\includes\navbar.blade.php ENDPATH**/ ?>