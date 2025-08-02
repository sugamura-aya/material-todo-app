<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
/*Categoryモデルを使用するため追加*/
use App\Models\Category;
/*バリデーション適応させるため、categoryRequestを追加*/
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    /*categoriesテーブルのデータをCategoryController.phpでカテゴリ一覧ページを呼び出す処理*/
    public function index(){

        /*Category モデルを使って
        categories テーブルの全データを取得して
        それを $categories に入れる*/
        $categories=Category::all();

        return view('category',compact('categories'));

    }

    /*カテゴリ追加機能実装のメソッド*/
    /*バリデーション適応のため、Request $requestからCategoryRequest $requestに変更*/
    public function store(CategoryRequest $request){

        /*フォームから送られた'name'だけを取り出して$categoryに代入*/
        $category=$request->only(['name']);

        /*$categoryに入っているデータを使って、categoriesに新しいレコードを作る*/
        Category::create($category);

        /*登録が終わったらcategoriesに戻る*/
        /*->wiht('message','カテゴリを作成しました'でsessionを活用し、messageを送るようにしている*/
        return redirect('/categories')->with('message','カテゴリを作成しました');
    }

    /*カテゴリ更新機能実装のためのメソッド*/
    public function update(CategoryRequest $request){

        $category=$request->only(['name']);

        /*リクエストで送られてきたIDのcategoryを探して、nameを更新する*/
        Category::find($request->id)->update($category);

        return redirect('/categories')->with('message','カテゴリを更新しました');
    }

    /*カテゴリ削除機能実装のためのメソッド*/
    public function destroy(Request $request){

        Category::find($request->id)->delete();

        return redirect('/categories')->with('message','カテゴリを削除しました');
    }
}
