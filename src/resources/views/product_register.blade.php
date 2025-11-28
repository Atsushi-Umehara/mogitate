<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品登録</title>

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
            max-width: 900px;
            margin: 40px auto 80px;
        }

        /* タイトル */
        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 40px;
        }

        /* ラベル */
        .input-label {
            display: block;          /* ★ ここを追加：必ず1行占有して改行させる */
            font-size: 14px;
            font-weight: 600;
            margin-top: 20px;
        }
        .required-tag {
            font-size: 12px;
            background-color: #ff4d4d;
            color: white;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
        }
        .required-red {
            color: #e74c3c;
            font-size: 12px;
        }

        /* 入力欄 */
        .input-text,
        .input-number,
        .input-textarea {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
        }

        /* 🔥 number のスピンボタン削除 */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }

        /* ==== 商品画像 ==== */
        .file-input {
            display: none;   /* ← 白枠＆「選択されていません」を非表示 */
        }
        .file-button {
            display: inline-block;
            padding: 8px 16px;
            background-color: #f5f5f5;
            border: 1px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 8px;
        }

        /* 季節（丸ボタン） */
        .season-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        .season-radio {
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 1px solid #888;
            cursor: pointer;
        }
        .season-radio:checked {
            background-color: #000;
            border-color: #000;
        }
        .season-label {
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .season-hint {
            color: #e74c3c;
            font-size: 12px;
            margin-left: 6px;
        }

        /* テキストエリア */
        .input-textarea {
            height: 160px;
            resize: vertical;
        }

        /* ボタン */
        .actions {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            gap: 40px;
        }
        .back-btn,
        .submit-btn {
            padding: 12px 60px;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }
        .back-btn {
            background-color: #ddd;
            color: #333;
            text-decoration: none;
        }
        .submit-btn {
            background-color: #f2c94c;
            color: #333;
        }

        /* エラー表示 */
        .error-text {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 4px;
        }
    </style>
</head>

<body>

<header class="site-header">
    <div class="site-logo">mogitate</div>
</header>

<div class="wrapper">

    <h1 class="page-title">商品登録</h1>

    {{-- エラーまとめ --}}
    @if ($errors->any())
        <div class="required-red">
            入力内容を確認してください。
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 商品名 --}}
        <label class="input-label">
            商品名
            <span class="required-tag">必須</span>
        </label>
        <input type="text" name="name" class="input-text" value="{{ old('name') }}">
        @error('name') <div class="error-text">{{ $message }}</div> @enderror

        {{-- 値段 --}}
        <label class="input-label">
            値段
            <span class="required-tag">必須</span>
        </label>
        <input type="number" name="price" class="input-number" value="{{ old('price') }}">
        @error('price') <div class="error-text">{{ $message }}</div> @enderror

        {{-- 商品画像 --}}
        <label class="input-label">
            商品画像
            <span class="required-tag">必須</span>
        </label>
        <label for="image" class="file-button">ファイルを選択</label>
        <input id="image" type="file" name="image" class="file-input">
        @error('image') <div class="error-text">{{ $message }}</div> @enderror

        {{-- 季節（★ここからは必ず改行されて、ラジオボタンの上に来る） --}}
        <label class="input-label">
            季節
            <span class="required-tag">必須</span>
            <span class="season-hint">※複数選択可</span>
        </label>

        <div class="season-group">
            @foreach ($seasons as $season)
                <label class="season-label">
                    <input
                        type="checkbox"
                        name="season_ids[]"
                        value="{{ $season->id }}"
                        class="season-radio"
                        {{ in_array($season->id, old('season_ids', [])) ? 'checked' : '' }}>
                    {{ $season->name }}
                </label>
            @endforeach
        </div>
        @error('season_ids') <div class="error-text">{{ $message }}</div> @enderror

        {{-- 商品説明 --}}
        <label class="input-label">
            商品説明
            <span class="required-tag">必須</span>
        </label>
        <textarea name="description" class="input-textarea">{{ old('description') }}</textarea>
        @error('description') <div class="error-text">{{ $message }}</div> @enderror

        {{-- ボタン --}}
        <div class="actions">
            <a href="{{ route('products.index') }}" class="back-btn">戻る</a>
            <button type="submit" class="submit-btn">登録</button>
        </div>

    </form>

</div>

</body>
</html>