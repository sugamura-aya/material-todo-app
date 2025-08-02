<?php

namespace App\Http\Controllers;

/*TodoリクエストとTodoモデルを使うため下記2行追加（use App\Http\Requests\TodoRequest;は「入力チェック用の専用クラスを使いたいとき」に必要。）*/ 
use App\Http\Requests\TodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;
/*categoryモデル*/
use App\Models\Category;

class TodoController extends Controller
{
    public function index(){

        /*Todoクラスのallメソッドを利用して、todosテーブルから全件データ取得
        $todos=Todo::all();*/ 
        /* Todoに紐づくカテゴリをトップページに出力する処理をTodoControllerに加えるために下記に書き換え＆付け加え */
        /*itemsも取得したいので、書き加え（itemsは子モデルへのリレーションで、hasManyなので複数形でメソッド名がついているため複数形）*/
        $todos=Todo::with('category','items')->get();
        $categories=Category::all();
        

        /*compact('todos') は、「ビューでも $todos を使えるようにするための処理」*/ 
        /*compact:PHPの関数で、「文字列で書いた名前」と同じ変数を探して、自動で「連想配列」にしてくれる関数。
        return view('index',compact('todos'));*/ 

        /*indexビューで'todos'を$todosで、'categories'を$categoriesで使えるようにして返している*/
        return view('index',compact('todos','categories'));
        
    }




    /*（ルーティングで設定した）「HTTPのPOSTリクエストでtodosにアクセスしたとき、TodoControllerのstoreactionを実行する指示」に従い、コントローラーでSTOREアクションの関数を記述し、実行内容を指示する。*/ 
    /*(Request $request)→Requestによって送られてきた全データを、変数$requestに入れる*/ 
    /*public function store(Request $request)*/
    /*バリデーションを適応させるため、（Request　$request）を（TodoRequest $request）に変更→これにてバリデーション適応となる*/ 
    public function store(TodoRequest $request)
    {
        /*$request->only(['content']) → POST されてきた値のうち、content という項目 だけを取り出す関数→$todo には「フォームから送られた内容のうち content だけを含んだ配列」が入ってる
        $todo=$request->only(['content']);*/ 
        /*送信されたcategory_idとcontentを$todoに格納*/
        $todo = $request->only(['category_id', 'content']);

        /*Todo::create($todo) の意味：
            Todo という「やることリストの箱（＝Model）」に、
            フォームで送られてきたデータ $todo($todo=$request->only(['content']);) を渡して、
            データベースに「新しいTodo」を 保存（create） する指示*/ 
        Todo::create($todo);

        /*action実行後のリダイレクト先として、/を指定 
        return redirect('/');
        */

        /*セッションに「message」という一時的な値を保存*/ 
        return redirect('/')->with('message','Todoを作成しました');
    }

    /*更新機能実装のため、updateactionの記述を追加*/ 
    public function update(TodoRequest $request)
    { 
        $todo = $request -> only(['content']);
        /*$requestの中のidを使って、Todoモデルから該当データを探し、そのデータを$todoの内容で更新する*/
        Todo::find($request->id)->update($todo);

        return redirect('/') ->with('message','Todoを更新しました');
    }


    /*削除機能実装のため、destroyアクションの記述を追加*/
    public function destroy(Request $request) /*ここではバリデーションを実装しないので、TodoRequestを使用しないように*/
    {
        /*$requestの中のidを使って、Todoモデルから該当データを探し、そのデータを削除する*/ 
        Todo::find($request->id)->delete();
        
        return redirect('/')->with('message', 'Todoを削除しました');
    } 


    /*検索機能の実装（モデルにて設定したローカルスコープをコントローラーで使用する）*/
    public function search(Request $request){
        /*「Todoと一緒に、そのTodoが属してるカテゴリの情報も一緒に取ってくる」*/
        /*フォームから送られた「カテゴリID」（例：2）をもとに、Todoを絞り込む*/
        /*フォームのキーワード入力をもとに、contentにその言葉が含まれてるTodoだけに絞る*/
        $todos = Todo::with('category')->CategorySearch($request->category_id)->KeywordSearch($request->keyword)->get();

        /*カテゴリの一覧を全部取ってきて、ビュー（画面）に渡す準備*/
        $categories = Category::all();

        /*index.blade.php（表示画面）に検索結果の$todosカテゴリ一覧の$categoriesを渡して、表示させる*/
        return view('index', compact('todos', 'categories'));
    }



}
