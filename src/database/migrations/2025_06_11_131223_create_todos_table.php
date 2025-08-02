<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTodosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            /*categoriesモデルとのリレーションのため、下記外部キーの追加*/
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            /*$table->integer('category_id');　
            ↑自分で書いたコード：
            ララベル基礎2-5に倣って書いたが、これだとこのあと手動で外部キーを書かないといけない＆繋がっていない、古い書き方*/    
            $table->string('content',20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('todos');
    }
}
