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
                                Forms\Components\TextInput::make('size')
                                    ->label('Ukuran')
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
                                        Forms\Components\TextInput::make('size')
                                            ->label('Ukuran')
                                            ->disabled(),
                                        Forms\Components\TextInput::make('quantity')
                                            ->numeric()
                                            ->disabled(),
                                        Forms\Components\TextInput::make('price')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->disabled(),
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
                    ->color('gray')
                    ->formatStateUsing(fn ($state) => sprintf('ORD-%04d', $state))
                    ->description(fn (Order $record) => $record->created_at->format('d M Y H:i')),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Nama Pemesan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Order $record) => $record->customer_phone ? "📞 {$record->customer_phone}" : null),
                Tables\Columns\TextColumn::make('size')
                    ->label('Ukuran')
                    ->badge()
                    ->color('warning')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('produk_detail')
                    ->label('Detail Produk')
                    ->html()
                    ->state(function (Order $record) {
                        return $record->items->map(function ($item) {
                            $productName = $item->product->name ?? 'N/A';
                            $quantity = $item->quantity;
                            $sizeBadge = $item->size ? " <span class='text-xs text-blue-600 bg-blue-50 dark:bg-blue-950/30 px-1.5 py-0.5 rounded font-bold inline-block'>Size: {$item->size}</span>" : "";
                            return "<div class='text-sm text-gray-800 dark:text-gray-200 font-medium mb-1'>• {$productName}{$sizeBadge} <span class='text-xs text-amber-600 bg-amber-50 dark:bg-amber-950/30 px-1.5 py-0.5 rounded font-bold inline-block'>{$quantity} Pcs</span></div>";
                        })->implode('');
                    }),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Omset')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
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
            ->headerActions([
                Tables\Actions\Action::make('export_excel_all')
                    ->label('Ekspor Semua Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function () {
                        $orders = Order::with('items.product')->latest()->get();
                        $headers = [
                            "Content-type"        => "application/vnd.ms-excel; charset=UTF-8",
                            "Content-Disposition" => "attachment; filename=Laporan_Penjualan_Semua_" . now()->format('Ymd_His') . ".xls",
                            "Pragma"              => "no-cache",
                            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                            "Expires"             => "0"
                        ];

                        return response()->streamDownload(function () use ($orders) {
                            $xml = '<?xml version="1.0"?>
<?mso-application progid="Excel.Sheet"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
  <Author>SDM Pusat Kaos Kaki</Author>
  <Created>' . now()->toIso8601String() . '</Created>
 </DocumentProperties>
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
   <Alignment ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   </Borders>
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Color="#334155"/>
   <Interior/>
   <NumberFormat/>
   <Protection/>
  </Style>
  <Style ss:ID="Title">
   <Font ss:FontName="Segoe UI" ss:Size="16" ss:Bold="1" ss:Color="#1E3A5F"/>
   <Alignment ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="Subtitle">
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Italic="1" ss:Color="#64748B"/>
   <Alignment ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="TableHeader">
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/>
   <Interior ss:Color="#1E3A5F" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#F59E0B"/>
   </Borders>
  </Style>
  <Style ss:ID="CellID">
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#1E3A5F"/>
  </Style>
  <Style ss:ID="CellBold">
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1"/>
  </Style>
  <Style ss:ID="CellCurrency">
   <NumberFormat ss:Format="&quot;Rp&quot;\ #,##0"/>
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#10B981"/>
  </Style>
  <Style ss:ID="BadgePaid">
   <Font ss:FontName="Segoe UI" ss:Size="9" ss:Bold="1" ss:Color="#137333"/>
   <Interior ss:Color="#E6F4EA" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="BadgeUnpaid">
   <Font ss:FontName="Segoe UI" ss:Size="9" ss:Bold="1" ss:Color="#C5221F"/>
   <Interior ss:Color="#FCE8E6" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
 </Styles>
 <Worksheet ss:Name="Laporan Penjualan">
  <Table ss:ExpandedColumnCount="10" ss:ExpandedRowCount="' . ($orders->count() + 10) . '" x:FullColumns="1" x:FullRows="1" ss:DefaultRowHeight="20">
   <Column ss:Width="80"/>
   <Column ss:Width="110"/>
   <Column ss:Width="150"/>
   <Column ss:Width="110"/>
   <Column ss:Width="200"/>
   <Column ss:Width="200"/>
   <Column ss:Width="80"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   
   <!-- Title Block -->
   <Row ss:Height="30">
    <Cell ss:MergeAcross="9" ss:StyleID="Title"><Data ss:Type="String">LAPORAN PENJUALAN - SDM PUSAT KAOS KAKI</Data></Cell>
   </Row>
   <Row ss:Height="20">
    <Cell ss:MergeAcross="9" ss:StyleID="Subtitle"><Data ss:Type="String">Dicetak Otomatis pada: ' . now()->format('d F Y H:i:s') . '</Data></Cell>
   </Row>
   <Row ss:Height="15"><Cell ss:MergeAcross="9"/></Row>
   
   <!-- Headers -->
   <Row ss:Height="26">
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">ID Pesanan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Tanggal</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nama Pelanggan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nomor WhatsApp</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Alamat Pengiriman</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Produk</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Jumlah (Pcs)</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Total Harga</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status Pesanan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status Pembayaran</Data></Cell>
   </Row>';

                            foreach ($orders as $order) {
                                $itemsArr = [];
                                $qtyArr = [];
                                foreach ($order->items as $item) {
                                    $sizeSuffix = $item->size ? " (Size: {$item->size})" : "";
                                    $itemsArr[] = ($item->product->name ?? 'N/A') . $sizeSuffix;
                                    $qtyArr[] = $item->quantity . ' Pcs';
                                }
                                $itemsStr = implode(', ', $itemsArr);
                                $qtyStr = implode(', ', $qtyArr);
                                
                                $xml .= '
   <Row ss:Height="22">
    <Cell ss:StyleID="CellID"><Data ss:Type="String">ORD-' . sprintf('%04d', $order->id) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . $order->created_at->format('Y-m-d H:i') . '</Data></Cell>
    <Cell ss:StyleID="CellBold"><Data ss:Type="String">' . htmlspecialchars($order->customer_name) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->customer_phone) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->customer_address) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($itemsStr) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($qtyStr) . '</Data></Cell>
    <Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">' . $order->total_price . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->status_label) . '</Data></Cell>
    <Cell ss:StyleID="' . ($order->payment_status === 'paid' ? 'BadgePaid' : 'BadgeUnpaid') . '"><Data ss:Type="String">' . htmlspecialchars($order->payment_status === 'paid' ? 'Paid / Lunas' : 'Unpaid / Belum') . '</Data></Cell>
   </Row>';
                            }

                            $xml .= '
  </Table>
 </Worksheet>
</Workbook>';
                            echo $xml;
                        }, 'Laporan_Penjualan_Semua_' . now()->format('Ymd_His') . '.xls', $headers);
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
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $headers = [
                                "Content-type"        => "application/vnd.ms-excel; charset=UTF-8",
                                "Content-Disposition" => "attachment; filename=Laporan_Penjualan_Terpilih_" . now()->format('Ymd_His') . ".xls",
                                "Pragma"              => "no-cache",
                                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                                "Expires"             => "0"
                            ];

                            return response()->streamDownload(function () use ($records) {
                                $xml = '<?xml version="1.0"?>
<?mso-application progid="Excel.Sheet"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
  <Author>SDM Pusat Kaos Kaki</Author>
  <Created>' . now()->toIso8601String() . '</Created>
 </DocumentProperties>
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
   <Alignment ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   </Borders>
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Color="#334155"/>
   <Interior/>
   <NumberFormat/>
   <Protection/>
  </Style>
  <Style ss:ID="Title">
   <Font ss:FontName="Segoe UI" ss:Size="16" ss:Bold="1" ss:Color="#1E3A5F"/>
   <Alignment ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="Subtitle">
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Italic="1" ss:Color="#64748B"/>
   <Alignment ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="TableHeader">
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/>
   <Interior ss:Color="#1E3A5F" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#F59E0B"/>
   </Borders>
  </Style>
  <Style ss:ID="CellID">
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#1E3A5F"/>
  </Style>
  <Style ss:ID="CellBold">
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1"/>
  </Style>
  <Style ss:ID="CellCurrency">
   <NumberFormat ss:Format="&quot;Rp&quot;\ #,##0"/>
   <Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#10B981"/>
  </Style>
  <Style ss:ID="BadgePaid">
   <Font ss:FontName="Segoe UI" ss:Size="9" ss:Bold="1" ss:Color="#137333"/>
   <Interior ss:Color="#E6F4EA" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="BadgeUnpaid">
   <Font ss:FontName="Segoe UI" ss:Size="9" ss:Bold="1" ss:Color="#C5221F"/>
   <Interior ss:Color="#FCE8E6" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
 </Styles>
 <Worksheet ss:Name="Laporan Penjualan">
  <Table ss:ExpandedColumnCount="10" ss:ExpandedRowCount="' . ($records->count() + 10) . '" x:FullColumns="1" x:FullRows="1" ss:DefaultRowHeight="20">
   <Column ss:Width="80"/>
   <Column ss:Width="110"/>
   <Column ss:Width="150"/>
   <Column ss:Width="110"/>
   <Column ss:Width="200"/>
   <Column ss:Width="200"/>
   <Column ss:Width="80"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   
   <!-- Title Block -->
   <Row ss:Height="30">
    <Cell ss:MergeAcross="9" ss:StyleID="Title"><Data ss:Type="String">LAPORAN PENJUALAN - SDM PUSAT KAOS KAKI</Data></Cell>
   </Row>
   <Row ss:Height="20">
    <Cell ss:MergeAcross="9" ss:StyleID="Subtitle"><Data ss:Type="String">Dicetak Otomatis pada: ' . now()->format('d F Y H:i:s') . '</Data></Cell>
   </Row>
   <Row ss:Height="15"><Cell ss:MergeAcross="9"/></Row>
   
   <!-- Headers -->
   <Row ss:Height="26">
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">ID Pesanan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Tanggal</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nama Pelanggan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nomor WhatsApp</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Alamat Pengiriman</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Produk</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Jumlah (Pcs)</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Total Harga</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status Pesanan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status Pembayaran</Data></Cell>
   </Row>';

                                foreach ($records as $order) {
                                    $itemsArr = [];
                                    $qtyArr = [];
                                    foreach ($order->items as $item) {
                                        $sizeSuffix = $item->size ? " (Size: {$item->size})" : "";
                                        $itemsArr[] = ($item->product->name ?? 'N/A') . $sizeSuffix;
                                        $qtyArr[] = $item->quantity . ' Pcs';
                                    }
                                    $itemsStr = implode(', ', $itemsArr);
                                    $qtyStr = implode(', ', $qtyArr);
                                    
                                    $xml .= '
   <Row ss:Height="22">
    <Cell ss:StyleID="CellID"><Data ss:Type="String">ORD-' . sprintf('%04d', $order->id) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . $order->created_at->format('Y-m-d H:i') . '</Data></Cell>
    <Cell ss:StyleID="CellBold"><Data ss:Type="String">' . htmlspecialchars($order->customer_name) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->customer_phone) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->customer_address) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($itemsStr) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($qtyStr) . '</Data></Cell>
    <Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">' . $order->total_price . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->status_label) . '</Data></Cell>
    <Cell ss:StyleID="' . ($order->payment_status === 'paid' ? 'BadgePaid' : 'BadgeUnpaid') . '"><Data ss:Type="String">' . htmlspecialchars($order->payment_status === 'paid' ? 'Paid / Lunas' : 'Unpaid / Belum') . '</Data></Cell>
   </Row>';
                                }

                                $xml .= '
  </Table>
 </Worksheet>
</Workbook>';
                                echo $xml;
                            }, 'Laporan_Penjualan_Terpilih_' . now()->format('Ymd_His') . '.xls', $headers);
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['items.product']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
