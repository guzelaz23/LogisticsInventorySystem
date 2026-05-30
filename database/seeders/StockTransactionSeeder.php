<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class StockTransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Disable model events during seeding for performance — we'll set current_stock manually
        StockIn::unsetEventDispatcher();
        StockOut::unsetEventDispatcher();

        $items     = Item::all();
        $suppliers = Supplier::all();
        $branches  = Branch::all();

        $startDate = Carbon::now()->subMonths(18);
        $endDate   = Carbon::now();

        $this->command->info('Seeding 5000 Stock In transactions...');
        $siCounter = 1;
        $stockInBatch = [];
        for ($i = 0; $i < 5000; $i++) {
            $item     = $items->random();
            $date     = Carbon::createFromTimestamp(rand($startDate->timestamp, $endDate->timestamp));
            $qty      = rand(10, 200);

            $stockInBatch[] = [
                'transaction_number' => 'SI-' . str_pad($siCounter++, 6, '0', STR_PAD_LEFT),
                'item_id'            => $item->master_id,
                'supplier_id'        => $suppliers->random()->id,
                'quantity'           => $qty,
                'date'               => $date->toDateString(),
                'notes'              => null,
                'created_at'         => $date,
                'updated_at'         => $date,
            ];

            if (count($stockInBatch) >= 500) {
                StockIn::insert($stockInBatch);
                $stockInBatch = [];
            }
        }
        if ($stockInBatch) StockIn::insert($stockInBatch);

        $this->command->info('Seeding 4000 Stock Out transactions...');
        $soCounter = 1;
        $stockOutBatch = [];
        $requesters = ['Agus S.','Budi K.','Citra M.','Deni R.','Eka P.','Fani A.','Gita L.','Hadi W.','Ika T.','Joko N.'];
        for ($i = 0; $i < 4000; $i++) {
            $item = $items->random();
            $date = Carbon::createFromTimestamp(rand($startDate->timestamp, $endDate->timestamp));
            $qty  = rand(5, 100);

            $stockOutBatch[] = [
                'transaction_number' => 'SO-' . str_pad($soCounter++, 6, '0', STR_PAD_LEFT),
                'item_id'            => $item->master_id,
                'branch_id'          => $branches->random()->id,
                'quantity'           => $qty,
                'date'               => $date->toDateString(),
                'requester'          => $requesters[array_rand($requesters)],
                'notes'              => null,
                'created_at'         => $date,
                'updated_at'         => $date,
            ];

            if (count($stockOutBatch) >= 500) {
                StockOut::insert($stockOutBatch);
                $stockOutBatch = [];
            }
        }
        if ($stockOutBatch) StockOut::insert($stockOutBatch);

        // Recalculate current_stock for all items from actual transactions
        $this->command->info('Recalculating current stock...');
        foreach ($items as $item) {
            $totalIn  = StockIn::where('item_id', $item->master_id)->sum('quantity');
            $totalOut = StockOut::where('item_id', $item->master_id)->sum('quantity');
            $stock    = max(0, $item->current_stock + $totalIn - $totalOut);
            $item->update(['current_stock' => $stock]);
        }

        $this->command->info('Done!');
    }
}
