<?php

namespace App\Http\Controllers\Games;
use App\Models\game;
use App\Models\game_sub;
use App\Models\User;
use App\Models\win;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class GameSubController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        

   


        $lastGame = game::latest()->where('state',0)->first();
       

return $lastGame;

   
    


    }




 



    function getWinner()
    {

        $lastGame = game::latest()->where('state',0)->first();
      
        $query = DB::table('game_subs')
            ->select('item', DB::raw('COUNT(*) as count'))
            ->where('game_id', $lastGame->id)
            ->groupBy('item')
            ->orderBy('count', 'asc')
            ->first();
    
        if ($query) {


          $winners= game_sub::where('item',$query->item)->where('game_id', $lastGame->id)->get();
       foreach($winners as $data){
       
          $win=new win();
          $win->user_id=$data->user_id;
          $win->game_id=$data->game_id;
          $win->item=$data->item;
          $win->price=10;
          $win->save();
       
       
        }
          
          return $winners;

            
        }
    
        return null;
    }




    function setWin(Request $request)
    {

        


          $winners= game_sub::where('item',$request->item)->where('game_id', $request->id)->get();
       foreach($winners as $data){
       
          $win=new win();
          $win->user_id=$data->user_id;
          $win->game_id=$data->game_id;
          $win->item=$data->item;
          $win->price=10;
          $win->save();
       
       
        }
          
          return $winners;

            
        
    
     
    }
    function getWinner1()
    {

        $lastGame = game::latest()->where('state',0)->first();
      
        $query = DB::table('game_subs')
            ->select('item', DB::raw('COUNT(*) as count'))
            ->where('game_id', $lastGame->id)
            ->groupBy('item')
            ->orderBy('count', 'asc')
            ->first();
    
        if ($query) {


          $winners= game_sub::where('item',$query->item)->where('game_id', $lastGame->id)->get();
       foreach($winners as $data){
       
          $win=new win();
          $win->user_id=$data->user_id;
          $win->game_id=$data->game_id;
          $win->item=$data->item;
          $win->price=10;
          $win->save();
       
       
        }
          
          return $winners;

            
        }
    
        return null;
    }
    public function select_veg(Request $request)
    {
        $user=User::all()->where('id',$request->token)->first();
        
           if(is_null($user)){

                $message=[
                    'title' =>"Not Found",
                'body' =>"المستخدم غير موجود"];
                return response()->json($message,404);

            } else{


                $lastGame = game::where('id',$request->id)->first();
                if($lastGame->state==0){


                    $select=new game_sub();
                    $select->user_id=$user->id;
                    $select->game_id=$lastGame->id;
                    $select->item=$request->item;
                    $select->save();
                    return $select;


                }
          
            }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(game_sub $game_sub)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(game_sub $game_sub)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, game_sub $game_sub)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(game_sub $game_sub)
    {
        //
    }
}
