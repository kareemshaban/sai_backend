<?php

namespace App\Jobs;

use App\Http\Controllers\Api\HelperController;
use App\Models\Market\MarketProduct;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckOutOfStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected MarketProduct $product;
    protected  $quantity;
    protected HelperController $helper;

    public function __construct(MarketProduct $product,$quantity,HelperController $helper)
    {
        //
        $this->product = $product;
        $this->quantity = $quantity;
        $this->helper = $helper;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->helper->sendAdminNotification([
            "title_en" => __('api.out of stock title',[],'en'),
            "title_ar" => __('api.out of stock title',[],'ar'),
            "message_en" => __('api.out of stock body',[],'en').' : '.$this->quantity,
            "message_ar" => __('api.out of stock body',[],'ar').' : '.$this->quantity,
            'image' => isset($this->product->images[0]) ?  $this->product->images[0]->image_path : env('PROFILE_IMAGE_DEFAULT'),
            'type' => "product",
            'id' => $this->product->id,
        ]);
    }
}
