<?php

namespace App\Observers;

use App\Http\Controllers\Api\HelperController;
use App\Jobs\CheckOutOfStock;
use App\Models\Market\ProductOption;

class ProductOptionObserver
{

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    /**
     * Handle the ProductOption "created" event.
     */
    public function created(ProductOption $productOption): void
    {
        //
    }

    /**
     * Handle the ProductOption "updated" event.
     */
    public function updated(ProductOption $productOption): void
    {
        if($productOption->isDirty('qnt'))
        {
            if($productOption->checkOutOfStock())
            {
                dispatch(new CheckOutOfStock($productOption->product,$productOption->qnt,$this->helper))->onConnection('database');
            }

        }
    }

    /**
     * Handle the ProductOption "deleted" event.
     */
    public function deleted(ProductOption $productOption): void
    {
        //
    }

    /**
     * Handle the ProductOption "restored" event.
     */
    public function restored(ProductOption $productOption): void
    {
        //
    }

    /**
     * Handle the ProductOption "force deleted" event.
     */
    public function forceDeleted(ProductOption $productOption): void
    {
        //
    }
}
