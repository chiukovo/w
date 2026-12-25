<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/rolovec', function () {
    return view('rolovec/index');
});

Route::get('/lineage', 'App\Http\Controllers\ApiController@index')->name('index');
Route::get('/lineage/rank', 'App\Http\Controllers\ApiController@rank')->name('rank');
//前台api
Route::post('/api/lottery', 'App\Http\Controllers\ApiController@lottery');
Route::get('/api/rate', 'App\Http\Controllers\ApiController@rate');
//登入註冊
Route::post('/api/login', 'App\Http\Controllers\ApiController@login');
Route::post('/api/signIn', 'App\Http\Controllers\ApiController@signIn');
Route::post('/api/user', 'App\Http\Controllers\ApiController@user');
Route::post('/api/logout', 'App\Http\Controllers\ApiController@logout');
//登入後功能
Route::middleware(['web'])->group(function () {
  Route::get('/history', 'App\Http\Controllers\ApiController@history');
  Route::get('/api/cards', 'App\Http\Controllers\ApiController@getCards');
  Route::get('/cards', 'App\Http\Controllers\ApiController@cards');
});

//台灣彩券
//威力彩
Route::get('/', 'App\Http\Controllers\TaiwanlotteryController@home');
Route::get('/taiwanlottery', 'App\Http\Controllers\TaiwanlotteryController@index');
//大樂透
Route::get('/taiwanlottery/lotto', 'App\Http\Controllers\TaiwanlotteryController@lotto');
Route::get('/taiwanlottery/539', 'App\Http\Controllers\TaiwanlotteryController@fivethreenine');
Route::get('/taiwanlottery/probability', 'App\Http\Controllers\TaiwanlotteryController@probability');
Route::get('/taiwanlottery/wheeling', 'App\Http\Controllers\TaiwanlotteryController@wheeling');
Route::get('/taiwanlottery/expected-value', 'App\Http\Controllers\TaiwanlotteryController@expectedValue');
Route::get('/taiwanlottery/spring-festival-2027', 'App\Http\Controllers\TaiwanlotteryController@springFestival2027');
Route::get('/taiwanlottery/compare', 'App\Http\Controllers\TaiwanlotteryController@compare');
Route::get('/taiwanlottery/prize-tax', 'App\Http\Controllers\TaiwanlotteryController@prizeTax');
Route::get('/taiwanlottery/articles', 'App\Http\Controllers\TaiwanlotteryController@articlesList');
Route::get('/taiwanlottery/articles/{slug}', 'App\Http\Controllers\TaiwanlotteryController@articlesDetail');
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index']);

//下注
Route::post('/api/bets/{type}', 'App\Http\Controllers\TaiwanlotteryController@bets');
Route::get('/api/rankings/win-rate', 'App\Http\Controllers\TaiwanlotteryController@rankings');

Route::prefix('api')->group(function () {
    Route::get('comments', [\App\Http\Controllers\Api\CommentController::class, 'index']);
    Route::post('comments', [\App\Http\Controllers\Api\CommentController::class, 'store']);
});

// 精煉/排行榜API（全部交由RefineController管理）
Route::post('/api/refine/init', [App\Http\Controllers\RefineController::class, 'init']);
Route::post('/api/refine/do', [App\Http\Controllers\RefineController::class, 'doRefine']);
Route::post('/api/refine/rank', [App\Http\Controllers\RefineController::class, 'saveRank']);
Route::get('/api/refine/rankings', [App\Http\Controllers\RefineController::class, 'rankings']);
// 修理API路由
Route::post('/api/refine/repair', [App\Http\Controllers\RefineController::class, 'repair']);