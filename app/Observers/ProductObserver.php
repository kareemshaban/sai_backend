<?php

namespace App\Observers;


use App\Jobs\CheckOutOfStock;
use App\Models\Market\MarketProduct;
use App\Http\Controllers\Api\HelperController;

class ProductObserver
{


    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    /**
     * Handle the Product "created" event.
     */
    public function created(MarketProduct $product): void
    {
        //
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(MarketProduct $product): void
    {
        //
        if($product->isDirty('quantity'))
        {
            $quantity = $product->quantity;
            if($product->checkOutOfStock()){
                dispatch(new CheckOutOfStock($product,$quantity,$this->helper))->onConnection('database');
            }
        }
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(MarketProduct $product): void
    {
        //
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(MarketProduct $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(MarketProduct $product): void
    {
        //
    }
}
