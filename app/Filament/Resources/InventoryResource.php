<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventoryResource\Pages;
use App\Models\Inventory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InventoryResource extends Resource
{
    protected static ?string $model = Inventory::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    
    protected static ?string $navigationGroup = 'Transaksi';
    
    protected static ?string $label = 'Stok Bahan';
    protected static ?string $pluralLabel = 'Stok Bahan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Bahan Baku')
                    ->description('Masukan informasi stok barang kaos kaki Anda.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Bahan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('unit')
                            ->label('Satuan')
                            ->options([
                                'kg' => 'Kilogram (kg)',
                                'gr' => 'Gram (gr)',
                                'liter' => 'Liter (L)',
                                'ml' => 'Mililiter (ml)',
                                'pcs' => 'Pieces (pcs)',
                                'pack' => 'Pack',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('quantity')
                            ->label('Jumlah Stok Saat Ini')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Forms\Components\TextInput::make('low_stock_threshold')
                            ->label('Batas Stok Rendah')
                            ->helperText('Sistem akan memberi peringatan jika stok di bawah angka ini.')
                            ->numeric()
                            ->default(1)
                            ->required(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Stok')
                    ->suffix(fn ($record) => ' ' . $record->unit)
                    ->color(fn ($record) => $record->quantity <= $record->low_stock_threshold ? 'danger' : 'success')
                    ->weight('black'),
                Tables\Columns\TextColumn::make('low_stock_threshold')
                    ->label('Ambang Batas')
                    ->suffix(fn ($record) => ' ' . $record->unit)
                    ->color('gray'),
                Tables\Columns\IconColumn::make('status')
                    ->label('Kondisi')
                    ->getStateUsing(fn ($record) => $record->quantity <= $record->low_stock_threshold ? 'low' : 'ok')
                    ->options([
                        'heroicon-o-exclamation-triangle' => 'low',
                        'heroicon-o-check-circle' => 'ok',
                    ])
                    ->colors([
                        'danger' => 'low',
                        'success' => 'ok',
                    ]),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInventories::route('/'),
            'create' => Pages\CreateInventory::route('/create'),
            'edit' => Pages\EditInventory::route('/{record}/edit'),
        ];
    }
}
