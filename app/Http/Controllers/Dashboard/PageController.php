<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\CommonQuestion;
use Illuminate\Http\Request;

class PageController extends Controller
{
    //
    public function index()
    {
        //if(!auth()->user()->can('edit-page'))abort(403);

        $page_name = trans('dashboard.app_pages');
        $pages = Page::all();
        return view('app-pages.index',['page_name'=>$page_name,'pages'=>$pages]);
    }

    public function edit($id)
    {
        //if(!auth()->user()->can('edit-page'))abort(403);

        $page_name = trans('dashboard.edit_page');
        $page = Page::findOrFail($id);
        
        $faqs = CommonQuestion::all();
        
        return view('app-pages.edit',['page_name'=>$page_name,'page'=>$page,'faqs'=>$faqs]);
    }

    public function update(Request $request,$id)
    {
        
        // dd($request->all());
        
        //if(!auth()->user()->can('edit-page'))abort(403);
        
         $faqs = CommonQuestion::all();
        
        $page = Page::findOrFail($id);
            
        if($page->id != 4){    
            $validate = $request->validate([
                'description_ar' => 'required',
                'description_en' => 'required',
            ]);
    
        
    
            $page->update([
                
                'content' => [
                    'ar' => $request->description_ar,
                    'en' => $request->description_en,
                ],
            ]);
        }
        else{
            
            foreach($faqs as $faq)
            {
                if(isset($request['en_question_title_edit_'.$faq->id]))
                {
                    $faq->question_en =  $request['en_question_title_edit_'.$faq->id];
                    $faq->question_ar =  $request['ar_question_title_edit_'.$faq->id];
                    
                    
                    $faq->answer_en =  $request['en_question_answer_edit_'.$faq->id];
                    $faq->answer_ar =  $request['ar_question_answer_edit_'.$faq->id];
                    
                    $faq->save();  
                }

            }
        
         if(isset($request->group_question)){
                $questions = explode(',', $request->group_question);
                
                if(count($questions)>0){
                    
                    foreach($questions as $key=>$value){

                        $question = new CommonQuestion();
                        
                        if($request['en_question_title_'.$value]){
                        
                            $question->question_en = $request['en_question_title_'.$value];
                            $question->question_ar = $request['en_question_title_'.$value];
                            
                            
                            $question->answer_en = $request['en_question_answer_'.$value];
                            $question->answer_ar = $request['ar_question_answer_'.$value];
    
                            $question->save();
                        
                        }
                        
                    }
                }
            }
            
        }
        
            

            
            
            

        return redirect()->route('admin.pages')->with('success',trans('dashboard.edit_message'));
    }
}
