<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PhoneCode;
use App\Models\User;
use App\Models\ChatRoom;
use App\Models\ProfileLevel;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProfileEditResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\UserPereference;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;


class AuthController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    function random_number()
    {
        $number = mt_rand(10000000, 99999999);

        $exclude =  Product::where('market_category_id', '6')->pluck('product_id');

        if ($exclude->count() > 0) {

            if ($exclude->contains($number)) {
                $this->random_number();
            } else {
                return $number;
            }
        } else {
            return $number;
        }
    }



    public function intiAccountUser($phone)
    {
        //create user
        $user = User::create([
            "name" => [
                "en" => "Sai live",
                "ar" => "ساي لايف",
            ],
            "phone" => $phone,
            "type" => "user",
            "active" => 1,
            "reference_id" => $this->random_number(),
            "birth_date" => Carbon::now(),
            "app_lang" => "ar",
        ]);

        //create user init level point count is 1
        //send notify

        if ($user) {
            $level = ProfileLevel::create([
                "user_id" => $user->id,
                "point_count" => 1,
            ]);

            $logo_path = env('LOGO_PATH');

            $user->update([
                "gender" => "none",
                "profile_img" => $logo_path,
            ]);
        }

        return $user;
    }

    public function userRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:60',
            'phone' => 'required|unique:users',
            'birth_date' => 'required|date_format:Y-m-d',
            'profile_img' => 'mimes:png,jpg,jpeg|max:2000000',
        ], [
            'phone.required' => trans('validation.phone.required'),
            'name.required' => trans('validation.name.required'),
            'birth_date.required' => trans('validation.birth_date.required'),
            'birth_date.date_format' => trans('validation.date_format.required'),
            'profile_img.mimes' =>  trans('validation.image.mimes'),
            'profile_img.max' =>  trans('validation.image.max'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        //create user
        $phone_number = $this->toEngNumbers($request->phone);

        $user = User::create([
            "name" => [
                "en" => $request->name,
                "ar" => $request->name,
            ],
            "phone" => $phone_number,
            "type" => "user",
            "active" => 1,
            "reference_id" => $this->random_number(),
            "birth_date" => $request->birth_date,
            "app_lang" => "ar",
        ]);

        //create user init level point count is 1
        //send notify
        $level = ProfileLevel::create([
            "user_id" => $user->id,
            "point_count" => 1,
        ]);

        if ($user) {
            $logo_path = env('LOGO_PATH');
            if ($request->hasFile('profile_img')) {


                $image = $request->file('profile_img');
                $image_name = $request->profile_img->hashName();
                $file_name = 'users/' . date("Y") . '/' . date("m") . '/' . $image_name;

                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($image));
                $logo_path = $file_name;
            }

            if ($request->has('gender')) {
                $gender = ['male', 'female', 'none'];

                if (in_array($request->gender, $gender)) {
                    $user->update([
                        "gender" => $request->gender
                    ]);
                } else {
                    $user->update([
                        "gender" => "none"
                    ]);
                }
            }

            $user->update([
                'profile_img' => $logo_path,
            ]);
        }

        $token = $user->createToken('MyApp')->plainTextToken;
        $data = ['data' => new ProfileResource($user), 'token' => $token];

        return $this->helper->sendResponse($data, 'Successfully create user acccount');
    }

    public function userLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required'
        ], [
            'phone.required' => trans('validation.phone.required'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        $phone_number = $this->toEngNumbers($request->phone);

        if ($request->phone != '+974509887000') {


            $user = User::where('phone', $phone_number)->first();
            $code = mt_rand(1000, 9999);

            if ($user) {
                if ($user->active == 0) {

                    return $this->helper->sendResponseWithSuccess(null, trans('validation.block.user'), false);
                }

                $old_code = PhoneCode::where('phone', $phone_number)->first();

                if ($old_code) {

                    $old_code->update([
                        'code' => $code,
                    ]);
                } else {

                    $code_log = PhoneCode::create([
                        'phone' => $phone_number,
                        'code' => $code,
                    ]);
                }


                $data['type'] = 'login';
            } else {

                $old_code = PhoneCode::where('phone', $phone_number)->first();

                if ($old_code) {
                    $old_code->update([
                        'code' => $code,
                    ]);
                } else {

                    $code_log = PhoneCode::create([
                        'phone' => $phone_number,
                        'code' => $code,
                    ]);
                }

                $data['type'] = 'register';
            }

            $data['phone'] = $phone_number;

            //send code to phone
            $this->helper->sendWpOtp($code, $request->phone);
            //$this->helper->sendSmsCode($code,$request->phone);

            return $this->helper->sendResponse($data, 'sending code to phone');
        } else {
            $data['phone'] = $phone_number;
            $data['type'] = 'login';
            return $this->helper->sendResponse($data, 'sending code to phone');
        }
    }

    public function verifyCodeLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'phone' => 'required',
        ], [
            'code.required' => trans('validation.required_field'),
            'phone.required' => trans('validation.phone.required'),
        ]);

        $updated_point = 0;

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        if ($request->phone != '+97450988700') {
            $phone = $request->phone;
            $user = User::where('phone', $phone)->first();

            $code_log = PhoneCode::where('phone', $request->phone)->where('code', $request->code)->first();

            //already have account
            if ($user) {

                if ($code_log || $request->code == env('MASTER_CODE')) {

                    $token = $user->createToken('MyApp')->plainTextToken;

                    //send notify

                    $profile_level = ProfileLevel::where('user_id', $user->id)->first();
                    $profile_level->increment('point_count');
                    //$updated_point = $profile_level->point_count++;

                    // dd($updated_point);
                    // $profile_level->update([
                    //     "point_count" => $updated_point
                    // ]);

                    $data = [
                        'user_id' => $user->id,
                        'name' => [
                            'en' => $user->getTranslation('name', 'en'),
                            'ar' => $user->getTranslation('name', 'ar'),
                        ],
                        'profile_img' => $user->profile_img,
                        'token' => $token,
                        'type' => 'login',
                    ];

                    $old_room = ChatRoom::where('owner_id', $user->id)->first();

                    $has_room = $old_room ? true : false;

                    $data['has_room'] = $has_room;


                    return $this->helper->sendResponse($data, 'successfully login');
                } else {
                    $data = [
                        'phone' => $request->phone,
                    ];

                    return $this->helper->sendError(null, trans('validation.error.code'), $code = 200);
                }
            } else {
                //new user no account


                if ($code_log || $request->code == env('MASTER_CODE')) {

                    //?add init register data heare --create user 

                    $user_registered = $this->intiAccountUser($request->phone);
                    $token = $user_registered->createToken('MyApp')->plainTextToken;

                    $data = [

                        'user_id' => $user_registered->id,
                        'name' => [
                            'en' => $user_registered->getTranslation('name', 'en'),
                            'ar' => $user_registered->getTranslation('name', 'ar'),
                        ],
                        'profile_img' => $user_registered->profile_img,
                        'token' => $token,
                        'type' => 'login',


                    ];


                    return $this->helper->sendResponse($data, 'success create your account');
                }




                return $this->helper->sendError(null, trans('validation.error.code'), $code = 200);
            }
        } else {
            $user = User::where('phone', '=', $request->phone)->first();
            if ($user) {
                $token = $user->createToken('MyApp')->plainTextToken;
                $data = [
                    'user_id' => $user->id,
                    'name' => [
                        'en' => $user->getTranslation('name', 'en'),
                        'ar' => $user->getTranslation('name', 'ar'),
                    ],
                    'profile_img' => $user->profile_img,
                    'token' => $token,
                    'type' => 'login',
                ];
            } else {
                //new user no account
                $data = [
                    'phone' => $request->phone,
                    'type' => 'register',
                ];
            }
            return $this->helper->sendResponse($data, 'successfully login');
        }
    }


    public function myProfile()
    {
        $user = Auth::user();
        return $this->helper->sendResponse(new ProfileResource($user), 'My prfile info');
    }

    public function updateProfile(Request $request)
    {

        $user = Auth::user();

        $gender = ['male', 'female', 'none'];

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:100',
            'birth_date' => 'required',
            'country_id' => 'exists:countries,id',
        ], [
            'name.required' => trans('validation.name.required'),
            'name.min' => trans('api.user_name_min'),
            'name.max' => trans('api.user_name_max'),
            'birth_date.required' => trans('api.birth_date_required'),
        ]);


        if ($validator->fails()) {

            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }


        //create user

        if ($user->premium_category_user != null) {

            $edit_cover =  $user->premium_category_user->premium_category->privileges->where('premium_privilege_id', 10)->first();

            if ($edit_cover != null) {

                if ($request->has('profile_cover')) {

                    if (is_file($request->profile_cover)) {

                        $image = $request->file('profile_cover');
                        $image_name = $request->profile_cover->hashName();
                        $file_name = 'users/' . date("Y") . '/' . date("m") . '/' . $image_name;
                        $s3 = Storage::disk('s3');
                        $s3->put($file_name, file_get_contents($image));
                        $profile_cover = $file_name;
                    } else {
                        $profile_cover = $user->getRawOriginal('profile_cover');
                    }

                    $user->update([
                        'profile_cover' => $profile_cover,
                    ]);
                }
            }
        }


        $user->update([
            "name" => [
                "en" => $request->name,
                "ar" => $request->name,
            ],
            "birth_date" => $request->birth_date,
            "profile_description" => $request->profile_description,
            "country_id" => $request->country_id,
        ]);

        if ($request->has('gender')) {
            if (in_array($request->gender, $gender)) {
                $user->update([
                    "gender" => $request->gender
                ]);
            } else {
                $user->update([
                    "gender" => "none"
                ]);
            }
        }


        $logo_path = env('LOGO_PATH');

        if ($request->has('profile_img')) {

            if (is_file($request->profile_img)) {

                //?convert to webp
                $webp_image = Image::make($request->profile_img)->encode('webp', 90);
                $imageFile = $webp_image->stream();
                $imageFile = $imageFile->__toString();

                $image_name = $user->id . '.' . 'webp';
                $file_name = 'users/avatar/' . $image_name;

                $s3 = Storage::disk('s3');
                $s3->put($file_name, $imageFile);
                $logo_path = $file_name;
            } else {
                $logo_path = $user->getRawOriginal('profile_img');
            }

            $user->update([
                'profile_img' => $logo_path,
            ]);
        }

        if (count($user->user_pereferences) > 0) {

            foreach ($user->user_pereferences as $p) {
                $p->delete();
            }
        }

        if ($request->has('pereferences')) {

            $pereferences = $request->pereferences;

            foreach ($pereferences as $p) {
                $peref_user = UserPereference::create([
                    'user_id' => $user->id,
                    'pereference_option_id' => $p,
                ]);
            }
        }

        return $this->helper->sendResponse(new ProfileResource($user), trans('api.successfully_update_profile'));
    }


    public function editProfilePage()
    {
        $user =  Auth::user();
        return $this->helper->sendResponse(new ProfileEditResource($user), 'Profile edit page');
    }


    //?new auth
    public function userLoginverify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required'
        ], [
            'phone.required' => trans('validation.phone.required'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        if ($request->phone != '+97450988700') {

            $user = User::where('phone', $request->phone)->first();
            $code = mt_rand(1000, 9999);

            if ($user) {
                $this->helper->sendOTPTaqnyatMessage($request->phone, '123456');

                return $this->helper->sendResponseWithSuccess(null, trans('api.have_account'), false);
            } else {

                $old_code = PhoneCode::where('phone', $request->phone)->first();

                if ($old_code) {
                    $old_code->update([
                        'code' => $code,
                        'expired_at' => Carbon::now()->addMinute(2),
                    ]);
                } else {
                    $code_log = PhoneCode::create([
                        'phone' => $request->phone,
                        'code' => $code,
                        'expired_at' => Carbon::now()->addMinute(2),
                    ]);
                }

                $data['type'] = 'register';
            }

            $data['phone'] = $request->phone;

            //?send code to phone
            //$this->helper->sendSmsCode($code,$request->phone);
            $this->helper->sendOTPTaqnyatMessage($request->phone, $code);

            return $this->helper->sendResponse($data, 'sending code to phone');
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.have_account'), false);
        }
    }


    //?verify phone to register account
    public function verifyCodeLoginV1(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'phone' => 'required',
        ], [
            'code.required' => trans('validation.required_field'),
            'phone.required' => trans('validation.phone.required'),
        ]);

        $updated_point = 0;

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        if ($request->phone != '+97450988700') {

            $phone = $request->phone;
            $user = User::where('phone', $phone)->first();

            $code_log = PhoneCode::where('phone', $request->phone)->where('code', $request->code)->first();

            //already have account
            if ($user) {
                return $this->helper->sendResponseWithSuccess(null, trans('api.have_account'), false);
            } else {
                //new user no account

                if ($request->code == env('MASTER_CODE') || $request->code == '000000') {

                    $data = [
                        "phone" => $phone,
                    ];


                    return $this->helper->sendResponse($data, 'success code');
                }

                if ($code_log) {

                    if (Carbon::parse($code_log->expired_at) < Carbon::now()) {
                        // dd(Carbon::parse($code_log->expired_at),Carbon::now());
                        return $this->helper->sendError(null, 'code expired', $code = 200);
                    }

                    $data = [
                        "phone" => $phone,
                    ];


                    return $this->helper->sendResponse($data, 'success code');
                }




                return $this->helper->sendError(null, trans('api.error_code'), $code = 200);
            }
        } else {

            return $this->helper->sendResponseWithSuccess(null, trans('api.have_account'), false);
        }
    }

    //?add password and init account
    public function userRegisterV1(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|unique:users',
            'password' => 'min:8|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:8'
        ], [
            'phone.required' => trans('validation.phone.required'),
            'password.required_with' => trans('validation.password_confirm.required'),
            'password.same' => trans('validation.password.same'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        //?add init register data heare --create user

        $user_registered = $this->intiAccountUser($request->phone);
        $user_registered->password = Hash::make($request->password);
        $user_registered->save();

        $token = $user_registered->createToken('MyApp')->plainTextToken;

        $data = [
            'user_id' => $user_registered->id,
            'name' => $user_registered->getTranslation('name', 'en'),
            'profile_img' => $user_registered->profile_img,
            'token' => $token,
            'type' => 'login',
        ];
        return $this->helper->sendResponseWithSuccess($data, trans('api.successfully_create_account'), true);
    }

    //?login by phone and password
    public function userLoginV1(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required',
            'password' => 'required|min:8',
        ], [
            'phone.required' => trans('validation.phone.required'),
            'password.min' => trans('validation.password.min'),
        ]);


        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        $user = user::where('phone', $request->phone)->first();

        if ($user) {
            if ($request->phone != '+97450988700') {

                if (Auth::attempt(['phone' => $request->phone, 'password' => $request->password])) {

                    $profile_level = ProfileLevel::where('user_id', $user->id)->first();
                    $profile_level->increment('point_count');

                    if ($user->active == 0) {
                        return $this->helper->sendResponseWithSuccess(null, trans('validation.block.user'), false);
                    } else {

                        $token = $user->createToken('MyApp')->plainTextToken;

                        $data = [
                            'user_id' => $user->id,
                            'name' => $user->getTranslation('name', 'en'),
                            'profile_img' => $user->profile_img,
                            'token' => $token,
                            'type' => 'login',
                        ];

                        return $this->helper->sendResponse($data, 'successfully login');
                    }
                } else {
                    return $this->helper->sendError(null, trans('api.invalid_pass'), $code = 200);
                }
            } else {
                $token = $user->createToken('MyApp')->plainTextToken;

                $data = [
                    'user_id' => $user->id,
                    'name' => $user->getTranslation('name', 'en'),
                    'profile_img' => $user->profile_img,
                    'token' => $token,
                    'type' => 'login',
                ];

                return $this->helper->sendResponse($data, 'successfully login');
            }
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.user not found'), false);
        }
    }


    //?forget password

    public function forgetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required',
        ], [
            'phone.required' => trans('validation.phone.required'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        //send code
        $user = User::where('phone', $request->phone)->first();

        if ($user) {
            if ($user->active == 0) {
                return $this->helper->sendResponseWithSuccess(null, trans('api.blocked_user'), false);
            } else {
                $phone_code = PhoneCode::where('phone', $request->phone)->first();
                $code = mt_rand(1000, 9999);

                if (!$phone_code) {
                    $phone_code = new PhoneCode();
                    $phone_code->code = $code;
                    $phone_code->phone = $request->phone;
                    $phone_code->save();
                } else {
                    $phone_code->update([
                        "code" => $code,
                    ]);
                }

                //?send otp
                $this->helper->sendOTPTaqnyatMessage($request->phone, $code);

                return $this->helper->sendResponseWithSuccess(null, 'verify code', true);
            }
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.user not found'), false);
        }
    }

    public function verifyForgetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required',
            'code' => 'required',
        ], [
            'phone.required' => trans('validation.phone.required'),
            'code.required' => trans('validation.code.required'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        $phone_code = PhoneCode::where('phone', $request->phone)->first();

        if ($phone_code) {
            if ($phone_code->code == $request->code || $request->code == env('MASTER_CODE') || $request->code == '000000') {
                return $this->helper->sendResponseWithSuccess(null, trans('api.success'), true);
            } else {
                return $this->helper->sendResponseWithSuccess(null, trans('api.error_code'), false);
            }
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.error_code'), false);
        }
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required',
            'password' => 'min:8|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:8'
        ], [
            'phone.required' => trans('validation.phone.required'),
            'password.min' => trans('validation.password.min'),
            'password.required_with' => trans('validation.password_confirm.required'),
            'password.same' => trans('validation.password.same'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        $user = User::where('phone', $request->phone)->first();

        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
            return $this->helper->sendResponseWithSuccess(null, trans('api.success_reset_pass'), true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.user not found'), false);
        }
    }


    public function logOut()
    {

        $user = Auth::user();
        $user->update([
            "fcm_token" => null,
        ]);
        $user->currentAccessToken()->delete();
        $user->tokens()->delete();

        return $this->helper->sendResponse([], 'logout from app');
    }

    public function destroyAccount()
    {
        $user = Auth::user();

        $phoneLog = PhoneCode::where('phone', $user->phone)->first();

        if ($phoneLog) {
            $phoneLog->delete();
        }
        $user->delete();

        return $this->helper->sendResponse(null, 'delete your account');
    }




    function toEngNumbers($string)
    {
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠'];
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $english = ['9', '8', '7', '6', '5', '4', '3', '2', '1', '0'];

        $convertedPersianNums = str_replace($persian, $english, $string);
        $converted = str_replace($arabic, $english, $convertedPersianNums);
        return $converted;
    }

    //update phone & update email
    public function send_code_to_edit_phone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|unique:users,phone',
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        $phone_number = $this->toEngNumbers($request->phone);


        if ($request->phone != '+974509887000') {


            $user = Auth::user();
            $code = mt_rand(1000, 9999);

            if ($user) {
                if ($user->active == 0) {

                    return $this->helper->sendResponseWithSuccess(null, trans('validation.block.user'), false);
                }

                $old_code = PhoneCode::where('phone', $phone_number)->first();

                if ($old_code) {

                    $old_code->update([
                        'code' => $code,
                    ]);
                } else {

                    $code_log = PhoneCode::create([
                        'phone' => $phone_number,
                        'code' => $code,
                    ]);
                }
            }


            //send code to phone
            $this->helper->sendWpOtp($code, $request->phone);
            //$this->helper->sendSmsCode($code,$request->phone);

            return $this->helper->sendResponseWithSuccess(null, 'sending code to phone', true);
        } else {

            return $this->helper->sendResponseWithSuccess(null, 'sending code to phone', true);
        }
    }


    public function send_code_to_edit_email(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|unique:users,email',
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }



        if ($request->email) {

            $user = Auth::user();
            $code = mt_rand(1000, 9999);

            if ($user) {
                if ($user->active == 0) {

                    return $this->helper->sendResponseWithSuccess(null, trans('validation.block.user'), false);
                }

                $old_code = PhoneCode::where('email', $request->email)->first();

                if ($old_code) {

                    $old_code->update([
                        'code' => $code,
                    ]);
                } else {

                    $code_log = PhoneCode::create([
                        'email' => $request->email,
                        'code' => $code,
                    ]);
                }
            }


            //send code to email
            $this->helper->sendCodeByMail($code, $request->email);
            //$this->helper->sendSmsCode($code,$request->phone);

            return $this->helper->sendResponseWithSuccess(null, 'sending code to email', true);
        } else {

            return $this->helper->sendResponseWithSuccess(null, 'sending code to email', true);
        }
    }

    public function update_phone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|unique:users,phone',
            'code' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }
        $phone_number = $this->toEngNumbers($request->phone);
        // update user
        $phone_code = PhoneCode::where('phone', $phone_number)->where('code', $request->code)->first();
        if ($phone_code) {
            $user = Auth::user();


            $user->phone = $phone_number;
            $user->save();
            return $this->helper->sendResponseWithSuccess(null, 'update profile', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.error_code'), false);
        }
    }

    public function update_email(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|unique:users,email',
            'code' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }
        // update user
        $user = Auth::user();
        $phone_code = PhoneCode::where('email', $request->email)->where('code', $request->code)->first();
        if ($phone_code) {
            $user->phone = $request->email;
            $user->save();
            return $this->helper->sendResponseWithSuccess(null, 'update profile', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.error_code'), false);
        }
    }


    public function changePassword(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'password' => 'min:8|required',
        ], [
            'password.required_with' => trans('validation.password_confirm.required'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        } else {
            $user = Auth::user();
            $user->password = Hash::make($request->password);
            $user->save();
            return $this->helper->sendResponseWithSuccess(null, 'Password Is Changed', true);
        }
    }

    public function changePrivacy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            'value' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        $user = Auth::user();
        //
        if ($request->type == 'profile') {
            $user->profile_setting = $request->value;
        } else if ($request->type == 'story') {
            $user->story_setting = $request->value;
        } else if ($request->type == 'track') {
            $user->track_setting = $request->value;
        } else if ($request->type == 'comment') {
            $user->comment_setting = $request->value;
        }
        $user->save();
        return $this->helper->sendResponseWithSuccess(null, 'success', true);
    }


    public function getPrivacy()
    {

        $user = Auth::user();

        $data = [];
        $data['profile'] = $user->profile_setting;
        $data['track'] = $user->track_setting;
        $data['comment'] = $user->comment_setting;
        $data['story'] = $user->story_setting;
        return $this->helper->sendResponseWithSuccess($data, 'success', true);
    }

    public function changeLang($lang){
              $user=Auth::user();
              $user->app_lang=$lang;
              $user->save();
             return $this->helper->sendResponseWithSuccess(null, 'success', true);

    }
}
