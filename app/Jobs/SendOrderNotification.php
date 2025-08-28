<?php

namespace App\Jobs;

use App\Http\Controllers\Api\HelperController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendOrderNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $order;
    protected HelperController $helper;

    public function __construct($order,HelperController $helper)
    {
        //
        $this->order = $order;
        $this->helper = $helper;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        $this->helper->sendAdminNotification([
            "title_en" => __('api.new order title',[],'en'),
            "title_ar" => __('api.new order title',[],'ar'),
            "message_en" => __('api.new order body',[],'en').' '.$this->order->user->name,
            "message_ar" => __('api.new order body',[],'ar').' '.$this->order->user->name,
            'image' => $this->order->user->profile_img,
            'type' => "order",
            'id' => $this->order->id,
        ]);

    }
}
