<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品詳細</title>

    <style>
        body {
            background-color: #f7f7f7;
            font-family: "Hiragino Sans", "YuGothic", sans-serif;
            margin: 0;
        }

        /* ==== ヘッダー（mogitate） ==== */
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

        .wrapper {
            max-width: 1100px;
            margin: 40px auto 60px;
        }

        /* パンくず */
        .breadcrumb {
            font-size: 14px;
            margin-bottom: 20px;
        }
        .breadcrumb a {
            color: #3498db;
            text-decoration: none;
        }
        .breadcrumb span {
            margin: 0 4px;
        }

        /* メッセージ */
        .alert-success {
            background-color: #e8f5e9;
            border: 1px solid #a5d6a7;
            padding: 8px 12px;
            font-size: 13px;
            margin-bottom: 16px;
            border-radius: 3px;
        }
        .error-messages {
            background-color: #ffebee;
            border: 1px solid #ef9a9a;
            padding: 8px 12px;
            font-size: 13px;
            margin-bottom: 16px;
            border-radius: 3px;
        }
        .error-messages ul {
            margin: 0;
            padding-left: 20px;
        }

        /* 2カラムレイアウト */
        .flex-container {
            display: flex;
            gap: 40px;
        }

        .left-box img {
            width: 360px;
            height: 270px;
            object-fit: cover;
            border-radius: 6px;
            background-color: #eee;
        }

        .file-box {
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* input[type=file] を隠して擬似ボタンにする */
        .file-input {
            display: none;
        }
        .file-button {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 4px;
            border: 1px solid #ccc;
            background-color: #f5f5f5;
            font-size: 13px;
            cursor: pointer;
        }
        .file-name {
            font-size: 13px;
            color: #555;
        }

        .right-box {
            flex: 1;
        }

        .input-label {
            margin-top: 12px;
            font-size: 14px;
            font-weight: 400;  /* 細字 */
        }

        .input-text {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
        }

        /* ==== 季節（丸いチェックボックス） ==== */
        .season-group {
            display: flex;
            gap: 24px;
            margin-top: 8px;
        }
        .season-group label {
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
        }

        .season-check {
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 1px solid #888;
            background-color: #fff;
            cursor: pointer;
        }
        .season-check:checked {
            background-color: #000;   /* 黒く塗りつぶし */
            border-color: #000;
        }

        /* ==== 商品説明 ==== */
        .desc-block {
            margin-top: 24px;
            position: relative;
        }

        .description-label {
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 6px;
        }

        .description-box {
            width: 100%;
            height: 150px;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 14px;
            resize: vertical;
            background-color: #fff;
        }

        /* ==== 下部ボタン＋ゴミ箱の行 ==== */
        .actions-row {
            margin-top: 32px;
            display: flex;
            align-items: center;  /* 縦位置そろえ */
        }

        /* 戻る＋保存（中央寄せ） */
        .actions {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin: 0 auto;
        }

        .back-btn,
        .save-btn {
            width: 200px;        /* 幅を統一 */
            padding: 12px 0;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .back-btn {
            background-color: #ddd;
            color: #333;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .save-btn {
            background-color: #f2c94c;
            color: #333;
        }

        /* ゴミ箱ボタン（右端・赤） */
        .delete-form {
            margin-left: auto;  /* 右端に寄せる */
        }

        .delete-icon {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #e63946;       /* 赤色 */
            transition: 0.2s;
        }

        .delete-icon:hover {
            color: #b71c1c;       /* hoverで濃い赤 */
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="site-logo">mogitate</div>
</header>

<div class="wrapper">

    {{-- パンくず --}}
    <div class="breadcrumb">
        <a href="{{ route('products.index') }}">商品一覧</a>
        <span>&gt;</span>
        <span>{{ $product->name }}</span>
    </div>

    {{-- 成功メッセージ --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- エラー表示 --}}
    @if ($errors->any())
        <div class="error-messages">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ★ 商品更新フォーム（詳細兼用） --}}
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex-container">

            {{-- 左：画像＋ファイル選択 --}}
            <div class="left-box">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <img src="" alt="no image">
                @endif

                <div class="file-box">
                    <label for="image" class="file-button">ファイルを選択</label>
                    <span class="file-name">
                        {{ $product->image ? basename($product->image) : '画像が登録されていません' }}
                    </span>
                    <input id="image" type="file" name="image" class="file-input">
                </div>
            </div>

            {{-- 右：商品名／値段／季節 --}}
            <div class="right-box">

                <div class="input-label">商品名</div>
                <input
                    type="text"
                    name="name"
                    class="input-text"
                    value="{{ old('name', $product->name) }}"
                >

                <div class="input-label">値段</div>
                <input
                    type="number"
                    name="price"
                    class="input-text"
                    value="{{ old('price', $product->price) }}"
                >

                <div class="input-label">季節</div>
                <div class="season-group">
                    @foreach ($seasons as $season)
                        <label>
                            <input
                                type="checkbox"
                                name="season_ids[]"
                                value="{{ $season->id }}"
                                class="season-check"
                                {{ in_array($season->id, old('season_ids', $selectedSeasonIds)) ? 'checked' : '' }}
                            >
                            {{ $season->name }}
                        </label>
                    @endforeach
                </div>

            </div>
        </div>

        {{-- 商品説明 --}}
        <div class="desc-block">
            <div class="description-label">商品説明</div>
            <textarea name="description" class="description-box">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- 戻る＋保存＋ゴミ箱（同じ高さの行） --}}
        <div class="actions-row">

            {{-- 中央：戻る／変更を保存 --}}
            <div class="actions">
                <a href="{{ route('products.index') }}" class="back-btn">戻る</a>
                <button type="submit" class="save-btn">変更を保存</button>
            </div>

            {{-- 右端：ゴミ箱 --}}
            <form class="delete-form"
                  action="{{ route('products.destroy', $product->id) }}"
                  method="POST"
                  onsubmit="return confirm('削除しますか？');">
                @csrf
                <button type="submit" class="delete-icon">🗑</button>
            </form>

        </div>

    </form>

</div>

</body>
</html>