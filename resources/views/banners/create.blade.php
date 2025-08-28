@extends('layout.app')

@section('content')

<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                {{ $page_name }}
            </h4>

            <a href="#page_header" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

    </div>

    <div class="page-header-content d-lg-flex border-top">
        <div class="d-flex">
            <div class="breadcrumb py-2">
                <a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="{{ route('admin.home') }}" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
                <a href="{{ route('admin.banners') }}" class="breadcrumb-item">{{ trans('dashboard.banners') }}</a>
                <span class="breadcrumb-item active-page">{{ $page_name }}</span>
            </div>

            <a href="#breadcrumb_elements" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

        <div class="collapse d-lg-block ms-lg-auto" id="breadcrumb_elements">
         
        </div>
    </div>
</div>
<!-- /page header -->


<div class="content">
    <div class="card">
        <div class="card-body border-top">
            <form id="banner-form" action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ trans('dashboard.sort_order') }}</label>
                    <input type="number" class="form-control" name="sort_order" required>
                        @if($errors->has('sort_order'))
                            <div class="form-text text-danger">{{ $errors->first('sort_order') }}</div>
                        @endif
                </div>

                <div class="mb-3">
                    <label>{{ trans('dashboard.expired_at') }}<span class="text-danger">*</span></label>

                    <div class="input-group">
                        <span class="input-group-text"><i class="ph-calendar"></i></span>
                        <input type="text" class="form-control  datepicker-date-min datepicker-input in-edit" name="expired_at">
                        
                        @if($errors->has('expired_at'))
                            <div class="form-text text-danger">{{ $errors->first('expired_at') }}</div>
                        @endif
                        
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ trans('dashboard.image') }}</label>
                    <input type="file" name="banner_img" class="form-control" accept="image/png, image/jpg, image/jpeg" required>
                    <div class="form-text text-muted">{{ trans('dashboard.img_validation') }}</div>
                </div>

                <div class="mb-3">
                    <label>{{ trans('dashboard.type') }}</label>
                    
                    <select id="type" name="type" class="form-control" required>
                        <option value="link"> {{ trans('dashboard.link') }} </option>
                        <option value="room" selected> {{ trans('dashboard.rooms') }} </option>
                        <option value="none" selected> {{ trans('dashboard.none') }} </option>
                    </select>
                        
                </div>

                <div id="link-input" class="mb-3" style="display:none;">
                    <label>{{ trans('dashboard.link') }}</label>
                    <div class="form-group form-group-feedback form-group-feedback-left">
                        <input type="link" id="link" name="link" class="form-control form-control-sm" >
                        <div class="form-control-feedback form-control-feedback-sm">
                            <i class="icon-link"></i>
                        </div>
                    </div>
                </div>
                
               <div id="room-input"  class="form-group mb-3" style="display:none;">

                    <label>{{ trans('dashboard.rooms') }}</label>

                    <select id="room_list" name="room_id" class="form-control">
                        
                    </select>

               </div>




                <div class="text-end">
                    <button type="submit" class="btn btn-primary">{{ trans('dashboard.submit') }}<i class="ph-paper-plane-tilt ms-2"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize
    $(document).ready(function() {
        $('#banner-form').validate({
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
                    image: {
                        extension: "jpg,jpeg,png",
                        filesize: 2,
                    },
                    
                },
                messages: {

                    image: {
                        extension: "type of file not correct",
                        filesize: "file size more than 2 mega",
                    },

                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>

<script>
    $(document).ready(function() {
        $('#type').on('change',function(){
            var type = $(this).val();
            
            if(type == "link")
            {
                $('#link-input').show();
                $('#link').prop('required',true);
                $('#room_list').prop('required',false);
                $('#room-input').hide();
            }
            if(type == "none")
            {
                $('#room-input').hide();
                $('#link').prop('required',false);
                $('#link-input').hide();
                $('#room_list').prop('required',false);
                $('#room-input').hide();
            }
            if(type == "room")
            {
                $('#room-input').hide();
                $('#link').prop('required',false);
                $('#link-input').hide();
                $('#room-input').show();
                $('#room_list').prop('required',true);

            }
        });  
    });
</script>

@endpush
