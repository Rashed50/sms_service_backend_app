<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsController\SmsHistoryController;
  


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});



Route::post('sms-service/send-gnsms',[SmsHistoryController::class,'sendGNEnterpriseSMS']); //  GN Enterprise SMS API
Route::post('sms-service/send-3isms',[SmsHistoryController::class,'send3IEnterpriseSMS']); //  3I Enterprise SMS API

Route::post('sms-service/send-demo-ciss-sms',[SmsHistoryController::class,'sendDEMO_CISS_SMS']); //  CISS SMS API

Route::post('sms-service/send-test-sms',[SmsHistoryController::class,'testSMSAPI33']); //




