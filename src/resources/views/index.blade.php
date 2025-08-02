@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}" />
@endsection

{{--@section('content')でapp.blade.phpに記載した内容を持ってこられる--}}
@section('content')

{{--header下のフォーム入力後表示される緑ライン--}}
<div class="todo__alert">
    {{--sessionにて「Todoを作成しました」がトップページに表示されるよう下記追加・変更--}}
    {{--@ifディレクティブを使って、メッセージがある時のみ表示する(=メッセージがない時は表示しない)設定をします。--}}
    @if(session('message'))
    <div class="todo__alert--success">
        {{--Todoを作成しました --}}
        {{session('message')}}
    </div>
    @endif

    {{--バリデーションにひっかかった際にエラーメッセージが表示されるように下記を記述--}}
    @if ($errors->any())
    <div class="todo__alert--danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
   @endif


</div>

{{--新規作成部分と、Todo検索部分と、入力されたTodoリストの表示をひとまとめ--}}
<div class="todo__content">

    {{--フォーム入力の列--}}
    {{--「新規作成」の文字を追加--}}
    <div class="section__title">
        <h2>新規作成</h2>
    </div>
    {{--「追加機能の実装」のため、「action="/todos"」「method="post"」を追加＆@csrfでセキュリティ追加--}}
    {{--@csrfをつけ忘れると、419エラーが返ってきます。 --}}
    <form class="create-form" action="/todos" method="post" >
    @csrf
    
        {{--フォームの入力欄--}}
        <div class="create-form__item">
            <input type="text" class="create-form__item-input" 
            name="content" 
            value="{{ old('content') }}">{{--ユーザーがフォームに何か入力して送信したけど、エラー（未入力など）で戻ってきたとき、これを設定しておくことで前回入力したcontentの値をもう一度フォームに表示できる--}}
        
            {{--カテゴリフォーム--}}
            {{--カテゴリはselect形式のため、selectタグを用いて実装。selectはoptionタグにvalueで指定することで表示可能--}}
            {{--<select class="create-form__item-select">--}}
            <select class="create-form__item-select" name="category_id">
                @foreach($categories as $category)
                    <option value="{{ $category['id'] }}"> {{ $category['name'] }} </option>
                @endforeach
            </select>
        </div>
        {{--作成ボタン--}}
        <div class="create-form__button">
            <button class="create-form__button-submit" type="submit">作成</button>
        </div>
    </form>

    {{--Todoの検索列--}}
    <div class="section__title">
        <h2>Todo検索</h2>        
    </div>
    {{--フォームが送信されたときにどのURLにデータを送るかを指定し、送信方法を指定（この場合「/todos/search にgetでデータを送る」）--}}
    <form class="search-form" action="/todos/search" method="get">
    @csrf
        <div class="search-form__item">
            {{--「検索キーワードを入力するためのテキストボックス」--}}
            <input class="search-form__item-input" type="text" name="keyword" value="{{ old('keyword') }}">

            {{--「カテゴリーを選ぶためのセレクトボックスで、選ばれたID（数字）を category_id という名前で送る」--}}
            <select class="search-form__item-select" name="category_id">
                <option value="">カテゴリ</option>
                {{--「$categories という配列に入っている すべてのカテゴリー を1個ずつ $category として取り出して、optionタグとして表示」--}}
                @foreach($categories as $category)
                <option value="{{ $category['id'] }}" > {{ $category['name'] }} 
                </option>
                @endforeach
            </select>
        </div>
        <div class="search-form__button">
            <button class="search-form__button-submit" type="submit">検索</button>
        </div>
    </form>


    {{--作成したTodoリストを表示するテーブル--}}
    <div class="todo-table">
        <table class="todo-table__inner">
            {{--テーブルにおけるheader部分--}}
                <tr class="todo-table__row">
                    <th class="todo-table__header">
                        {{--テーブルタグの中ではdivタグは使えないためspanタグにて要素分けをしている--}}
                        <span class="todo-table__header-span">Todo</span>
                        <span class="todo-table__header-span">カテゴリ</span>
                    </th>
                </tr>

                {{--作成されたTodoリスト:test--}}
                {{--@foreachディレクティブを活用すると、$todosの数だけ出力することができるように--}}
                @foreach($todos as $todo)
                <tr class="todo-table__row">

                    {{--更新について--}}
                    <td class="todo-table__item">

                        {{--更新機能実装：値を渡せるようにformの記述変更--}}
                        {{--<form class="update-form">--}}
                        <form action="/todos/update" class="update-form" method="POST"> 

                            {{--データの更新をする時は、PATCHメソッドを使用。 しかしHTMLのフォームには直接指定することができない。HTMLのfromタグにはPOSTを指定し、@methodディレクティブでPATCHを指定--}}
                            @method('PATCH')
                            @csrf

                            {{--更新フォームの入力欄（テキストボックス）--}}
                            <div class="update-form__item">

                                {{--「todoの内容（$todo['content']）が最初から入力されたテキストボックス。編集もできる。送信時にはcontentという名前でデータが送られる。」--}}
                                <input type="text" class="update-form__item-input" name="content" value="{{ $todo['content'] }}">

                                {{--hidden：見た目には表示されないけれど、フォームにデータを持たせて送信するための記述。TodoのIDは、inputタグのhidden属性を利用してコントローラーに値を渡している--}}
                                <input type="hidden" name="id" value="{{ $todo['id'] }}">

                                    {{--テキストが急にpタグ使用になったため、一旦,inputタグからpタグに変更するためコメントアウト

                                        <p class="update-form__item-input">{{ $todo['content'] }}</p>

                                        <input type="text" class="update-form__item-input" name="content" value="test">
                                    --}}
                            </div>

                            {{--カテゴリ表示欄--}}
                            <div class="update-form__item">
                                <p class="update-form__item-p">{{ $todo['category']['name'] }}</p>
                            </div>
                            
                            {{--更新ボタン--}}
                            <div class="update-form__button">
                                <button class="update-form__button-submit" type="submit">更新</button>
                            </div>
                        </form>
                    </td>

                    {{--削除について--}}
                    <td class="todo-table__item">

                        {{--削除機能実装のため、formタグを修正--}}
                        {{--<form class="delete-form">--}}
                        <form class="delete-form" action="/todos/delete" method="POST">
                        @method('DELETE')
                        @csrf

                            {{--削除ボタン--}}
                            <div class="delete-form__button">
                                {{--inputタグのhidden属性を指定してコントローラーにTodoのid（値）を渡すため、inputタグを追記--}}
                                <input type="hidden" name="id" value="{{$todo['id']}}">
                                <button class="delete-form__button-submit" type="submit">削除</button>
                            </div>
                        </form>
                    </td>
                </tr>

                {{-- Item一覧と追加フォーム（2行目） --}}
                <tr class="todo-table__row">
                    <td colspan="2" class="todo-table__item-item">

                        <span class="todo-table__item-headear">item</span>

                        {{-- Item一覧 --}}
                        <ul class="item-list">
                            @foreach($todo->items as $item)
                                <li class="item-list__item">{{ $item->name }}</li>
                            @endforeach
                        </ul>

                        {{-- Item追加フォーム --}}
                        <form action="/items" method="POST" class="item-create-form">
                            @csrf
                            <input type="hidden" name="todo_id" value="{{ $todo->id }}">
                            <div class="item-creat-form__item">
                                <input class="create-form__item-input" type="text" name="name" placeholder="新しいアイテムを入力" value="{{ old('name') }}">
                            </div>
                            <div class="item-create-form__botton">
                                <button class="item-create-form__button-submit" type="submit">アイテム追加</button>
                            </div>
                        </form>
                    </td>
                </tr>

                

                @endforeach

        </table>
    </div>
</div>
@endsection



