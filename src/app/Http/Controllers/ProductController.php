<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    /* 一覧（検索・ソート・ページネーション） */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $sort    = $request->input('sort');

        $query = Product::with('seasons');

        if (!empty($keyword)) {
            $query->where('name', 'like', '%' . $keyword . '%');
        }

        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('id', 'asc');
        }

        $products = $query->paginate(6)->withQueryString();

        return view('products', compact('products'));
    }


    /* 詳細（編集） */
    public function detail(Product $product)
    {
        $seasons = Season::all();
        $selectedSeasonIds = $product->seasons()->pluck('seasons.id')->toArray();

        return view('product_detail', [
            'product'           => $product,
            'seasons'           => $seasons,
            'selectedSeasonIds' => $selectedSeasonIds,
        ]);
    }


    /* 更新 */
    public function update(ProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        // 画像アップロード（任意）
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        } else {
            $validated['image'] = $product->image;
        }

        // 季節を取り出す
        $seasonIds = $validated['season_ids'];
        unset($validated['season_ids']);

        // 基本情報更新
        $product->update($validated);

        // 季節（複数）更新
        $product->seasons()->sync($seasonIds);

        return redirect()->route('products.index')
            ->with('success', '商品情報を更新しました。');
    }


    /* 登録画面 */
    public function create()
    {
        $seasons = Season::all();
        return view('product_register', compact('seasons'));
    }


    /* 登録処理 */
    public function store(ProductRequest $request)
    {
        $validated = $request->validated();

        // 画像必須（新規）
        $validated['image'] = $request->file('image')->store('products', 'public');

        // 季節
        $seasonIds = $validated['season_ids'];
        unset($validated['season_ids']);

        // 商品作成
        $product = Product::create($validated);

        // 季節を紐付け
        $product->seasons()->sync($seasonIds);

        return redirect()->route('products.index')
            ->with('success', '商品を登録しました。');
    }


    /* 削除 */
    public function destroy(Product $product)
    {
        $product->seasons()->detach();
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', '商品を削除しました。');
    }
}