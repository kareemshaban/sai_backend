<?php $__env->startSection('content'); ?>

    <div class="flex justify-center mt-5 mb-5">
        <div class="max-w-xlg p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">

            <img class="w-8 h-8 text-gray-500 dark:text-gray-400 mb-3" src="<?php echo e(asset('coins.png')); ?>">

            <h5 class="mb-2 text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">
                <?php echo e(trans('api.your balance') . ' ' . $user->gold_value); ?>

            </h5>

            <p class="mb-3 font-normal text-gray-500 dark:text-gray-400"><?php echo e(trans('api.buy coins')); ?></p>


            <form  action="<?php echo e(route('urway.payment')); ?>" method="POST" class="max-w-xl mx-auto mt-5">
                <?php echo csrf_field(); ?>

                <div
                    class="space-x-0 space-y-4 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse flex items-center flex-col sm:flex-row mb-4">


                    <div id="sar" class="flex">

                        <div class="relative w-full">

                            <input  type="number" id="crypto-input" name="sar_value"
                                class="block p-2.5 w-full z-20 text-sm text-gray-900 bg-gray-50 rounded-s-lg border-e-gray-50 border-e-2 border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-e-gray-700  dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:border-blue-500"
                                placeholder="1 SAR " required  />
                        </div>

                        <button
                            class="flex-shrink-0 z-10 inline-flex items-center py-2.5 px-4 text-sm font-medium text-center text-gray-900 bg-gray-100 border border-gray-300 rounded-e-lg hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-700 dark:text-white dark:border-gray-600"
                            type="button">
                            <img class="h-4 w-4 me-2" src="<?php echo e(asset('ksa-flag.png')); ?>">
                            SAR
                        </button>
                    </div>
                    <button id="convert" disabled type="button"
                        class="p-3 text-sm font-medium text-gray-500 focus:outline-none bg-gray-100 rounded-lg hover:bg-gray-200 hover:text-gray-900 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-600 dark:bg-gray-700 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 16 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 10H1m0 0 3-3m-3 3 3 3m1-9h10m0 0-3 3m3-3-3-3" />
                        </svg>
                        <span class="sr-only">Convert currency</span>
                    </button>
                    <div id="gold" class="flex">

                        <div class="relative w-full">

                            <input  type="number" id="fiat-currency-input" name="gold_value"
                                class="block p-2.5 w-full z-20 text-sm text-gray-900 bg-gray-50 rounded-s-lg border-e-gray-50 border-e-2 border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-e-gray-700  dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:border-blue-500"
                                placeholder="130 S" required readonly />
                        </div>

                        <button disabled id="dropdown-crypto-button"
                            class="flex-shrink-0 z-10 inline-flex items-center py-2.5 px-4 text-sm font-medium text-center text-gray-900 bg-gray-100 border border-gray-300 rounded-e-lg hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-700 dark:text-white dark:border-gray-600"
                            type="button">
                            <img class="h-4 w-4 me-2" src="<?php echo e(asset('coins.png')); ?>">
                            S
                        </button>



                    </div>






                </div>

                <div class="flex justify-between items-center flex-col sm:flex-row space-y-2 sm:space-y-0">
                    <p style="color:#37629D!important; font-weight:bold" class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(trans('dashboard.coins_buy_hint')); ?></p>
                </div>


                <button type="submit" style="background-color: #37629D!important"
                    class="mt-5 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>

            </form>

        </div>
    </div>


<?php $__env->stopSection(); ?>



<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('dashboard-assets/global_assets/js/jquery/jquery.min.js')); ?>"></script>
    <script>
        $('#crypto-input').on('input', function() {

            console.log($(this).val());

            var gold_val = parseInt($(this).val());
            var usd_val = parseInt(gold_val * 130);

            $('#fiat-currency-input').val(usd_val);

            console.log(usd_val);
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('verification-pay.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\verification-pay\coins-form-old.blade.php ENDPATH**/ ?>