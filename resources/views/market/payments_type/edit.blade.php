@extends('master.layout.app')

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
                <a href="" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="{{ route('master.home') }}" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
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
<div class="row">
    <div class="col-lg-10">

        <div class="card">
            <div class="card-header">
                <h5 class="card-title">{{ $page_name }}</h5>
            </div>

            <div class="card-body">
                <form id="category-form" action="{{ route('master.payment.update',$paymentType->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group mb-3">
                        <label>{{ trans('dashboard.name_en') }}<span class="text-danger">*</span></label>
                        <input type="text" name="type_en" value="{{ $paymentType->getTranslation('name','en') }}" class="form-control" disabled required>
                    </div>

                    <div class="form-group mb-3">
                        <label>{{ trans('dashboard.name_ar') }}<span class="text-danger">*</span></label>
                        <input type="text" name="type_ar" value="{{ $paymentType->getTranslation('name','ar') }}" class="form-control" disabled required>
                    </div>

                    <div class="form-group mb-3">
                        <label>{{ trans('dashboard.description_en') }}</label>
                        <textarea name="description_en" id="description_en" class="editor"  rows="4" cols="4" >
                            {{ $paymentType->getTranslation('description','en') }}
                        </textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label>{{ trans('dashboard.description_ar') }}</label>
                        <textarea name="description_ar" id="description_ar" class="editor"  rows="4" cols="4" >
                            {{ $paymentType->getTranslation('description','ar') }}
                        </textarea>
                    </div>


                    <div class="mt-3">

                        <label>{{ trans('dashboard.image') }}<span class="text-danger">*</span></label>

                        <div class="row">
                            <div class="col-lg-1">
                                <div class="mb-3">
                                    <a href="{{ $paymentType->image }}" target="__blanck">
                                        <img src="{{ $paymentType->image }}" width="50" height="50"  alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-lg-11">
                                <div class="mb-3">
                                    <input type="file" name="icon" class="form-control" accept="image/png, image/jpg, image/jpeg"  value="{{ $paymentType->image }}">
                                    <div class="form-text text-muted">{{ trans('dashboard.img_validation') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="text-right">
                        <button type="submit" class="btn submit-btn">{{ trans('dashboard.submit') }} <i class="icon-paperplane ml-2"></i></button>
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
 var base_url = '<?php echo url('/'); ?>';
        var all = document.querySelectorAll('.editor');
        var options = {
            filebrowserImageBrowseUrl: base_url+'/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: base_url+'/laravel-filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: base_url+'/laravel-filemanager?type=Files',
            filebrowserUploadUrl: base_url+'/laravel-filemanager/upload?type=Files&_token='
        };
        Array.from({length: all.length}, (v, k) => k).forEach((index) => {
            let element = all.item(index);
            CKEDITOR.replace( element,options);
        });
        </script>
@endpush

