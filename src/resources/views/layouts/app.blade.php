<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>todo</title>
  {{--リセットCSS--}}
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  {{--common.css(共通するCSSコードをまとめたCSSファイル)を呼び出し--}}
  <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
  {{--index.cssを呼び込む記述(各ページの異なる部分に @yield ディレクティブを記述)--}}
  @yield('css')
</head>

<body>
  <header class="header">
    <div class="header__inner">
      {{--headerのなかにTodoロゴ以外に「カテゴリ一覧」が追加されたため、ロゴとナビを一つにまとめるグループタグを作る（utilitiesは「公共の」という意味）--}}
      <div class="header-utilities">
        <a class="header__logo" href="/">
          Todo
        </a>
      </div>      

      <div class="header-utilities">
        {{--「カテゴリ一覧」をナビタグで作成--}}
        <nav>
          <ul class="header-nav">
            <li class="header-nav__item">
              <a class="header-nav__link" href="/categories">カテゴリ一覧</a>
            </li>
          </ul>
        </nav>
        
        {{--「アイテム一覧」をナビタグで作成--}}
        <nav>
          <ul class="header-nav">
            <li class="header-nav__item">
              <a class="header-nav__link" href="/items">アイテム一覧</a>
            </li>
          </ul>
        </nav>
     </div>

      
    </div>
  </header>

  <main>
    {{--各ページの異なる部分に @yield ディレクティブを記述(こちらはHTML)--}}
    @yield('content')
  </main>
</body>

</html>