<?php

namespace Database\Seeders;

use App\Models\Computer;
use App\Models\Desk;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'Jovik995@mail.ru'],
            [
                'name' => 'Super Admin',
                'phone' => '+998 90 000 00 01',
                'password' => Hash::make('4229922...'),
                'role' => 'super_admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'Admin@mail.ru'],
            [
                'name' => 'Admin',
                'phone' => '+998 90 000 00 02',
                'password' => Hash::make('zeus+123'),
                'role' => 'admin',
            ]
        );

        Setting::updateOrCreate(['key' => 'salon_name'], ['value' => 'ZEUS GAME CLUB']);
        Setting::updateOrCreate(['key' => 'salon_phone'], ['value' => '+998 94 849 26 23']);
        Setting::updateOrCreate(['key' => 'payment_card_number'], ['value' => '9860 1201 1746 7106']);

        $computerNumber = 1;

        foreach ([
            ['name' => 'Stol A', 'code' => 'A', 'sort_order' => 1, 'room_zone' => '5m × 10m xonaning chap zonasi'],
            ['name' => 'Stol B', 'code' => 'B', 'sort_order' => 2, 'room_zone' => '5m × 10m xonaning o‘ng zonasi'],
        ] as $deskData) {
            $desk = Desk::updateOrCreate(
                ['code' => $deskData['code']],
                $deskData + ['columns_count' => 5]
            );

            foreach (['north', 'south'] as $side) {
                for ($position = 1; $position <= 5; $position++) {
                    Computer::updateOrCreate(
                        ['number' => $computerNumber],
                        [
                            'desk_id' => $desk->id,
                            'label' => 'PC-'.$computerNumber,
                            'side' => $side,
                            'position_index' => $position,

                            'is_active' => true,
                        ]
                    );

                    $computerNumber++;
                }
            }
        }

        foreach ([
            ['name' => 'Coca-Cola 0.5L', 'sku' => 'COLA-05', 'cost_price' => 6000, 'sale_price' => 9000, 'stock_quantity' => 50],
            ['name' => 'Pepsi 0.5L', 'sku' => 'PEPSI-05', 'cost_price' => 6000, 'sale_price' => 9000, 'stock_quantity' => 50],
            ['name' => 'Suv 0.5L', 'sku' => 'WATER-05', 'cost_price' => 2500, 'sale_price' => 5000, 'stock_quantity' => 80],
            ['name' => 'Chips', 'sku' => 'CHIPS-01', 'cost_price' => 7000, 'sale_price' => 12000, 'stock_quantity' => 40],
            ['name' => 'Snickers', 'sku' => 'SNICKERS-01', 'cost_price' => 8000, 'sale_price' => 13000, 'stock_quantity' => 35],
        ] as $productData) {
            Product::updateOrCreate(
                ['sku' => $productData['sku']],
                $productData + ['is_active' => true]
            );
        }
    }
}
