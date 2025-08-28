<?php
// app/Listeners/LogTestEvent.php
namespace App\Listeners;

use App\Events\TestEvent;
use Illuminate\Support\Facades\Log;

class LogTestEvent
{
    /**
     * معالجة الحدث.
     *
     * @param  TestEvent  $event
     * @return void
     */
    public function handle(TestEvent $event)
    {
        // قم بتسجيل الرسالة في السجلات أو تنفيذ أي عملية أخرى
        Log::info('تم استقبال الحدث: ' . $event->message);
    }
}
