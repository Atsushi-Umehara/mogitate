<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mogitate 商品一覧</title>

    <style>
        body {
            background-color: #f7f7f7;
            font-family: "Hiragino Sans", "YuGothic", sans-serif;
            margin: 0;
        }

        .site-header {
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 40px;
            background-color: #ffffff;
            border-bottom: 1px solid #eee;
        }

        .site-logo {
            font-family: "Georgia", serif;
            font-size: 28px;
            font-style: italic;
            color: #f2a93b;
        }

        .products-wrapper {
            max-width: 1200px;
            margin: 0 auto 40px;
            display: flex;
            gap: 40px;
        }

        .products-sidebar {
            width: 260px;
            padding-top: 20px;
        }

        .products-title {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .search-result-title {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 24px;
            white-space: nowrap;
        }

        .hidden-label {
            display: none;
        }

        .search-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 14px;
            outline: none;
        }

        .search-button {
            margin-top: 12px;
            width: 100%;
            border: none;
            border-radius: 4px;
            padding: 10px 0;
            background-color: #f2c94c;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .sort-box {
            margin-top: 32px;
        }

        .sort-select {
            margin-top: 8px;
            width: 100%;
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #ddd;
            background-color: #fff;
            font-size: 13px;
            color: #999;
        }

        .products-main {
            flex: 1;
            padding-top: 100px;
        }

        .products-main-header {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 16px;
        }

        .product-add-button {
            padding: 10px 18px;
            border-radius: 4px;
            border: none;
            background-color: #f2c94c;
            color: #000;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .product-card {
            display: block;
            background-color: #fff;
            border-radius: 4px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            overflow: hidden;
            text-decoration: none;
            color: inherit;
        }

        .product-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .product-card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px 12px;
            font-size: 14px;
        }

        .product-name {
            font-weight: 500;
        }

        .pagination {
            margin-top: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            list-style: none;
            padding-left: 0;
        }

        .page-item {

        }

        .page-link {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #ddd;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            color: #555;
            font-size: 14px;
            text-decoration: none;
            background-color: #fff;
            box-sizing: border-box;
            padding: 0;
        }

        .page-item.active .page-link {
            background-color: #f2c94c;
            border-color: #f2c94c;
            color: #000;
            font-weight: bold;
        }

        .page-item.disabled .page-link {
            color: #ccc;
            border-color: #eee;
            cursor: default;
            background-color: #fafafa;
        }

        .page-link:hover {
            background-color: #f0f0f0;
        }

        .page-item.active .page-link:hover {
            background-color: #f2c94c;
        }
    </style>
</head>

<body>

<header class="site-header">
    <div class="site-logo">mogitate</div>
</header>

<div class="products-wrapper">

    {{-- サイドバー --}}
    <aside class="products-sidebar">

        {{-- 検索ワードがあれば検索タイトルを表示 --}}
        @if(request('keyword'))
            <h1 class="search-result-title">“{{ request('keyword') }}”の商品一覧</h1>
        @else
            <h1 class="products-title">商品一覧</h1>
        @endif

        <form method="GET" action="{{ route('products.index') }}">
            {{-- 商品名で検索ラベル（検索時は非表示） --}}
            <div class="search-box-label {{ request('keyword') ? 'hidden-label' : '' }}">
                商品名で検索
            </div>

            {{-- 商品名入力 --}}
            <input
                type="text"
                name="keyword"
                class="search-input"
                placeholder="商品名で検索"
                value="{{ request('keyword') }}"
            >

            {{-- 検索ボタン --}}
            <button type="submit" class="search-button">検索</button>

            {{-- 価格順 --}}
            <div class="sort-box">
                <div class="search-box-label">価格順で表示</div>
                <select name="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="">価格で並べ替え</option>
                    <option value="price_asc"  {{ request('sort') == 'price_asc' ? 'selected' : '' }}>安い順</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>高い順</option>
                </select>
            </div>

        </form>

    </aside>

    {{-- メイン --}}
    <main class="products-main">

        {{-- 商品追加ボタン（検索結果時は非表示） --}}
        @if(!request('keyword'))
            <div class="products-main-header">
                <a href="{{ route('products.create') }}" class="product-add-button">＋ 商品を追加</a>
            </div>
        @endif

        {{-- 商品一覧 --}}
        <div class="product-grid">
            @foreach ($products as $product)
                <a href="{{ route('products.detail', $product->id) }}" class="product-card">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    <div class="product-card-bottom">
                        <span class="product-name">{{ $product->name }}</span>
                        <span class="product-price">¥{{ number_format($product->price) }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- ページネーション --}}
        {{ $products->links('pagination::bootstrap-4') }}

    </main>

</div>
</body>
</html>