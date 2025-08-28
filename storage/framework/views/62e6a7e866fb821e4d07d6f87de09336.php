<!-- Main sidebar -->
<div class="sidebar sidebar-dark sidebar-main sidebar-expand-lg">

    <!-- Sidebar content -->
    <div class="sidebar-content">

        <!-- Sidebar header -->
        <div class="sidebar-section">
            <div class="sidebar-section-body d-flex justify-content-center">
                <h5 class="sidebar-resize-hide flex-grow-1 my-auto"><?php echo e(trans('market.title')); ?></h5>

                <div>
                    <button type="button" class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-control sidebar-main-resize d-none d-lg-inline-flex">
                        <i class="ph-arrows-left-right"></i>
                    </button>

                    <button type="button" class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-mobile-main-toggle d-lg-none">
                        <i class="ph-x"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- /sidebar header -->


        <!-- Main navigation -->
        <div class="sidebar-section">
            <ul class="nav nav-sidebar" data-nav-type="accordion">
                <!-- Main -->
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Main</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>

                <li class="nav-item">
                    <a href="<?php echo e(route('admin.market.home')); ?>" class="nav-link active">
                        <i class="ph-house"></i>
                        <span>
                        <?php echo e(trans('market.market').' '.trans('market.panel')); ?>

                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo e(route('admin.home')); ?>" class="nav-link">
                        <i class="ph-chats-circle"></i>
                        <span>
                            <?php echo e(trans('market.sai').' '.trans('market.panel')); ?>

                        </span>
                    </a>
                </li>

                <?php if(auth()->user()->can('info-market')): ?>
                <li class="nav-item">
                    <a id="prfile-link" href="<?php echo e(route('admin.market.profile')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-note-pencil"></i>
                        <span><?php echo e(trans('market.market_profile')); ?></span>

                    </a>
                </li>
                <?php endif; ?>


                <?php if(auth()->user()->can('info-market')): ?>
                    <li class="nav-item">
                        <a id="times-link" href="<?php echo e(route('admin.market.working.times')); ?>" class="nav-link dashboard-link">
                            <i class="ph ph-calendar"></i>
                            <span><?php echo e(trans('market.open_times')); ?></span>

                        </a>
                    </li>
                <?php endif; ?>


                <?php if(auth()->user()->can('list-coupon')): ?>
                    <li class="nav-item">
                        <a id="coupon-link" href="<?php echo e(route('admin.market.coupon.all')); ?>" class="nav-link dashboard-link">
                            <i class="ph ph-tag"></i>
                            <span><?php echo e(trans('market.coupons')); ?></span>

                        </a>
                    </li>
                <?php endif; ?>




                <?php if(auth()->user()->can('managment-countries')): ?>
                    <li class="nav-item">
                        <a id="city-link" href="<?php echo e(route('admin.market.countries')); ?>" class="nav-link dashboard-link">
                            <i class="ph ph-map-pin"></i>
                            <span><?php echo e(trans('market.countries')); ?></span>
                        </a>
                    </li>
                <?php endif; ?>


                <?php if(auth()->user()->can('list-market-category')): ?>
                    <li class="nav-item">
                        <a id="category-link" href="<?php echo e(route('admin.market.category.all')); ?>" class="nav-link dashboard-link">
                            <i class="ph ph-squares-four"></i>
                            <span><?php echo e(trans('market.categories')); ?></span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-market-banner')): ?>
                    <li class="nav-item">
                        <a id="mbanner-link" href="<?php echo e(route('admin.market.banners')); ?>" class="nav-link dashboard-link">
                            <i class="ph ph-image"></i>
                            <span><?php echo e(trans('dashboard.banners')); ?></span>

                        </a>
                    </li>
                <?php endif; ?>





                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">
                        <?php echo e(trans('market.products')); ?></div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>


                <li id="nav-1" class="nav-item nav-item-submenu">
                    <a href="#" class="nav-link">
                        <i class="ph-shopping-bag-open"></i>
                        <span><?php echo e(trans('market.products')); ?></span>
                    </a>
                    <ul class="nav-group-sub collapse">

                    <?php if(auth()->user()->can('list-market-product')): ?>
                        <li class="nav-item"><a id="product-link" href="<?php echo e(route('admin.market.product.all')); ?>" class="nav-link dashboard-link"><?php echo e(trans('market.all_products')); ?>

                                </a></li>
                    <?php endif; ?>

                     <?php if(auth()->user()->can('add-market-product')): ?>
                        <li class="nav-item"><a id="addproduct-link" href="<?php echo e(route('admin.market.product.create')); ?>"
                                class="nav-link dashboard-link"><?php echo e(trans('market.add_products')); ?> </a></li>
                     <?php endif; ?>

                    </ul>
                </li>



                <?php if(auth()->user()->can('list-order')): ?>
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">
                        <?php echo e(trans('market.orders')); ?></div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>

                
                <li  id="nav-2" class="nav-item nav-item-submenu">
                    <a href="#" class="nav-link">
                        <i class="ph-shopping-cart"></i>
                        <span><?php echo e(trans('market.orders')); ?></span>
                    </a>


                  
                    <ul class="nav-group-sub collapse">


                        <li class="nav-item"><a id="allorder-link" href="<?php echo e(route('admin.market.order.index',["type"=>'all_orders'])); ?>" class="nav-link dashboard-link">
                            <?php echo e(trans('market.all_orders')); ?>

                            <span class="badge bg-primary add-btn align-self-center rounded-pill ms-auto"><?php echo e(App\Models\Market\Order::count()); ?></span>
                                </a>

                        </li>
                        <li class="nav-item"><a id="neworder-link" href="<?php echo e(route('admin.market.order.index',["type"=>'new_order'])); ?>"
                                class="nav-link dashboard-link"><?php echo e(trans('market.new_orders')); ?>

                                <span class="badge bg-primary add-btn align-self-center rounded-pill ms-auto"><?php echo e(App\Models\Market\Order::where('status','new_order')->count()); ?></span>

                            </a></li>

                        <li class="nav-item"><a id="preporder-link" href="<?php echo e(route('admin.market.order.index',["type"=>'under_preparation'])); ?>"
                            class="nav-link dashboard-link"><?php echo e(trans('market.under_preparation_orders')); ?>

                            <span class="badge bg-primary add-btn align-self-center rounded-pill ms-auto"><?php echo e(App\Models\Market\Order::where('status','under_preparation')->count()); ?></span>

                        </a></li>


                            <li class="nav-item"><a id="dispatch-link" href="<?php echo e(route('admin.market.order.index',["type"=>'ready_for_dispatch'])); ?>"
                                class="nav-link dashboard-link"><?php echo e(trans('market.ready_for_dispatch_orders')); ?>

                                <span class="badge bg-primary add-btn align-self-center rounded-pill ms-auto"><?php echo e(App\Models\Market\Order::where('status','ready_for_dispatch')->count()); ?></span>

                            </a></li>


                        <li class="nav-item"><a id="deliveryorder-link" href="<?php echo e(route('admin.market.order.index',["type"=>'in_delivery'])); ?>"
                            class="nav-link dashboard-link"><?php echo e(trans('market.delivery_orders')); ?>

                            <span class="badge bg-primary add-btn align-self-center rounded-pill ms-auto"><?php echo e(App\Models\Market\Order::where('status','in_delivery')->count()); ?></span>

                        </a></li>


                        <li class="nav-item"><a id="cancellorder-link" href="<?php echo e(route('admin.market.order.index',["type"=>'canceled'])); ?>"
                            class="nav-link dashboard-link"><?php echo e(trans('market.cancelled_orders')); ?>

                            <span class="badge bg-primary add-btn align-self-center rounded-pill ms-auto"><?php echo e(App\Models\Market\Order::where('status','canceled')->count()); ?></span>

                        </a></li>

                        <li class="nav-item"><a id="finishedorder-link" href="<?php echo e(route('admin.market.order.index',["type"=>'finished'])); ?>"
                            class="nav-link dashboard-link"><?php echo e(trans('market.finished_orders')); ?>

                            <span class="badge bg-primary add-btn align-self-center rounded-pill ms-auto"><?php echo e(App\Models\Market\Order::where('status','finished')->count()); ?></span>

                        </a></li>
                    </ul>
                 
                </li>
                <?php endif; ?>


                <?php if(auth()->user()->can('statistics-market')): ?>

                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">
                        <?php echo e(trans('market.satistics')); ?></div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>

                <li id="nav-4" class="nav-item nav-item-submenu">
                    <a id="st-link" href="" class="nav-link dashboard-link">
                        <i class="ph-chart-bar"></i>
                        <span><?php echo e(trans('market.satistics')); ?></span>
                    </a>
                    <ul class="nav-group-sub collapse">
                        <li class="nav-item"><a href="<?php echo e(route('admin.market.statistics')); ?>" class="nav-link"><?php echo e(trans('market.order_satistics')); ?>

                                </a></li>
                    </ul>
                </li>

                <?php endif; ?>






            </ul>
        </div>
        <!-- /main navigation -->

    </div>
    <!-- /sidebar content -->

</div>
<!-- /main sidebar -->
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views/market/includes/sidebar.blade.php ENDPATH**/ ?>