<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LowStockAlertWidget extends BaseWidget
{
    protected static ?string $heading          = 'Low Stock Alert';
    protected static ?int $sort                = 8;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Item::query()
                    ->with(['category', 'supplier'])
                    ->where('status', 'active')
                    ->where(function (Builder $q) {
                        $q->where('current_stock', '<=', 0)
                          ->orWhereColumn('current_stock', '<=', 'min_stock');
                    })
                    ->orderByRaw('current_stock ASC')
                    ->limit(15)
            )
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Item Code')
                    ->weight(\Filament\Support\Enums\FontWeight::Medium)
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Item Name')
                    ->searchable()
                    ->limit(38),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('supplier.name')
                    ->label('Supplier')
                    ->limit(25)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('current_stock')
                    ->label('Current Stock')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold)
                    ->color(fn (Item $record): string => match (true) {
                        $record->current_stock <= 0                                          => 'danger',
                        $record->current_stock <= ($record->min_stock * 0.5)                => 'danger',
                        $record->current_stock <= $record->min_stock                        => 'warning',
                        default                                                             => 'success',
                    }),
                Tables\Columns\TextColumn::make('min_stock')
                    ->label('Min Stock'),
                Tables\Columns\TextColumn::make('unit')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('purchase_price')
                    ->label('Unit Price')
                    ->money('IDR')
                    ->toggleable(),
            ])
            ->striped()
            ->paginated(false);
    }
}
