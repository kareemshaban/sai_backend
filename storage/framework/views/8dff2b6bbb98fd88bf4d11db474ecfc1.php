<!-- Main sidebar -->
<div class="sidebar sidebar-dark sidebar-main sidebar-expand-lg">

    <!-- Sidebar content -->
    <div class="sidebar-content">

        <!-- Sidebar header -->
        <div class="sidebar-section">
            <div class="sidebar-section-body d-flex justify-content-center">
                <h5 class="sidebar-resize-hide flex-grow-1 my-auto"><?php echo e(trans('dashboard.title')); ?></h5>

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
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.main')); ?></div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>

                <li class="nav-item">
                    <a href="<?php echo e(route('admin.home')); ?>" class="nav-link active">
                        <i class="ph-house"></i>
                        <span>
                            <?php echo e(trans('dashboard.admin')); ?>

                            <span class="d-block fw-normal opacity-50"><?php echo e(Auth::user()->name); ?></span>
                        </span>
                    </a>
                </li>

                <?php if(auth()->user()->can('info-market')): ?>
                <li class="nav-item">
                    <a id="market-link" href="<?php echo e(route('admin.market.home')); ?>" class="nav-link dashboard-link">
                        <i class="ph-shopping-cart-simple"></i>
                        <span><?php echo e(trans('dashboard.market')); ?></span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-tag')): ?>
                <li class="nav-item">
                    <a id="tags-link" href="<?php echo e(route('admin.tags.index')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-hash
                        "></i>
                        <span><?php echo e(trans('dashboard.tags')); ?></span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-country')): ?>
                <li class="nav-item">
                    <a id="countries-link" href="<?php echo e(route('admin.countries.index')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-flag"></i>
                        <span><?php echo e(trans('dashboard.countries')); ?></span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-gift')): ?>
                    <li id="nav-1" class="nav-item nav-item-submenu">

                        <a href="#" class="nav-link">
                            <i class="ph ph-gift"></i>
                            <span><?php echo e(trans('dashboard.gifts')); ?></span>
                        </a>
                        <ul class="nav-group-sub collapse">

                            <li class="nav-item">
                                <a id="gifts-link" href="<?php echo e(route('admin.gifts')); ?>" class="nav-link dashboard-link"><?php echo e(trans('dashboard.add-gift')); ?>


                                </a>
                            </li>

                            <li class="nav-item">
                                <a id="cgifts-link" href="<?php echo e(route('admin.gift-categories.index')); ?>" class="nav-link dashboard-link"><?php echo e(trans('dashboard.categories')); ?>


                                </a>
                            </li>

                        </ul>

                    </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-unit')): ?>
                <li class="nav-item">
                    <a id="units-link" href="<?php echo e(route('admin.units')); ?>" class="nav-link dashboard-link">
                        <i class="ph-currency-circle-dollar"></i>
                        <span><?php echo e(trans('dashboard.units')); ?></span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-code')): ?>
                <li class="nav-item">
                    <a id="codes-link" href="<?php echo e(route('admin.replacement.codes')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-coins"></i>
                        <span><?php echo e(trans('dashboard.replacement_codes')); ?></span>
                    </a>
                </li>
                 <?php endif; ?>


                <?php if(auth()->user()->can('list-banner')): ?>
                    <li class="nav-item">
                        <a id="banners-link" href="<?php echo e(route('admin.banners')); ?>" class="nav-link dashboard-link">
                            <i class="ph ph-coins"></i>
                            <span><?php echo e(trans('dashboard.banners')); ?></span>
                        </a>
                    </li>
                <?php endif; ?>



                <?php if(auth()->user()->can('edit-premium')): ?>
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.yalla_premium')); ?></div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>


                <li class="nav-item">
                    <a id="prcategory-link" href="<?php echo e(route('admin.premium.categories')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-bookmarks"></i>
                        <span><?php echo e(trans('dashboard.categories')); ?></span>
                    </a>
                </li>


                <li class="nav-item">
                    <a id="privileges-link" href="<?php echo e(route('admin.premium.privileges')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-circle-wavy-check"></i>
                        <span><?php echo e(trans('dashboard.privileges')); ?></span>
                    </a>
                </li>
                <?php endif; ?>



                <?php if(auth()->user()->can('management-requests')): ?>

                    <li class="nav-item-header pt-0">
                        <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.requests')); ?></div>
                        <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                    </li>

                    <li id="nav-100" class="nav-item nav-item-submenu">

                        <a href="#" class="nav-link">
                            <i class="ph ph-bookmarks"></i>
                            <span><?php echo e(trans('dashboard.requests')); ?></span>
                        </a>

                        <ul class="nav-group-sub collapse">

                            <li class="nav-item">
                                <a id="redeem-pending-link" href="<?php echo e(route('admin.redeem.requests',["type"=>"pending"])); ?>" class="nav-link dashboard-link">
                                    <i class="ph ph-bookmarks"></i>
                                    <span><?php echo e(trans('dashboard.pending-requests')); ?></span>
                                    <span class="badge bg-primary align-self-center rounded-pill ms-auto"><?php echo e(\DB::table('redeem_requests')->where('statue','pending')->where('deleted_at','=',null)->count()); ?></span>
                                </a>
                            </li>


                            <li class="nav-item">
                                <a id="redeem-accepted-link" href="<?php echo e(route('admin.redeem.requests',['type'=>'accepted'])); ?>" class="nav-link dashboard-link">
                                    <i class="ph ph-bookmarks"></i>
                                    <span><?php echo e(trans('dashboard.accepted-requests')); ?></span>
                                    <span class="badge bg-primary align-self-center rounded-pill ms-auto"><?php echo e(\DB::table('redeem_requests')->where('statue','accepted')->where('deleted_at','=',null)->count()); ?></span>
                                </a>
                            </li>


                            <li class="nav-item">
                                <a id="redeem-rejected-link" href="<?php echo e(route('admin.redeem.requests',['type'=>'rejected'])); ?>" class="nav-link dashboard-link">
                                    <i class="ph ph-bookmarks"></i>
                                    <span><?php echo e(trans('dashboard.rejected-requests')); ?></span>
                                    <span class="badge bg-primary align-self-center rounded-pill ms-auto"><?php echo e(\DB::table('redeem_requests')->where('statue','rejected')->where('deleted_at','=',null)->count()); ?></span>
                                </a>
                            </li>


                        </ul>

                    </li>




                <?php endif; ?>


              
                <?php if(auth()->user()->can('list-category')): ?>
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.market')); ?></div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>

                <li id="nav-2" class="nav-item nav-item-submenu">

                    <a href="#" class="nav-link">
                        <i class="ph-swatches"></i>
                        <span><?php echo e(trans('dashboard.categories')); ?></span>
                    </a>
                    <ul class="nav-group-sub collapse">

                        <li class="nav-item">
                            <a id="roomcategory-link" href="<?php echo e(route('admin.categories',['type'=>'room'])); ?>" class="nav-link dashboard-link"><?php echo e(trans('dashboard.rooms')); ?>

                               <span class="badge bg-primary align-self-center rounded-pill ms-auto"><?php echo e(App\Models\MarketCategory::where("type",'room')->count()); ?></span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a id="usercategory-link" href="<?php echo e(route('admin.categories',['type'=>'user'])); ?>" class="nav-link dashboard-link"><?php echo e(trans('dashboard.users')); ?>

                               <span class="badge bg-primary align-self-center rounded-pill ms-auto"><?php echo e(App\Models\MarketCategory::where("type",'user')->count()); ?></span>
                            </a>
                        </li>

                    </ul>

                </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-product')): ?>
                <li class="nav-item">
                    <a id="products-link" href="<?php echo e(route('admin.products',["cat_id"=>0])); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-shopping-cart-simple"></i>
                        <span><?php echo e(trans('dashboard.products')); ?></span>
                    </a>
                </li>
                <?php endif; ?>
                

                <?php if(auth()->user()->can('list-chatroom')): ?>
                    <li class="nav-item-header pt-0">
                        <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.rooms')); ?></div>
                        <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                    </li>


                
                    <li class="nav-item">
                        <a id="rooms-link" href="<?php echo e(route('admin.rooms')); ?>" class="nav-link dashboard-link">
                            <i class="ph ph-chat-circle-dots"></i>
                            <span><?php echo e(trans('dashboard.chatrooms')); ?></span>
                            <span class="badge bg-primary align-self-center rounded-pill ms-auto"><?php echo e(\DB::table('chatrooms')->count()); ?></span>
                        </a>
                    </li>


                    

                <?php endif; ?>

                <?php if(auth()->user()->can('list-user') || auth()->user()->can('list-admin')): ?>
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.user-managment')); ?></div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>
                <?php endif; ?>

               <?php if(auth()->user()->can('list-pereference')): ?>
                <li class="nav-item">
                    <a id="pereferences-link" href="<?php echo e(route('admin.pereferences')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-puzzle-piece"></i>
                        <span><?php echo e(trans('dashboard.preferences')); ?></span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->user()->can('list-user') || auth()->user()->can('list-admin')): ?>
                <li id="nav-3" class="nav-item nav-item-submenu">

                    <a href="#" class="nav-link">
                        <i class="ph ph-users-three"></i>
                        <span><?php echo e(trans('dashboard.users')); ?></span>
                    </a>
                    <ul class="nav-group-sub collapse">

                        <?php if(auth()->user()->can('list-user')): ?>
                        <li class="nav-item">
                            <a id="users-link" href="<?php echo e(route('admin.users')); ?>" class="nav-link dashboard-link"><?php echo e(trans('dashboard.users')); ?>


                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if(auth()->user()->can('list-admin')): ?>
                        <li class="nav-item">
                            <a id="admins-link" href="<?php echo e(route('admin.admins')); ?>" class="nav-link dashboard-link"><?php echo e(trans('dashboard.admin')); ?>


                            </a>
                        </li>
                        <?php endif; ?>

                    </ul>

                </li>
                <?php endif; ?>


                
                <?php if(auth()->user()->can('push-notification')): ?>

                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.notifications')); ?></div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>



                <li class="nav-item">
                    <a id="notifications-link" href="<?php echo e(route('admin.all.notifications')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-bell-ringing"></i>
                        <span><?php echo e(trans('dashboard.all_notifications')); ?></span>
                    </a>
                </li>

                <li class="nav-item">
                    <a id="pnotify-link" href="<?php echo e(route('admin.push.notification')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-megaphone-simple"></i>
                        <span><?php echo e(trans('dashboard.push-notification')); ?></span>
                    </a>
                </li>

                <?php endif; ?>

           <?php if(auth()->user()->can('edit-setting')): ?>
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.settings')); ?></div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>


                <li class="nav-item">
                    <a id="setting-link" href="<?php echo e(route('admin.settings.index')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-gear"></i>
                        <span><?php echo e(trans('dashboard.settings')); ?></span>
                    </a>
                </li>

                <li class="nav-item">
                    <a id="pages-link" href="<?php echo e(route('admin.pages')); ?>" class="nav-link dashboard-link">
                        <i class="ph ph-note-blank"></i>
                        <span><?php echo e(trans('dashboard.pages')); ?></span>
                    </a>
                </li>
            <?php endif; ?>



                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide"><?php echo e(trans('dashboard.reports')); ?></div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>


            </ul>
        </div>
        <!-- /main navigation -->

    </div>
    <!-- /sidebar content -->

</div>
<!-- /main sidebar -->
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\includes\sidebar.blade.php ENDPATH**/ ?>