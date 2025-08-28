@extends('layouts.app')

@section('content')

<div class="page-header page-header-light">
    <div class="page-header-content header-elements-lg-inline">
        <div class="page-title d-flex">
            <h4><i class="icon-arrow-right6 mr-2"></i> <span class="font-weight-semibold">{{ $page_name }}</h4>
            <a href="#" class="header-elements-toggle text-body d-lg-none"><i class="icon-more"></i></a>
        </div>
    </div>

    <div class="breadcrumb-line breadcrumb-line-light header-elements-lg-inline">

        <div class="d-flex">
            <div class="breadcrumb">
                <a href="{{ route('admin.home') }}" class="breadcrumb-item"><i class="icon-home2 mr-2"></i> {{ trans('dashboard.home') }}</a>
                <a href="{{ route('admin.products') }}" class="breadcrumb-item">{{ $product->name }}</a>
                <a href="" class="breadcrumb-item active-page">{{ $page_name }}</a>
            </div>
        </div>

    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-lg-10">

            <div class="card">


                <div class="card-body">

                    <form id="coupon-form" action="{{ $product->offer ? route('admin.update.offer',$product->id) : route('admin.store.offer',$product->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <div class="form-group">
                            <label>{{ trans('dashboard.discount') }}</label>
                            <input type="number" name="discount" value="{{ $product->offer ? $product->offer->discount : old('discount')  }}" min="0" max="100" pattern="^[\d]+$" placeholder="in percent" class="form-control" required>
                        </div>


                        <div class="form-group">
                            <label>{{ trans('dashboard.expired_at') }}</label>
                            <div class="input-group">
                                <span class="input-group-prepend">
                                    <span class="input-group-text"><i class="icon-calendar5"></i></span>
                                </span>
                                <input type="text"  name="expired_at" value = "{{ $product->offer ? $product->offer->expired_at : old('expired_at')  }}"  class="form-control pickadate-limits rounded-right" placeholder="Expired at date">
                            </div>
                        </div>

                        @if ($product->offer)

                        <a  type="button" href="{{ route('admin.delete.offer',$product->id) }}" style="float: right;  margin-left:1%" class="btn btn-danger btn-labeled btn-labeled-left">
                                <b><i class="icon-trash"></i></b>
                                {{ trans('dashboard.delete-offer') }}
                        </a>

                        @endif

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">{{ trans('dashboard.submit') }} <i class="icon-paperplane ml-2"></i></button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
    $(document).ready(function() {

        var has_session_success = "{{ $errors->has('name') }}";
        
        if(has_session_success)
        {
            var message = "{{ $errors->first('name') }}";
            new PNotify({
                text: message,
                addclass: 'bg-danger border-danger text-white'
            });
        }

    });
</script>

<script>
    // Initialize
    $(document).ready(function() {

        var mindate = new Date();
        mindate.setDate(mindate.getDate() - 8);
        var maxdate = new Date();
        maxdate.setDate(maxdate.getDate() - 1);

        $('#expired-at').datepicker({
            dateFormat: "yy-mm-dd",   // yy-mm-dd
            timeFormat: "hh:mm:ss",
            language: 'en',
            range: true,
            startDate: new Date(),
            minDate: mindate,
            maxDate: maxdate,
            autoclose: true,
            multipleDates: true,
            multipleDatesSeparator: " - ",
          
        });

        $('#coupon-form').validate({
                ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
                errorClass: 'validation-invalid-label',
                successClass: 'validation-valid-label',
                validClass: 'validation-valid-label',
                highlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                unhighlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                success: function(label) {
                    label.addClass('validation-valid-label').text('Success.'); // remove to hide Success message
                },

                // Different components require proper error label placement
                errorPlacement: function(error, element) {

                    // Unstyled controls
                    if (element.parents().hasClass('form-check')) {
                        error.appendTo( element.closest('.form-check').parent() );
                    }

                    // Input with icons and Select2
                    else if (element.parents().hasClass('form-group-feedback') || element.hasClass('select2-hidden-accessible')) {
                        error.appendTo( element.parent() );
                    }

                    // Input group and custom controls
                    else if (element.parent().is('.custom-file, .custom-control') || element.parents().hasClass('input-group')) {
                        error.appendTo( element.parent().parent() );
                    }

                    // Other elements
                    else {
                        error.insertAfter(element);
                    }
                },
                rules: {
                    name: {
                        required: true,
                        minlength: 2,
                    },
                    percent: {
                        required: true,
                        
                    },
                    expired_at: {
                        required: true,
                    }
                    
                },

        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });



</script>

@endpush
