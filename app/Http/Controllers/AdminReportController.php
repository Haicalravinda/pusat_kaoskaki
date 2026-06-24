<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class AdminReportController extends Controller
{
    /**
     * Export sales report to Excel (CSV format).
     */
    public function exportExcel(Request $request)
    {
        // Enforce admin check
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Unauthorized access.');
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $ids = $request->input('ids');

        $query = Order::with(['items.product', 'user', 'cabang'])->latest();

        if ($ids) {
            $idsArray = is_array($ids) ? $ids : explode(',', $ids);
            $query->whereIn('id', $idsArray);
        } else {
            if ($startDate) {
                $query->whereDate('created_at', '>=', Carbon::parse($startDate));
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', Carbon::parse($endDate));
            }
        }

        $orders = $query->get();

        $filename = "Laporan_Penjualan_SDM_" . now()->format('Ymd_His') . ".xls";

        $headers = [
            "Content-type"        => "application/vnd.ms-excel; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($orders) {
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
  <Table ss:ExpandedColumnCount="12" ss:ExpandedRowCount="' . ($orders->count() + 10) . '" x:FullColumns="1" x:FullRows="1" ss:DefaultRowHeight="20">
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
   <Column ss:Width="120"/>
   <Column ss:Width="150"/>
   
   <!-- Title Block -->
   <Row ss:Height="30">
    <Cell ss:MergeAcross="11" ss:StyleID="Title"><Data ss:Type="String">LAPORAN PENJUALAN - SDM PUSAT KAOS KAKI</Data></Cell>
   </Row>
   <Row ss:Height="20">
    <Cell ss:MergeAcross="11" ss:StyleID="Subtitle"><Data ss:Type="String">Dicetak Otomatis pada: ' . now()->format('d F Y H:i:s') . '</Data></Cell>
   </Row>
   <Row ss:Height="15"><Cell ss:MergeAcross="11"/></Row>
   
   <!-- Headers -->
   <Row ss:Height="26">
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">ID Pesanan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Tanggal</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nama Pelanggan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nomor WhatsApp</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Alamat Pengiriman</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Produk / Item</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Jumlah (Pcs)</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Total Harga</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status Pesanan</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status Pembayaran</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Metode Pembayaran</Data></Cell>
    <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Catatan</Data></Cell>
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
    <Cell><Data ss:Type="String">' . $order->created_at->format('Y-m-d H:i:s') . '</Data></Cell>
    <Cell ss:StyleID="CellBold"><Data ss:Type="String">' . htmlspecialchars($order->customer_name) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->customer_phone) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->customer_address) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($itemsStr) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($qtyStr) . '</Data></Cell>
    <Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">' . $order->total_price . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->status_label) . '</Data></Cell>
    <Cell ss:StyleID="' . ($order->payment_status === 'paid' ? 'BadgePaid' : 'BadgeUnpaid') . '"><Data ss:Type="String">' . htmlspecialchars($order->payment_status === 'paid' ? 'Paid / Lunas' : 'Unpaid / Belum') . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->payment_method ?? 'N/A') . '</Data></Cell>
    <Cell><Data ss:Type="String">' . htmlspecialchars($order->notes ?? '-') . '</Data></Cell>
   </Row>';
            }

            $xml .= '
  </Table>
 </Worksheet>
</Workbook>';
            echo $xml;
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export sales report to beautiful, print-ready HTML page (PDF printable).
     */
    public function exportPdf(Request $request)
    {
        // Enforce admin check
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Unauthorized access.');
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $ids = $request->input('ids');

        $query = Order::with(['items.product', 'user', 'cabang'])->latest();

        if ($ids) {
            $idsArray = is_array($ids) ? $ids : explode(',', $ids);
            $query->whereIn('id', $idsArray);
        } else {
            if ($startDate) {
                $query->whereDate('created_at', '>=', Carbon::parse($startDate));
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', Carbon::parse($endDate));
            }
        }

        $orders = $query->get();
        $totalRevenue = $orders->where('payment_status', 'paid')->sum('total_price');
        $totalOrdersCount = $orders->count();
        $paidOrdersCount = $orders->where('payment_status', 'paid')->count();

        return view('pages.admin.print-report', compact(
            'orders', 
            'startDate', 
            'endDate', 
            'totalRevenue', 
            'totalOrdersCount', 
            'paidOrdersCount'
        ));
    }
}
