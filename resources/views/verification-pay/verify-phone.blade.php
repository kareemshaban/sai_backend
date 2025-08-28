@extends('verification-pay.app')
<style>
    [dir=rtl] .iti--allow-dropdown .iti__country-container {
        left: 0!important;
        right: auto!important;
    }

    [dir=rtl] input.iti__tel-input, [dir=rtl] input.iti__tel-input[type=text], [dir=rtl] input.iti__tel-input[type=tel] {
    padding-right: var(--iti-selected-country-arrow-padding);
    /* padding-left: var(--iti-input-padding); */
    margin-right: 20px!important;
    padding-left: 63px!important;
    }
</style>
@section('content')
    <!--content-->
    <div class="relative font-inter antialiased">

        <main class="relative min-h-screen flex flex-col justify-center bg-slate-50 overflow-hidden">
            <div class="w-full max-w-6xl mx-auto px-4 md:px-6 py-24">
                <div class="flex justify-center text-center">

                    <div class="max-w-md mx-auto bg-white px-4 sm:px-10 py-24 rounded-xl shadow">
                        <header class="mb-8">
                            <h1 class="text-2xl font-bold mb-1">{{ trans('api.Mobile Phone Verification') }}</h1>
                            <p class="text-[15px] text-slate-500">{{ trans('api.Enter your mobile phone in sailive app') }}
                            </p>
                        </header>
                        <form action="{{ route('verify.phone') }}" method="POST" id="otp-form">
                            @csrf
                            <div class="flex items-center justify-center" style="direction: ltr!important">
                                <input  id="phone" type="tel" name="phone"
                                    class="w-80 h-10  font-bold  bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded p-4 outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100" />

                                <input  type="hidden" name="validation_error" id="validation_error"
                                    value="{{ $errors->first('phone') }}" />
                                <input type="hidden" name="code" id="code">

                                <p id="error-msg" style="display: none"></p>
                                <p id="valid-msg" style="display: none"></p>
                            </div>
                            <div class="max-w-[260px] mx-auto mt-6">
                                <button type="submit"
                                    class="w-full inline-flex justify-center whitespace-nowrap rounded-lg bg-indigo-500 px-3.5 py-2.5 text-sm font-medium text-white shadow-sm shadow-indigo-950/10 hover:bg-indigo-600 focus:outline-none focus:ring focus:ring-indigo-300 focus-visible:outline-none focus-visible:ring focus-visible:ring-indigo-300 transition-colors duration-150">
                                    {{ trans('api.Request verification code') }}
                                </button>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </main>

        <!-- Page footer -->

    </div>
    <!--content-->



    @push('scripts')

        <script>
            const errorMsg = document.querySelector("#error-msg");
            const validMsg = document.querySelector("#valid-msg");



            const input = document.querySelector("#phone");



            const validationError = document.querySelector('#validation_error');
            if (validationError.value != "") {
                input.style.borderColor = "red";
            }



            const iti = window.intlTelInput(input, {
                initialCountry: "auto",
                geoIpLookup: callback => {
                    fetch("https://ipapi.co/json")
                        .then(res => res.json())
                        .then(data => {
                            callback(data.country_code)
                            document.querySelector("#code").value = data.dialCode
                        })
                        .catch(() => callback("us"));
                },
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.7/build/js/utils.js",
            })


            const reset = () => {
                input.classList.remove("error");
                errorMsg.innerHTML = "";
                errorMsg.classList.add("hide");
                validMsg.classList.add("hide");
                console.log(iti.getSelectedCountryData().dialCode);

                document.querySelector("#code").value = iti.getSelectedCountryData().dialCode

            };
            const showError = (msg) => {
                input.classList.add("error");
                errorMsg.innerHTML = msg;
                errorMsg.classList.remove("hide");
            };
            const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

            // on click button: validate
            input.addEventListener('input', () => {
                //reset();
                if (!input.value.trim()) {
                    showError("Required");
                } else if (iti.isValidNumber()) {
                    validMsg.classList.remove("hide");
                } else {
                    const errorCode = iti.getValidationError();
                    const msg = errorMap[errorCode] || "Invalid number";
                    showError(msg);
                }

            });

            // on keyup / change flag: reset
            input.addEventListener('change', reset);
            input.addEventListener('keyup', reset);
            input.addEventListener('countrychange', reset);
        </script>
    @endpush


@endsection
