<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    public static function canCreate(): bool
    {
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    
    protected static ?string $navigationGroup = 'Transaksi';
    
    protected static ?string $label = 'Pesanan';
    protected static ?string $pluralLabel = 'Pesanan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)
                    ->schema([
                        Forms\Components\Section::make('Informasi Pesanan')
                            ->schema([
                                Forms\Components\TextInput::make('customer_name')
                                    ->label('Nama Pemesan')
                                    ->required(),
                                Forms\Components\Select::make('cabang_id')
                                    ->relationship('cabang', 'number')
                                    ->label('Cabang Pengirim')
                                    ->searchable()
                                    ->preload()
                                    ->default(fn () => \App\Models\Cabang::first()?->id)
                                    ->placeholder('Pilih Cabang Pengirim'),
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'pending' => 'Menunggu Konfirmasi',
                                        'processing' => 'Diproses / Dikemas',
                                        'shipped' => 'Sedang Dikirim',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                    ])
                                    ->required()
                                    ->default('pending'),
                                Forms\Components\Select::make('payment_status')
                                    ->options([
                                        'unpaid' => 'Unpaid',
                                        'paid' => 'Paid',
                                        'failed' => 'Failed',
                                    ])
                                    ->required()
                                    ->default('unpaid'),
                                Forms\Components\TextInput::make('size')
                                    ->label('Ukuran')
                                    ->maxLength(30),
                                Forms\Components\Textarea::make('notes')
                                    ->label('Catatan Tambahan')
                                    ->columnSpanFull(),
                            ])->columnSpan(2),

                        Forms\Components\Section::make('Rincian Pembayaran')
                            ->schema([
                                Forms\Components\TextInput::make('total_price')
                                    ->label('Total Bayar')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated(),
                                Forms\Components\TextInput::make('payment_method')
                                    ->label('Metode Pembayaran')
                                    ->disabled(),
                            ])->columnSpan(1),

                        Forms\Components\Section::make('Item Pesanan')
                            ->schema([
                                Forms\Components\Repeater::make('items')
                                    ->relationship()
                                    ->schema([
                                        Forms\Components\Select::make('product_id')
                                            ->relationship('product', 'name')
                                            ->required()
                                            ->reactive()
                                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('price', \App\Models\Product::find($state)?->price ?? 0)),
                                        Forms\Components\TextInput::make('size')
                                            ->label('Ukuran')
                                            ->maxLength(30),
                                        Forms\Components\TextInput::make('quantity')
                                            ->numeric()
                                            ->default(1)
                                            ->required()
                                            ->reactive(),
                                        Forms\Components\TextInput::make('price')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->required(),
                                    ])
                                    ->columns(4)
                                    ->columnSpanFull()
                            ])->columnSpanFull()
                    ])
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID Pesanan')
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Nama Pemesan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('size')
                    ->label('Ukuran')
                    ->badge()
                    ->color('warning')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('cabang.number')
                    ->label('Cabang')
                    ->badge()
                    ->color('info')
                    ->placeholder('Belum Ditentukan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable()
                    ->color('success')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing', 'cooking' => 'info',
                        'shipped', 'ready' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'pending' => 'heroicon-m-clock',
                        'processing', 'cooking' => 'heroicon-m-cube',
                        'shipped', 'ready' => 'heroicon-m-truck',
                        'completed' => 'heroicon-m-check-circle',
                        'cancelled' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-question-mark-circle',
                    }),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'unpaid' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Jam')
                    ->dateTime('H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Menunggu Konfirmasi',
                        'processing' => 'Diproses / Dikemas',
                        'shipped' => 'Sedang Dikirim',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'paid' => 'Sudah Dibayar',
                        'unpaid' => 'Belum Dibayar',
                    ]),
                Tables\Filters\SelectFilter::make('cabang_id')
                    ->relationship('cabang', 'number')
                    ->label('Cabang Toko'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('created_from')
                                    ->label('Dari Tanggal')
                                    ->placeholder('Pilih Tanggal Mulai'),
                                Forms\Components\DatePicker::make('created_until')
                                    ->label('Sampai Tanggal')
                                    ->placeholder('Pilih Tanggal Akhir'),
                            ])
                    ])
                    ->columnSpan(2)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] ?? null) {
                            $indicators[] = Tables\Filters\Indicator::make('Dari: ' . \Carbon\Carbon::parse($data['created_from'])->format('d M Y'))
                                ->removeField('created_from');
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators[] = Tables\Filters\Indicator::make('Sampai: ' . \Carbon\Carbon::parse($data['created_until'])->format('d M Y'))
                                ->removeField('created_until');
                        }
                        return $indicators;
                    })
            ])
            ->filtersFormColumns(2)
            ->filtersTriggerAction(
                fn (Tables\Actions\Action $action) => $action
                    ->button()
                    ->label('Filter Laporan')
                    ->icon('heroicon-m-funnel')
                    ->size('sm')
                    ->color('gray')
            )
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
