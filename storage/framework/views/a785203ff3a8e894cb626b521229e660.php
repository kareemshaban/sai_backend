<?php $__env->startSection('content'); ?>
    <div class="relative font-inter antialiased">

        <main class="relative min-h-screen flex flex-col justify-center bg-slate-50 overflow-hidden">
            <div class="w-full max-w-6xl mx-auto px-8 md:px-6 py-24">
                <div class="flex justify-center">

                    <div class="max-w-md mx-auto text-center bg-white px-4 sm:px-8 py-10 rounded-xl shadow">
                        <header class="mb-8">
                            <h1 class="text-2xl font-bold mb-1"><?php echo e(trans('api.Mobile Phone Verification')); ?> </h1>
                            <p class="text-[15px] text-slate-500">
                              <?php echo e(trans('api.message_code')); ?>   <?php echo e($phone); ?></p>
                        </header>
                        <form id="otp-form" action="<?php echo e(route('verify.code')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="flex items-center justify-center gap-2" style="direction: ltr!important">
                                <input type="tel" name="c1"
                                    class="w-12 h-12 text-center text-2xl font-extrabold text-slate-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                    pattern="\d*" maxlength="1" />
                                <input type="tel" name="c2"
                                    class="w-12 h-12 text-center text-2xl font-extrabold text-slate-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                    maxlength="1" />
                                <input type="tel" name="c3"
                                    class="w-12 h-12 text-center text-2xl font-extrabold text-slate-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                    maxlength="1" />
                                <input type="tel" name="c4"
                                    class="w-12 h-12 text-center text-2xl font-extrabold text-slate-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                    maxlength="1" />

                                <input type="tel" name="c5"
                                    class="w-12 h-12 text-center text-2xl font-extrabold text-slate-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                    maxlength="1" />


                                <input type="tel" name="c6"
                                    class="w-12 h-12 text-center text-2xl font-extrabold text-slate-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                    maxlength="1" />
                            </div>
                            <div class="max-w-[260px] mx-auto mt-4">
                                <button id="continue-btn" type="submit"
                                    class="w-full inline-flex justify-center whitespace-nowrap rounded-lg bg-indigo-500 px-3.5 py-2.5 text-sm font-medium text-white shadow-sm shadow-indigo-950/10 hover:bg-indigo-600 focus:outline-none focus:ring focus:ring-indigo-300 focus-visible:outline-none focus-visible:ring focus-visible:ring-indigo-300 transition-colors duration-150">
                                    <?php echo e(trans('api.continue')); ?>

                                </button>
                            </div>
                        </form>

                        <div class="text-sm text-slate-500 mt-4">
                            <p>Elapsed time: <span id="time">0</span>s</p>
                        </div>

                        

                        <div class="text-sm text-slate-500 mt-4">Didn't receive code?
                            <button id="resend-btn" class="font-medium" onclick="resend()" disabled
                                href="#0">Resend</button>
                        </div>
                    </div>

                </div>
            </div>
        </main>

        <!-- Page footer -->

    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('otp-form')
            const inputs = [...form.querySelectorAll('input[type=tel]')]
            const submit = form.querySelector('button[type=submit]')

            const handleKeyDown = (e) => {
                if (
                    !/^[0-9]{1}$/.test(e.key) &&
                    e.key !== 'Backspace' &&
                    e.key !== 'Delete' &&
                    e.key !== 'Tab' &&
                    !e.metaKey
                ) {
                    e.preventDefault()
                }

                if (e.key === 'Delete' || e.key === 'Backspace') {
                    const index = inputs.indexOf(e.target);
                    if (index > 0) {
                        inputs[index - 1].value = '';
                        inputs[index - 1].focus();
                    }
                }
            }

            const handleInput = (e) => {
                const {
                    target
                } = e
                const index = inputs.indexOf(target)
                if (target.value) {
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus()
                    } else {
                        submit.focus()
                    }
                }
            }

            const handleFocus = (e) => {
                e.target.select()
            }

            const handlePaste = (e) => {
                e.preventDefault()
                const text = e.clipboardData.getData('text')
                if (!new RegExp(`^[0-9]{${inputs.length}}$`).test(text)) {
                    return
                }
                const digits = text.split('')
                inputs.forEach((input, index) => input.value = digits[index])
                submit.focus()
            }

            inputs.forEach((input) => {
                input.addEventListener('input', handleInput)
                input.addEventListener('keydown', handleKeyDown)
                input.addEventListener('focus', handleFocus)
                input.addEventListener('paste', handlePaste)
            })
        })
    </script>

    <script>
        const myTimeout = setTimeout(myGreeting, 90000);

        function myGreeting() {
            timer.stop();
            document.getElementById("continue-btn").disabled = true;
            document.getElementById("continue-btn").classList.remove("bg-indigo-500");
            document.getElementById("continue-btn").classList.remove("hover:bg-indigo-600");

            document.getElementById("continue-btn").classList.add("bg-gray-500");
            document.getElementById("resend-btn").disabled = false;
            document.getElementById("resend-btn").classList.add("text-indigo-500");
        }
    </script>
    <script>
        class Timer {
            constructor() {
                this.isRunning = false;
                this.startTime = 0;
                this.overallTime = 0;
            }

            _getTimeElapsedSinceLastStart() {
                if (!this.startTime) {
                    return 0;
                }

                return Date.now() - this.startTime;
            }

            start() {
                if (this.isRunning) {
                    return console.error('Timer is already running');
                }

                this.isRunning = true;

                this.startTime = Date.now();
            }

            stop() {
                if (!this.isRunning) {
                    return console.error('Timer is already stopped');
                }

                this.isRunning = false;

                this.overallTime = this.overallTime + this._getTimeElapsedSinceLastStart();
            }

            reset() {
                this.overallTime = 0;

                if (this.isRunning) {
                    this.startTime = Date.now();
                    return;
                }

                this.startTime = 0;
            }

            getTime() {
                if (!this.startTime) {
                    return 0;
                }

                if (this.isRunning) {
                    return this.overallTime + this._getTimeElapsedSinceLastStart();
                }

                return this.overallTime;
            }
        }

        const timer = new Timer();
        timer.start();
        setInterval(() => {
            const timeInSeconds = Math.round(timer.getTime() / 1000);
            document.getElementById('time').innerText = timeInSeconds;
        }, 100)


        function resend() {

            timer.reset();
            timer.start();

            document.getElementById("continue-btn").disabled = false;
            document.getElementById("continue-btn").classList.add("bg-indigo-500");
            document.getElementById("continue-btn").classList.add("hover:bg-indigo-600");

            document.getElementById("continue-btn").classList.remove("bg-gray-500");
            document.getElementById("resend-btn").disabled = true;
            document.getElementById("resend-btn").classList.remove("text-indigo-500");

            const myTimeout = setTimeout(myGreeting, 90000);

        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('verification-pay.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\verification-pay\verify-code.blade.php ENDPATH**/ ?>