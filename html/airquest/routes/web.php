<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AQIController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\QrcodeController;
use App\Http\Controllers\TouristCheckpointController;
use App\Http\Controllers\RedeemController;
use App\Http\Controllers\TouristRedeemController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ChartController;

Route::get('/', function () {
    return redirect()->route('login');
});
Auth::routes();
Route::get('/login-store', function(){
    return view('login_store');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin',function(){
    return view('admin.admin');
})->name('admin')->middleware('admin');

Route::get('tourist',function(){
    return view('tourist.tourist');
})->name('tourist')->middleware('tourist');

Route::get('store',function(){
    return view('store.store_home');
})->name('store')->middleware('store');


Route::get('manager',function(){
    return view('manager.manager');
})->name('manager')->middleware('manager');

Route::get('forbidden',function(){
    return view('forbidden');
})->name('forbidden');

Route::get('auth/facebook', 'App\Http\Controllers\SocialController@facebookRedirect');
Route::get('auth/facebook/callback', 'App\Http\Controllers\SocialController@loginWithFacebook');

Route::get('auth/google', 'App\Http\Controllers\SocialController@googleRedirect');
Route::get('auth/google/callback', 'App\Http\Controllers\SocialController@loginWithGoogle');

Route::get('tourist/camera/{lat}/{long}', function(){
    return redirect('/role-checker');
})->name('camera')->middleware('tourist');
Route::post('tourist/camera/{lat}/{long}', [CheckInController::class,'camera'])->name('camera-post')->middleware('tourist');


Route::get('role-checker')->name('role-checker')->middleware('role-checker');

Route::get('tourist/qr-scanner', function(){
    return view('tourist.qr-scanner');
})->name('qr-scanner')->middleware('tourist');

Route::get('logout',function(){
    Auth::logout();
    return redirect()->route('login');
})->name('logout');
Route::get('/search_AQI', function(){
    return view('aqi/search_aqi');
})->name('search_AQI')->middleware('tourist');

Route::get('/search_AQI', [AQIController::class, 'showSearchForm'])->name('search.aqi')->middleware('tourist');
Route::post('/search_AQI', [AQIController::class, 'search'])->name('search.aqi.post')->middleware('tourist');
Route::get('/AQI_Area', [AQIController::class, 'showAreaResult'])->name('aqi.area')->middleware('tourist');

Route::get('/tourist/check-in/{latitude}/{longitude}',function(){
    return redirect('/role-checker');
});
Route::get('/search-data', function () {
    return view('data_aqi/search-data');
})->middleware('tourist');

Route::get('/search-result', [AQIController::class, 'showSearchResult'])->name('search.result')->middleware('tourist');
Route::get('/checkpoint-details/{checkpointId}', [AQIController::class, 'showCheckpointDetails'])->name('checkpoint.details')->middleware('tourist');
Route::get('/inspect/{checkpointId}', [AQIController::class, 'showInspectData'])->name('inspect.data')->middleware('tourist');
Route::get('/inspect-result/{id}', [AQIController::class, 'showInspectResult'])->name('inspect.result')->middleware('tourist');
Route::get('/inspect/download/{checkpointId}', [AQIController::class, 'downloadInspectData'])->middleware('tourist');
Route::get('/inspect/downloadInspect/{id}', [AQIController::class, 'downloadOnlyInspectData'])->middleware('tourist');

Route::post('/tourist/check-in/{latitude}/{longitude}',[CheckInController::class,'userCheckIn'])->middleware('tourist');

Route::get('/tourist/check-in/result',function(){
    return view('tourist.check-in-result');
})->middleware('tourist');

Route::get('/tourist/instruction/{lat}/{long}',[CheckInController::class,'openInstruction'])->middleware('tourist');

Route::get('/tourist/qr-generator', [QrcodeController::class,'generator'])->middleware('tourist');

Route::get('/redeem/{u_id}/{token}',[RedeemController::class, 'storeRedeemPage'])->middleware('store');
Route::post('/redeem/{u_id}/{token}',[RedeemController::class, 'touristRedeem'])->middleware('store');

Route::get('/redeem/result',function(){
    return view('store.redeem-result');
})->middleware('store');

Route::get('store/qr-scanner', function(){
    return view('store.qr-scanner');
})->middleware('store');

Route::get('/redeemed_list', [TouristRedeemController::class, 'index'])->name('redeem_list')->middleware('store');

Route::get('locate', function(){
    return view('testUserLocation');
});

Route::get('/admin/create-manager/form', [AdminController::class,'index'])->middleware('admin');

Route::post('/admin/create-manager/process', [AdminController::class,'insertManager'])->name('store_regis')->middleware('admin');
Route::get('/admin/create-manager/process',function(){
    return redirect('/role-checker');
});
Route::get('/admin/create-manager/result' , [AdminController::class,'registerResult'])->middleware('admin');

Route::get('/manager/create-store/form', function(){
    return view('manager.create_store');
})->middleware('manager');

Route::get('/manager/create_store/result', [ManagerController::class,'registerResult'])->middleware('manager');
Route::post('/manager/create_store/process', [ManagerController::class,'insertStore'])->name('create-store')->middleware('manager');
Route::get('/manager/create_store/process',function(){
    return redirect('/role-checker');
});


Route::get('/admin/manage-manager', [AdminController::class, 'manageManager'])->name('admin.manage-manager');
Route::get('/admin/search-manager', [AdminController::class, 'searchManager'])->name('admin.search-manager');
Route::get('/admin/manager-details/{id}', [AdminController::class, 'showManagerDetails'])->name('admin.manager-details');
Route::put('/admin/update-manager/{id}', [AdminController::class, 'updateManagerDetails'])->name('admin.update-manager');
Route::get('/admin', [AdminController::class, 'admin'])->name('admin.admin');
Route::get('/manager/create-checkpoint/form', function(){
    return view('manager.create-checkpoint');
})->middleware('manager');
Route::post('/manager/create-checkpoint/process', [ManagerController::class,'insertCheckpoint'])->name('create-checkpoint')->middleware('manager');

Route::get('/manager/create-checkpoint/result', [ManagerController::class,'registerCheckpointResult'])->name('create-checkpoint-result')->middleware('manager');
Route::get('/manager/store-list',[ManagerController::class,'showStoreList'])->middleware('manager');
Route::get('/manager/store-list/result',[ManagerController::class,'storeListResult'])->name('store.list.result')->middleware('manager');

Route::get('manager/checkpoint/download-qrcode/{id}',[ManagerController::class,'downloadQrCodeProcess'])->name('download-qrcode-process')->middleware('manager');
Route::get('manager/checkpoint/download-qrcode',[ManagerController::class,'downloadQrCodePage'])->name('download-qrcode-page')->middleware('manager');
Route::get('/manager/edit-store/form',[ManagerController::class,'editStore'])->name('store.edit')->middleware('manager');
Route::put('/manager/store-list/{id}', [ManagerController::class,'updateStore'])->name('store.update')->middleware('manager');
Route::get('/manager/store/{id}/history', [ManagerController::class, 'storeHistory'])->name('store.history')->middleware('manager');
Route::get('/manager/edit-checkpoint/result', [ManagerController::class,'editCheckpointResult'])->name('edit-checkpoint-result')->middleware('manager');
Route::get('/manager/checkpoint', [AQIController::class, 'showAllCheckpoints'])->name('manager.checkpoint-details')->middleware('manager');
Route::get('/manager/checkpoint-list', [AQIController::class, 'showAllCheckpoints'])->name('all-checkpoints')->middleware('manager');
Route::get('/manager/edit-checkpoint/{checkpointId}', [AQIController::class, 'editCheckpoint'])->name('edit.checkpoint')->middleware('manager');
Route::put('/update-checkpoint/{checkpointId}', [AQIController::class, 'updateCheckpoint'])->name('update.checkpoint')->middleware('manager');
Route::post('/store/toggle-lock/{id}', [ManagerController::class, 'toggleLock'])->name('store.toggleLock')->middleware('manager');
Route::post('/admin/toggle-lock/{id}', [AdminController::class, 'toggleLock'])->name('admin.toggleLock')->middleware('admin');
Route::get('/store/store-home/token',[RedeemController::class,'storeToken']);


Route::get('/manager/edit-store/{id}/reset-point',[ManagerController::class,'redirectToResult'])->name('reset.point')->middleware('manager');
Route::put('/manager/edit-store/{id}/reset-point/process', [ManagerController::class,'storeRedeemToken'])->name('reset')->middleware('manager');

Route::get('/chart', [ChartController::class,'aqiAvgChart'])->middleware('tourist');


Route::get('/aqi-chart',[ChartController::class,'aqiChart'])->middleware('tourist');


Route::get('/aqi-avg',[ChartController::class,'aqiAvgChart'])->middleware('tourist');

Route::post('/chart',[ChartController::class,'customChart'])->middleware('tourist');
Route::post('/chart/by-date',[ChartController::class,'customChartByDate'])->middleware('tourist');
Route::get('/chart/by-date',[ChartController::class,'aqiAvgChart'])->middleware('tourist');
Route::get('/inspect/chart/{checkpointId}', [ChartController::class, 'customChartByDate'])->middleware('tourist');
Route::post('/inspect/chart/{checkpointId}', [ChartController::class, 'customChartByDate'])->middleware('tourist');
Route::get('/inspect/chart/compare/{checkpointId}', [ChartController::class, 'compareChart'])->middleware('tourist');
Route::post('/inspect/chart/compare/{checkpointId}', [ChartController::class, 'compareChart'])->middleware('tourist');
