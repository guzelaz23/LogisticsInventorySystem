<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ItemResource\Pages;
use App\Models\Item;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ItemResource extends Resource
{
    protected static ?string $model = Item::class;
    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Item Information')->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Item Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(30),
                Forms\Components\TextInput::make('name')
                    ->label('Item Name')
                    ->required()
                    ->maxLength(150)
                    ->columnSpan(2),
                Forms\Components\Select::make('categories_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('supplier_id')
                    ->label('Supplier')
                    ->relationship('supplier', 'name')
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('brand')
                    ->maxLength(100),
                Forms\Components\Select::make('unit')
                    ->options([
                        'pcs'  => 'Pcs',
                        'box'  => 'Box',
                        'roll' => 'Roll',
                        'rim'  => 'Rim',
                        'pack' => 'Pack',
                        'set'  => 'Set',
                        'unit' => 'Unit',
                        'kg'   => 'Kg',
                        'ltr'  => 'Liter',
                    ])
                    ->default('pcs')
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options(['active' => 'Active', 'inactive' => 'Inactive'])
                    ->default('active')
                    ->required(),
            ])->columns(3),

            Forms\Components\Section::make('Stock & Pricing')->schema([
                Forms\Components\TextInput::make('min_stock')
                    ->label('Minimum Stock')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Forms\Components\TextInput::make('current_stock')
                    ->label('Current Stock')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Forms\Components\TextInput::make('purchase_price')
                    ->label('Purchase Price (Rp)')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable()->limit(40),
                Tables\Columns\TextColumn::make('category.name')->label('Category')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('brand')->toggleable(),
                Tables\Columns\TextColumn::make('unit')->toggleable(),
                Tables\Columns\TextColumn::make('current_stock')
                    ->label('Stock')
                    ->sortable()
                    ->color(fn (Item $record) => match (true) {
                        $record->isOutOfStock() => 'danger',
                        $record->isLowStock()   => 'warning',
                        default                 => 'success',
                    }),
                Tables\Columns\TextColumn::make('min_stock')->label('Min Stock')->toggleable(),
                Tables\Columns\TextColumn::make('purchase_price')
                    ->label('Price')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors(['success' => 'active', 'danger' => 'inactive']),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('categories_id')
                    ->label('Category')
                    ->relationship('category', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->options(['active' => 'Active', 'inactive' => 'Inactive']),
                Tables\Filters\Filter::make('low_stock')
                    ->label('Low Stock')
                    ->query(fn (Builder $query) => $query->whereColumn('current_stock', '<=', 'min_stock')->where('current_stock', '>', 0)),
                Tables\Filters\Filter::make('out_of_stock')
                    ->label('Out of Stock')
                    ->query(fn (Builder $query) => $query->where('current_stock', '<=', 0)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListItems::route('/'),
            'create' => Pages\CreateItem::route('/create'),
            'edit'   => Pages\EditItem::route('/{record}/edit'),
        ];
    }
}
