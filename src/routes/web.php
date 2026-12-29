<?php
//src/routes/web.php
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

Route::get('/', function () {
    return view('welcome');
   
});
//Route::get('/todo/create', 'TodoController@create'); // 追記10
 //Route::get('/todo', 'TodoController@index'); ->name('todo.store');
 Route::get('/todo/create', 'TodoController@create')->name('todo.create'); // 追記12(セキュリティ)
 Route::post('/todo/create', 'TodoController@store')->name('todo.store');
 Route::get('/todo', 'TodoController@index')->name('todo.index'); // ルート名の定義を追記
 //名前付きルート