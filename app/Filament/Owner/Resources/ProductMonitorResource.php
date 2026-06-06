<?php

namespace App\Filament\Owner\Resources;

use App\Filament\Owner\Resources\ProductMonitorResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductMonitorResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Monitoring Bisnis';

    protected static ?string $label = 'Produk & Stok';
    protected static ?string $pluralLabel = 'Produk & Stok';
    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Produk')
                    ->schema([
                        Forms\Components\TextInput::make('name')->label('Nama Produk')->disabled(),
                        Forms\Components\TextInput::make('price')->label('Harga')->prefix('Rp')->disabled(),
                        Forms\Components\TextInput::make('stock')->label('Stok')->disabled(),
                        Forms\Components\TextInput::make('stock_unit')->label('Satuan')->disabled(),
                        Forms\Components\TextInput::make('roast_level')->label('Ukuran/Varian')->disabled(),
                        Forms\Components\Toggle::make('is_available')->label('Tersedia')->disabled(),
                        Forms\Components\Textarea::make('description')->label('Deskripsi')->disabled()->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->square()
                    ->size(45)
                    ->extraImgAttributes(['class' => 'rounded-xl shadow-sm border border-stone-100 object-cover'])
                    ->defaultImageUrl('https://ui-avatars.com/api/?name=P&color=D97706&background=FEF3C7'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Product $record): string => $record->category->name ?? '-'),
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->formatStateUsing(fn ($state, Product $record): string => "{$state} {$record->stock_unit}")
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state <= 10 => 'danger',
                        $state <= 20 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('roast_level')
                    ->label('Ukuran')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-'),
                Tables\Columns\IconColumn::make('is_available')
                    ->label('Ready')
                    ->boolean(),
            ])
            ->defaultSort('stock', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Kategori'),
                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Status Ketersediaan'),
                Tables\Filters\Filter::make('low_stock')
                    ->label('Stok Menipis (≤10)')
                    ->query(fn ($query) => $query->where('stock', '<=', 10))
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductMonitors::route('/'),
            'view' => Pages\ViewProductMonitor::route('/{record}'),
        ];
    }
}
