@extends('verification-pay.app')

@section('content')

<section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16">
  <div class="mx-auto max-w-2xl px-4 2xl:px-0">

    <div class="space-y-4 sm:space-y-2 rounded-lg border border-gray-100 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-800 mb-6 md:mb-8">

        <div class="flex" style="align-items: center;">
        <img src="{{ asset('success.png') }}" class="mr-3">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white sm:text-2xl mb-2">
           {{ trans('api.Payment successfully') }} .</h2>
        </div>

        <p class="text-gray-500 dark:text-gray-400 mb-6 md:mb-8">
            {{ trans('api.payment details') }}
        </p>

        <hr>

        <dl class="sm:flex items-center justify-between gap-4">
            <dt class="font-normal mb-1 sm:mb-0 text-gray-500 dark:text-gray-400">{{ trans('api.gold_count') }} : </dt>
            <dd class="font-medium text-gray-900 dark:text-white sm:text-end">
                {{ Session::get('gold_val') ?? 0 }}
            </dd>
        </dl>

        <!-- <dl class="sm:flex items-center justify-between gap-4">
            <dt class="font-normal mb-1 sm:mb-0 text-gray-500 dark:text-gray-400">{{ trans('api.sar_val') }} : </dt>
            <dd class="font-medium text-gray-900 dark:text-white sm:text-end">
                {{ (Session::get('gold_val') * 130) ?? 0 }}
            </dd>
        </dl> -->

      <div class="flex">
        <a href="{{route('api.buy.coins')}}" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
            {{ trans('api.return buy coins') }}
        </a>
       </div>

    </div>

  </div>
</section>

@endsection
