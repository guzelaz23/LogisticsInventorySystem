<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Packaging Materials (10)
            ['code' => 'PKG-001', 'name' => 'Packaging Box Small',     'description' => 'Small cardboard boxes for lightweight shipments'],
            ['code' => 'PKG-002', 'name' => 'Packaging Box Medium',    'description' => 'Medium cardboard boxes for standard shipments'],
            ['code' => 'PKG-003', 'name' => 'Packaging Box Large',     'description' => 'Large cardboard boxes for heavy shipments'],
            ['code' => 'PKG-004', 'name' => 'Bubble Wrap',             'description' => 'Protective bubble wrap for fragile items'],
            ['code' => 'PKG-005', 'name' => 'Plastic Wrap',            'description' => 'Stretch plastic wrap for securing packages'],
            ['code' => 'PKG-006', 'name' => 'Packing Tape',            'description' => 'Strong adhesive tape for sealing boxes'],
            ['code' => 'PKG-007', 'name' => 'Foam Padding',            'description' => 'Foam sheets for cushioning fragile items'],
            ['code' => 'PKG-008', 'name' => 'Kraft Paper',             'description' => 'Brown kraft paper for wrapping'],
            ['code' => 'PKG-009', 'name' => 'Padded Envelopes',        'description' => 'Bubble-lined envelopes for documents'],
            ['code' => 'PKG-010', 'name' => 'Ziplock Bags',            'description' => 'Resealable plastic bags for small items'],
            // Labels & Stickers (8)
            ['code' => 'LBL-001', 'name' => 'Shipping Labels A4',      'description' => 'A4 format shipping labels for laser printer'],
            ['code' => 'LBL-002', 'name' => 'Shipping Labels A5',      'description' => 'A5 format shipping labels'],
            ['code' => 'LBL-003', 'name' => 'Barcode Stickers Roll',   'description' => 'Roll of barcode stickers 100mm x 150mm'],
            ['code' => 'LBL-004', 'name' => 'Fragile Stickers',        'description' => 'Warning stickers for fragile packages'],
            ['code' => 'LBL-005', 'name' => 'Return Address Labels',   'description' => 'Pre-printed return address labels'],
            ['code' => 'LBL-006', 'name' => 'QR Code Labels',          'description' => 'QR code tracking labels'],
            ['code' => 'LBL-007', 'name' => 'Priority Labels',         'description' => 'Urgency/priority stickers for express shipments'],
            ['code' => 'LBL-008', 'name' => 'Waterproof Labels',       'description' => 'Weather-resistant outdoor labels'],
            // Office Supplies (8)
            ['code' => 'OFC-001', 'name' => 'A4 Paper',                'description' => 'A4 80gsm copy paper'],
            ['code' => 'OFC-002', 'name' => 'Receipt Paper Roll',      'description' => 'Thermal receipt paper 58mm x 30m'],
            ['code' => 'OFC-003', 'name' => 'Ballpoint Pens',          'description' => 'Blue/black ballpoint pens'],
            ['code' => 'OFC-004', 'name' => 'Staplers',                'description' => 'Heavy-duty staplers'],
            ['code' => 'OFC-005', 'name' => 'Staple Pins',             'description' => '10mm staple pins box of 5000'],
            ['code' => 'OFC-006', 'name' => 'Rubber Bands',            'description' => 'Assorted rubber bands 100g pack'],
            ['code' => 'OFC-007', 'name' => 'Manila Folders',          'description' => 'Heavy-duty manila folders'],
            ['code' => 'OFC-008', 'name' => 'Whiteboard Markers',      'description' => 'Dry-erase markers assorted colors'],
            // IT Equipment (8)
            ['code' => 'ITE-001', 'name' => 'Barcode Scanner Handheld','description' => 'Wireless handheld barcode scanner'],
            ['code' => 'ITE-002', 'name' => 'Barcode Printer',         'description' => 'Thermal barcode label printer'],
            ['code' => 'ITE-003', 'name' => 'Laptop Standard',         'description' => 'Standard business laptop 8GB RAM'],
            ['code' => 'ITE-004', 'name' => 'Laptop High-Spec',        'description' => 'High-performance laptop 16GB RAM'],
            ['code' => 'ITE-005', 'name' => 'USB Flash Drive 32GB',    'description' => 'USB 3.0 flash drive 32GB'],
            ['code' => 'ITE-006', 'name' => 'Network Switch 24-Port',  'description' => '24-port gigabit network switch'],
            ['code' => 'ITE-007', 'name' => 'UPS Battery 1500VA',      'description' => 'Uninterruptible power supply 1500VA'],
            ['code' => 'ITE-008', 'name' => 'Thermal Receipt Printer', 'description' => '80mm thermal POS receipt printer'],
            // Warehouse Equipment (8)
            ['code' => 'WHE-001', 'name' => 'Hand Truck Dolly',        'description' => 'Heavy-duty hand truck for moving packages'],
            ['code' => 'WHE-002', 'name' => 'Pallet Jack',             'description' => '2-ton hydraulic pallet jack'],
            ['code' => 'WHE-003', 'name' => 'Weighing Scale 50kg',     'description' => 'Digital platform scale 50kg capacity'],
            ['code' => 'WHE-004', 'name' => 'Weighing Scale 150kg',    'description' => 'Industrial floor scale 150kg capacity'],
            ['code' => 'WHE-005', 'name' => 'Stretch Wrap Dispenser',  'description' => 'Handheld stretch film dispenser'],
            ['code' => 'WHE-006', 'name' => 'Storage Shelving Unit',   'description' => 'Heavy-duty metal shelving 5-tier'],
            ['code' => 'WHE-007', 'name' => 'Label Holder Strip',      'description' => 'Shelf edge label holder strips'],
            ['code' => 'WHE-008', 'name' => 'Warehouse Safety Vest',   'description' => 'High-visibility safety vest orange'],
            // Uniforms (5)
            ['code' => 'UNF-001', 'name' => 'Courier Shirt',           'description' => 'ZAP Express courier polo shirt'],
            ['code' => 'UNF-002', 'name' => 'Courier Jacket',          'description' => 'ZAP Express windbreaker jacket'],
            ['code' => 'UNF-003', 'name' => 'Courier Pants',           'description' => 'ZAP Express uniform trousers'],
            ['code' => 'UNF-004', 'name' => 'Safety Shoes',            'description' => 'Steel-toe safety shoes'],
            ['code' => 'UNF-005', 'name' => 'Courier Helmet',          'description' => 'Full-face motorcycle helmet'],
            // Vehicle Accessories (3)
            ['code' => 'VHC-001', 'name' => 'Cargo Net',               'description' => 'Elastic cargo net for motorcycles'],
            ['code' => 'VHC-002', 'name' => 'Delivery Bag Large',      'description' => 'Large insulated delivery bag'],
            ['code' => 'VHC-003', 'name' => 'Waterproof Pannier',      'description' => 'Hard-shell waterproof side case'],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, ['status' => 'active']));
        }
    }
}
