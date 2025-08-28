<?php $__env->startSection('content'); ?>
    <style>
        .element_active {

            width: 100% !important;

        }

        .icon_image {
            width: 35px;
            height: 35px;
            object-fit: contain;
        }

        .element_btn {
            padding: 5% 5% !important;
        }

        .statics_orders {
            margin-top: 16%;
        }

        #statics_2 {
            margin-top: -3% !important;
        }

        #statics_3 {
            margin-top: -3% !important;
        }

        .element {
            list-style: none;
        }

        @media only screen and (min-width: 1400px) {
            #statics_3 {
                margin-top: -2.5% !important;
            }

            #statics_2 {
                margin-top: -2% !important;
            }

            .statics_orders {
                margin-top: 10%;
            }
        }
    </style>
    <div class="page_title">

        <h2 style="color:black">
            <?php echo e(__('market.hello')); ?>

            <?php if(Auth::user()->name): ?>
                <?php echo e(Auth::user()->name); ?>

            <?php else: ?>
                <?php echo e(Auth::user()->email); ?>

            <?php endif; ?>
        </h2>

        <h5 style="color:rgb(131, 124, 124)">
            <?php echo e(__('market.dashboard description')); ?>

        </h5>
    </div>

    

    
    <div class="row">
        
        <div class="col-lg-8">

            
            <div class="card">
                
                <div class="card-body">
                    

                    <!-- Simple statistics -->
                    <div class="row">
                        <div onclick="location.href='<?php echo e(route('dashboard_market.products.index', $slug)); ?>'"
                            class="col-sm-6 col-xl-4">
                            <div class="card card-body bg-primary text-white has-bg-image statics_card "
                                style="background-color: var(--primary-color) !important;">
                                <div class="media">
                                    <div class="media-body">
                                        <h3 class="mb-0"><?php echo e($count_product); ?></h3>
                                        <span class="text-uppercase font-size-xs"><?php echo e(__('market.total_products')); ?></span>
                                    </div>

                                    <div class="ml-3 align-self-center">
                                        <i class="icon-dropbox  icon-3x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4">
                            <div class="card card-body bg-danger text-white has-bg-image statics_card"
                                style="background-color: var(--primary-color) !important;">
                                <div class="media">
                                    <div class="media-body">
                                        <h3 class="mb-0"><?php echo e($count_order); ?></h3>
                                        <span class="text-uppercase font-size-xs"><?php echo e(__('market.total_orders')); ?></span>
                                    </div>

                                    <div class="ml-3 align-self-center">
                                        <i class="icon-cart5  icon-3x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4">
                            <div class="card card-body bg-purple text-white has-bg-image statics_card"
                                style="background-color: var(--primary-color) !important;">
                                <div class="media">


                                    <div class="media-body">
                                        <h3 class="mb-0"><?php echo e($count_customer); ?></h3>
                                        <span class="text-uppercase font-size-xs"><?php echo e(__('market.customers')); ?></span>
                                    </div>

                                    <div class="ml-3 align-self-center">
                                        <i class="icon-users  icon-3x opacity-75"></i>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>

                    
                    <div class="row">
                        <div class="col-sm-6 col-xl-4">
                            <div class="card card-body bg-success text-white has-bg-image statics_card"
                                style="background-color: var(--primary-color) !important;">
                                <div class="media">
                                    <div class="media-body">
                                        <h3 class="mb-0"><?php echo e($count_sales); ?></h3>
                                        <span class="text-uppercase font-size-xs"><?php echo e(__('market.total_sales')); ?></span>
                                    </div>

                                    <div class="ml-3 align-self-center">
                                        <i class="icon-coins  icon-3x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4">
                            <div class="card card-body bg-teal text-white has-bg-image statics_card"
                                style="background-color: var(--primary-color) !important;">
                                <div class="media">
                                    <div class="media-body">
                                        <h3 class="mb-0"><?php echo e($count_section); ?></h3>
                                        <span class="text-uppercase font-size-xs"><?php echo e(__('market.total_sections')); ?></span>
                                    </div>

                                    <div class="ml-3 align-self-center">
                                        <i class="icon-bag icon-3x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-6 col-xl-4">
                            <div class="card card-body bg-indigo text-white has-bg-image statics_card"
                                style="background-color: var(--primary-color) !important;">
                                <div class="media">


                                    <div class="media-body ">
                                        <h3 class="mb-0"><?php echo e($count_visitors); ?></h3>
                                        <span class=" font-size-xs"><?php echo e(__('market.total_visits')); ?></span>
                                    </div>

                                    <div class="ml-3 align-self-center">
                                        <i class="icon-eye  icon-3x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- /content area -->



                        
                    </div>
                    
                </div>
                

            </div>

            <div class="row" style="margin-top:5%">

                <!-- content -->
                <div class="col-lg-12">
                    <!-- content -->
                    
                    <!-- Basic columns -->


                    <div id="statics_2" class=" card animated zoomInUp" style="">


                        <div class="card-header">
                            <h5 class="card-title title"><?php echo e(__('market.statistics')); ?></h5>
                        </div>

                        <div class="card-body">
                            <div class="chart-container">
                                <div class="chart has-fixed-height" id="columns_basic"></div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>
        

        
        <div class="col-lg-4">

            
            <div class="statics_today">
                <!-- stert card -->
                <div class="card" style="min-height:300px">
                    <!-- start card body -->
                    <div class="card-body text-center card_statics_today">
                        <img src=<?php echo e(asset('images/sales2.gif')); ?> class="image_statics_today" />
                        <h6 class="primary_title_slider"><?php echo e(__('market.sales_today')); ?></h6>
                        <h6 class="primary_title_slider"><?php echo e($sales_today); ?> <?php echo e(__('market.unit')); ?></h6>

                    </div>
                    <!-- end card body -->
                </div>



                <div class="card statics_orders" style="background-color: var(--active-color); ">
                    <!-- start card body -->
                    <div class="card-body text-center card_statics_today">
                        <h6>
                            <i class="icon-cart icon-market"></i>
                            <?php echo e(__('market.count orders today')); ?> <?php echo e($order_today); ?>


                        </h6>

                    </div>
                    <!-- end card body -->
                    <!-- end card -->




                    <!-- start card body -->
                    <div class="card-body text-center card_statics_today">
                        <h6>
                            <i class="icon-box icon-market"></i>
                            <?php echo e(__('market.count products today')); ?> <?php echo e($product_today); ?>


                        </h6>

                    </div>





                    <div class="card-body text-center card_statics_today">
                        <h6>
                            <i class="icon-user-plus icon-market"></i>
                            <?php echo e(__('market.count customers today')); ?> <?php echo e($customers_today); ?>


                        </h6>

                    </div>

                    <!-- start card body -->
                    <div class="card-body text-center card_statics_today">
                        <h6>
                            <i class="icon-user-plus icon-market"></i>
                            <?php echo e(__('market.finshed_orders')); ?> <?php echo e($count_delivered_orders); ?>


                        </h6>

                    </div>




                    <!-- end card body -->
                </div>
                <!-- end card -->
            </div>
            
        </div>
        
    </div>
    

    


    <!-- section -->
    <!-- Basic columns -->












    
    <!--end order-->


    <!-- end content -->

    </div>
    <div class="card">
        <div class="card-body">
            <h6 class="title"><?php echo e(__('market.products')); ?></h6>
            <table class="table datatable-button-html5-basic">
                <thead>
                    <tr>
                        <th><?php echo e(__('dashboard.id')); ?></th>
                        <th><?php echo e(__('dashboard.name')); ?></th>

                        <th><?php echo e(__('market.category')); ?></th>
                        <th><?php echo e(__('market.count_sold')); ?></th>
                        <th><?php echo e(__('market.view')); ?></th>
                        <th><?php echo e(__('market.order')); ?></th>
                        <th><?php echo e(__('market.created_at')); ?></th>


                    </tr>
                </thead>
                <tbody>

                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($product->id); ?></td>
                            <td><?php echo e($product->name); ?></td>

                            <td><?php echo e($product->category->name); ?></td>
                            <td><?php echo e($product->count_sold); ?></td>
                            <td><?php echo e($product->count_view); ?></td>
                            <td><?php echo e($product->order_products->count()); ?></td>
                            <td><?php echo e($product->created_at); ?></td>

                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>
        </div>
    </div>


    <!--statics city-->
    <div id="statics_2" class=" card animated zoomInUp" style="">


        <div class="card-header">
            <h5 class="card-title title"><?php echo e(__('market.statistics orders citties')); ?></h5>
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
    </div>
<?php $__env->stopSection(); ?>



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

            var product_word = <?php echo e(\Illuminate\Support\Js::from(__('market.products'))); ?>;
            var order_word = <?php echo e(\Illuminate\Support\Js::from(__('market.orders'))); ?>;
            var sold_product_word = <?php echo e(\Illuminate\Support\Js::from(__('market.sold_products'))); ?>;
            var deliverd_order = <?php echo e(\Illuminate\Support\Js::from($chart_orders_delivered)); ?>;

            var order = <?php echo e(\Illuminate\Support\Js::from($chart_orders_year)); ?>;
            var product = <?php echo e(\Illuminate\Support\Js::from($chart_products_year)); ?>;;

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
                    triggerChartResize();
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

            var city_word = <?php echo e(\Illuminate\Support\Js::from(__('market.orders'))); ?>;
            var citties = <?php echo e(\Illuminate\Support\Js::from($city_chart)); ?>;
            var order_cities = <?php echo e(\Illuminate\Support\Js::from($city_order_chart)); ?>;;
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
                    triggerChartResize();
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

    var product_word = <?php echo e(\Illuminate\Support\Js::from(__('market.products'))); ?>;
    var sold_products = <?php echo e(\Illuminate\Support\Js::from($product_sold_pie)); ?>;
    var sold_product_names = <?php echo e(\Illuminate\Support\Js::from($product_sold_pie_names)); ?>;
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
                    triggerChartResize();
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
    var product_word = <?php echo e(\Illuminate\Support\Js::from(__('market.products'))); ?>;
    var view_product = <?php echo e(\Illuminate\Support\Js::from($product_view_pie)); ?>;
    var view_product_names = <?php echo e(\Illuminate\Support\Js::from($product_view_pie_names)); ?>;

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
                    triggerChartResize();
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

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\statistics\index.blade.php ENDPATH**/ ?>