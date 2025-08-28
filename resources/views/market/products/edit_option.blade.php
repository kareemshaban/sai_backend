@extends('market.layout.app')
@section('content')
    <style>
        .input_width {
            width: 214% !important;
        }

        .table_options {
            font-size: 12px !important;
        }
    </style>
    <!-- dashboard header -->
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    {{ $page_name }}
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
                    <a href="" class="breadcrumb-item"><i class="ph-house"></i></a>
                    <a href="{{ route('admin.market.home') }}"
                        class="breadcrumb-item">{{ trans('market.home') }}</a>

                    <a href="{{ route('admin.market.product.all') }}"
                        class="breadcrumb-item">{{ trans('market.products') }}</a>


                    <a href="{{ route('admin.market.product.edit',["id"=>$product->id]) }}"
                        class="breadcrumb-item">{{ $product->name }}</a>

                    <span class="breadcrumb-item active-page">{{ $page_name }}</span>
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
    <!-- /dashboard header -->

    {!! Form::open([
        'route' => ['admin.market.option.update', ['id' => $option->id]],
        'method' => 'PUT',
        'files' => true,
    ]) !!}

    <div class="content row">



        <div class="col-lg-9">

            <input type="hidden" name="market_slug" value="{{ $market->slug }}" id="market_slug">


            <div class="card">
                <div class="card-body">
                    <div class="card-header">
                        <h5 class="card-title title"> {{ __('market.update') }} {{ __('market.option') }}
                            {{ $option->option }}</h5>
                    </div>


                    <div class="row">
                        {{-- options --}}
                        <div class="col-lg-3">

                            <div class="form-group">
                                <label>{{ __('market.option') }} : {{ $option->name }}</label>

                            </div>
                        </div>
                        {{-- values --}}
                        <div class="col-lg-9">
                            <div id="new_market_option_value" style="display:none;" class="popup_form">
                                <div class="card form-popup">

                                    <div class="card-body">
                                        <h6 class="card-title title">
                                            {{ __('market.add_new value') }}
                                        </h6>
                                        <i class="icon-cancel-circle2   icon_btn" style="color:red !important;"
                                            onclick="close_form('new_market_option_value')"></i>

                                        <form id="option_market_form">

                                            <div class="form-group row mb-3">
                                                <label class="col-form-label col-lg-6">{{ __('market.name_en') }} <span
                                                        class="text-danger">*</span></label>
                                                <div class="col-lg-6">
                                                    <div class="input-group">

                                                            <span class="input-group-text"><i class="ph ph-tag"></i></span>

                                                        {!! Form::text('name_en_value', null, [
                                                            'placeholder' => __('market.name_en'),
                                                            'class' => 'form-control',
                                                            'min' => '3',
                                                            'max' => '150',
                                                            'id' => 'market_option_value_name_en',
                                                        ]) !!}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-3">
                                                <label class="col-form-label col-lg-6">{{ __('market.name_ar') }}
                                                    *</span></label>
                                                <div class="col-lg-6">
                                                    <div class="input-group">

                                                            <span class="input-group-text"><i class="ph ph-tag"></i></span>

                                                        {!! Form::text('name_ar_value', null, [
                                                            'placeholder' => __('market.name_ar'),
                                                            'class' => 'form-control',
                                                            'min' => '3',
                                                            'max' => '150',
                                                            'id' => 'market_option_value_name_ar',
                                                        ]) !!}
                                                    </div>
                                                </div>
                                            </div>

                                            <input id="postSubmit" type="button"class="btn btn_market add-btn" style="color: white"
                                                value="{{ __('market.save') }}" onclick="post_new_option_value_market();">
                                            <input type="button" class="close_btn btn" value="{{ __('market.close') }}"
                                                onclick="close_form('new_market_option_value');">

                                        </form>
                                    </div>
                                </div>
                            </div>
                            {{-- end new option --}}

                            <div class="form-group mb-3">
                                <label>{{ __('market.values') }}</label>
                                <select data-placeholder="Select a value..." class="form-control select" id="option_values" onchange="join_values();" name="values[]" multiple required>
                                    @foreach ($values as $value)
                                        @if (in_array($value->id, $option->option_values->pluck('market_option_value_id')->all()))
                                            <option value="{{ $value->id }}" selected> {{ $value->name }}</option>
                                        @else
                                            <option value="{{ $value->id }}"> {{ $value->name }} </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <h6 class="btn add-btn add_value" onclick="add_new_option_value()" style="color: white">

                                + {{ __('market.add_new value') }}
                            </h6>
                            {{-- end row --}}
                        </div>
                    </div>



                    <hr>
                    {{-- table option values --}}
                    <div id="table_pricing">
                        <h6 class="title card-title">
                            {{ __('market.pricing option') }}
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-striped  table_options">
                                <thead style="background-color : #DCBC6C!important">
                                    <tr>
                                        <th class="th_options">{{ __('market.id') }}</th>
                                        <th class="th_options">{{ __('market.option') }}</th>
                                        <th class="th_options">{{ __('market.ignore') }}</th>
                                        <th class="th_options">{{ __('market.price') }}</th>
                                        <th class="th_options">{{ __('market.unlimited_quenity') }}</th>
                                        <th class="th_options">{{ __('market.quenity') }}</th>
                                        <th class="th_options">{{ __('market.minquenity') }}</th>
                                        <th class="th_options">{{ __('market.maxquenity') }}</th>
                                        <th class="">{{ __('market.out_stock') }}</th>


                                    </tr>
                                </thead>
                                <tbody id="join_value_name">
                                    <tr></tr>
                                </tbody>
                            </table>

                            <div id="loading_options_name" class="text-center">
                                <img src="{{ asset('images/options_value_table.jpg') }}">
                            </div>
                        </div>
                        {{-- end table pricing div --}}
                    </div>




                    {!! Form::close() !!}

                </div>
            </div>

        </div>
        <!-- col 4 -->

        {{-- col-4 --}}
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="title title-card">
                        {{ __('market.save_option') }}
                    </h6>
                    <p class="sub-description">{{ __('market.save product description') }}</p>

                    <div class="d-flex justify-content-end align-items-center">
                        <button type="reset" class="btn btn-light btn_reset" id="reset">{{ __('market.reset') }}
                            <i class="icon-reload-alt ml-2"></i></button>
                        <button type="submit" class="btn  btn_market ml-3">{{ __('market.create') }} <i
                                class="icon-paperplane icon_submit_btn ml-2"></i></button>
                    </div>
                </div>
            </div>

        </div>
        {{-- end col-4 --}}

    </div>
    {!! Form::close() !!}
@endsection


<script>

    var lang = {{ \Illuminate\Support\Js::from(app()->getLocale()) }};

    var $option_id = {{ \Illuminate\Support\Js::from($option->option_market_id) }};
    var market_id = {{ \Illuminate\Support\Js::from($market->id) }};
    var $product_id = {{ \Illuminate\Support\Js::from($product->id) }};
    var $optionid = {{ \Illuminate\Support\Js::from($option->id) }};

    function add_new_option_value() {

        name_en = element = document.getElementById('market_option_value_name_en');
        name_ar = element = document.getElementById('market_option_value_name_ar');


        name_en.value = null;
        name_ar.value = null;


        element = document.getElementById('new_market_option_value');
        element.style = "display:block;";

    }



    function post_new_option_value_market() {
        $name_en = document.getElementById('market_option_value_name_en');
        $name_ar = document.getElementById('market_option_value_name_ar');



        //
        $url = "/api/market/add_new_option_value_market";
        $.ajax({
            type: 'post',
            dataType: "json",
            data: {
                'name_en': $name_en.value,
                'name_ar': $name_ar.value,
                'option_id': $option_id,
            },
            url: $url,
            accepts: "application/json; charset=utf-8 ;ar;",
            beforeSend: function() {},
            headers: {
                'Accept-Language': lang,
                // "Authorization": "Bearer "+user_id,
            },
            success: function(data) {
                console.log('added');
                console.log('success', data.code);
                console.log('success', data.message);
                if (data.code == 1) {
                    console.log('data: ', data)
                    $option_value = data.data.id;
                    $option_text = data.data.name;
                    const option = document.createElement('option');
                    option.value = $option_value;
                    option.text = $option_text;
                    element = document.getElementById('option_values');
                    option.setAttribute('selected', true);
                    element.appendChild(option);

                    element_div = document.getElementById('new_market_option_value');
                    element_div.style = "display:none;";

                    join_values();
                }
            }
        }).complete(function(data) {
            //   document.getElementById("loading").style.display = "none";
        });

        console.log('test');
    }


    function join_values() {

        //  $value= document.getElementById('option_values0').val()
        var selectedValues = [];
        //    for(i=0;i<=count;i++)

        if (document.getElementById('option_values'))
            $("#option_values :selected").each(function() {
                selectedValues.push($(this).val());
            });

        console.log('joins', selectedValues);
        //get price qnt min order maxorder offer price
        ///////////////////////////////////////////////////
        //get join value
        $url = "/api/market/join_values_edit_option";

        $html2 = ``;
        $.ajax({
            type: 'post',
            dataType: "json",
            data: {
                'options': selectedValues,
                'product_id': $product_id,
                'option_id': $option_id,
                'optionid' : $optionid
            },
            url: $url,
            accepts: "application/json; charset=utf-8 ;ar;",
            beforeSend: function() {
                console.log('beforeeeeee');
            },
            headers: {
                'Accept-Language': lang,
                // "Authorization": "Bearer "+user_id,
            },
            success: function(data) {
                $html = ``;
                console.log('data: ', data);

                element = document.getElementById('join_value_name')

                element.innerHTML = ``;


                for (var key in data) {
                    value = data[key];
                    const div = document.createElement('tr');
                    div.id = "tr" + key;
                    $html = `

        <td class="td_options">
            ` + key + `
            </td>
        <td class="td_options">
            ` + value.name + `
            <input class="input_width" type="hidden" name="option_value[` + key + `][values]"  value="` + value
                        .values + `"    />
            </td>

            <td class="td_options">
                <label class="custom-control  custom-checkbox mb-2" >
                        <input type="checkbox" class="form-check-input checkbox-custom"  id="ignore` + key +
                        `" onchange="ignore_option('` + key + `');">
                        <span class="custom-control-label">{{ __('market.ignore') }}</span>
                </label>
                </td>

                <td class="td_options">
                    {!! Form::number('option_value[`+key+`][price]', '0', [
                        'placeholder' => __('market.price'),
                        'class' => 'form-control',
                        'required',
                        'min' => '0',
                        'step' => '0.01',
                        'class' => 'input_width',
                        'id' => 'price`+key+`',
                    ]) !!}
                </td>

                <td class="td_options">
                <label class="custom-control  custom-checkbox mb-2" >
                        <input type="checkbox" class="form-check-input checkbox-custom"  id="unlimoption` + key +
                        `" onchange="unlim_qnt_options('unlimoption` + key + `');">
                        <span class="custom-control-label">{{ __('market.limited_qnt') }}</span>
                </label>
                </td>


                <td class="td_options">
                    {!! Form::number('option_value[`+key+`][qnt]', 0, [
                        'placeholder' => __('market.qnt'),

                        'required',
                        'min' => '-1',

                        'id' => 'qnt`+key+`',
                    ]) !!}
                </td>

                <td class="td_options">
                    {!! Form::number('option_value[`+key+`][min_qnt_order]', 0, [
                        'placeholder' => __('market.qnt'),

                        'min' => '0',

                        'id' => 'min_qnt_order`+key+`',
                    ]) !!}
                </td>
                <td class="td_options">
                    {!! Form::number('option_value[`+key+`][max_qnt_order]', 0, [
                        'placeholder' => __('market.qnt'),

                        'min' => '0',

                        'id' => 'max_qn_order`+key+`',
                    ]) !!}
                </td>
                <td class="td_options">
                    {!! Form::number('option_value[`+key+`][out_stock]', 0, [
                        'placeholder' => __('market.qnt'),

                        'required',
                        'min' => '0',

                        'id' => 'out_stock`+key+`',
                    ]) !!}
                </td>


    `;
                    div.innerHTML = $html;
                    element.appendChild(div);


                }


            }
        }).complete(function(data) {
            //   document.getElementById("loading").style.display = "none";
            //    console.log('complateeeeeeeeee');
        });
    }


    function close_form($id) {
        elment = document.getElementById($id);
        element.style = 'display:none';
    }


    // Initialize with tags




</script>
