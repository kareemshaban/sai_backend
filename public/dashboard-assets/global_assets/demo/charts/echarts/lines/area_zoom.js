/* ------------------------------------------------------------------------------
 *
 *  # Echarts - Area chart with zoom example
 *
 *  Demo JS code for area chart with zoom option [light theme]
 *
 * ---------------------------------------------------------------------------- */


// Setup module
// ------------------------------

var EchartsAreaZoomLight = function() {

      
    //
    // Setup module components
    //

    // Area chart with zoom
    var _areaZoomLightExample = function() {



        // $.ajax({
        //     url: "/admin/area_zoom",
        //     type: 'GET',
        //     dataType: 'json', // added data type
        //     success: function(res) {
                
        //         console.log(res["date"],res["data"]);
        //         Ads_Date = JSON.parse(res["date"]);
        //         Ads_Data = JSON.parse(res["data"]);
                
        //         console.log(JSON.parse($('#advertisments_date').val()));
        //         console.log(JSON.parse($('#advertisments_line_data').val()));
        //     }
        // });
        
        var  Ads_Date = JSON.parse($('#advertisments_date').val());
        var Ads_Data = JSON.parse($('#advertisments_line_data').val());
        // console.log(Ads_Date);
        // console.log(Ads_Data);

        if (typeof echarts == 'undefined') {
            console.warn('Warning - echarts.min.js is not loaded.');
            return;
        }

        // Define element
        var area_zoom_element = document.getElementById('area_zoom');


        //
        // Charts configuration
        //

        if (area_zoom_element) {

            // Initialize chart
            var area_zoom = echarts.init(area_zoom_element, null, { renderer: 'svg' });


            //
            // Chart config
            //

            // Options
            area_zoom.setOption({

                // Define colors
                color: ['#fb84009e','#26A69A','#ffb980','#d87a80'],

                // Global text styles
                textStyle: {
                    fontFamily: 'var(--body-font-family)',
                    color: 'var(--body-color)',
                    fontSize: 14,
                    lineHeight: 22,
                    textBorderColor: 'transparent'
                },

                // Chart animation duration
                animationDuration: 750,

                // Setup grid
                grid: {
                    left: 0,
                    right: 40,
                    top: 35,
                    bottom: 60,
                    containLabel: true
                },

                // Add legend
                legend: {
                    data: ['ads count'],
                    itemHeight: 8,
                    itemGap: 30,
                    textStyle: {
                        color: 'var(--body-color)'
                    }
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    className: 'shadow-sm rounded',
                    backgroundColor: 'var(--white)',
                    borderColor: 'var(--gray-400)',
                    padding: 15,
                    textStyle: {
                        color: '#000'
                    }
                },

                // Horizontal axis
                xAxis: [{
                    type: 'category',
                    boundaryGap: false,
                    axisLabel: {
                        color: 'rgba(var(--body-color-rgb), .65)'
                    },
                    axisLine: {
                        lineStyle: {
                            color: 'var(--gray-500)'
                        }
                    },
                    splitLine: {
                        show: true,
                        lineStyle: {
                            color: 'var(--gray-300)'
                        }
                    },
                    data: Ads_Date
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value',
                    axisLabel: {
                        formatter: '{value} ',
                        color: 'rgba(var(--body-color-rgb), .65)'
                    },
                    axisLine: {
                        show: true,
                        lineStyle: {
                            color: 'var(--gray-500)'
                        }
                    },
                    splitLine: {
                        lineStyle: {
                            color: 'var(--gray-300)'
                        }
                    },
                    splitArea: {
                        show: true,
                        areaStyle: {
                            color: ['rgba(var(--white-rgb), .01)', 'rgba(var(--black-rgb), .01)']
                        }
                    }
                }],

                // Axis pointer
                axisPointer: [{
                    lineStyle: {
                        color: 'var(--gray-600)'
                    }
                }],

                // Zoom control
                dataZoom: [
                    {
                        type: 'inside',
                        start: 30,
                        end: 70
                    },
                    {
                        show: true,
                        type: 'slider',
                        start: 30,
                        end: 70,
                        height: 40,
                        bottom: 10,
                        borderColor: 'var(--gray-400)',
                        fillerColor: '#fb840057',
                        textStyle: {
                            color: 'var(--body-color)'
                        },
                        handleStyle: {
                            color: '#fb84009e',
                            borderColor: 'rgba(0,0,0,0.25)'
                        },
                        moveHandleStyle: {
                            color: '#fb84009e',
                            borderColor: 'rgba(0,0,0,0.25)'
                        },
                        dataBackground: {
                            lineStyle: {
                                color: 'var(--gray-500)'
                            },
                            areaStyle: {
                                color: 'var(--gray-500)',
                                opacity: 0.1
                            }
                        }
                    }
                ],

                // Add series
                series: [
                    {
                        name: 'ads count',
                        type: 'line',
                        smooth: true,
                        symbol: 'circle',
                        symbolSize: 8,
                        areaStyle: {
                            normal: {
                                opacity: 0.25
                            }
                        },
                        data: Ads_Data
                    },
                ]
            });
        }


        //
        // Resize charts
        //

        // Resize function
        var triggerChartResize = function() {
            area_zoom_element && area_zoom.resize();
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
            resizeCharts = setTimeout(function () {
                triggerChartResize();
            }, 200);
        });
    };


    //
    // Return objects assigned to module
    //

    return {
        init: function() {
            _areaZoomLightExample();
        }
    }
}();


// Initialize module
// ------------------------------

document.addEventListener('DOMContentLoaded', function() {
    EchartsAreaZoomLight.init();
});
