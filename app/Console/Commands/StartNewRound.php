<?php

namespace App\Console\Commands;
use App\Models\game;
use Illuminate\Console\Command;
use Carbon\Carbon;
class StartNewRound extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'game:round';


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

        // if (time() % 35 !== 0) {
        //     return;
        // }
       

            $lastGame = game::latest()->where('state',0)->first();
            if(!is_null($lastGame)){
                $currentDate = Carbon::now();

                $timeDifference = $currentDate->diffInSeconds($lastGame->start_at);
                if($timeDifference>=60){
                    $lastGame->state=1;
                        $lastGame->save();
                }



            }
            else{

                $game=new game();
                $game->state=0;
                $game->start_at = Carbon::now();
                $game->round_number= rand(1, 9999);
                $game->save();

            }
     
    }
}
