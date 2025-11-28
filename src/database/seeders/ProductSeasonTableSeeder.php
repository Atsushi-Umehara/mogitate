<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeasonTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('product_season')->insert([
            // 1: キウイ → 秋・冬
            ['product_id' => 1, 'season_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 1, 'season_id' => 4, 'created_at' => now(), 'updated_at' => now()],

            // 2: ストロベリー → 春
            ['product_id' => 2, 'season_id' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3: オレンジ → 冬
            ['product_id' => 3, 'season_id' => 4, 'created_at' => now(), 'updated_at' => now()],

            // 4: スイカ → 夏
            ['product_id' => 4, 'season_id' => 2, 'created_at' => now(), 'updated_at' => now()],

            // 5: ピーチ → 夏
            ['product_id' => 5, 'season_id' => 2, 'created_at' => now(), 'updated_at' => now()],

            // 6: シャインマスカット → 夏・秋
            ['product_id' => 6, 'season_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 6, 'season_id' => 3, 'created_at' => now(), 'updated_at' => now()],

            // 7: パイナップル → 春・夏
            ['product_id' => 7, 'season_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 7, 'season_id' => 2, 'created_at' => now(), 'updated_at' => now()],

            // 8: ブドウ → 夏・秋
            ['product_id' => 8, 'season_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 8, 'season_id' => 3, 'created_at' => now(), 'updated_at' => now()],

            // 9: バナナ → 夏
            ['product_id' => 9, 'season_id' => 2, 'created_at' => now(), 'updated_at' => now()],

            // 10: メロン → 春・夏
            ['product_id' => 10, 'season_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 10, 'season_id' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}