<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    /*todosテーブルのcontentカラムを操作可能にする設定(fillable プロパティがそのアクション)*/ 
    protected $fillable = [
        'content',
        /*todosテーブルのリレーションを設定するため、外部キーのcategory_idにも許可リストをつける*/
        'category_id'
    ];

    /*リレーションを繋げてくれる場所（リレーション先をかく）（子モデル側）*/
    public function category(){

        /*belongsToのところは〇対〇で書き方が変わる（ララベル基礎２－６頭を参照）*/
        return $this->belongsTo(Category::class);
    }

     /*リレーションを繋げてくれる場所（親モデル側）*/
    public function items(){

        /*「$this(Todoモデル)はItemモデルを複数有する」*/
        return $this->hasMany(Item::class);
    }



    /*検索機能の処理(ローカルスコープを使用)(下記➀➁)
    「ユーザーが検索フォームでカテゴリやキーワードを選んだときに、その条件に合うTodoを取り出すための準備」*/
    /*➀検索条件を追加：
    「もしカテゴリIDが空じゃなければ、Todo一覧の中からそのカテゴリIDのものだけを取り出す条件をつけてね！」*/
    public function scopeCategorySearch($query, $category_id){
        if (!empty($category_id)) {
            $query->where('category_id', $category_id);
        }
    }

    /*➁部分一致検索
    「もしキーワードが空じゃなければ、そのキーワードを含むTodoだけを取り出す条件をつけてね！」*/
    public function scopeKeywordSearch($query, $keyword){
        if (!empty($keyword)) {
            $query->where('content', 'like', '%' . $keyword . '%');
        }
    }

}


