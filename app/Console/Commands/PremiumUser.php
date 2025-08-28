<?php

namespace App\Console\Commands;

use App\Models\PremiumCategoryUser;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PremiumUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:premium-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $premium_users =  PremiumCategoryUser::where('expired_at','<',Carbon::now())
                                            ->where('is_expired',0)
                                            ->get();                                 

        Log::info($premium_users);     

        foreach($premium_users as $user)
        {
            $user->update([
                "is_expired" => 1
            ]);
        }

    }
}
