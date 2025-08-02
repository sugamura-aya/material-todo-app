<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

     /*itemテーブルの下記カラムを操作可能にする設定(fillableプロパティを利用)*/ 
     protected $fillable = [
        'name',
        /*itemsテーブルのリレーションを設定するため
        外部キーのtodo_idにも許可リストをつける*/
        'todo_id'
    ];

    /*リレーションを繋げてくれる場所（リレーション先をかく）(子モデル側)*/
    public function todo(){

        /*「$this(Itemモデル)はTodoモデルに属する」*/
        return $this->belongsTo(Todo::class);
    }
}
