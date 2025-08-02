<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
/*itemモデルを使用するため追加*/
use App\Models\Item;
/*itemリクエストを使用するために追加*/
use App\Http\Requests\ItemRequest;

class ItemController extends Controller
{
    /*フォームから送られてくる入力内容をitemsテーブルに追加する処理を作成*/
    public function store(ItemRequest $request){

        /*$request->only('name') しか取っておらず、外部キーの（todo_id）をとっていないため、下記に変更
        $item=$request->only('name');*/
        $itemData = $request->only(['name', 'todo_id']);

        Item::create($itemData);

        return redirect('/items')->with('message','アイテムを作成しました');
    }



    /*↑でデータベースに保存したデータを引っ張ってきて変数に代入することで使えるようにする*/
    /*Itemテーブルのデータを、category一覧で表示させる設定*/
    /*ページ表示をする処理を記述*/
    public function index(){

        $items=Item::all();

        return view('item',compact('items'));
    }



    /*アイテム更新機能実装のためのメソッド*/
    public function update(ItemRequest $request){

        $Item=$request->only(['name']);

        /*リクエストで送られてきたIDのcategoryを探して、nameを更新する*/
        Item::find($request->id)->update($Item);

        return redirect('/items')->with('message','アイテムを更新しました');
    }



    /*アイテム削除機能実装のためのメソッド*/
    public function destroy(Request $request){

        /*リクエストで送られてきたIDのitemを探して、nameを削除する*/
        Item::find($request->id)->delete();

        return redirect('/items')->with('message','アイテムを削除しました');
    }
}
