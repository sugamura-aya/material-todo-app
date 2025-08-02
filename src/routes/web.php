<?php

use Illuminate\Support\Facades\Route;

/*/とTodoControllerのindexアクションの紐づけ*/ 
use App\Http\Controllers\TodoController;

/*カテゴリ一覧ページ(category.blade.php)を表示するためコントローラーに指示*/
use App\Http\Controllers\CategoryController;

/*アイテム一覧ページ(item.blade.php)を表示するためコントローラーに指示*/
use App\Http\Controllers\ItemController;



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


/*/とTodoControllerのindexアクションの紐づけ*/ 
Route::get('/',[TodoController::class,'index']);

/*「HTTPのPOSTリクエストでtodesにアクセスしたとき、TodoControllerのstoreactionを実行する指示」*/ 
/*TodoControllerに書いてある処理を呼ぶ形*/ 
Route::post('/todos',[TodoController::class,'store']);

/*更新機能実装のためのルーディング：'/todos/{todo_id}'で「リソースのIDを含むルート」に*/
Route::patch('/todos/{todo_id}',[TodoController::class,'update']);

/*削除機能実装のためのルーディング：'/todos/{todo_id}'で「リソースのIDを含むルート」に*/
Route::delete('/todos/{todo_id}',[TodoController::class,'destroy']);

/*カテゴリ一覧ページ(category.blade.php)を表示するルーティング*/
Route::get('/categories',[CategoryController::class,'index']);

/*カテゴリ追加機能実装のためのルーティング*/
Route::post('/categories',[CategoryController::class,'store']);

/*カテゴリ更新機能実装のためのルーティング*/
Route::patch('/categories/{category_id}',[CategoryController::class,'update']);

/*カテゴリ削除機能実装のためのルーティング*/
Route::delete('/categories/{category_id}',[CategoryController::class,'destroy']);

/*検索処理のためのルーティング*/
Route::get('/todos/search',[TodoController::class,'search']);

/*アイテム一覧ページ(item.blade.php)を表示するルーティング*/
Route::get('/items',[ItemController::class,'index']);

/*アイテム追加機能実装のためのルーティング
/itemにアクセスした際、storeメソッドが実行されるようcontrollerに渡す*/
Route::post('/items',[ItemController::class,'store']);

/*アイテム更新機能実装のためのルーティング*/
Route::patch('/items/{item_id}',[ItemController::class,'update']);

/*アイテム削除機能実装のためのルーティング*/
Route::delete('/items/{item_id}',[ItemController::class,'destroy']);

/*アイテムをTodo詳細ページで入力した際に、「Todo詳細ページに直接入力フォームを置いて追加→追加後は詳細ページに戻る」ためにshowメソッドを利用してページに戻る
Route::get('/todos/{todo}', [TodoController::class, 'show'])->name('todos.show');*/




