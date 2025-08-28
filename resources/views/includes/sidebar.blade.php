<!-- Main sidebar -->
<div class="sidebar sidebar-dark sidebar-main sidebar-expand-lg">

    <!-- Sidebar content -->
    <div class="sidebar-content">

        <!-- Sidebar header -->
        <div class="sidebar-section">
            <div class="sidebar-section-body d-flex justify-content-center">
                <h5 class="sidebar-resize-hide flex-grow-1 my-auto">{{ trans('dashboard.title') }}</h5>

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
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.main') }}</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.home') }}" class="nav-link active">
                        <i class="ph-house"></i>
                        <span>
                            {{ trans('dashboard.admin') }}
                            <span class="d-block fw-normal opacity-50">{{ Auth::user()->name }}</span>
                        </span>
                    </a>
                </li>

                @if (auth()->user()->can('info-market'))
                <li class="nav-item">
                    <a id="market-link" href="{{ route('admin.market.home') }}" class="nav-link dashboard-link">
                        <i class="ph-shopping-cart-simple"></i>
                        <span>{{ trans('dashboard.market') }}</span>
                    </a>
                </li>
                @endif

                @if (auth()->user()->can('list-tag'))
                <li class="nav-item">
                    <a id="tags-link" href="{{ route('admin.tags.index') }}" class="nav-link dashboard-link">
                        <i class="ph ph-hash
                        "></i>
                        <span>{{ trans('dashboard.tags') }}</span>
                    </a>
                </li>
                @endif

                @if (auth()->user()->can('list-country'))
                <li class="nav-item">
                    <a id="countries-link" href="{{ route('admin.countries.index') }}" class="nav-link dashboard-link">
                        <i class="ph ph-flag"></i>
                        <span>{{ trans('dashboard.countries') }}</span>
                    </a>
                </li>
                @endif

                @if (auth()->user()->can('list-gift'))
                    <li id="nav-1" class="nav-item nav-item-submenu">

                        <a href="#" class="nav-link">
                            <i class="ph ph-gift"></i>
                            <span>{{ trans('dashboard.gifts') }}</span>
                        </a>
                        <ul class="nav-group-sub collapse">

                            <li class="nav-item">
                                <a id="gifts-link" href="{{ route('admin.gifts') }}" class="nav-link dashboard-link">{{ trans('dashboard.add-gift') }}

                                </a>
                            </li>

                            <li class="nav-item">
                                <a id="cgifts-link" href="{{ route('admin.gift-categories.index') }}" class="nav-link dashboard-link">{{ trans('dashboard.categories') }}

                                </a>
                            </li>

                        </ul>

                    </li>
                @endif

                @if (auth()->user()->can('list-unit'))
                <li class="nav-item">
                    <a id="units-link" href="{{ route('admin.units') }}" class="nav-link dashboard-link">
                        <i class="ph-currency-circle-dollar"></i>
                        <span>{{ trans('dashboard.units') }}</span>
                    </a>
                </li>
                @endif

                @if (auth()->user()->can('list-code'))
                <li class="nav-item">
                    <a id="codes-link" href="{{ route('admin.replacement.codes') }}" class="nav-link dashboard-link">
                        <i class="ph ph-coins"></i>
                        <span>{{ trans('dashboard.replacement_codes') }}</span>
                    </a>
                </li>
                 @endif


                @if (auth()->user()->can('list-banner'))
                    <li class="nav-item">
                        <a id="banners-link" href="{{ route('admin.banners') }}" class="nav-link dashboard-link">
                            <i class="ph ph-coins"></i>
                            <span>{{ trans('dashboard.banners') }}</span>
                        </a>
                    </li>
                @endif



                @if (auth()->user()->can('edit-premium'))
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.yalla_premium') }}</div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>


                <li class="nav-item">
                    <a id="prcategory-link" href="{{ route('admin.premium.categories') }}" class="nav-link dashboard-link">
                        <i class="ph ph-bookmarks"></i>
                        <span>{{ trans('dashboard.categories') }}</span>
                    </a>
                </li>


                <li class="nav-item">
                    <a id="privileges-link" href="{{ route('admin.premium.privileges') }}" class="nav-link dashboard-link">
                        <i class="ph ph-circle-wavy-check"></i>
                        <span>{{ trans('dashboard.privileges') }}</span>
                    </a>
                </li>
                @endif



                @if (auth()->user()->can('management-requests'))

                    <li class="nav-item-header pt-0">
                        <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.requests') }}</div>
                        <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                    </li>

                    <li id="nav-100" class="nav-item nav-item-submenu">

                        <a href="#" class="nav-link">
                            <i class="ph ph-bookmarks"></i>
                            <span>{{ trans('dashboard.requests') }}</span>
                        </a>

                        <ul class="nav-group-sub collapse">

                            <li class="nav-item">
                                <a id="redeem-pending-link" href="{{ route('admin.redeem.requests',["type"=>"pending"]) }}" class="nav-link dashboard-link">
                                    <i class="ph ph-bookmarks"></i>
                                    <span>{{ trans('dashboard.pending-requests') }}</span>
                                    <span class="badge bg-primary align-self-center rounded-pill ms-auto">{{  \DB::table('redeem_requests')->where('statue','pending')->where('deleted_at','=',null)->count(); }}</span>
                                </a>
                            </li>


                            <li class="nav-item">
                                <a id="redeem-accepted-link" href="{{ route('admin.redeem.requests',['type'=>'accepted']) }}" class="nav-link dashboard-link">
                                    <i class="ph ph-bookmarks"></i>
                                    <span>{{ trans('dashboard.accepted-requests') }}</span>
                                    <span class="badge bg-primary align-self-center rounded-pill ms-auto">{{  \DB::table('redeem_requests')->where('statue','accepted')->where('deleted_at','=',null)->count(); }}</span>
                                </a>
                            </li>


                            <li class="nav-item">
                                <a id="redeem-rejected-link" href="{{ route('admin.redeem.requests',['type'=>'rejected']) }}" class="nav-link dashboard-link">
                                    <i class="ph ph-bookmarks"></i>
                                    <span>{{ trans('dashboard.rejected-requests') }}</span>
                                    <span class="badge bg-primary align-self-center rounded-pill ms-auto">{{  \DB::table('redeem_requests')->where('statue','rejected')->where('deleted_at','=',null)->count(); }}</span>
                                </a>
                            </li>


                        </ul>

                    </li>




                @endif


              
                @if (auth()->user()->can('list-category'))
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.market') }}</div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>

                <li id="nav-2" class="nav-item nav-item-submenu">

                    <a href="#" class="nav-link">
                        <i class="ph-swatches"></i>
                        <span>{{ trans('dashboard.categories') }}</span>
                    </a>
                    <ul class="nav-group-sub collapse">

                        <li class="nav-item">
                            <a id="roomcategory-link" href="{{ route('admin.categories',['type'=>'room']) }}" class="nav-link dashboard-link">{{ trans('dashboard.rooms') }}
                               <span class="badge bg-primary align-self-center rounded-pill ms-auto">{{ App\Models\MarketCategory::where("type",'room')->count() }}</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a id="usercategory-link" href="{{ route('admin.categories',['type'=>'user']) }}" class="nav-link dashboard-link">{{ trans('dashboard.users') }}
                               <span class="badge bg-primary align-self-center rounded-pill ms-auto">{{ App\Models\MarketCategory::where("type",'user')->count() }}</span>
                            </a>
                        </li>

                    </ul>

                </li>
                @endif

                @if (auth()->user()->can('list-product'))
                <li class="nav-item">
                    <a id="products-link" href="{{ route('admin.products',["cat_id"=>0]) }}" class="nav-link dashboard-link">
                        <i class="ph ph-shopping-cart-simple"></i>
                        <span>{{ trans('dashboard.products') }}</span>
                    </a>
                </li>
                @endif
                

                @if (auth()->user()->can('list-chatroom'))
                    <li class="nav-item-header pt-0">
                        <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.rooms') }}</div>
                        <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                    </li>


                
                    <li class="nav-item">
                        <a id="rooms-link" href="{{ route('admin.rooms') }}" class="nav-link dashboard-link">
                            <i class="ph ph-chat-circle-dots"></i>
                            <span>{{ trans('dashboard.chatrooms') }}</span>
                            <span class="badge bg-primary align-self-center rounded-pill ms-auto">{{  \DB::table('chatrooms')->count(); }}</span>
                        </a>
                    </li>


                    {{-- <li class="nav-item">
                        <a id="levels-link" href="{{ route('admin.room.levels') }}" class="nav-link dashboard-link">
                            <i class="ph ph-crown
                            "></i>
                            <span>{{ trans('dashboard.room-levels') }}</span>
                        </a>
                    </li> --}}

                @endif

                @if (auth()->user()->can('list-user') || auth()->user()->can('list-admin'))
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.user-managment') }}</div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>
                @endif

               @if (auth()->user()->can('list-pereference'))
                <li class="nav-item">
                    <a id="pereferences-link" href="{{ route('admin.pereferences') }}" class="nav-link dashboard-link">
                        <i class="ph ph-puzzle-piece"></i>
                        <span>{{ trans('dashboard.preferences') }}</span>
                    </a>
                </li>
                @endif

                @if (auth()->user()->can('list-user') || auth()->user()->can('list-admin'))
                <li id="nav-3" class="nav-item nav-item-submenu">

                    <a href="#" class="nav-link">
                        <i class="ph ph-users-three"></i>
                        <span>{{ trans('dashboard.users') }}</span>
                    </a>
                    <ul class="nav-group-sub collapse">

                        @if (auth()->user()->can('list-user'))
                        <li class="nav-item">
                            <a id="users-link" href="{{ route('admin.users') }}" class="nav-link dashboard-link">{{ trans('dashboard.users') }}

                            </a>
                        </li>
                        @endif

                        @if (auth()->user()->can('list-admin'))
                        <li class="nav-item">
                            <a id="admins-link" href="{{ route('admin.admins') }}" class="nav-link dashboard-link">{{ trans('dashboard.admin') }}

                            </a>
                        </li>
                        @endif

                    </ul>

                </li>
                @endif


                
                @if (auth()->user()->can('push-notification'))

                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.notifications') }}</div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>



                <li class="nav-item">
                    <a id="notifications-link" href="{{route('admin.all.notifications')}}" class="nav-link dashboard-link">
                        <i class="ph ph-bell-ringing"></i>
                        <span>{{ trans('dashboard.all_notifications') }}</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a id="pnotify-link" href="{{route('admin.push.notification')}}" class="nav-link dashboard-link">
                        <i class="ph ph-megaphone-simple"></i>
                        <span>{{ trans('dashboard.push-notification') }}</span>
                    </a>
                </li>

                @endif

           @if (auth()->user()->can('edit-setting'))
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.settings') }}</div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>


                <li class="nav-item">
                    <a id="setting-link" href="{{ route('admin.settings.index') }}" class="nav-link dashboard-link">
                        <i class="ph ph-gear"></i>
                        <span>{{ trans('dashboard.settings') }}</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a id="pages-link" href="{{ route('admin.pages') }}" class="nav-link dashboard-link">
                        <i class="ph ph-note-blank"></i>
                        <span>{{ trans('dashboard.pages') }}</span>
                    </a>
                </li>
            @endif



                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">{{ trans('dashboard.reports') }}</div>
                    <i class="ph-newspaper-clipping sidebar-resize-show"></i>
                </li>


            </ul>
        </div>
        <!-- /main navigation -->

    </div>
    <!-- /sidebar content -->

</div>
<!-- /main sidebar -->
