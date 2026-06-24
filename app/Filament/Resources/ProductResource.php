<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Manajemen Produk';

    protected static ?string $label = 'Produk Kaos Kaki';
    protected static ?string $pluralLabel = 'Produk Kaos Kaki';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Produk')
                    ->description('Detail lengkap produk kaos kaki.')
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, Forms\Set $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->disabled()
                            ->dehydrated()
                            ->required(),
                        Forms\Components\TextInput::make('price')
                            ->label('Harga Jual')
                            ->required()
                            ->prefix('Rp')
                            ->formatStateUsing(fn($state) => $state !== null ? number_format((float) $state, 0, ',', '.') : null)
                            ->dehydrateStateUsing(fn($state) => $state !== null && $state !== '' ? (float) preg_replace('/[^\d]/', '', $state) : null)
                            ->extraInputAttributes([
                                'x-mask:dynamic' => '$money($input, \',\', \'.\', 0)',
                            ]),
                        Forms\Components\TagsInput::make('size')
                            ->label('Ukuran / Varian')
                            ->placeholder('Tambah ukuran (cth: S, M, L)')
                            ->separator(','),
                        Forms\Components\Toggle::make('is_available')
                            ->label('Tersedia')
                            ->required()
                            ->default(true),
                        Forms\Components\TextInput::make('stock')
                            ->label('Jumlah Stok')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('stock_unit')
                            ->label('Satuan Stok')
                            ->placeholder('e.g. pcs, pack, kodi')
                            ->default('pcs')
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Foto Produk')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Foto Produk')
                            ->image()
                            ->imageEditor()
                            ->directory('products'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->square()
                    ->size(50)
                    ->extraImgAttributes(['class' => 'rounded-xl shadow-sm border border-slate-100 object-cover'])
                    ->defaultImageUrl('https://ui-avatars.com/api/?name=Produk&color=1976D2&background=E2E8F0'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->description(fn(Product $record): string => $record->category->name),
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->formatStateUsing(fn($state, Product $record): string => "{$state} {$record->stock_unit}")
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state <= 10 => 'danger',
                        $state <= 20 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_available')
                    ->label('Ready?')
                    ->boolean(),
                Tables\Columns\TextColumn::make('size')
                    ->label('Ukuran')
                    ->badge()
                    ->separator(',')
                    ->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
