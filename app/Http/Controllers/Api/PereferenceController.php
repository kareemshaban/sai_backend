<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PereferenceListResource;
use App\Models\User;
use App\Models\Pereference;

use Illuminate\Http\Request;

class PereferenceController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }
    
    public function getListPereferences()
    {
       $pereferences = Pereference::with('pereference_options')->get();
       return $this->helper->sendResponse(PereferenceListResource::collection($pereferences),'pereferences list');
    }
}