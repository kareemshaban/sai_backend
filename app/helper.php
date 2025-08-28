<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
// use Pusher\Pusher;

// function getUserOnlineCount(Pusher $pusher,$room_id){

//     $results = $pusher->get_users_info('presence-channel.'.$room_id);
//     $users_count = count($results->users); 
//     return $users_count;
// }

function uploadImage($file_path, $file)
{
    $file_path_upload = $file_path . date("Y") . '/' . date("m");
    $s3 = Storage::disk('s3');
    $file_name = $s3->putFileAs($file_path_upload, $file, $file->hashName());
    $img_path = $file_name;
    return $img_path;
}

function deleteFile($file)
{
    $storage = Storage::disk('s3');
    if($file != null){
        if($storage->exists($file)){
            $storage->delete($file);
        }else{
            Log::info("File does not exist.");
        }
    }
}

function deleteFiles(Array $files)
{
    $storage = Storage::disk('s3');

    try{
        $storage->delete($files);
    }
    catch(Exception $e)
    {
        Log::info("File does not exist.");
    }
}

function getImagePath($file_path)
{
    return env('AWS_PATH') . $file_path;
}

function checkMarketAdmin($market)
{
    return $market->user_id == auth()->user()->id ? true : false;
}

//base64UrlEncoded strings
function base64UrlEncode($text)
{
    return str_replace(
        ['+', '/', '='],
        ['-', '_', ''],
        base64_encode($text)
    );
}


function errorProcessor($validator)
{
    $err_keeper = [];
    foreach ($validator->errors()->getMessages() as $index => $error) {
        array_push($err_keeper, ['code' => $index, 'message' => $error[0]]);
    }
    return $err_keeper;
}

function sendError($errors, $code)
{
    return response()->json(
        [
            'message' => sizeof($errors) > 0 ? $errors[0]['message'] : 'Invalid Input!',
            'errors' => $errors
        ],
        $code
    );
}


function praseDistance($distance)
{
}
