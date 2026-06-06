<?php

namespace App\Filament\Owner\Resources;

use App\Filament\Owner\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $label = 'Laporan Penjualan';

    protected static ?string $pluralLabel = 'Laporan Penjualan';

    protected static ?string $navigationGroup = 'Laporan & Keuangan';
    protected static ?int $navigationSort = 1;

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
                                    ->disabled(),
                                Forms\Components\TextInput::make('customer_phone')
                                    ->label('WhatsApp')
                                    ->disabled(),
                                Forms\Components\Select::make('cabang_id')
                                    ->relationship('cabang', 'number')
                                    ->label('Cabang Pengirim')
                                    ->disabled(),
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'pending' => 'Menunggu Konfirmasi',
                                        'processing' => 'Diproses / Dikemas',
                                        'shipped' => 'Sedang Dikirim',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                    ])
                                    ->disabled(),
                                Forms\Components\Select::make('payment_status')
                                    ->options([
                                        'unpaid' => 'Belum Dibayar',
                                        'paid' => 'Sudah Dibayar',
                                        'failed' => 'Gagal',
                                    ])
                                    ->disabled(),
                                Forms\Components\Textarea::make('notes')
                                    ->label('Catatan Tambahan')
                                    ->disabled()
                                    ->columnSpanFull(),
                            ])->columnSpan(2),

                        Forms\Components\Section::make('Rincian Pembayaran')
                            ->schema([
                                Forms\Components\TextInput::make('total_price')
                                    ->label('Total Bayar')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled(),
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
                                            ->disabled(),
                                        Forms\Components\TextInput::make('quantity')
                                            ->numeric()
                                            ->disabled(),
                                        Forms\Components\TextInput::make('price')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->disabled(),
                                    ])
                                    ->columns(3)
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
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('items.product.name')
                    ->label('Produk')
                    ->placeholder('N/A')
                    ->listWithLineBreaks()
                    ->bulleted(),
                Tables\Columns\TextColumn::make('items.quantity')
                    ->label('Jumlah')
                    ->formatStateUsing(fn ($state) => "{$state} Lusin")
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Omset')
                    ->money('IDR')
                    ->sortable()
                    ->color('success')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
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
                    ->label('Tanggal Transaksi')
                    ->dateTime('d M Y H:i')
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
                    ->options([
                        'paid' => 'Sudah Dibayar',
                        'unpaid' => 'Belum Dibayar',
                    ]),
                Tables\Filters\SelectFilter::make('cabang_id')
                    ->relationship('cabang', 'number')
                    ->label('Cabang'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Sampai Tanggal'),
                    ])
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
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_excel_all')
                    ->label('Ekspor Semua Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function () {
                        $orders = Order::with('items.product')->latest()->get();
                        return response()->streamDownload(function () use ($orders) {
                            $file = fopen('php://output', 'w');
                            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                            fputcsv($file, [
                                'ID Pesanan', 'Tanggal', 'Nama Pelanggan', 'Nomor WhatsApp', 
                                'Alamat Pengiriman', 'Produk', 'Jumlah (Lusin)', 'Total Harga', 
                                'Status Pesanan', 'Status Pembayaran'
                            ]);
                            foreach ($orders as $order) {
                                $itemsArr = [];
                                $qtyArr = [];
                                foreach ($order->items as $item) {
                                    $itemsArr[] = $item->product->name ?? 'N/A';
                                    $qtyArr[] = $item->quantity . ' Lusin';
                                }
                                fputcsv($file, [
                                    'ORD-' . $order->id,
                                    $order->created_at->format('Y-m-d H:i'),
                                    $order->customer_name,
                                    $order->customer_phone,
                                    $order->customer_address,
                                    implode(', ', $itemsArr),
                                    implode(', ', $qtyArr),
                                    number_format($order->total_price, 0, '', ''),
                                    $order->status_label,
                                    $order->payment_status_label,
                                ]);
                            }
                            fclose($file);
                        }, 'Laporan_Penjualan_Semua_' . now()->format('Ymd_His') . '.csv');
                    }),
                Tables\Actions\Action::make('export_pdf_all')
                    ->label('Cetak Semua PDF')
                    ->icon('heroicon-o-printer')
                    ->url(fn () => route('admin.export.pdf'))
                    ->openUrlInNewTab(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('export_excel')
                        ->label('Ekspor Excel (CSV)')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function (\Illuminate\Support\Collection $records) {
                            return response()->streamDownload(function () use ($records) {
                                $file = fopen('php://output', 'w');
                                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                                fputcsv($file, [
                                    'ID Pesanan', 'Tanggal', 'Nama Pelanggan', 'Nomor WhatsApp', 
                                    'Alamat Pengiriman', 'Produk', 'Jumlah (Lusin)', 'Total Harga', 
                                    'Status Pesanan', 'Status Pembayaran'
                                ]);
                                foreach ($records as $order) {
                                    $itemsArr = [];
                                    $qtyArr = [];
                                    foreach ($order->items as $item) {
                                        $itemsArr[] = $item->product->name ?? 'N/A';
                                        $qtyArr[] = $item->quantity . ' Lusin';
                                    }
                                    fputcsv($file, [
                                        'ORD-' . $order->id,
                                        $order->created_at->format('Y-m-d H:i'),
                                        $order->customer_name,
                                        $order->customer_phone,
                                        $order->customer_address,
                                        implode(', ', $itemsArr),
                                        implode(', ', $qtyArr),
                                        number_format($order->total_price, 0, '', ''),
                                        $order->status_label,
                                        $order->payment_status_label,
                                    ]);
                                }
                                fclose($file);
                            }, 'Laporan_Penjualan_Terpilih_' . now()->format('Ymd_His') . '.csv');
                        }),
                    Tables\Actions\BulkAction::make('export_pdf')
                        ->label('Cetak PDF')
                        ->icon('heroicon-o-printer')
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('admin.export.pdf', ['ids' => $ids]);
                        }),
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
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
