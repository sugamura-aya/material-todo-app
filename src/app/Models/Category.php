<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /*categoriesテーブルの以下のカラムを操作可能に設定*/
    protected $fillable=['name'];
}
