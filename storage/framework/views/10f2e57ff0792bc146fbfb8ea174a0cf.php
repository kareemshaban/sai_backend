<?php $__env->startSection('content'); ?>
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    <?php echo e($page_name); ?>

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
                    <a href="<?php echo e(route('market.home', ['slug' => $market->slug])); ?>" class="breadcrumb-item"><i
                            class="ph-house"></i></a>
                    <a href="<?php echo e(route('market.home', ['slug' => $market->slug])); ?>"
                        class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                    <span class="breadcrumb-item active-page"><?php echo e($page_name); ?></span>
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




    

    <div class="alert msg-alert bg-danger text-white alert-styled-right alert-dismissible"
        style="width:30% !important;display:none" id="error_layout">
        <span class="font-weight-semibold" id="error"></span>
    </div>


    <div class="content ">
        <!-- Basic datatable -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><?php echo e($page_name); ?></h5>

            </div>
            <div class="table-responsive">
                <table class="table">
                    <input type="hidden" name="slug" id="slug" value="<?php echo e($market->slug); ?>">
                    <thead>
                        <tr class="bg-dark text-white">
                            <th><?php echo e(trans('dashboard.day')); ?></th>
                            <th><?php echo e(trans('dashboard.open_time')); ?></th>
                            <th><?php echo e(trans('dashboard.close_time')); ?></th>
                            <th><?php echo e(trans('dashboard.edit')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($day->day); ?></td>
                                <td>
                                    <?php echo e($market->market_open_times->where('day_id', $day->id)->first() != null ? \Carbon\Carbon::parse($market->market_open_times->where('day_id', $day->id)->first()->from_time)->format('g:i A')  : '-'); ?>

                                    <input type="hidden" id="open_time_<?php echo e($day->id); ?>" value="<?php echo e($market->market_open_times->where('day_id', $day->id)->first() != null ? \Carbon\Carbon::parse($market->market_open_times->where('day_id', $day->id)->first()->from_time)->format('g:i A')  : null); ?>">
                                </td>
                                <td>
                                    <?php echo e($market->market_open_times->where('day_id', $day->id)->first() != null ? \Carbon\Carbon::parse($market->market_open_times->where('day_id', $day->id)->first()->to_time)->format('g:i A') : '-'); ?>

                                    <input type="hidden" id="close_time_<?php echo e($day->id); ?>" value="<?php echo e($market->market_open_times->where('day_id', $day->id)->first() != null ? \Carbon\Carbon::parse($market->market_open_times->where('day_id', $day->id)->first()->to_time)->format('g:i A')  : null); ?>">
                                </td>
                                <td>
                                    <a href="#" id="edit_<?php echo e($day->id); ?>" class="text-body edit-btn">
                                        <i class="ph-calendar"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- /basic datatable #000119 #0d32ec -->
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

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
                      title: '<?php echo trans("dashboard.open_times"); ?>',
                      message:
                        `
                        <form id="form_`+user_id+`" action="" class="modal-body row row-cols-lg-auto g-3 align-items-center justify-content-center">
                            <div class="col-12">
                                <label ><?php echo e(trans('dashboard.open_time')); ?></label>
                                <div class="calendar-time" style="display: flex">
                                    <select id="open_hourselected_`+user_id+`" name="open_hourselected" class="form-select form-control form-select-bg hourselect">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                    </select> : <select id="open_minuteselected_`+user_id+`" name="open_minuteselected" class="form-select form-select-bg minuteselect">
                                        <option value="00" selected="selected">00</option>
                                        <option value="01">01</option>
                                        <option value="02">02</option>
                                        <option value="03">03</option>
                                        <option value="04">04</option>
                                        <option value="05">05</option>
                                        <option value="06">06</option>
                                        <option value="07">07</option>
                                        <option value="08">08</option>
                                        <option value="09">09</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                        <option value="13">13</option>
                                        <option value="14">14</option>
                                        <option value="15">15</option>
                                        <option value="16">16</option>
                                        <option value="17">17</option>
                                        <option value="18">18</option>
                                        <option value="19">19</option>
                                        <option value="20">20</option>
                                        <option value="21">21</option>
                                        <option value="22">22</option>
                                        <option value="23">23</option>
                                        <option value="24">24</option>
                                        <option value="25">25</option>
                                        <option value="26">26</option>
                                        <option value="27">27</option>
                                        <option value="28">28</option>
                                        <option value="29">29</option>
                                        <option value="30">30</option>
                                        <option value="31">31</option>
                                        <option value="32">32</option>
                                        <option value="33">33</option>
                                        <option value="34">34</option>
                                        <option value="35">35</option>
                                        <option value="36">36</option>
                                        <option value="37">37</option>
                                        <option value="38">38</option>
                                        <option value="39">39</option>
                                        <option value="40">40</option>
                                        <option value="41">41</option>
                                        <option value="42">42</option>
                                        <option value="43">43</option>
                                        <option value="44">44</option>
                                        <option value="45">45</option>
                                        <option value="46">46</option>
                                        <option value="47">47</option>
                                        <option value="48">48</option>
                                        <option value="49">49</option>
                                        <option value="50">50</option>
                                        <option value="51">51</option>
                                        <option value="52">52</option>
                                        <option value="53">53</option>
                                        <option value="54">54</option>
                                        <option value="55">55</option>
                                        <option value="56">56</option>
                                        <option value="57">57</option>
                                        <option value="58">58</option>
                                        <option value="59">59</option>
                                    </select> <select id="open_ampmselected_`+user_id+`" name="open_ampmselected" class="form-select form-select-bg ampmselect">
                                        <option value="AM" selected="selected">AM</option>
                                        <option value="PM">PM</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <label ><?php echo e(trans('dashboard.close_time')); ?></label>
                                <div class="calendar-time" style="display: flex">
                                    <select id="close_hourselected_`+user_id+`" name="close_hourselected" class="form-select form-control form-select-bg hourselect">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12" selected="selected">12</option>
                                    </select> : <select id="close_minuteselected_`+user_id+`" name="close_minuteselected" class="form-select form-select-bg minuteselect">
                                        <option value="00" selected="selected">00</option>
                                        <option value="01">01</option>
                                        <option value="02">02</option>
                                        <option value="03">03</option>
                                        <option value="04">04</option>
                                        <option value="05">05</option>
                                        <option value="06">06</option>
                                        <option value="07">07</option>
                                        <option value="08">08</option>
                                        <option value="09">09</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                        <option value="13">13</option>
                                        <option value="14">14</option>
                                        <option value="15">15</option>
                                        <option value="16">16</option>
                                        <option value="17">17</option>
                                        <option value="18">18</option>
                                        <option value="19">19</option>
                                        <option value="20">20</option>
                                        <option value="21">21</option>
                                        <option value="22">22</option>
                                        <option value="23">23</option>
                                        <option value="24">24</option>
                                        <option value="25">25</option>
                                        <option value="26">26</option>
                                        <option value="27">27</option>
                                        <option value="28">28</option>
                                        <option value="29">29</option>
                                        <option value="30">30</option>
                                        <option value="31">31</option>
                                        <option value="32">32</option>
                                        <option value="33">33</option>
                                        <option value="34">34</option>
                                        <option value="35">35</option>
                                        <option value="36">36</option>
                                        <option value="37">37</option>
                                        <option value="38">38</option>
                                        <option value="39">39</option>
                                        <option value="40">40</option>
                                        <option value="41">41</option>
                                        <option value="42">42</option>
                                        <option value="43">43</option>
                                        <option value="44">44</option>
                                        <option value="45">45</option>
                                        <option value="46">46</option>
                                        <option value="47">47</option>
                                        <option value="48">48</option>
                                        <option value="49">49</option>
                                        <option value="50">50</option>
                                        <option value="51">51</option>
                                        <option value="52">52</option>
                                        <option value="53">53</option>
                                        <option value="54">54</option>
                                        <option value="55">55</option>
                                        <option value="56">56</option>
                                        <option value="57">57</option>
                                        <option value="58">58</option>
                                        <option value="59">59</option>
                                    </select> <select id="close_ampmselected_`+user_id+`" name="close_ampmselected" class="form-select form-select-bg ampmselect">
                                        <option value="AM" selected="selected">AM</option>
                                        <option value="PM">PM</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="false" name = "close_day" id="close_day_`+user_id+`">
                                    <label class="form-check-label" for="close_day_`+user_id+`">
                                        <?php echo e(trans('dashboard.close_day')); ?>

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

                                  const open_hour = document.querySelector('select[name="open_hourselected"]').value;
                                  const open_minute = document.querySelector('select[name="open_minuteselected"]').value;
                                  const open_ampm = document.querySelector('select[name="open_ampmselected"]').value;
                                  const close_hour = document.querySelector('select[name="close_hourselected"]').value;
                                  const close_minute = document.querySelector('select[name="close_minuteselected"]').value;
                                  const close_ampm = document.querySelector('select[name="close_ampmselected"]').value;
                                  const close_day = document.querySelector('input[name="close_day"]').value;

                                  $.ajax({


                                        url: base_url+'/market/'+$('#slug').val()+'/update/working-times',
                                        type: 'POST',
                                        dataType: 'json',
                                        data: {
                                                "_token": "<?php echo e(csrf_token()); ?>",
                                                day_id: user_id,
                                                open_time: open_hour+":"+open_minute+" "+open_ampm,
                                                close_time: close_hour+":"+close_minute+" "+close_ampm,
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

              $("#open_hourselected_"+user_id).val(open_hour_old).change();
              $("#open_minuteselected_"+user_id).val(open_minute_old).change();
              $("#open_ampmselected_"+user_id).val(open_ampm_old).change();

              $("#close_hourselected_"+user_id).val(close_hour_old).change();
              $("#close_minuteselected_"+user_id).val(close_minute_old).change();
              $("#close_ampmselected_"+user_id).val(close_ampm_old).change();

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

<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\working-times\index-old.blade.php ENDPATH**/ ?>