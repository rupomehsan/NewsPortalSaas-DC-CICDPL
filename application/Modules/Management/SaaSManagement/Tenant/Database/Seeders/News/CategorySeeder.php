<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class CategorySeeder extends Seeder
{
    public static $model = \Modules\Management\NewsManagement\NewsCategory\Database\Models\Model::class;

    public function run(): void
    {
        $order = 0;
        foreach ([
            ['জাতীয়', '#b3131b', ['রাজধানী', 'সারাদেশ']], ['অর্থনীতি', '#0b6e4f', []], ['আন্তর্জাতিক', '#1d4e89', []], ['খেলা', '#c2410c', ['ক্রিকেট', 'ফুটবল']],
            ['প্রযুক্তি', '#5b21b6', []], ['বিনোদন', '#be185d', []], ['শিক্ষা', '#0f766e', []], ['জীবনযাপন', '#92400e', []],
        ] as [$name, $color, $children]) {
            $main = self::$model::create(['name' => $name, 'color' => $color, 'display_order' => ++$order, 'show_in_menu' => 'yes', 'show_on_home' => 'yes']);
            foreach ($children as $i => $child) {
                self::$model::create(['name' => $child, 'color' => $color, 'parent_id' => $main->id, 'display_order' => $i + 1, 'show_in_menu' => 'yes', 'show_on_home' => 'no']);
            }
        }
    }
}
