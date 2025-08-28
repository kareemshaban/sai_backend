<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function error_message($errors)
    {
        $messages = [];
        foreach($errors->all() as $error)
        {
            return $message=implode("\n",$messages);
        }
    }

    public function sendMarketError($errors, $code)
    {
        return response()->json([
            'sucess' => false,
            'message' => sizeof($errors) > 0 ? $errors[0]['message'] : 'Invalid Input!',
            'errors' => $errors],
            $code);
    }

    public function sendMarketResponse($success = true,$message,$data = null,$code = 200)
    {
        return response()->json([
            'success' => $success,
            'data' => $data,
            'message' => $message,
        ],
        $code);
    }

    public function errorProcessor($validator)
    {
        $err_keeper = [];
        foreach ($validator->errors()->getMessages() as $index => $error) {
            array_push($err_keeper, ['code' => $index, 'message' => $error[0]]);
        }
        return $err_keeper;
    }
}
