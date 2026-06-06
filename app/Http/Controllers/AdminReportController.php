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

        $filename = "Laporan_Penjualan_SDM_" . now()->format('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($orders) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compliance
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Headers
            fputcsv($file, [
                'ID Pesanan', 
                'Tanggal', 
                'Nama Pelanggan', 
                'Nomor WhatsApp', 
                'Alamat Pengiriman', 
                'Produk / Item', 
                'Jumlah (Lusin)', 
                'Total Harga', 
                'Status Pesanan', 
                'Status Pembayaran', 
                'Metode Pembayaran',
                'Catatan'
            ]);

            foreach ($orders as $order) {
                // Combine items into single string
                $itemsArr = [];
                $qtyArr = [];
                foreach ($order->items as $item) {
                    $itemsArr[] = $item->product->name ?? 'N/A';
                    $qtyArr[] = $item->quantity . ' Lusin';
                }
                $itemsStr = implode(', ', $itemsArr);
                $qtyStr = implode(', ', $qtyArr);

                fputcsv($file, [
                    'ORD-' . $order->id,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->customer_name,
                    $order->customer_phone,
                    $order->customer_address,
                    $itemsStr,
                    $qtyStr,
                    number_format($order->total_price, 0, '', ''),
                    $order->status_label,
                    $order->payment_status_label,
                    $order->payment_method ?? 'N/A',
                    $order->notes ?? '-'
                ]);
            }

            fclose($file);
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
