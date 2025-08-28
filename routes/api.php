<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RTCBuilderController;
use App\Http\Controllers\Api\ChatRoomController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PereferenceController;
use App\Http\Controllers\Api\MarketController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\GiftController;
use App\Http\Controllers\Api\HelperController;
use App\Http\Controllers\Api\ChatMessageController;
use App\Http\Controllers\Api\RoomLevelController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ChatRoomStatisticsController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\PremiumController;
use App\Http\Controllers\Api\RoomLockController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Games\GameSubController;
use App\Http\Controllers\Api\RedeemController;
use App\Http\Controllers\Api\StoryController;
use App\Http\Controllers\Api\Storyv1Controller;

use App\Http\Controllers\Api\ReelController;
use App\Http\Controllers\Market\Dashboard\ProductController as MarketProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\Api\ZegoTokenGeneratorController;
use App\Models\Complaint;
use App\Models\Reel;
use Illuminate\Support\Facades\Route;
use Pusher\Pusher;
use App\Http\Controllers\Api\BaishunController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

use Illuminate\Support\Facades\Artisan;

Route::middleware('lang_app')->group(function () {

//games
Route::post('/get_sstoken', [BaishunController::class, 'getTokenSS']);
Route::post('/get_user_info', [BaishunController::class, 'getUserInfo']);
Route::post('/update_sstoken', [BaishunController::class, 'updateSSToken']);
Route::post('/change_balance', [BaishunController::class, 'changeBalance']);
Route::post('/game_list', [BaishunController::class, 'getGameList']);


Route::get('/run-tinker', function () {
    // يمكنك تنفيذ أي أمر Tinker هنا
    Artisan::call('tinker', ['command' => 'event(new App\Events\YourEvent("test data"))']);
    
    return 'تم تنفيذ الحدث عبر Tinker!';
});

Route::get('test-send-message', [ChatMessageController::class, 'testMessage']);


//?auth v1
Route::post('/user/v1/register-verification', [AuthController::class, 'userLoginverify']);
Route::post('/user/v1/verify-code', [AuthController::class, 'verifyCodeLoginV1']);
Route::post('/user/v1/register', [AuthController::class, 'userRegisterV1']);
Route::post('/user/v1/login', [AuthController::class, 'userLoginV1']);

Route::post('/user/v1/forget-password', [AuthController::class, 'forgetPassword']);
Route::post('/user/v1/verify-forget-password', [AuthController::class, 'verifyForgetPassword']);
Route::post('/user/v1/reset-password', [AuthController::class, 'resetPassword']);

Route::get('/global-statistics', [StatisticsController::class, 'globalScores']);
Route::get('/top-three-statistics', [StatisticsController::class, 'getTopThree']);
Route::post('/users-list', [UserController::class, 'getUsersList']);

Route::post('/user/login', [AuthController::class, 'userLogin'])->name('user.login');
Route::post('/user/verify-code', [AuthController::class, 'verifyCodeLogin'])->name('user.verify.code');
Route::post('/user/register', [AuthController::class, 'userRegister'])->name('user.register');

Route::get('/get-info', [UserController::class, 'getAppInfo'])->name('get.info');

Route::get('/user-join/{user_id}', [UserController::class, 'getUserJoinRoom'])->name('user.join');
Route::get('/join-room/{id}', [ChatRoomController::class, 'joinChatRoom'])->name('join.room')->middleware('auth:sanctum');
Route::get('/leave-room/{id}', [ChatRoomController::class, 'leaveChatRoom'])->name('leave.room');
Route::post('/leave-mic/{id}', [ChatRoomController::class, 'leaveMic'])->name('leave.mic');
Route::get('/user-chat-profile/{chat_id}/{user_id}', [ChatRoomController::class, 'userProfileChat']);

Route::post('/update-online-count/{id}', [ChatRoomController::class, 'updateOnlineStatue']);
Route::post('/update-online-room/{user_id}', [UserController::class, 'updateExistingRoomOnline']);

Route::get('/posts', [PostController::class, 'postsPage'])->name('posts');

Route::get('/all-tags', [HomeController::class, 'getAllTags']);

//update phone send_code_phone
Route::middleware('optional.auth')->group(function () {

Route::get('user/{id}/stories', [StoryController::class, 'userStories']);
Route::get('user/{id}/reels/v1', [Storyv1Controller::class, 'userStories']);

Route::get('user/{id}/reels', [ReelController::class, 'userReels']);
Route::get('user/reels/filter/{type}/{search}', [ReelController::class, 'filter']);

Route::get('user/stories', [StoryController::class, 'index']);
Route::get('user/reels/v1', [Storyv1Controller::class, 'index']);

Route::get('user/stories/show/{id}', [StoryController::class, 'show']);
Route::get('user/stories/show_story/{id}', [StoryController::class, 'showStory']);
Route::get('user/stories/get_views/{id}', [StoryController::class, 'getViews']);
Route::get('user/stories/get_comments/{id}', [StoryController::class, 'getComments']);


// 

Route::get('user/reels/show/{id}/v1', [Storyv1Controller::class, 'show']);
Route::get('user/reels/show_story/{id}/v1', [Storyv1Controller::class, 'showStory']);
Route::get('user/reels/get_views/{id}/v1', [Storyv1Controller::class, 'getViews']);
Route::get('user/reels/get_comments/{id}/v1', [Storyv1Controller::class, 'getComments']);

// 




Route::get('user/reels', [ReelController::class, 'index']);
Route::get('user/reels/show/{id}', [ReelController::class, 'show']);
Route::get('user/reels/get_comments/{id}', [ReelController::class, 'getComments']);
Route::get('user/reels/get_likes/{id}', [ReelController::class, 'getLikes']);
Route::get('user/reels/get_views/{id}', [ReelController::class, 'getViews']);
});
Route::prefix('user')->middleware(['auth:sanctum', 'user.active'])->name('user.')->group(function () {

    Route::post('/active_room_games', [BaishunController::class, 'activeGameRoom']);
    Route::post('/remove_room_games', [BaishunController::class, 'removeGameRoom']);

    //changePrivacy
    Route::post('privacy/change', [AuthController::class, 'changePrivacy']);
    Route::get('change_lang/{lang}', [AuthController::class, 'changeLang']);

    //getPrivacy
    Route::get('privacy', [AuthController::class, 'getPrivacy']);


    //send complaint
    Route::post('complaint/send', [ReportController::class, 'storeComplaint']);

    //stories
    Route::post('stories/store', [StoryController::class, 'store']);
    Route::get('stories/delete/{id}', [StoryController::class, 'delete']);

      //reels
      Route::post('reels/store/v1', [Storyv1Controller::class, 'store']);
      Route::get('reels/delete/{id}/v1', [Storyv1Controller::class, 'delete']);

    //delete_file
    Route::get('stories/delete_file/{id}', [StoryController::class, 'delete_file']);
    Route::get('stories/share/{id}', [StoryController::class, 'share']);
    Route::get('stories/like/{id}', [StoryController::class, 'like']);
    Route::post('stories/add_comment/{id}', [StoryController::class, 'addComment']);
    Route::get('stories/get_likes/{id}', [StoryController::class, 'getLikes']);
    Route::get('stories/get_users_share/{id}', [StoryController::class, 'getUsersShare']);
    Route::get('stories/{id}/mention/{user_id}', [StoryController::class, 'mention']);
    Route::post('stories/{id}/mention/users', [StoryController::class, 'mentionList']);


    //////////////////////////////////////

    Route::get('reels/delete_file/{id}/v1', [Storyv1Controller::class, 'delete_file']);
    Route::get('reels/share/{id}/v1', [Storyv1Controller::class, 'share']);
    Route::get('reels/like/{id}/v1', [Storyv1Controller::class, 'like']);
    Route::post('reels/add_comment/{id}/v1', [Storyv1Controller::class, 'addComment']);
    Route::get('reels/get_likes/{id}/v1', [Storyv1Controller::class, 'getLikes']);
    Route::get('reels/get_users_share/{id}/v1', [Storyv1Controller::class, 'getUsersShare']);
    Route::get('reels/{id}/mention/{user_id}/v1', [Storyv1Controller::class, 'mention']);
    Route::post('reels/{id}/mention/users/v1', [Storyv1Controller::class, 'mentionList']);


    //////////////////////////////////


    Route::post('reels/store', [ReelController::class, 'store']);
    Route::get('my_reels', [ReelController::class, 'myReels']);
    Route::get('reels/delete/{id}', [ReelController::class, 'delete']);
    Route::get('reels/share/{id}', [ReelController::class, 'share']);
    Route::get('reels/like/{id}', [ReelController::class, 'like']);
    Route::get('reels/save/{id}', [ReelController::class, 'save']);
    Route::post('reels/add_comment/{id}', [ReelController::class, 'addComment']);

    Route::get('reels/get_users_share/{id}', [ReelController::class, 'getUsersShare']);
    Route::get('reels/archive', [ReelController::class, 'archive']);
    Route::get('reels/{id}/mention/{user_id}', [ReelController::class, 'mention']);
    Route::post('reels/{id}/mention/users', [ReelController::class, 'mentionList']);


    //end stories

    Route::post('send_code_to_edit_phone', [AuthController::class, 'send_code_to_edit_phone']);
    Route::post('send_code_to_edit_email', [AuthController::class, 'send_code_to_edit_email']);
    Route::post('update_phone', [AuthController::class, 'update_phone']);
    Route::post('update_email', [AuthController::class, 'update_email']);
    //changePassword
    Route::post('update_password', [AuthController::class, 'changePassword']);
    //gifts record
    Route::get('/my_gift_record', [GiftController::class, 'gift_records']);

    //bounces record
    Route::get('/my_bounce_record', [GiftController::class, 'bounce_records']);
    //list room gifts
    Route::get('/list_room_gifts/{id}', [GiftController::class, 'listGiftRoom']);

    //myRedeemsHistory
    Route::get('/my_redeems_record', [RedeemController::class, 'myRedeemsHistory']);

    Route::get('/room-info/{chatroom_id}', [ChatRoomController::class, 'getRoomInfo']);

    Route::get('/logout', [AuthController::class, 'logOut']);

    Route::post('/generate-token', [RTCBuilderController::class, 'token'])->name('rtc.token');
    Route::post('/create-room', [ChatRoomController::class, 'createChatRoom'])->name('create.room');
    Route::get('/my-profile', [AuthController::class, 'myProfile'])->name('my.profile');

    Route::post('/update-fcm', [UserController::class, 'updateFcmToken'])->name('update.fcm');

    Route::get('/profile-page', [AuthController::class, 'editProfilePage'])->name('profile.page');

    Route::post('/update-profile', [AuthController::class, 'updateProfile'])->name('update.profile');
    Route::get('/my-visitors', [UserController::class, 'profileVisitors'])->name('my.visitors');
    Route::get('/user-profile/{id}', [UserController::class, 'viewUserProfile'])->name('user.profile');

    //market
    Route::get('/market-home', [MarketController::class, 'marketHome'])->name('market.home');
    Route::get('/products/{id}', [MarketController::class, 'getmarketProducts'])->name('products');
    Route::get('/get-market-subcategories', [MarketController::class, 'getSubcategories']);

    Route::get('/block-user/{id}', [UserController::class, 'blockUser'])->name('block.user');
    Route::get('/unblock-user/{id}', [UserController::class, 'unBlockeUser'])->name('unblock.user');
    Route::get('/blocked-list', [UserController::class, 'blockUsersList'])->name('blocked.list');

    Route::post('/buy-product', [MarketController::class, 'buyProduct'])->name('buy.product');
    Route::get('/select-product/{id}', [MarketController::class, 'selectedbuyProduct'])->name('selected.product');

    //posts
    Route::post('/post', [PostController::class, 'post'])->name('post');
    Route::post('/friend-request', [PostController::class, 'sendFriendRequest'])->name('friend.request');
    Route::get('/friend-requests-list', [PostController::class, 'friendRequestList'])->name('requests.list');
    Route::get('/accept-friend/{id}', [PostController::class, 'acceptFriendRequest'])->name('accept.friend');
    //followers
    Route::get('/followers_type', [PostController::class, 'followers'])->name('followers.list');

    //comments
    Route::post('/comment/{id}', [CommentController::class, 'addComment'])->name('add.comment');

    Route::get('/remove-friend/{id}', [PostController::class, 'removeFriend']);
    Route::get('/friends-list', [PostController::class, 'friendsList']);
    Route::get('/all-friends', [PostController::class, 'allFriends']);


    Route::get('/add-like/{id}', [PostController::class, 'addLike'])->name('add.like');
    Route::get('/remove-like/{id}', [PostController::class, 'removeLike'])->name('remove.like');


    //chat room --request mic--
    Route::post('/add-member', [ChatRoomController::class, 'addUserToMember'])->name('add.member');
    Route::post('/update-role', [ChatRoomController::class, 'updateRole'])->name('update.role');
    Route::post('/cancel-membership', [ChatRoomController::class, 'cancelMembership'])->name('cancel.membership');
    Route::post('/send-event-message/{id}', [ChatRoomController::class, 'sendEventMessage'])->name('event.message');
    Route::post('/send-event-gift/{id}', [ChatRoomController::class, 'sendGift'])->name('event.gift');

    Route::get('/request-mic/{room}', [ChatRoomController::class, 'requestMic'])->name('request.mic');
    Route::post('/send-invite/{room}', [ChatRoomController::class, 'sendInvitationMic'])->name('send.invite');

    Route::post('/accept-invitation/{room}', [ChatRoomController::class, 'acceptInvitationMic'])->name('accept.invitation');
    Route::post('/reject-invitation/{room}', [ChatRoomController::class, 'rejectInvitationMic'])->name('reject.invitation');

    //?inite to be member
    Route::post('/send-member-invite/{room}', [ChatRoomController::class, 'sendInvitationMember'])->name('send.member.invite');


    Route::post('/development-level', [RoomLevelController::class, 'roomLevelDevelopment'])->name('development.level');


    Route::get('/test/{id}', [HomeController::class, 'test'])->name('test');

    Route::get('/my-rooms', [UserController::class, 'myRooms'])->name('my.rooms');

    Route::get('/my-gifts', [UserController::class, 'myGifts'])->name('my.gifts');
    Route::get('/my-gifts-v1', [UserController::class, 'myGiftsV1']);

    Route::get('/new-rooms', [HomeController::class, 'newRoomsList']);
    Route::get('/my-room', [HomeController::class, 'getMyRoom']);
    Route::get('/member-rooms', [HomeController::class, 'membersRoomsList']);

    Route::post('/lock-mic/{chat_id}', [ChatRoomController::class, 'lockMic']);
    Route::post('/unlock-mic/{chat_id}', [ChatRoomController::class, 'unLockMic']);
    Route::get('/members/{chat_id}', [ChatRoomController::class, 'membersList']);

    Route::post('/update-settings/{chat_id}', [ChatRoomController::class, 'updateSettingRoom']);
    Route::get('/settings/{chat_id}', [ChatRoomController::class, 'getRoomSettings']);

    Route::post('/send-system-message', [HelperController::class, 'sendSystemMessage']);

    //?fier user from room
    Route::post('/fier-user/{chat_id}', [ChatRoomController::class, 'fierUser']);
    Route::post('/cancel-fier-user/{chat_id}', [ChatRoomController::class, 'cancelFieredUser']);
    Route::get('/fiered-list/{chat_id}', [ChatRoomController::class, 'fierUsersList']);

    Route::post('/admin/user-out-mic/{chat-id}', [ChatRoomController::class, 'outMicUser']);

    //?mute user in room
    Route::post('/admin/mute-user/{chat_id}', [ChatRoomController::class, 'muteUser']);
    Route::post('/admin/unmute-user/{chat_id}', [ChatRoomController::class, 'unMuteUser']);

    //?shipping units
    Route::get('/shipping-units', [ChatRoomController::class, 'shippingUnitsList']);
    Route::get('/member-fees/{chat_id}', [ChatRoomController::class, 'memberShipFees']);


    //?chat api
        Route::get('test-send-message', [ChatMessageController::class, 'testMessage']);

    Route::post('send-message', [ChatMessageController::class, 'sendMessage']);
    Route::get('delivered-message/{id}', [ChatMessageController::class, 'delieveredMessage']);
    Route::post('fetch-message/{id}', [ChatMessageController::class, 'fetchMessages']);
    Route::get('mark-read/{chat_id}/{rec_id}', [ChatMessageController::class, 'markMsgsAsDelievered']);
    Route::get('my-conversations', [ChatMessageController::class, 'getConversations'])->name('my.conversations');
    Route::get('delete-conversation/{id}', [ChatMessageController::class, 'deleteConversation'])->name('delete.conversation');

    Route::get('/room-details/{chat_id}', [ChatRoomController::class, 'getRoomDetails'])->name('room.details');

    //?notifications
    Route::get('/all-notifications', [NotificationController::class, 'getAllNotifications'])->middleware(['auth:sanctum', 'user.active'])->name('all.notifications');
    Route::get('/notifications/{type}', [NotificationController::class, 'getNotificationsByType'])->middleware(['auth:sanctum', 'user.active']);
    Route::post('/delete-notification', [NotificationController::class, 'deleteNotification'])->middleware(['auth:sanctum', 'user.active'])->name('delete.notification');
    Route::get('/delete-all-notification', [NotificationController::class, 'deleteAllNotifications'])->middleware(['auth:sanctum', 'user.active'])->name('delete.all.notification');
    Route::get('/read-all-notification', [NotificationController::class, 'readAllNotification'])->middleware(['auth:sanctum', 'user.active'])->name('read.all.notification');
    Route::get('/unread-count-notification', [NotificationController::class, 'checkUnReadNotification'])->middleware(['auth:sanctum', 'user.active'])->name('unread.count.notifications');

    //?premium
    Route::get('/activation-premium/{category_id}', [PremiumController::class, 'activationPremiumCategory']);
    Route::get('/renewal-premium/{category_id}', [PremiumController::class, 'renewalPremiumCategory']);

    //?premium list
    Route::get('/premium-list', [PremiumController::class, 'premiumCategoryList']);


    //?room lock 
    Route::post('/set-room-lock/{chat_room_id}', [RoomLockController::class, 'setLock'])->name('set.room.lock');
    Route::get('/remove-lock/{chat_room_id}', [RoomLockController::class, 'removeLock'])->name('remove.lock');


    //?reports
    Route::post('/add-report', [ReportController::class, 'addReportOn']);


    //?my post
    Route::get('/my-posts', [PostController::class, 'myPosts']);

    Route::get('/delete-account', [AuthController::class, 'destroyAccount']);

    Route::post('/redeem-request', [RedeemController::class, 'sendRedeemRequest']);


    //?update user settings
    Route::post('/update/settings', [UserController::class, 'updateUserSettings']);

    //?get user setting
    Route::get('/settings', [UserController::class, 'getUserSettings']);

    //?delete message event
    Route::get('/delete/messages/{id}', [ChatRoomController::class, 'deleteMessagesEvent']);

    //?users online list
    Route::get('/online', [UserController::class, 'getUsersOnlineList']);

    //?delete post
    Route::get('/post/delete/{id}', [PostController::class, 'deletePost']);
    Route::get('/followers/{id}', [UserController::class, 'getFollowers']);
    Route::get('/following/{id}', [UserController::class, 'getFollowings']);
});


//success callback payment
Route::get('/success-callback', [PaymentController::class, 'successCallBack'])->name('success.callback');
Route::get('/error-callback', [PaymentController::class, 'errorCallBack'])->name('error.callback');

//? levels
Route::get('/room-levels', [RoomLevelController::class, 'getLevels'])->name('room.levels');

Route::get('/gifts-list', [GiftController::class, 'giftsList'])->name('gift.list');

Route::get('/pereferences-list', [PereferenceController::class, 'getListPereferences'])->name('pereferences.list');
Route::get('/discovery-page', [HomeController::class, 'discoveryPage'])->name('discovery.page');
Route::get('/discovery-page-filter', [HomeController::class, 'filterRoomDiscoveryPage'])->name('discovery.filter');
Route::get('/famous-rooms', [HomeController::class, 'famousRooms'])->name('famous.rooms');

Route::get('/countries-list', [HomeController::class, 'countriesList'])->name('countries.list');
Route::get('/user-search', [PostController::class, 'userSearchPage'])->name('user.saerch');
Route::get('/room-user-search', [HomeController::class, 'searchRoomsNUsers'])->name('room.user.search');
Route::get('/guest-rooms', [HomeController::class, 'guestRoomsList']);

Route::get('/popular-rooms', [HomeController::class, 'popularRooms'])->name('popular.rooms');
Route::get('/popular-rooms-v1', [HomeController::class, 'popularRoomsV1']);

Route::get('/page/{id}', [UserController::class, 'getPage'])->name('get.page');
Route::get('/common-questions', [UserController::class, 'getCommonQuestion']);


Route::get('/test-notify', [HelperController::class, 'sendNotificationtest']);

Route::post('/check-fier', [ChatRoomController::class, 'checkFierd']);

Route::get('/generouse-list/{type}/{id}', [ChatRoomStatisticsController::class, 'getGenerouseList']);
Route::get('/test-sts/{id}', [ChatRoomStatisticsController::class, 'getSttest']);



//?games
Route::get('/game/last', [GameSubController::class, 'index']);
Route::post('/game/select', [GameSubController::class, 'select_veg']);
Route::get('/game/getWin', [GameSubController::class, 'getWinner']);
Route::get('/game/getWin1', [GameSubController::class, 'getWinner1']);
Route::post('/game/setWin', [GameSubController::class, 'setWin']);

Route::post('/taqnyat-message', [HelperController::class, 'sendOTPTaqnyatMessageV1']);


//?for dashboard
Route::post('market/add_new_option_market', [MarketProductController::class, 'add_new_option_market']);
Route::get('market/option_values/{id}', [MarketProductController::class, 'option_values']);
Route::post('market/join_values', [MarketProductController::class, 'join_values']);
//?join_values_edit_option
Route::post('market/join_values_edit_option', [MarketProductController::class, 'join_values_edit_option']);
Route::post('market/add_new_option_value_market', [MarketProductController::class, 'add_new_option_value']);

Route::get('/buy/coins', [HomeController::class, 'buyCoins'])->name('api.buy.coins');

Route::get('/pusher-test', function () {

    $app_id = env('PUSHER_APP_ID');
    $app_key = env('PUSHER_APP_KEY');
    $app_secret = env('PUSHER_APP_SECRET');
    $app_cluster = env('PUSHER_APP_CLUSTER');

    $pusher = new Pusher($app_key, $app_secret, $app_id, ['cluster' => $app_cluster]);
    $results = $pusher->get('/channels/presence-statistics.global/users');
    // $results = $pusher->getPresenceUsers('presence-channel.22');
    // $results = $pusher->get('/channels');
    //    $results = $pusher->get_users_info('presence-channel.22');
    //$results = $pusher->get('/channels', ['filter_by_prefix' => 'presence-channel.']);
    return response()->json(array_column($results->users, 'id'));
});


Route::post('/zego/generate-token', [ZegoTokenGeneratorController::class, 'generateZegoToken']);

});