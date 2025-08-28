<?php $__env->startSection('content'); ?>

    <div class="flex justify-center mt-5 mb-5">
        <div class="max-w-xlg p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">



            <?php if($user != null): ?>
                <div class="flex items-center rounded-md border border-gray-100 p-1 mb-3">

                    <div class="flex-shrink-0">
                        <img class="w-8 h-8 rounded-full" src="<?php echo e($user->profile_img); ?>" alt="Neil image">
                    </div>
                    <div class="flex-1 min-w-0 ms-4">
                        <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                            <?php echo e($user->name); ?>

                        </p>
                        <p id="contact-details" class="text-sm text-gray-500 truncate dark:text-gray-400">
                            <?php echo e('#'.$user->reference_id); ?>


                        </p>
                    </div>
                </div>


                <!-- <h5 class="flex mb-2 text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">
                    <?php echo e(trans('api.your balance') . ' ' . $user->gold_value); ?>

                    <img class="w-8 h-8 text-gray-500 dark:text-gray-400 ml-2 " src="<?php echo e(asset('coins.png')); ?>">
                </h5> -->

            <?php else: ?>




            <header class="mb-8">
                <h1 class="text-2xl font-bold mb-1"><?php echo e(trans('api.ID Verification')); ?></h1>
                <p class="text-[15px] text-slate-500"><?php echo e(trans('api.ID text')); ?>

                </p>
            </header>

            <form action="<?php echo e(route('verify.id')); ?>" method="POST" id="user-id-form">
                <?php echo csrf_field(); ?>
                <div class="flex items-center justify-center">
                    <input style="direction: ltr!important" id="user_id" type="text" name="user_id"
                        class="w-80 h-10  font-bold  bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100" />

                </div>

                <div class="max-w-[260px] mx-auto mt-6" form="user-id-form">
                    <button type="submit"
                        class="w-full inline-flex justify-center whitespace-nowrap rounded-lg bg-indigo-500 px-3.5 py-2.5 text-sm font-medium text-white shadow-sm shadow-indigo-950/10 hover:bg-indigo-600 focus:outline-none focus:ring focus:ring-indigo-300 focus-visible:outline-none focus-visible:ring focus-visible:ring-indigo-300 transition-colors duration-150">
                        <?php echo e(trans('api.continue')); ?>

                    </button>
                </div>
            </form>

            <?php endif; ?>



            <?php if($user != null): ?>


            <p class="mb-3 font-normal text-gray-500 dark:text-gray-400"><?php echo e(trans('api.buy coins')); ?></p>


            <form  action="<?php echo e(route('urway.payment')); ?>" id="buy-form" method="POST" class="max-w-xl mx-auto mt-5">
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

                <?php if($user != null): ?>
                <button form="buy-form" type="submit" style="background-color: #37629D!important"
                    class="mt-5 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
                <?php endif; ?>

            </form>

            <?php endif; ?>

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

<?php echo $__env->make('verification-pay.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\verification-pay\coins-form.blade.php ENDPATH**/ ?>