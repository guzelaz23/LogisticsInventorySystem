<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');
        $suppliers  = Supplier::all();

        $units = ['pcs', 'box', 'roll', 'rim', 'pack', 'set', 'unit', 'kg'];

        $templates = [
            // Packaging
            ['cat'=>'Packaging Box Small',  'brand'=>'Indocarton',  'unit'=>'pcs', 'min'=>500, 'price'=>2500],
            ['cat'=>'Packaging Box Medium', 'brand'=>'Indocarton',  'unit'=>'pcs', 'min'=>300, 'price'=>4500],
            ['cat'=>'Packaging Box Large',  'brand'=>'Indocarton',  'unit'=>'pcs', 'min'=>200, 'price'=>7500],
            ['cat'=>'Bubble Wrap',          'brand'=>'Plastindo',   'unit'=>'roll','min'=>50,  'price'=>85000],
            ['cat'=>'Plastic Wrap',         'brand'=>'Plastindo',   'unit'=>'roll','min'=>50,  'price'=>45000],
            ['cat'=>'Packing Tape',         'brand'=>'3M',          'unit'=>'roll','min'=>200, 'price'=>12000],
            ['cat'=>'Foam Padding',         'brand'=>'Foamindo',    'unit'=>'pack','min'=>100, 'price'=>35000],
            ['cat'=>'Kraft Paper',          'brand'=>'Kertas Mas',  'unit'=>'roll','min'=>100, 'price'=>55000],
            ['cat'=>'Padded Envelopes',     'brand'=>'Kopsurat',    'unit'=>'pcs', 'min'=>500, 'price'=>3500],
            ['cat'=>'Ziplock Bags',         'brand'=>'Plastindo',   'unit'=>'pack','min'=>200, 'price'=>18000],
            // Labels
            ['cat'=>'Shipping Labels A4',   'brand'=>'Avery',       'unit'=>'rim', 'min'=>50,  'price'=>95000],
            ['cat'=>'Shipping Labels A5',   'brand'=>'Avery',       'unit'=>'rim', 'min'=>50,  'price'=>75000],
            ['cat'=>'Barcode Stickers Roll','brand'=>'Zebra',        'unit'=>'roll','min'=>100, 'price'=>125000],
            ['cat'=>'Fragile Stickers',     'brand'=>'Generic',     'unit'=>'roll','min'=>50,  'price'=>25000],
            ['cat'=>'Return Address Labels','brand'=>'Avery',       'unit'=>'pack','min'=>100, 'price'=>45000],
            ['cat'=>'QR Code Labels',       'brand'=>'Zebra',        'unit'=>'roll','min'=>50,  'price'=>85000],
            ['cat'=>'Priority Labels',      'brand'=>'Generic',     'unit'=>'pack','min'=>100, 'price'=>20000],
            ['cat'=>'Waterproof Labels',    'brand'=>'Brady',       'unit'=>'roll','min'=>30,  'price'=>145000],
            // Office
            ['cat'=>'A4 Paper',             'brand'=>'Sinar Dunia', 'unit'=>'rim', 'min'=>100, 'price'=>55000],
            ['cat'=>'Receipt Paper Roll',   'brand'=>'Generic',     'unit'=>'roll','min'=>200, 'price'=>8500],
            ['cat'=>'Ballpoint Pens',       'brand'=>'Pilot',       'unit'=>'box', 'min'=>50,  'price'=>35000],
            ['cat'=>'Staplers',             'brand'=>'Kenko',       'unit'=>'pcs', 'min'=>20,  'price'=>45000],
            ['cat'=>'Staple Pins',          'brand'=>'Kenko',       'unit'=>'box', 'min'=>100, 'price'=>12000],
            ['cat'=>'Rubber Bands',         'brand'=>'Generic',     'unit'=>'pack','min'=>50,  'price'=>15000],
            ['cat'=>'Manila Folders',       'brand'=>'Bantex',      'unit'=>'pack','min'=>50,  'price'=>35000],
            ['cat'=>'Whiteboard Markers',   'brand'=>'Snowman',     'unit'=>'box', 'min'=>30,  'price'=>55000],
            // IT Equipment
            ['cat'=>'Barcode Scanner Handheld','brand'=>'Honeywell','unit'=>'unit','min'=>5,   'price'=>1250000],
            ['cat'=>'Barcode Printer',      'brand'=>'Zebra',        'unit'=>'unit','min'=>3,   'price'=>3500000],
            ['cat'=>'Laptop Standard',      'brand'=>'Lenovo',      'unit'=>'unit','min'=>2,   'price'=>8500000],
            ['cat'=>'Laptop High-Spec',     'brand'=>'Dell',        'unit'=>'unit','min'=>1,   'price'=>15000000],
            ['cat'=>'USB Flash Drive 32GB', 'brand'=>'Sandisk',     'unit'=>'pcs', 'min'=>20,  'price'=>85000],
            ['cat'=>'Network Switch 24-Port','brand'=>'TP-Link',    'unit'=>'unit','min'=>2,   'price'=>2500000],
            ['cat'=>'UPS Battery 1500VA',   'brand'=>'APC',         'unit'=>'unit','min'=>2,   'price'=>3200000],
            ['cat'=>'Thermal Receipt Printer','brand'=>'Epson',     'unit'=>'unit','min'=>2,   'price'=>1800000],
            // Warehouse
            ['cat'=>'Hand Truck Dolly',     'brand'=>'Generic',     'unit'=>'unit','min'=>3,   'price'=>450000],
            ['cat'=>'Pallet Jack',          'brand'=>'Noblelift',   'unit'=>'unit','min'=>1,   'price'=>3800000],
            ['cat'=>'Weighing Scale 50kg',  'brand'=>'Camry',       'unit'=>'unit','min'=>2,   'price'=>750000],
            ['cat'=>'Weighing Scale 150kg', 'brand'=>'Nagata',      'unit'=>'unit','min'=>1,   'price'=>1500000],
            ['cat'=>'Stretch Wrap Dispenser','brand'=>'Generic',    'unit'=>'unit','min'=>5,   'price'=>125000],
            ['cat'=>'Storage Shelving Unit','brand'=>'Lyon',        'unit'=>'unit','min'=>2,   'price'=>2200000],
            ['cat'=>'Label Holder Strip',   'brand'=>'Generic',     'unit'=>'set', 'min'=>20,  'price'=>35000],
            ['cat'=>'Warehouse Safety Vest','brand'=>'Generic',     'unit'=>'pcs', 'min'=>20,  'price'=>75000],
            // Uniforms
            ['cat'=>'Courier Shirt',        'brand'=>'ZAP Express', 'unit'=>'pcs', 'min'=>30,  'price'=>150000],
            ['cat'=>'Courier Jacket',       'brand'=>'ZAP Express', 'unit'=>'pcs', 'min'=>20,  'price'=>350000],
            ['cat'=>'Courier Pants',        'brand'=>'ZAP Express', 'unit'=>'pcs', 'min'=>30,  'price'=>200000],
            ['cat'=>'Safety Shoes',         'brand'=>'Krisbow',     'unit'=>'pcs', 'min'=>15,  'price'=>450000],
            ['cat'=>'Courier Helmet',       'brand'=>'INK',         'unit'=>'pcs', 'min'=>10,  'price'=>350000],
            // Vehicle
            ['cat'=>'Cargo Net',            'brand'=>'Generic',     'unit'=>'pcs', 'min'=>20,  'price'=>45000],
            ['cat'=>'Delivery Bag Large',   'brand'=>'ZAP Express', 'unit'=>'pcs', 'min'=>15,  'price'=>250000],
            ['cat'=>'Waterproof Pannier',   'brand'=>'Shad',        'unit'=>'pcs', 'min'=>5,   'price'=>850000],
        ];

        // Generate 500 items from templates with size/variant variations
        $sizes     = ['XS', 'S', 'M', 'L', 'XL', 'XXL', ''];
        $colors    = ['Black', 'White', 'Blue', 'Red', 'Yellow', 'Green', ''];
        $counter   = 1;

        foreach ($templates as $tpl) {
            $cat       = $categories->first(fn ($c) => str_contains($c->name, explode(' ', $tpl['cat'])[0]));
            $supplier  = $suppliers->random();
            $qty       = rand(50, 500);

            // base item
            $this->createItem($counter++, $tpl, $cat, $supplier, $qty);

            // generate ~9 more items per template to reach 500 total
            for ($v = 2; $v <= 10; $v++) {
                $size    = $sizes[array_rand($sizes)];
                $color   = $colors[array_rand($colors)];
                $suffix  = trim("$size $color");
                $newTpl  = $tpl;
                if ($suffix) {
                    $newTpl['cat'] .= " - $suffix";
                }
                $newTpl['price'] = $tpl['price'] + rand(-10000, 20000);
                $newTpl['price'] = max(1000, $newTpl['price']);
                $this->createItem($counter++, $newTpl, $cat, $suppliers->random(), rand(0, 600));

                if ($counter > 500) break 2;
            }
        }
    }

    private function createItem(int $n, array $tpl, $cat, $supplier, int $stock): void
    {
        $code = 'ITM-' . str_pad($n, 4, '0', STR_PAD_LEFT);
        $name = $tpl['cat'];

        Item::create([
            'code'           => $code,
            'name'           => $name,
            'categories_id'  => $cat?->categories_id,
            'supplier_id'    => $supplier->id,
            'brand'          => $tpl['brand'],
            'unit'           => $tpl['unit'],
            'min_stock'      => $tpl['min'],
            'current_stock'  => $stock,
            'purchase_price' => $tpl['price'],
            'status'         => 'active',
        ]);
    }
}
