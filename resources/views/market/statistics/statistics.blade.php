@extends('market.layout.app')

@section('content')
    <style>
        .dataTables_wrapper {

            width: 100% !important;
        }
    </style>
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    <span class="fw-normal">{{ trans('market.charts') }}</span>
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
                    <a href="{{ route('admin.market.home') }}" class="breadcrumb-item"><i
                            class="ph-house"></i></a>
                    <a href="{{ route('admin.market.home') }}"
                        class="breadcrumb-item">{{ trans('market.home') }}</a>
                    <span class="breadcrumb-item active-page">{{ trans('market.charts') }}</span>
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
        {{-- statics sectiond --}}
        <div class="row">
            <div class="card">
                {{-- start card body --}}
                <div class="card-body">
                    {{-- row1 statics --}}

                    <div class="row">
						<div class="col-sm-6 col-xl-3">
							<div class="card card-body bg-primary text-white widget-color">
								<div class="d-flex align-items-center">
									<div class="flex-fill">
										<h4 class="mb-0">{{ $count_product }}</h4>
										{{ __('market.total_products') }}
									</div>

									<i class="ph-package ph-2x opacity-75 ms-3"></i>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-xl-3">
							<div class="card card-body bg-danger text-white widget-color">
								<div class="d-flex align-items-center">
									<div class="flex-fill">
										<h4 class="mb-0">{{ $count_order }}</h4>
										{{ __('market.total_orders') }}
									</div>

									<i class="ph-caret-circle-double-down ph-2x opacity-75 ms-3"></i>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-xl-3">
							<div class="card card-body bg-success text-white widget-color">
								<div class="d-flex align-items-center">
									<i class="ph-users-four ph-2x opacity-75 me-3"></i>

									<div class="flex-fill text-end">
										<h4 class="mb-0">{{ $count_customer }}</h4>
										{{ __('market.customers') }}
									</div>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-xl-3">
							<div class="card card-body bg-indigo text-white widget-color">
								<div class="d-flex align-items-center">
									<i class="ph-currency-dollar ph-2x opacity-75 me-3"></i>

									<div class="flex-fill text-end">
										<h4 class="mb-0">{{ $count_sales }}</h4>
										{{ __('market.total_sales') }}
									</div>
								</div>
							</div>
						</div>


                        <div class="col-sm-6 col-xl-3">
							<div class="card card-body bg-indigo text-white widget-color">
								<div class="d-flex align-items-center">
									<i class="ph-eye ph-2x opacity-75 me-3"></i>

									<div class="flex-fill text-end">
										<h4 class="mb-0">{{ $count_visitors }}</h4>
										{{ __('market.total_visits') }}
									</div>
								</div>
							</div>
						</div>

					</div>


                    {{-- end card body --}}
                </div>
                {{-- end statics section --}}

                <div class="row">
                    {{-- statics today --}}

                    <div class="col-6">

                        <div class="card card-body text-center">
                            <div class="svg-center position-relative" id="progress_icon_two">
                                <img src={{ asset('images/statistics1.gif') }} class="image_statics_today" />
                            </div>
                            <h4 class="pt-1 mt-2 mb-1">{{ __('market.daily_sales_val') }}</h4>

                            <div class="fs-sm text-muted">{{ $sales_today }} {{ __('market.qar') }}</div>
                        </div>

                    </div>

                    <div class="col-6">
                        <div class="card card-body text-center">
                            <div class="svg-center position-relative" id="progress_icon_two">
                                <img src={{ asset('images/statistics3.gif') }} class="image_statics_today" />
                            </div>
                            <h4 class="pt-1 mt-2 mb-1"> {{ __('market.count orders today') }}</h4>

                            <div class="fs-sm text-muted">{{ $order_today }}</div>
                        </div>
                    </div>


                    {{-- <div class="col-6">
                        <div class="card statics_orders" style="background-color: var(--active-color); ">
                            <!-- start card body -->
                            <div class="card-body text-center card_statics_today">
                                <h6>
                                    <i class="icon-cart icon-market"></i>
                                    {{ __('market.count orders today') }} {{ $order_today }}

                                </h6>

                            </div>
                            <!-- end card body -->
                            <!-- end card -->




                            <!-- start card body -->
                            <div class="card-body text-center card_statics_today">
                                <h6>
                                    <i class="icon-box icon-market"></i>
                                    {{ __('market.count products today') }} {{ $product_today }}

                                </h6>

                            </div>





                            <div class="card-body text-center card_statics_today">
                                <h6>
                                    <i class="icon-user-plus icon-market"></i>
                                    {{ __('market.count customers today') }} {{ $customers_today }}

                                </h6>

                            </div>

                            <!-- start card body -->
                            <div class="card-body text-center card_statics_today">
                                <h6>
                                    <i class="icon-user-plus icon-market"></i>
                                    {{ __('market.finshed_orders') }} 0

                                </h6>

                            </div>




                            <!-- end card body -->
                        </div>
                        </div> --}}

                    {{-- statics today --}}
                </div>



            </div>

            <div id="statics_2" class=" card animated zoomInUp" style="">


                <div class="card-header">
                    <h5 class="card-title title">{{ __('market.statistics') }}</h5>
                </div>

                <div class="card-body">
                    <div class="chart-container">
                        <div class="chart has-fixed-height" id="columns_basic"></div>
                    </div>

                </div>

            </div>

        </div>



        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h6 class="title">{{ __('market.products') }}</h6>
                    <table class="table datatable-button-html5-basic">
                        <thead>
                            <tr>
                                <th>{{ __('market.id') }}</th>
                                <th>{{ __('market.name') }}</th>

                                <th>{{ __('market.category') }}</th>
                                <th>{{ __('market.count_sold') }}</th>
                                <th>{{ __('market.view') }}</th>
                                <th>{{ __('market.orders count') }}</th>
                                <th>{{ __('market.created_at') }}</th>


                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $key => $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>

                                    <td>{{ $product->category->name }}</td>
                                    <td>{{ $product->count_sold }}</td>
                                    <td>{{ $product->count_view }}</td>
                                    <td>{{ $product->order_products->count() }}</td>
                                    <td>{{ $product->created_at }}</td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>


            <!--statics city-->
            <div id="statics_2" class=" card animated zoomInUp" style="">


                <div class="card-header">
                    <h5 class="card-title title">{{ __('market.statistics orders citties') }}</h5>
                </div>

                <div class="card-body">
                    <div class="chart-container">
                        <div class="chart has-fixed-height" id="columns_basic_citties"></div>
                    </div>

                </div>

            </div>
            <!--end statics city-->


            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!---->
                        <div class="col-lg-6">
                            <div class="chart-container">
                                <div class="chart has-fixed-height" id="pie_basic"></div>
                            </div>
                        </div>
                        <!---->
                        <div class="col-lg-6">

                            <div class="chart-container">
                                <div class="chart has-fixed-height" id="pie_donut"></div>
                            </div>
                        </div>
                        <!---->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- chart --}}

    <script type="text/javascript">
        /* ------------------------------------------------------------------------------
         *
         *  # Echarts - Basic column example
         *
         *  Demo JS code for basic column chart [light theme]
         *
         * ---------------------------------------------------------------------------- */


        // Setup module
        // ------------------------------

        var EchartsColumnsBasicLight = function() {


            //
            // Setup module components
            //

            // Basic column chart
            var _columnsBasicLightExample = function() {
                if (typeof echarts == 'undefined') {
                    console.warn('Warning - echarts.min.js is not loaded.');
                    return;
                }

                // Define element
                var columns_basic_element = document.getElementById('columns_basic');

                var product_word = {{ \Illuminate\Support\Js::from(__('market.products')) }};
                var order_word = {{ \Illuminate\Support\Js::from(__('market.orders')) }};
                var sold_product_word = {{ \Illuminate\Support\Js::from(__('market.sold_products')) }};
                var deliverd_order = {{ \Illuminate\Support\Js::from($chart_orders_delivered) }};

                var order = {{ \Illuminate\Support\Js::from($chart_orders_year) }};
                var product = {{ \Illuminate\Support\Js::from($chart_products_year) }};;

                var month = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                if ($('html').attr('dir') == 'rtl') {
                    var month = ['يناير',
                        'فبراير',
                        'مارس',
                        'أبريل',
                        'مايو',
                        'يونيو',
                        'يوليو',
                        'أغسطس',
                        '	سبتمبر',
                        'أكتوبر',
                        'نوفمبر',
                        'ديسمبر'
                    ];

                }
                //
                // Charts configuration
                //

                if (columns_basic_element) {

                    // Initialize chart
                    var columns_basic = echarts.init(columns_basic_element);


                    //
                    // Chart config
                    //

                    // Options
                    columns_basic.setOption({

                        // Define colors
                        color: ['#2ec7c9', '#b6a2de', '#5ab1ef', '#ffb980', '#d87a80'],

                        // Global text styles
                        textStyle: {
                            fontFamily: 'Roboto, Arial, Verdana, sans-serif',
                            fontSize: 13
                        },

                        // Chart animation duration
                        animationDuration: 750,

                        // Setup grid
                        grid: {
                            left: 0,
                            right: 40,
                            top: 35,
                            bottom: 0,
                            containLabel: true
                        },

                        // Add legend
                        legend: {
                            data: [order_word, sold_product_word],
                            itemHeight: 8,
                            itemGap: 20,
                            textStyle: {
                                padding: [0, 5]
                            }
                        },

                        // Add tooltip
                        tooltip: {
                            trigger: 'axis',
                            backgroundColor: 'rgba(0,0,0,0.75)',
                            padding: [10, 15],
                            textStyle: {
                                fontSize: 13,
                                fontFamily: 'Roboto, sans-serif'
                            }
                        },

                        // Horizontal axis
                        xAxis: [{
                            type: 'category',
                            data: month,
                            axisLabel: {
                                color: '#333'
                            },
                            axisLine: {
                                lineStyle: {
                                    color: '#999'
                                }
                            },
                            splitLine: {
                                show: true,
                                lineStyle: {
                                    color: '#eee',
                                    type: 'dashed'
                                }
                            }
                        }],

                        // Vertical axis
                        yAxis: [{
                            type: 'value',
                            axisLabel: {
                                color: '#333'
                            },
                            axisLine: {
                                lineStyle: {
                                    color: '#999'
                                }
                            },
                            splitLine: {
                                lineStyle: {
                                    color: ['#eee']
                                }
                            },
                            splitArea: {
                                show: true,
                                areaStyle: {
                                    color: ['rgba(250,250,250,0.1)', 'rgba(0,0,0,0.01)',
                                        'rgba(10,0,0,0.01)'
                                    ]
                                }
                            }
                        }],

                        // Add series
                        series: [{
                                name: order_word,
                                type: 'bar',
                                data: order,
                                itemStyle: {
                                    normal: {
                                        label: {
                                            show: true,
                                            position: 'top',
                                            textStyle: {
                                                fontWeight: 500
                                            }
                                        }
                                    }
                                },
                                markLine: {
                                    data: [{
                                        type: 'average',
                                        name: 'Average'
                                    }]
                                }
                            },

                            {
                                name: product_word,
                                type: 'bar',
                                data: product,
                                itemStyle: {
                                    normal: {
                                        label: {
                                            show: true,
                                            position: 'top',
                                            textStyle: {
                                                fontWeight: 500
                                            }
                                        }
                                    }
                                },
                                markLine: {
                                    data: [{
                                        type: 'average',
                                        name: 'Average'
                                    }]
                                }
                            },
                            {
                                name: 'finnished orders',
                                type: 'bar',
                                data: deliverd_order,
                                itemStyle: {
                                    normal: {
                                        label: {
                                            show: true,
                                            position: 'top',
                                            textStyle: {
                                                fontWeight: 500
                                            }
                                        }
                                    }
                                },
                                markLine: {
                                    data: [{
                                        type: 'average',
                                        name: 'Average'
                                    }]
                                }
                            }
                        ]
                    });
                }


                //
                // Resize charts
                //

                // Resize function
                var triggerChartResize = function() {
                    columns_basic_element && columns_basic.resize();
                };

                // On sidebar width change
                var sidebarToggle = document.querySelectorAll('.sidebar-control');
                if (sidebarToggle) {
                    sidebarToggle.forEach(function(togglers) {
                        togglers.addEventListener('click', triggerChartResize);
                    });
                }

                // On window resize
                var resizeCharts;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeCharts);
                    resizeCharts = setTimeout(function() {
                        // triggerChartResize();
                    }, 200);
                });
            };


            //
            // Return objects assigned to module
            //

            return {
                init: function() {
                    _columnsBasicLightExample();
                }
            }
        }();


        // Initialize module
        // ------------------------------

        document.addEventListener('DOMContentLoaded', function() {
            EchartsColumnsBasicLight.init();
        });
    </script>


    {{-- end chart --}}
    <!--city statics-->

    <script type="text/javascript">
        /* ------------------------------------------------------------------------------
         *
         *  # Echarts - Basic column example
         *
         *  Demo JS code for basic column chart [light theme]
         *
         * ---------------------------------------------------------------------------- */


        // Setup module
        // ------------------------------

        var EchartsColumnsBasicLight_city = function() {


            //
            // Setup module components
            //

            // Basic column chart
            var _columnsBasicLightExample_city = function() {
                if (typeof echarts == 'undefined') {
                    console.warn('Warning - echarts.min.js is not loaded.');
                    return;
                }
                // Define element
                var columns_basic_element_city = document.getElementById('columns_basic_citties');

                var city_word = {{ \Illuminate\Support\Js::from(__('market.orders')) }};
                var citties = {{ \Illuminate\Support\Js::from($city_chart) }};
                var order_cities = {{ \Illuminate\Support\Js::from($city_order_chart) }};;
                //
                // Charts configuration
                //

                if (columns_basic_element_city) {

                    // Initialize chart
                    var columns_basic_city = echarts.init(columns_basic_element_city);


                    //
                    // Chart config
                    //

                    // Options
                    columns_basic_city.setOption({

                        // Define colors
                        color: ['#2ec7c9', '#b6a2de', '#5ab1ef', '#ffb980', '#d87a80'],

                        // Global text styles
                        textStyle: {
                            fontFamily: 'Roboto, Arial, Verdana, sans-serif',
                            fontSize: 13
                        },

                        // Chart animation duration
                        animationDuration: 750,

                        // Setup grid
                        grid: {
                            left: 0,
                            right: 40,
                            top: 35,
                            bottom: 0,
                            containLabel: true
                        },

                        // Add legend
                        legend: {
                            data: [city_word],
                            itemHeight: 8,
                            itemGap: 10,
                            textStyle: {
                                padding: [0, 1]
                            }
                        },

                        // Add tooltip
                        tooltip: {
                            trigger: 'axis',
                            backgroundColor: 'rgba(0,0,0,0.75)',
                            padding: [10, 5],
                            textStyle: {
                                fontSize: 13,
                                fontFamily: 'Roboto, sans-serif'
                            }
                        },

                        // Horizontal axis
                        xAxis: [{
                            type: 'category',
                            data: citties,
                            axisLabel: {
                                color: '#333'
                            },
                            axisLine: {
                                lineStyle: {
                                    color: '#999'
                                }
                            },
                            splitLine: {
                                show: true,
                                lineStyle: {
                                    color: '#eee',
                                    type: 'dashed'
                                }
                            }
                        }],

                        // Vertical axis
                        yAxis: [{
                            type: 'value',
                            axisLabel: {
                                color: '#333'
                            },
                            axisLine: {
                                lineStyle: {
                                    color: '#999'
                                }
                            },
                            splitLine: {
                                lineStyle: {
                                    color: ['#eee']
                                }
                            },
                            splitArea: {
                                show: true,
                                areaStyle: {
                                    color: ['rgba(250,250,250,0.1)', 'rgba(0,0,0,0.01)',
                                        'rgba(10,0,0,0.01)'
                                    ]
                                }
                            }
                        }],

                        // Add series
                        series: [{
                                name: city_word,
                                type: 'bar',
                                data: order_cities,
                                itemStyle: {
                                    normal: {
                                        label: {
                                            show: true,
                                            position: 'top',
                                            textStyle: {
                                                fontWeight: 500
                                            }
                                        }
                                    }
                                },
                                markLine: {
                                    data: [{
                                        type: 'average',
                                        name: 'Average'
                                    }]
                                }
                            }


                        ]
                    });
                }


                //
                // Resize charts
                //

                // Resize function
                var triggerChartResize_city = function() {
                    columns_basic_element_city && columns_basic_city.resize();
                };

                // On sidebar width change
                var sidebarToggle_city = document.querySelectorAll('.sidebar-control');
                if (sidebarToggle_city) {
                    sidebarToggle_city.forEach(function(togglers) {
                        togglers.addEventListener('click', triggerChartResize_city);
                    });
                }

                // On window resize
                var resizeCharts_city;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeCharts_city);
                    resizeCharts_city = setTimeout(function() {
                        // triggerChartResize();
                    }, 200);
                });
            };


            //
            // Return objects assigned to module
            //

            return {
                init: function() {
                    _columnsBasicLightExample_city();
                }
            }
        }();


        // Initialize module
        // ------------------------------

        document.addEventListener('DOMContentLoaded', function() {
            EchartsColumnsBasicLight_city.init();
        });
    </script>

    <!--end city statics-->


    <!--sold products-->
    <script>
        /* ------------------------------------------------------------------------------
         *
         *  # Echarts - Basic pie example
         *
         *  Demo JS code for basic pie chart [light theme]
         *
         * ---------------------------------------------------------------------------- */


        // Setup module
        // ------------------------------

        var product_word = {{ \Illuminate\Support\Js::from(__('market.products')) }};
        var sold_products = {{ \Illuminate\Support\Js::from($product_sold_pie) }};
        var sold_product_names = {{ \Illuminate\Support\Js::from($product_sold_pie_names) }};
        ////////////////////////////////////////////

        var EchartsPieBasicLight = function() {
            //
            // Setup module components
            //

            // Basic pie chart
            var _scatterPieBasicLightExample = function() {
                if (typeof echarts == 'undefined') {
                    console.warn('Warning - echarts.min.js is not loaded.');
                    return;
                }

                // Define element
                var pie_basic_element = document.getElementById('pie_basic');


                //
                // Charts configuration
                //

                if (pie_basic_element) {

                    // Initialize chart
                    var pie_basic = echarts.init(pie_basic_element, null, {
                        renderer: 'svg'
                    });


                    //
                    // Chart config
                    //

                    // Options
                    pie_basic.setOption({

                        // Colors
                        color: [
                            '#2ec7c9', '#b6a2de', '#5ab1ef', '#ffb980', '#d87a80',
                            '#8d98b3', '#e5cf0d', '#97b552', '#95706d', '#dc69aa',
                            '#07a2a4', '#9a7fd1', '#588dd5', '#f5994e', '#c05050',
                            '#59678c', '#c9ab00', '#7eb00a', '#6f5553', '#c14089'
                        ],

                        // Global text styles
                        textStyle: {
                            fontFamily: 'var(--body-font-family)',
                            color: 'var(--body-color)',
                            fontSize: 14,
                            lineHeight: 22,
                            textBorderColor: 'transparent'
                        },

                        // Add title
                        title: {
                            text: 'Most SALLES Products ',
                            subtext: 'product',
                            left: 'center',
                            textStyle: {
                                fontSize: 18,
                                fontWeight: 500,
                                color: 'var(--body-color)'
                            },
                            subtextStyle: {
                                fontSize: 12,
                                color: 'rgba(var(--body-color-rgb), 0.5)'
                            }
                        },

                        // Add tooltip
                        tooltip: {
                            trigger: 'item',
                            className: 'shadow-sm rounded',
                            backgroundColor: 'var(--white)',
                            borderColor: 'var(--gray-400)',
                            padding: 15,
                            textStyle: {
                                color: '#000'
                            },
                            formatter: "{a} <br/>{b}: {c} ({d}%)"
                        },

                        // Add legend
                        legend: {
                            orient: 'vertical',
                            top: 'center',
                            left: 0,
                            data: sold_product_names,
                            itemHeight: 8,
                            itemWidth: 8,
                            textStyle: {
                                color: 'var(--body-color)'
                            },
                            itemStyle: {
                                borderColor: 'transparent'
                            }
                        },

                        // Add series
                        series: [{
                            name: product_word,
                            type: 'pie',
                            radius: '70%',
                            center: ['50%', '57.5%'],
                            itemStyle: {
                                borderColor: 'var(--card-bg)'
                            },
                            label: {
                                color: 'var(--body-color)'
                            },
                            data: sold_products
                        }]
                    });
                }


                //
                // Resize charts
                //

                // Resize function
                var triggerChartResize = function() {
                    pie_basic_element && pie_basic.resize();
                };

                // On sidebar width change
                var sidebarToggle = document.querySelectorAll('.sidebar-control');
                if (sidebarToggle) {
                    sidebarToggle.forEach(function(togglers) {
                        togglers.addEventListener('click', triggerChartResize);
                    });
                }

                // On window resize
                var resizeCharts;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeCharts);
                    resizeCharts = setTimeout(function() {
                        // triggerChartResize();
                    }, 200);
                });
            };


            //
            // Return objects assigned to module
            //

            return {
                init: function() {
                    _scatterPieBasicLightExample();
                }
            }
        }();


        // Initialize module
        // ------------------------------

        document.addEventListener('DOMContentLoaded', function() {
            EchartsPieBasicLight.init();
        });
    </script>
    <!--end sold products-->
    <!--view products -->
    <script>
        /* ------------------------------------------------------------------------------
         *
         *  # Echarts - Basic donut example
         *
         *  Demo JS code for basic donut chart [light theme]
         *
         * ---------------------------------------------------------------------------- */
        var product_word = {{ \Illuminate\Support\Js::from(__('market.products')) }};
        var view_product = {{ \Illuminate\Support\Js::from($product_view_pie) }};
        var view_product_names = {{ \Illuminate\Support\Js::from($product_view_pie_names) }};

        // Setup module
        // ------------------------------

        var EchartsPieDonutLight = function() {


            //
            // Setup module components
            //

            // Basic donut chart
            var _scatterPieDonutLightExample = function() {
                if (typeof echarts == 'undefined') {
                    console.warn('Warning - echarts.min.js is not loaded.');
                    return;
                }

                // Define element
                var pie_donut_element = document.getElementById('pie_donut');


                //
                // Charts configuration
                //

                if (pie_donut_element) {

                    // Initialize chart
                    var pie_donut = echarts.init(pie_donut_element, null, {
                        renderer: 'svg'
                    });


                    //
                    // Chart config
                    //

                    // Options
                    pie_donut.setOption({

                        // Colors
                        color: [
                            '#2ec7c9', '#b6a2de', '#5ab1ef', '#ffb980', '#d87a80',
                            '#8d98b3', '#e5cf0d', '#97b552', '#95706d', '#dc69aa',
                            '#07a2a4', '#9a7fd1', '#588dd5', '#f5994e', '#c05050',
                            '#59678c', '#c9ab00', '#7eb00a', '#6f5553', '#c14089'
                        ],

                        // Global text styles
                        textStyle: {
                            fontFamily: 'var(--body-font-family)',
                            color: 'var(--body-color)',
                            fontSize: 14,
                            lineHeight: 22,
                            textBorderColor: 'transparent'
                        },

                        // Add title
                        title: {
                            text: 'Views For Products',
                            subtext: '',
                            left: 'center',
                            textStyle: {
                                fontSize: 18,
                                fontWeight: 500,
                                color: 'var(--body-color)'
                            },
                            subtextStyle: {
                                fontSize: 12,
                                color: 'rgba(var(--body-color-rgb), 0.5)'
                            }
                        },

                        // Add tooltip
                        tooltip: {
                            trigger: 'item',
                            className: 'shadow-sm rounded',
                            backgroundColor: 'var(--white)',
                            borderColor: 'var(--gray-400)',
                            padding: 15,
                            textStyle: {
                                color: '#000'
                            },
                            formatter: "{a} <br/>{b}: {c} ({d}%)"
                        },

                        // Add legend
                        legend: {
                            orient: 'vertical',
                            top: 'center',
                            left: 0,
                            data: view_product_names,
                            itemHeight: 8,
                            itemWidth: 8,
                            textStyle: {
                                color: 'var(--body-color)'
                            },
                            itemStyle: {
                                borderColor: 'transparent'
                            }
                        },

                        // Add series
                        series: [{
                            name: 'Browsers',
                            type: 'pie',
                            radius: ['50%', '70%'],
                            center: ['50%', '57.5%'],
                            itemStyle: {
                                borderColor: 'var(--card-bg)'
                            },
                            label: {
                                color: 'var(--body-color)'
                            },
                            data: view_product

                        }]
                    });
                }


                //
                // Resize charts
                //

                // Resize function
                var triggerChartResize = function() {
                    pie_donut_element && pie_donut.resize();
                };

                // On sidebar width change
                var sidebarToggle = document.querySelectorAll('.sidebar-control');
                if (sidebarToggle) {
                    sidebarToggle.forEach(function(togglers) {
                        togglers.addEventListener('click', triggerChartResize);
                    });
                }

                // On window resize
                var resizeCharts;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeCharts);
                    resizeCharts = setTimeout(function() {
                        // triggerChartResize();
                    }, 200);
                });
            };


            //
            // Return objects assigned to module
            //

            return {
                init: function() {
                    _scatterPieDonutLightExample();
                }
            }
        }();


        // Initialize module
        // ------------------------------

        document.addEventListener('DOMContentLoaded', function() {
            EchartsPieDonutLight.init();
        });
    </script>
    <!--end view product-->
@endpush
