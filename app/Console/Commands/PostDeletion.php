<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\Report;
use Illuminate\Console\Command;

class PostDeletion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:post-deletion';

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
        $reports = Report::where('type','post')->get();

        foreach($reports as $report)
        {
            $reportable_id = $report->reportable_id;
            $post = Post::where('id',$reportable_id)->first();
            if($post != null){
                $post->delete();
            }
        }
    }
}
