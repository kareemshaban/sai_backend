<?php if(auth()->check()): ?>

    <?php if($errors->any()): ?>



    <?php endif; ?>


    <script>
        function convertToSlug() {

            var market_name = document.getElementById('market_name_en').value;


            // put all text into a array to join by dash
            var strings = [market_name];
            // filter the empty value before join to ignore empty input
            var str = strings.filter(e => e.length > 0).join('-');

            //replace all special characters | symbols with a space
            str = str.replace(/[`~!@#$%^&*()_\-+=\[\]{};:'"\\|\/,.<>?\s]/g, ' ').toLowerCase();

            // trim spaces at start and end of string
            str = str.replace(/^\s+|\s+$/gm, '');

            // replace space with dash/hyphen
            str = str.replace(/\s+/g, '-');
            document.getElementById('slug').value = str;
            //return str;
        }
    </script>

    <script>
    (function() {
        var base_url = '<?php echo url('/'); ?>';
        $("#ads_list").select2({
            placeholder: '<?php echo e(trans('dashboard.ads')); ?>',
            allowClear: true,
            ajax: {
                url: base_url+'/admin/ads-list',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
    })();
    </script>

    <script>
    (function() {
        var base_url = '<?php echo url('/'); ?>';
        $("#cities_list").select2({
            placeholder: '<?php echo e(trans('dashboard.cities')); ?>',
            allowClear: true,
            ajax: {
                url: base_url+'/market/cities-list',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
    })();

    $("#cities_list").on("change",function()
    {
        $('.area-div').show();
        $('.area-label').show();
        var city_id = $(this).val();
        var base_url = '<?php echo url('/'); ?>';

        $("#areas_list").select2({
            placeholder: '<?php echo e(trans('dashboard.areas')); ?>',
            allowClear: true,
            ajax: {
                url: base_url+'/market/areas-list/'+city_id,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
    });
    </script>


    <script>
        (function() {
            var base_url = '<?php echo url('/'); ?>';
            $("#categories_select_list").select2({
                placeholder: '<?php echo e(trans('dashboard.categories')); ?>',
                allowClear: true,
                ajax: {
                    url: base_url+'/admin/market/category-list',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1
                        }
                    },
                    cache: true
                }
            });
        })();
    </script>

    <script>
        (function() {
             var base_url = '<?php echo url('/'); ?>';
            $("#room_list").select2({
                placeholder: '<?php echo e(trans('dashboard.rooms')); ?>',
                allowClear: true,
                ajax: {
                    url: base_url+'/admin/rooms-list',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1
                        }
                    },
                    cache: true
                }
            });
        })();
    </script>

      <script>
        (function() {
            var base_url = '<?php echo url('/'); ?>';
            $("#market_categories_select_list").select2({
                placeholder: '<?php echo e(trans('dashboard.subcategories')); ?>',
                allowClear: true,
                ajax: {
                    url: base_url+'/admin/market-category-list',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1
                        }
                    },
                    cache: true
                }
            });
        })();
    </script>

<script>
    (function() {
        var base_url = '<?php echo url('/'); ?>';
        $("#users_list").select2({
            placeholder: '<?php echo e(trans('dashboard.users')); ?>',
            allowClear: true,
            ajax: {
                url: base_url+'/admin/users-list',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
    })();
</script>


<script>
    (function() {
        var base_url = '<?php echo url('/'); ?>';
        $("#market_list").select2({
            placeholder: '<?php echo e(trans('dashboard.markets')); ?>',
            allowClear: true,
            ajax: {
                url: base_url+'/master/market-list',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
    })();
</script>


<script>
    (function() {
        var base_url = '<?php echo url('/'); ?>';
        $("#product_list").select2({
            placeholder: '<?php echo e(trans('dashboard.products')); ?>',
            allowClear: true,
            ajax: {
                url: base_url+'/admin/market/product-list',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
    })();
</script>


<script>
    (function() {
        var base_url = '<?php echo url('/'); ?>';
        $("#souck_list").select2({
            placeholder: '<?php echo e(trans('dashboard.soucks')); ?>',
            allowClear: true,
            ajax: {
                url: base_url+'/master/souck-list',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
    })();
</script>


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
                    type: 'error'
                }).show();
            }
    });


</script>



    <!--active sidebar a-->
    <script>

        $(document).ready(function() {
            $('a.dashboard-link').click(function(){

                $('a.dashboard-link').removeClass("active");
                window.localStorage.setItem("submenuid",null);
                $(this).addClass("active");
                localStorage.id = this.getAttribute('id');

            });
            var id = localStorage.id ;
            $('a[id="'+id+'"]').addClass('active');

        });




    </script>
    <!--/active sidebar a-->

    <script>
         $(document).ready(function() {

            $('li.nav-item-submenu').click(function(){

                 console.log(this.getAttribute('id'));
                 localStorage.setItem("submenuid",this.getAttribute('id'));

                // $('li > ul').css('style','block');
            });

            var id = localStorage.getItem("submenuid");
            $('li[id="'+id+'"]').addClass('nav-item-open');
            $('li[id="'+id+'"] > a').addClass('active');
            $('li[id="'+id+'"] > ul').show();
            // $('li[id="'+id+'"] > ul').css('style','block');
        });
    </script>


    <script>
        $(document).ready(function() {

            var isoEnglishCountries = [
                { id: 'AF', text: 'Afghanistan'},
                { id: 'AX', text: 'Åland Islands'},
                { id: 'AL', text: 'Albania'},
                { id: 'DZ', text: 'Algeria'},
                { id: 'AS', text: 'American Samoa'},
                { id: 'AD', text: 'Andorra'},
                { id: 'AO', text: 'Angola'},
                { id: 'AI', text: 'Anguilla'},
                { id: 'AG', text: 'Antigua and Barbuda'},
                { id: 'AR', text: 'Argentina'},
                { id: 'AM', text: 'Armenia'},
                { id: 'AW', text: 'Aruba'},
                { id: 'AC', text: 'Ascension Island'},
                { id: 'AU', text: 'Australia'},
                { id: 'AT', text: 'Austria'},
                { id: 'AZ', text: 'Azerbaijan'},
                { id: 'BS', text: 'Bahamas'},
                { id: 'BH', text: 'Bahrain'},
                { id: 'BD', text: 'Bangladesh'},
                { id: 'BB', text: 'Barbados'},
                { id: 'BY', text: 'Belarus'},
                { id: 'BE', text: 'Belgium'},
                { id: 'BZ', text: 'Belize'},
                { id: 'BJ', text: 'Benin'},
                { id: 'BM', text: 'Bermuda'},
                { id: 'BT', text: 'Bhutan'},
                { id: 'BO', text: 'Bolivia'},
                { id: 'BA', text: 'Bosnia and Herzegovina'},
                { id: 'BW', text: 'Botswana'},
                { id: 'BR', text: 'Brazil'},
                { id: 'IO', text: 'British Indian Ocean Territory'},
                { id: 'VG', text: 'British Virgin Islands'},
                { id: 'BN', text: 'Brunei'},
                { id: 'BG', text: 'Bulgaria'},
                { id: 'BF', text: 'Burkina Faso'},
                { id: 'BI', text: 'Burundi'},
                { id: 'KH', text: 'Cambodia'},
                { id: 'CM', text: 'Cameroon'},
                { id: 'CA', text: 'Canada'},
                { id: 'CV', text: 'Cape Verde'},
                { id: 'BQ', text: 'Caribbean Netherlands'},
                { id: 'KY', text: 'Cayman Islands'},
                { id: 'CF', text: 'Central African Republic'},
                { id: 'TD', text: 'Chad'},
                { id: 'CL', text: 'Chile'},
                { id: 'CN', text: 'China'},
                { id: 'CX', text: 'Christmas Island'},
                { id: 'CC', text: 'Cocos [Keeling] Islands'},
                { id: 'CO', text: 'Colombia'},
                { id: 'KM', text: 'Comoros'},
                { id: 'CD', text: 'Democratic Republic Congo'},
                { id: 'CG', text: 'Republic of Congo'},
                { id: 'CK', text: 'Cook Islands'},
                { id: 'CR', text: 'Costa Rica'},
                { id: 'CI', text: 'Côte d\'Ivoire'},
                { id: 'HR', text: 'Croatia'},
                { id: 'CU', text: 'Cuba'},
                { id: 'CW', text: 'Curaçao'},
                { id: 'CY', text: 'Cyprus'},
                { id: 'CZ', text: 'Czech Republic'},
                { id: 'DK', text: 'Denmark'},
                { id: 'DJ', text: 'Djibouti'},
                { id: 'DM', text: 'Dominica'},
                { id: 'DO', text: 'Dominican Republic'},
                { id: 'TL', text: 'East Timor'},
                { id: 'EC', text: 'Ecuador'},
                { id: 'EG', text: 'Egypt'},
                { id: 'SV', text: 'El Salvador'},
                { id: 'GQ', text: 'Equatorial Guinea'},
                { id: 'ER', text: 'Eritrea'},
                { id: 'EE', text: 'Estonia'},
                { id: 'ET', text: 'Ethiopia'},
                { id: 'FK', text: 'Falkland Islands [Islas Malvinas]'},
                { id: 'FO', text: 'Faroe Islands'},
                { id: 'FJ', text: 'Fiji'},
                { id: 'FI', text: 'Finland'},
                { id: 'FR', text: 'France'},
                { id: 'GF', text: 'French Guiana'},
                { id: 'PF', text: 'French Polynesia'},
                { id: 'GA', text: 'Gabon'},
                { id: 'GM', text: 'Gambia'},
                { id: 'GE', text: 'Georgia'},
                { id: 'DE', text: 'Germany'},
                { id: 'GH', text: 'Ghana'},
                { id: 'GI', text: 'Gibraltar'},
                { id: 'GR', text: 'Greece'},
                { id: 'GL', text: 'Greenland'},
                { id: 'GD', text: 'Grenada'},
                { id: 'GP', text: 'Guadeloupe'},
                { id: 'GU', text: 'Guam'},
                { id: 'GT', text: 'Guatemala'},
                { id: 'GG', text: 'Guernsey'},
                { id: 'GN', text: 'Guinea Conakry'},
                { id: 'GW', text: 'Guinea-Bissau'},
                { id: 'GY', text: 'Guyana'},
                { id: 'HT', text: 'Haiti'},
                { id: 'HM', text: 'Heard Island and McDonald Islands'},
                { id: 'HN', text: 'Honduras'},
                { id: 'HK', text: 'Hong Kong'},
                { id: 'HU', text: 'Hungary'},
                { id: 'IS', text: 'Iceland'},
                { id: 'IN', text: 'India'},
                { id: 'ID', text: 'Indonesia'},
                { id: 'IR', text: 'Iran'},
                { id: 'IQ', text: 'Iraq'},
                { id: 'IE', text: 'Ireland'},
                { id: 'IM', text: 'Isle of Man'},
                { id: 'IL', text: 'Israel'},
                { id: 'IT', text: 'Italy'},
                { id: 'JM', text: 'Jamaica'},
                { id: 'JP', text: 'Japan'},
                { id: 'JE', text: 'Jersey'},
                { id: 'JO', text: 'Jordan'},
                { id: 'KZ', text: 'Kazakhstan'},
                { id: 'KE', text: 'Kenya'},
                { id: 'KI', text: 'Kiribati'},
                { id: 'XK', text: 'Kosovo'},
                { id: 'KW', text: 'Kuwait'},
                { id: 'KG', text: 'Kyrgyzstan'},
                { id: 'LA', text: 'Laos'},
                { id: 'LV', text: 'Latvia'},
                { id: 'LB', text: 'Lebanon'},
                { id: 'LS', text: 'Lesotho'},
                { id: 'LR', text: 'Liberia'},
                { id: 'LY', text: 'Libya'},
                { id: 'LI', text: 'Liechtenstein'},
                { id: 'LT', text: 'Lithuania'},
                { id: 'LU', text: 'Luxembourg'},
                { id: 'MO', text: 'Macau'},
                { id: 'MK', text: 'Macedonia'},
                { id: 'MG', text: 'Madagascar'},
                { id: 'MW', text: 'Malawi'},
                { id: 'MY', text: 'Malaysia'},
                { id: 'MV', text: 'Maldives'},
                { id: 'ML', text: 'Mali'},
                { id: 'MT', text: 'Malta'},
                { id: 'MH', text: 'Marshall Islands'},
                { id: 'MQ', text: 'Martinique'},
                { id: 'MR', text: 'Mauritania'},
                { id: 'MU', text: 'Mauritius'},
                { id: 'YT', text: 'Mayotte'},
                { id: 'MX', text: 'Mexico'},
                { id: 'FM', text: 'Micronesia'},
                { id: 'MD', text: 'Moldova'},
                { id: 'MC', text: 'Monaco'},
                { id: 'MN', text: 'Mongolia'},
                { id: 'ME', text: 'Montenegro'},
                { id: 'MS', text: 'Montserrat'},
                { id: 'MA', text: 'Morocco'},
                { id: 'MZ', text: 'Mozambique'},
                { id: 'MM', text: 'Myanmar [Burma]'},
                { id: 'NA', text: 'Namibia'},
                { id: 'NR', text: 'Nauru'},
                { id: 'NP', text: 'Nepal'},
                { id: 'NL', text: 'Netherlands'},
                { id: 'NC', text: 'New Caledonia'},
                { id: 'NZ', text: 'New Zealand'},
                { id: 'NI', text: 'Nicaragua'},
                { id: 'NE', text: 'Niger'},
                { id: 'NG', text: 'Nigeria'},
                { id: 'NU', text: 'Niue'},
                { id: 'NF', text: 'Norfolk Island'},
                { id: 'KP', text: 'North Korea'},
                { id: 'MP', text: 'Northern Mariana Islands'},
                { id: 'NO', text: 'Norway'},
                { id: 'OM', text: 'Oman'},
                { id: 'PK', text: 'Pakistan'},
                { id: 'PW', text: 'Palau'},
                { id: 'PS', text: 'Palestinian Territories'},
                { id: 'PA', text: 'Panama'},
                { id: 'PG', text: 'Papua New Guinea'},
                { id: 'PY', text: 'Paraguay'},
                { id: 'PE', text: 'Peru'},
                { id: 'PH', text: 'Philippines'},
                { id: 'PL', text: 'Poland'},
                { id: 'PT', text: 'Portugal'},
                { id: 'PR', text: 'Puerto Rico'},
                { id: 'QA', text: 'Qatar'},
                { id: 'RE', text: 'Réunion'},
                { id: 'RO', text: 'Romania'},
                { id: 'RU', text: 'Russia'},
                { id: 'RW', text: 'Rwanda'},
                { id: 'BL', text: 'Saint Barthélemy'},
                { id: 'SH', text: 'Saint Helena'},
                { id: 'KN', text: 'St. Kitts'},
                { id: 'LC', text: 'St. Lucia'},
                { id: 'MF', text: 'Saint Martin'},
                { id: 'PM', text: 'Saint Pierre and Miquelon'},
                { id: 'VC', text: 'St. Vincent'},
                { id: 'WS', text: 'Samoa'},
                { id: 'SM', text: 'San Marino'},
                { id: 'ST', text: 'São Tomé and Príncipe'},
                { id: 'SA', text: 'Saudi Arabia'},
                { id: 'SN', text: 'Senegal'},
                { id: 'RS', text: 'Serbia'},
                { id: 'SC', text: 'Seychelles'},
                { id: 'SL', text: 'Sierra Leone'},
                { id: 'SG', text: 'Singapore'},
                { id: 'SX', text: 'Sint Maarten'},
                { id: 'SK', text: 'Slovakia'},
                { id: 'SI', text: 'Slovenia'},
                { id: 'SB', text: 'Solomon Islands'},
                { id: 'SO', text: 'Somalia'},
                { id: 'ZA', text: 'South Africa'},
                { id: 'GS', text: 'South Georgia and the South Sandwich Islands'},
                { id: 'KR', text: 'South Korea'},
                { id: 'SS', text: 'South Sudan'},
                { id: 'ES', text: 'Spain'},
                { id: 'LK', text: 'Sri Lanka'},
                { id: 'SD', text: 'Sudan'},
                { id: 'SR', text: 'Suriname'},
                { id: 'SJ', text: 'Svalbard and Jan Mayen'},
                { id: 'SZ', text: 'Eswatini'},
                { id: 'SE', text: 'Sweden'},
                { id: 'CH', text: 'Switzerland'},
                { id: 'SY', text: 'Syria'},
                { id: 'TW', text: 'Taiwan'},
                { id: 'TJ', text: 'Tajikistan'},
                { id: 'TZ', text: 'Tanzania'},
                { id: 'TH', text: 'Thailand'},
                { id: 'TG', text: 'Togo'},
                { id: 'TK', text: 'Tokelau'},
                { id: 'TO', text: 'Tonga'},
                { id: 'TT', text: 'Trinidad/Tobago'},
                { id: 'TN', text: 'Tunisia'},
                { id: 'TR', text: 'Turkey'},
                { id: 'TM', text: 'Turkmenistan'},
                { id: 'TC', text: 'Turks and Caicos Islands'},
                { id: 'TV', text: 'Tuvalu'},
                { id: 'VI', text: 'U.S. Virgin Islands'},
                { id: 'UG', text: 'Uganda'},
                { id: 'UA', text: 'Ukraine'},
                { id: 'AE', text: 'United Arab Emirates'},
                { id: 'GB', text: 'United Kingdom'},
                { id: 'US', text: 'United States'},
                { id: 'UY', text: 'Uruguay'},
                { id: 'UZ', text: 'Uzbekistan'},
                { id: 'VU', text: 'Vanuatu'},
                { id: 'VA', text: 'Vatican City'},
                { id: 'VE', text: 'Venezuela'},
                { id: 'VN', text: 'Vietnam'},
                { id: 'WF', text: 'Wallis and Futuna'},
                { id: 'WW', text: 'Worldwide'},
                { id: 'EH', text: 'Western Sahara'},
                { id: 'YE', text: 'Yemen'},
                { id: 'ZM', text: 'Zambia'},
                { id: 'ZW', text: 'Zimbabwe'},
            ];

            var isoArabicCountries = [
                { id: 'AF', text: 'أفغانستان'},
                { id: 'AX', text: 'جزر أولاند'},
                { id: 'AL', text: 'ألبانيا'},
                { id: 'DZ', text: 'الجزائر'},
                { id: 'AS', text: 'ساموا الأمريكية'},
                { id: 'AD', text: 'أندورا'},
                { id: 'AO', text: 'أنغولا'},
                { id: 'AI', text: 'أنغويلا'},
                { id: 'AG', text: 'أنتيغوا وبربودا'},
                { id: 'AR', text: 'الأرجنتين'},
                { id: 'AM', text: 'أرمينيا'},
                { id: 'AW', text: 'أروبا'},
                { id: 'AC', text: 'جزيرة أسنسيون'},
                { id: 'AT', text: 'أستراليا'},
                { id: 'AU', text: 'النمسا'},
                { id: 'AZ', text: 'أذربيجان'},
                { id: 'BS', text: 'باهاماس'},
                { id: 'BH', text: 'البحرين'},
                { id: 'BD', text: 'بنغلاديش'},
                { id: 'BB', text: 'بربادوس'},
                { id: 'BY', text: 'بيلاروسيا'},
                { id: 'BE', text: 'بلجيكا'},
                { id: 'BZ', text: 'بليز'},
                { id: 'BJ', text: 'بنين'},
                { id: 'BM', text: 'برمودا'},
                { id: 'BT', text: 'بوتان'},
                { id: 'BO', text: 'بوليفيا'},
                { id: 'BA', text: 'البوسنة والهرسك'},
                { id: 'BW', text: 'بوتسوانا'},
                { id: 'BR', text: 'البرازيل'},
                { id: 'IO', text: 'إقليم المحيط الهندي البريطاني'},
                { id: 'VG', text: 'جزر العذراء البريطانية'},
                { id: 'BN', text: 'بروناي'},
                { id: 'BG', text: 'بلغاريا'},
                { id: 'BF', text: 'بوركينا فاسو'},
                { id: 'BI', text: 'بوروندي'},
                { id: 'KH', text: 'كابو فيردي'},
                { id: 'CM', text: 'كمبوديا'},
                { id: 'CA', text: 'الكاميرون'},
                { id: 'CV', text: 'كندا'},
                { id: 'BQ', text: 'الجزر الكاريبية الهولندية'},
                { id: 'KY', text: 'جزر كايمان'},
                { id: 'CF', text: 'جمهورية أفريقيا الوسطى'},
                { id: 'TD', text: 'تشاد'},
                { id: 'CL', text: 'تشيلي'},
                { id: 'CN', text: 'الصين'},
                { id: 'CX', text: 'جزيرة الكريسماس'},
                { id: 'CC', text: 'جزر كوكوس'},
                { id: 'CO', text: 'كولومبيا'},
                { id: 'KM', text: 'جزر القمر'},
                { id: 'CD', text: 'جمهورية الكونغو الديمقراطية'},
                { id: 'CG', text: 'جمهورية الكونغو'},
                { id: 'CK', text: 'جزر كوك'},
                { id: 'CR', text: 'كوستاريكا'},
                { id: 'CI', text: 'ساحل العاج'},
                { id: 'HR', text: 'كرواتيا'},
                { id: 'CU', text: 'كوبا'},
                { id: 'CW', text: 'كوراساو'},
                { id: 'CY', text: 'قبرص'},
                { id: 'CZ', text: 'التشيك'},
                { id: 'DK', text: 'الدنمارك'},
                { id: 'DJ', text: 'جيبوتي'},
                { id: 'DM', text: 'دومينيكا'},
                { id: 'DO', text: 'جمهورية الدومينيكان'},
                { id: 'TL', text: 'جمهورية الكونغو الديمقراطية'},
                { id: 'EC', text: 'الاكوادور'},
                { id: 'EG', text: 'مصر'},
                { id: 'SV', text: 'السلفادور'},
                { id: 'GQ', text: 'غينيا الاستوائية'},
                { id: 'ER', text: 'إريتريا'},
                { id: 'EE', text: 'إستونيا'},
                { id: 'ET', text: 'إثيوبيا'},
                { id: 'FK', text: 'جزر فوكلاند'},
                { id: 'FO', text: 'جزر فارو'},
                { id: 'FJ', text: 'فيجي'},
                { id: 'FI', text: 'فنلندا'},
                { id: 'FR', text: 'فرنسا'},
                { id: 'GF', text: 'غويانا الفرنسية'},
                { id: 'PF', text: 'بولينزيا الفرنسية'},
                { id: 'GA', text: 'الجابون'},
                { id: 'GM', text: 'غامبيا'},
                { id: 'GE', text: 'جورجيا'},
                { id: 'DE', text: 'ألمانيا'},
                { id: 'GH', text: 'غانا'},
                { id: 'GI', text: 'جبل طارق'},
                { id: 'GR', text: 'اليونان'},
                { id: 'GL', text: 'جرينلاند'},
                { id: 'GD', text: 'غرينادا'},
                { id: 'GP', text: 'غوادلوب'},
                { id: 'GU', text: 'غوام'},
                { id: 'GT', text: 'غواتيمالا'},
                { id: 'GG', text: 'غيرنزي'},
                { id: 'GN', text: 'غينيا'},
                { id: 'GW', text: 'غينيا بيساو'},
                { id: 'GY', text: 'غيانا'},
                { id: 'HT', text: 'هايتي'},
                { id: 'HM', text: 'جزيرة هيرد وجزر ماكدونالد'},
                { id: 'HN', text: 'هندوراس'},
                { id: 'HK', text: 'هونج كونج'},
                { id: 'HU', text: 'هنجاريا'},
                { id: 'IS', text: 'آيسلندا'},
                { id: 'IN', text: 'الهند'},
                { id: 'ID', text: 'أندونيسيا'},
                { id: 'IR', text: 'إيران'},
                { id: 'IQ', text: 'العراق'},
                { id: 'IE', text: 'أيرلندا'},
                { id: 'IM', text: 'جزيرة مان'},
                { id: 'IL', text: 'إسرائيل'},
                { id: 'IT', text: 'إيطاليا'},
                { id: 'JM', text: 'جامايكا'},
                { id: 'JP', text: 'اليابان'},
                { id: 'JE', text: 'جيرسي'},
                { id: 'JO', text: 'الأردن'},
                { id: 'KZ', text: 'كازاخستان'},
                { id: 'KE', text: 'كينيا'},
                { id: 'KI', text: 'كيريباتي'},
                { id: 'XK', text: 'كوسوفو'},
                { id: 'KW', text: 'الكويت'},
                { id: 'KG', text: 'قيرغيزستان'},
                { id: 'LA', text: 'لاوس'},
                { id: 'LV', text: 'لاتفيا'},
                { id: 'LB', text: 'لبنان'},
                { id: 'LS', text: 'ليسوتو'},
                { id: 'LR', text: 'ليبيريا'},
                { id: 'LY', text: 'ليبيا'},
                { id: 'LI', text: 'ليختنشتاين'},
                { id: 'LT', text: 'ليتوانيا'},
                { id: 'LU', text: 'لوكسمبورغ'},
                { id: 'MO', text: 'ماكاو'},
                { id: 'MK', text: 'مقدونيا'},
                { id: 'MG', text: 'مدغشقر'},
                { id: 'MW', text: 'مالاوي'},
                { id: 'MY', text: 'ماليزيا'},
                { id: 'MV', text: 'المالديف'},
                { id: 'ML', text: 'مالي'},
                { id: 'MT', text: 'مالطا'},
                { id: 'MH', text: 'جزر مارشال'},
                { id: 'MQ', text: 'مارتينيك'},
                { id: 'MR', text: 'موريتانيا'},
                { id: 'MU', text: 'موريشيوس'},
                { id: 'YT', text: 'مايوت'},
                { id: 'MX', text: 'المكسيك'},
                { id: 'FM', text: 'ولايات ميكرونيسيا المتحدة'},
                { id: 'MD', text: 'مولدوفا'},
                { id: 'MC', text: 'موناكو'},
                { id: 'MN', text: 'منغوليا'},
                { id: 'ME', text: 'مونتينيغرو'},
                { id: 'MS', text: 'مونتسرات'},
                { id: 'MA', text: 'المغرب'},
                { id: 'MZ', text: 'موزمبيق'},
                { id: 'MM', text: 'ميانمار'},
                { id: 'NA', text: 'ناميبيا'},
                { id: 'NR', text: 'ناورو'},
                { id: 'NP', text: 'نيبال'},
                { id: 'NL', text: 'هولندا'},
                { id: 'NC', text: 'كاليدونيا الجديدة'},
                { id: 'NZ', text: 'نيوزيلندا'},
                { id: 'NI', text: 'نيكاراغوا'},
                { id: 'NE', text: 'النيجر'},
                { id: 'NG', text: 'نيجيريا'},
                { id: 'NU', text: 'نييوي'},
                { id: 'NF', text: 'جزيرة نورفولك'},
                { id: 'KP', text: 'كوريا الشمالية'},
                { id: 'MP', text: 'جزر ماريانا الشمالية'},
                { id: 'NO', text: 'النرويج'},
                { id: 'OM', text: 'سلطنة عمان'},
                { id: 'PK', text: 'باكستان'},
                { id: 'PW', text: 'بالاو'},
                { id: 'PS', text: 'فلسطين'},
                { id: 'PA', text: 'بنما'},
                { id: 'PG', text: 'بابوا غينيا الجديدة'},
                { id: 'PY', text: 'باراغواي'},
                { id: 'PE', text: 'بيرو'},
                { id: 'PH', text: 'الفلبين'},
                { id: 'PL', text: 'بولندا'},
                { id: 'PT', text: 'البرتغال'},
                { id: 'PR', text: 'بورتوريكو'},
                { id: 'QA', text: 'قطر'},
                { id: 'RE', text: 'ريونيون'},
                { id: 'RO', text: 'رومانيا'},
                { id: 'RU', text: 'روسيا'},
                { id: 'RW', text: 'رواندا'},
                { id: 'BL', text: 'سان بارتيلمي'},
                { id: 'SH', text: 'سانت هيلينا'},
                { id: 'KN', text: 'سانت كيتس ونيفيس'},
                { id: 'LC', text: 'سانت لوسيا'},
                { id: 'MF', text: 'سانت مارتن'},
                { id: 'PM', text: 'سان بيير وميكلون'},
                { id: 'VC', text: 'سانت فينسنت والغرينادين'},
                { id: 'WS', text: 'ساموا'},
                { id: 'SM', text: 'سان مارينو'},
                { id: 'ST', text: 'ساو تومي وبرينسيب'},
                { id: 'SA', text: 'السعودية'},
                { id: 'SN', text: 'السنغال'},
                { id: 'RS', text: 'صربيا'},
                { id: 'SC', text: 'سيشل'},
                { id: 'SL', text: 'سيراليون'},
                { id: 'SG', text: 'سنغافورة'},
                { id: 'SX', text: 'سانت مارتن'},
                { id: 'SK', text: 'سلوفاكيا'},
                { id: 'SI', text: 'سلوفينيا'},
                { id: 'SB', text: 'جزر سليمان'},
                { id: 'SO', text: 'الصومال'},
                { id: 'ZA', text: 'جنوب أفريقيا'},
                { id: 'GS', text: 'جورجيا الجنوبية وجزر ساندويتش الجنوبية'},
                { id: 'KR', text: 'كوريا الجنوبية'},
                { id: 'SS', text: 'جنوب السودان'},
                { id: 'ES', text: 'إسبانيا'},
                { id: 'LK', text: 'سريلانكا'},
                { id: 'SD', text: 'السودان'},
                { id: 'SR', text: 'سورينام'},
                { id: 'SJ', text: 'سفالبارد ويان ماين'},
                { id: 'SZ', text: 'إسواتيني'},
                { id: 'SE', text: 'السويد'},
                { id: 'CH', text: 'سويسرا'},
                { id: 'SY', text: 'سوريا'},
                { id: 'TW', text: 'تايوان'},
                { id: 'TJ', text: 'طاجيكستان'},
                { id: 'TZ', text: 'تنزانيا'},
                { id: 'TH', text: 'تايلاند'},
                { id: 'TG', text: 'توجو'},
                { id: 'TK', text: 'توكيلاو'},
                { id: 'TO', text: 'تونغا'},
                { id: 'TT', text: 'ترينيداد وتوباغو'},
                { id: 'TN', text: 'تونس'},
                { id: 'TR', text: 'تركيا'},
                { id: 'TM', text: 'تركمانستان'},
                { id: 'TC', text: 'جزر توركس وكايكوس'},
                { id: 'TV', text: 'توفالو'},
                { id: 'VI', text: 'جزر العذراء الأمريكية'},
                { id: 'UG', text: 'أوغندا'},
                { id: 'UA', text: 'أوكرانيا'},
                { id: 'AE', text: 'الإمارات العربية المتحدة'},
                { id: 'GB', text: 'المملكة المتحدة'},
                { id: 'US', text: 'الولايات المتحدة الأمريكية'},
                { id: 'UY', text: 'أوروغواي'},
                { id: 'UZ', text: 'أوزبكستان'},
                { id: 'VU', text: 'فانواتو'},
                { id: 'VA', text: 'مدينة الفاتيكان'},
                { id: 'VE', text: 'فنزويلا'},
                { id: 'VN', text: 'فيتنام'},
                { id: 'WF', text: 'واليس وفوتونا'},
                { id: 'WW', text: 'في جميع أنحاء العالم'},
                { id: 'EH', text: 'الصحراء الغربية'},
                { id: 'YE', text: 'اليمن'},
                { id: 'ZM', text: 'زامبيا'},
                { id: 'ZW', text: 'زيمبابوي'},
            ];

            function formatCountry (country) {
                if (!country.id) { return country.text; }
                var $country = $(
                    '<span class="flag-icon flag-icon-'+ country.id.toLowerCase() +' flag-icon-squared"></span>' +
                    '<span class="flag-text">'+ country.text+"</span>"
                );
                return $country;
            };

            //Assuming you have a select element with name country
            // e.g. <select name="name"></select>

            $("[name='nationality']").select2({
                placeholder: "Select a country",
                templateResult: formatCountry,
                data: $('#lang').val() == "en" ? isoEnglishCountries : isoArabicCountries,
            });

            $("[name='nationality']").val("QA").trigger("change");
        });

     </script>

    <script>
    // Your web app's Firebase configuration\

    var firebaseConfig = {
        apiKey: "AIzaSyBTdAnQU4sp78Tj5WstE4CrB4jLfamOnlQ",
        authDomain: "fabric-app-c9460.firebaseapp.com",
        projectId: "fabric-app-c9460",
        storageBucket: "fabric-app-c9460.appspot.com",
        messagingSenderId: "44299636969",
        appId: "1:44299636969:web:3a7904afa9083fb62f6078",
        measurementId: "G-0VLS95HYDT"
    };

    // Initialize Firebase
    firebase.initializeApp(firebaseConfig);

    const messaging = firebase.messaging();
    var base_url = '<?php echo url('/'); ?>';

    function initFirebaseMessagingRegistration() {
        messaging.requestPermission().then(function () {
            return messaging.getToken()
        }).then(function(token) {

            $.ajax({
                url: base_url+"/master/admin/update-fcm",
                type: 'PATCH',
                data: {
                    "_token": "<?php echo e(csrf_token()); ?>",
                    token
                },
                dataType: 'JSON',
                success: function (response) {
                    console.log('Token stored.');
                },
                error: function (error) {
                    console.log(error);
                },
            });

        }).catch(function (err) {
            console.log(`Token Error :: ${err}`);
        });
    }

    initFirebaseMessagingRegistration();

    messaging.onMessage(function({notification:{body,title}}){

            $.ajax({
                type:'GET',
                url: base_url+'/master/admin/get-notification',
                success: function (data) {

                    document.getElementById("master-counter").innerHTML = data['count'];
                },
            });

            new Notification(title, {body});

        //add
    });




</script>

<script>
    $(document).ready(function(){
            var base_url = '<?php echo url('/'); ?>';
            $.ajax({
                type:'GET',
                url: base_url+'/master/admin/get-notification',
                success: function (data) {

                    document.getElementById("master-counter").innerHTML = data['count'];
                },
            });

    });
</script>
<?php else: ?>

<?php endif; ?>

<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\layout\scripts.blade.php ENDPATH**/ ?>