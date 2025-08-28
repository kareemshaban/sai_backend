@extends('market.layout.app')

@section('content')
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
                    <a href="{{ route('admin.market.home', ['slug' => $market->slug]) }}" class="breadcrumb-item"><i
                            class="ph-house"></i></a>
                    <a href="{{ route('admin.market.home', ['slug' => $market->slug]) }}"
                        class="breadcrumb-item">{{ trans('market.home') }}</a>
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




    {{-- success --}}

    <div class="alert msg-alert bg-danger text-white alert-styled-right alert-dismissible"
        style="width:30% !important;display:none" id="error_layout">
        <span class="font-weight-semibold" id="error"></span>
    </div>


    <div class="content ">
        <!-- Basic datatable -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">{{ $page_name }}</h5>

            </div>
            <div class="table-responsive">
                <table class="table">
                    <input type="hidden" name="slug" id="slug" value="{{ $market->slug }}">
                    <thead>
                        <tr class="bg-dark text-white">
                            <th>{{ trans('market.day') }}</th>
                            <th>{{ trans('market.open_time') }}</th>
                            <th>{{ trans('market.close_time') }}</th>
                            <th>{{ trans('market.edit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($days as $day)
                            <tr>
                                <td>{{ $day->day }}</td>
                                <td>
                                    {{ $market->market_open_times->where('day_id', $day->id)->first() != null ? \Carbon\Carbon::parse($market->market_open_times->where('day_id', $day->id)->first()->from_time)->format('g:i A')  : '-' }}
                                    <input type="hidden" id="open_time_{{ $day->id }}" value="{{ $market->market_open_times->where('day_id', $day->id)->first() != null ? $market->market_open_times->where('day_id', $day->id)->first()->from_time : null }}">
                                </td>
                                <td>
                                    {{ $market->market_open_times->where('day_id', $day->id)->first() != null ? \Carbon\Carbon::parse($market->market_open_times->where('day_id', $day->id)->first()->to_time)->format('g:i A') : '-' }}
                                    <input type="hidden" id="close_time_{{ $day->id }}" value="{{ $market->market_open_times->where('day_id', $day->id)->first() != null ? $market->market_open_times->where('day_id', $day->id)->first()->to_time  : null }}">
                                </td>
                                <td>
                                    <a href="#" id="edit_{{ $day->id }}" class="text-body edit-btn">
                                        <i class="ph-calendar"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- /basic datatable #000119 #0d32ec -->
    </div>

@endsection

@push('scripts')

<script>

    $(function() {

       $('.table').on('click','.edit-btn',function(){

              var user_id = $(this).attr('id').split('_')[1];
              var base_url = '<?php echo url('/'); ?>';
              var open_time = $('#open_time_'+user_id).val();
              var close_time = $('#close_time_'+user_id).val();

            //   var open_time = new Date(open_time);

            if(open_time && close_time){

                var open_timeParts = open_time.split(':');
                var open_amPm = open_timeParts[1].split(' ');

                var close_timeParts = close_time.split(':');
                var close_amPm = close_timeParts[1].split(' ');

                var open_hour_old = open_timeParts[0];
                var open_minute_old = open_amPm[0];
                var open_ampm_old = open_amPm[1];

                var close_hour_old = close_timeParts[0];
                var close_minute_old = close_amPm[0];
                var close_ampm_old = close_amPm[1];
            }

            //   console.log(open_time);


              bootbox.dialog({
                      title: '{!! trans("market.open_times") !!}',
                      message:
                        `
                        <form id="form_`+user_id+`" action="" class="modal-body row row-cols-lg-auto g-3 align-items-center justify-content-center">
                            <div class="col-12">
                                <label >{{ trans('market.open_time') }}</label>
                                <div class="calendar-time" style="display: flex">


                                    <input class="form-control" type="time" value="`+open_time+`" id="open_time_set_`+user_id+`" name="open_time">

                                </div>
                            </div>

                            <div class="col-12">
                                <label >{{ trans('market.close_time') }}</label>
                                <div class="calendar-time" style="display: flex">
                                    <input class="form-control" type="time" value="`+close_time+`" id="close_time_set_`+user_id+`" name="close_time">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="false" name = "close_day" id="close_day_`+user_id+`">
                                    <label class="form-check-label" for="close_day_`+user_id+`">
                                        {{ trans('market.close_day') }}
                                    </label>
                                </div>
                            </div>

                        </form>
                        `,
                      buttons: {
                          success: {
                              label: 'Save',
                              className: 'btn-success',
                              callback: function () {

                                  const close_day = document.querySelector('input[name="close_day"]').value;
                                  const open_time = document.querySelector('input[name="open_time"]').value;
                                  const close_time = document.querySelector('input[name="close_time"]').value;

                                  $.ajax({


                                        url: base_url+'/admin/market/update/working-times',
                                        type: 'POST',
                                        dataType: 'json',
                                        data: {
                                                "_token": "{{ csrf_token() }}",
                                                day_id: user_id,
                                                open_time: open_time,
                                                close_time: close_time,
                                                close_day: close_day,
                                        },
                                        success: function(data)
                                        {

                                            new Noty({
                                                text: data['message'],
                                                type: data['success'] ? 'success' : 'error'
                                            }).show();

                                            console.log(data);
                                            window.location.reload();
                                            // window.location.reload();
                                        }
                                    });

                                  // const name = document.querySelector('#name').value;
                                  // const answer = document.querySelector('input[name="awesomeness"]:checked').value;
                                  // bootbox.alert({
                                  //     title: 'Hello ' + name + '!',
                                  //     message: 'You have chosen <strong>' + answer + '</strong>.'
                                  // });
                              }
                          }
                      }
                  }
              );

              $('#open_time_set_'+user_id).val(open_time);
              $('#close_time_set_'+user_id).val(close_time);

            //   $("#open_hourselected_"+user_id).val(open_hour_old).change();
            //   $("#open_minuteselected_"+user_id).val(open_minute_old).change();
            //   $("#open_ampmselected_"+user_id).val(open_ampm_old).change();

            //   $("#close_hourselected_"+user_id).val(close_hour_old).change();
            //   $("#close_minuteselected_"+user_id).val(close_minute_old).change();
            //   $("#close_ampmselected_"+user_id).val(close_ampm_old).change();

            $('#close_day_'+user_id).on('change',function(){
                // $('#checkbox').is(':checked');
                $(this).val(false);

                if($('#close_day_'+user_id).is(':checked'))
                {
                    $(this).val(true);
                }
                console.log($(this).val());
            });
       });

    });



</script>

@endpush
