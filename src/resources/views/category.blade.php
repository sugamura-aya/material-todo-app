@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/category.css') }}" />
@endsection

{{--@section('content')でapp.blade.phpに記載した内容を持ってこられる--}}
@section('content')

{{--アラート部分--}}
<div class="category__alert">

    {{--作成された場合--}}
    {{--「messageがあった場合に表示」という指示のため下記記載--}}
    @if(session('message'))
    <div class="category__alert--success">
        {{session('message')}}
    </div>
    @endif

    {{--エラーの場合--}}
    {{--バリデーションにひっかかった際にエラーメッセージが表示されるように下記を記述--}}
    @if($errors->any())
    <div class="category__alert--danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>
                {{$error}}
            </li>
            @endforeach
        </ul>
    </div>
    @endif
</div>

{{--カテゴリ作成部分と作成されたカテゴリの一覧をひとまとめ--}}
<div class="category__content">

    {{--カテゴリ作成部分--}}
    <form action="/categories" class="create-form" method="post">
    @csrf

        {{--➀入力フォーム--}}
        <div class="create-form__item">
            {{--name属性にはnameを、value属性には「入力失敗した際の、入力した値を保持できるように」{{ old('name') }}を入れる--}}
            <input type="text" class="create-form__item-input" name="name" value="{{ old('name') }}">
        </div>

        {{--➁作成ボタン--}}
        <div class="create-form__button">
            <button class="create-form__button-submit" type="submit">作成</button>
        </div>

    </form>

    {{--カテゴリテーブル（リスト）部分--}}
    <div class="category-table">

        <table class="category-table__inner">

            {{--➀テーブルにおけるheader部分--}}
            <tr class="category-table__row">{{--行を入れる--}}
                <th class="category-table__header">Category</th>
            </tr>

            {{--➁テーブルにおけるリスト部分--}}
            {{--$categories の中身を1つずつ取り出して、$category に入れて繰り返す--}}
            @foreach($categories as $category)
            <tr class="category-table__row">{{--行を入れる--}}

                {{--➁―1:更新部分--}}
                <td class="category-table__item">
                    {{--更新機能実装のため、formタグ各属性を編集--}}
                    <form action="/categories/update" class="update-form" method="post">
                        {{--@methodディレクティブでPATCHを指定--}}
                        @method('PATCH')
                        @csrf

                        {{--➁-1:(1)フォーム入力部分--}}
                        <div class="update-form__item">
                            {{--更新機能実装のため各属性を編集--}}
                            <input type="text" class="update-form__item-input" name='name' value="{{ $category['name'] }}">

                            {{--todoのidはinputタグのhidden属性を利用してコントローラーに値を渡す--}}
                            <input type="hidden" name="id" value="{{ $category['id'] }}">
                        </div>

                        {{--➁-1:(2)更新ボタン部分--}}
                        <div class="update-form__button">
                            <button class="update-form__button-submit" type="submit">更新</button>
                        </div>

                    </form>
                </td>

                {{--➁-2:削除部分--}}
                <td class="category-table__item">
                    {{--削除機能実装のため、formタグ各属性を編集--}}
                    <form action="/categories/delete" class="delete-form" method="post">
                        {{--@methodディレクティブでDELETEを指定--}}
                        @method('DELETE')
                        @csrf

                        {{--削除ボタン--}}
                        <div class="delete-form__button">
                            {{--todoのidはinputタグのhidden属性を利用してコントローラーに値を渡す--}}
                            <input type="hidden" name="id" value="{{ $category['id'] }}">

                            <button class="delete-form__button-submit" type="submit">削除</button>
                        </div>
                    </form>
                </td>

            </tr>
            @endforeach{{--終わりを忘れないように！--}}
        </table>
    </div>
</div>
@endsection{{--終わりを忘れないように！--}}