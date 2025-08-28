<?php

namespace App\Observers;

use App\Http\Controllers\Api\HelperController;
use App\Jobs\SendFollowNotification;
use App\Models\FriendRequest;

class FollowingObserver
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    /**
     * Handle the Product "created" event.
     */

    public function created(FriendRequest $friendRequest): void
    {
        dispatch(new SendFollowNotification($friendRequest->sender,$friendRequest->reciever,"follow",$this->helper))
            ->onConnection('database');
    }

    public function deleting(FriendRequest $friendRequest)
    {
        // Do some stuff before delete
        dispatch(new SendFollowNotification($friendRequest->sender,$friendRequest->reciever,"unfollow",$this->helper))
        ->onConnection('database');
    }

}
