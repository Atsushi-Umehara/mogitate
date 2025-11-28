<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // 共通ルール
        $rules = [
            'name'        => ['required', 'string', 'max:255'],
            'price'       => ['required', 'integer', 'between:0,10000'],
            'description' => ['required', 'string', 'max:120'],

            // ★ 複数選択対応
            'season_ids'   => ['required', 'array'],       // season_ids[] が必須
            'season_ids.*' => ['exists:seasons,id'],       // 各idがseasonsテーブルに存在すること
        ];

        // ★ 新規登録（products.store のときだけ）画像必須
        if ($this->routeIs('products.store')) {
            $rules['image'] = ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'];
        } else {
            // 商品更新は画像任意
            $rules['image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => '商品名を入力してください',

            'price.required' => '値段を入力してください',
            'price.integer'  => '値段は整数で入力してください',
            'price.between'  => '値段は0〜10000円以内で入力してください',

            'description.required' => '商品説明を入力してください',
            'description.max'      => '商品説明は120文字以内で入力してください',

            // ★ 複数選択対応
            'season_ids.required' => '季節を選択してください',
            'season_ids.array'    => '季節の形式が不正です',
            'season_ids.*.exists' => '不正な季節が選択されています',

            // 画像
            'image.required' => '画像を登録してください（新規登録時は必須）',
            'image.image'    => '画像ファイルをアップロードしてください',
            'image.mimes'    => '画像はjpg、jpeg、png形式でアップロードしてください',
            'image.max'      => '画像サイズは2MB以下にしてください',
        ];
    }
}