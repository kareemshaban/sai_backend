@extends('market.layout.app')
<!-- Main content -->
<style>
    .input_width {
        width: 75% !important
    }
</style>
@section('content')
    <!-- /page header -->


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

                    <a href="{{ route('admin.market.product.all') }}"
                        class="breadcrumb-item">{{ $data_product->name }}</a>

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


    <div class="content ">
        <!-- Basic datatable -->

        {!! Form::open([
            'route' => ['admin.market.option.update.prices'],
            'method' => 'POST',
            'files' => true,
        ]) !!}


        <div class="card">
            <div class="card-header">
                <h5 class="card-title">{{ $page_name }}</h5>

                <div class="my-sm-auto ml-sm-auto mb-3 mb-sm-0">
                    <button type="submit"
                        class="{{ app()->getLocale() == 'en' ? 'btn-color-right  jui-button-icon-right' : 'btn-color-left  jui-button-icon-left' }} btn w-100 w-sm-auto btn-grad">
                        {{ trans('market.save') }} <i class="ph-circles-three-plus"></i>
                    </button>
                </div>

            </div>

            <div class="table-responsive">
                <table class="table">
                    <input type="hidden" name="slug" id="slug" value="{{ $market->slug }}">
                    <thead style="background-color: #557DB6; color: white; border: none;">
                        <tr>
                            <th>{{ __('market.id') }}</th>
                            <th>{{ __('market.option') }}</th>
                            <th>{{ __('market.ignore') }}</th>

                            <th class="">{{ __('market.price') }}</th>
                            <th class="">{{ __('market.unlimited_quenity') }}</th>
                            <th class="">{{ __('market.quenity') }}</th>
                            <th class="">{{ __('market.minquenity') }}</th>
                            <th class="">{{ __('market.maxquenity') }}</th>
                            <th class="">{{ __('market.out_stock') }}</th>


                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($array as $value)
                            <?php $i++; ?>
                            <tr id="tr{{ $i }}">
                                <td>
                                    {{ $value['id'] }}
                                </td>
                                <td>
                                    {{ $value['name'] }}
                                    <input class="input_width" type="hidden" name="option_value[{{ $i }}][id]"
                                        value="{{ $value['id'] }}" />
                                </td>

                                <td>
                                    <label class="custom-control  custom-checkbox mb-2">

                                        @if ($value['qnt'] == 0 && $value['price'] == 0)
                                            <input type="checkbox" class="form-check-input checkbox-custom"
                                                id="ignore-{{ $i }}" onchange="ignore_option('ignore-{{ $i }}');"
                                                >
                                        @else
                                            <input type="checkbox" class="form-check-input checkbox-custom"
                                                id="ignore-{{ $i }}" onchange="ignore_option('ignore-{{ $i }}');">
                                        @endif
                                        <span class="custom-control-label">{{ __('market.ignore') }}</span>
                                    </label>
                                </td>

                                <td>
                                    {!! Form::number("option_value[$i][price]", $value['price'], [
                                        'placeholder' => __('market.price'),
                                        'class' => 'form-control',
                                        'required',
                                        'min' => '0',
                                        'step' => '0.01',
                                        'id' => 'price'.$i,
                                        'class' => 'input_width',
                                    ]) !!}
                                </td>

                                <td>
                                    <label class="custom-control  custom-checkbox mb-2">
                                        <input type="checkbox" class="form-check-input checkbox-custom" id="unlimoption-{{ $i }}"
                                            onchange="unlim_qnt_options('unlimoption-{{ $i }}');">
                                        <span class="custom-control-label">{{ __('market.limited_qnt') }}</span>
                                    </label>
                                </td>


                                <td>
                                    {!! Form::number("option_value[$i][qnt]", $value['qnt'], [
                                        'placeholder' => __('market.qnt'),
                                        'class' => 'form-control',
                                        'required',
                                        'min' => '-1',
                                        'id' => 'qnt'.$i,
                                        'class' => 'input_width',
                                    ]) !!}
                                </td>

                                <td>
                                    {!! Form::number("option_value[$i][min_qnt_order]", $value['min_qnt_order'], [
                                        'placeholder' => __('market.qnt'),
                                        'class' => 'form-control',
                                        'min' => '0',
                                        'class' => 'input_width',
                                    ]) !!}
                                </td>
                                <td>
                                    {!! Form::number("option_value[$i][max_qnt_order]", $value['max_qnt_order'], [
                                        'placeholder' => __('market.qnt'),
                                        'class' => 'form-control',
                                        'min' => '0',
                                        'class' => 'input_width',
                                    ]) !!}
                                </td>
                                <td>
                                    {!! Form::number("option_value[$i][out_stock]", $value['out_stock'], [
                                        'placeholder' => __('market.price'),
                                        'class' => 'form-control',
                                        'min' => '0',
                                        'class' => 'input_width',
                                    ]) !!}
                                </td>


                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {!! Form::close() !!}

        <!-- /basic datatable #000119 #0d32ec -->
    </div>



    </div>
@endsection
<script>

    function unlim_qnt_options(id) {

        var cid = id.split('-')[1];
        console.log(cid);

        element = document.getElementById('qnt' + cid);
        element_check = document.getElementById('unlimoption-' + cid);

        if (element_check.checked == true) {
            element.value = -1;
            element.style = 'display:none;';
        } else {
            element.value = 0;
            element.style = 'display:block;'
        }

    }

    function ignore_option(id) {

        var cid = id.split('-')[1];
        console.log(cid);

        check_element = document.getElementById('ignore-' + cid);
        tr_element = document.getElementById('tr' + cid);
        price_element = document.getElementById('price' + cid);
        qnt_element = document.getElementById('qnt' + cid);

        if (check_element.checked == true) {
            tr_element.style = " text-decoration: line-through;";
            price_element.value = 0;
            qnt_element.value = 0;
        } else {
            tr_element.style = " text-decoration: none;";
        }
    }

</script>
