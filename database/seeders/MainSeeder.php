<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;
use App\Models\User;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Support\Facades\Hash;

class MainSeeder extends Seeder
{
    public function run(): void
    {
        $gudang1 = Warehouse::create(['name' => 'Gudang Pusat', 'location' => 'Jakarta']);
        $gudang2 = Warehouse::create(['name' => 'Gudang Cabang Barat', 'location' => 'Tangerang']);
        $gudang3 = Warehouse::create(['name' => 'Gudang Cabang Timur', 'location' => 'Bekasi']);

        User::create(['name' => 'Admin Gudang Pusat', 'email' => 'gudang1@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang1->id]);
        User::create(['name' => 'Admin Gudang Barat', 'email' => 'gudang2@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang2->id]);
        User::create(['name' => 'Admin Gudang Timur', 'email' => 'gudang3@example.com', 'password' => Hash::make('password'), 'warehouse_id' => $gudang3->id]);

        $itemA = Item::create(['sku' => 'ITM-001', 'name' => 'Item A']);
        $itemB = Item::create(['sku' => 'ITM-002', 'name' => 'Item B']);
        $itemC = Item::create(['sku' => 'ITM-003', 'name' => 'Item C']);

        Stock::create(['item_id' => $itemA->id, 'warehouse_id' => $gudang1->id, 'quantity' => 1000000]);
        Stock::create(['item_id' => $itemA->id, 'warehouse_id' => $gudang2->id, 'quantity' => 1000000]);
        Stock::create(['item_id' => $itemA->id, 'warehouse_id' => $gudang3->id, 'quantity' => 1000000]);

        Stock::create(['item_id' => $itemB->id, 'warehouse_id' => $gudang1->id, 'quantity' => 1000000]);
        Stock::create(['item_id' => $itemB->id, 'warehouse_id' => $gudang3->id, 'quantity' => 1000000]);

        Stock::create(['item_id' => $itemC->id, 'warehouse_id' => $gudang2->id, 'quantity' => 1000000]);
    }
}
