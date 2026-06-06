<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan SDM Pusat Kaos Kaki</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fff;
            color: #1e293b;
            margin: 0;
            padding: 40px;
            font-size: 13px;
            line-height: 1.5;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 24px;
            margin-bottom: 30px;
        }

        .brand-info h1 {
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 6px 0;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .brand-info p {
            margin: 0;
            color: #64748b;
            font-weight: 500;
        }

        .report-meta {
            text-align: right;
        }

        .report-meta h2 {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 6px 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #2563eb;
        }

        .report-meta p {
            margin: 0;
            color: #64748b;
            font-weight: 500;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
        }

        .stat-card p.label {
            margin: 0 0 6px 0;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
        }

        .stat-card p.value {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        th {
            background: #f1f5f9;
            color: #334155;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.05em;
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1.5px solid #cbd5e1;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            vertical-align: top;
        }

        tr:last-child td {
            border-bottom: 2px solid #cbd5e1;
        }

        .order-id {
            font-family: monospace;
            font-weight: 700;
            color: #0f172a;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .status-paid { background: #d1fae5; color: #065f46; }
        .status-unpaid { background: #fef3c7; color: #92400e; }
        .status-failed { background: #fee2e2; color: #991b1b; }

        .footer {
            margin-top: 60px;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 500;
        }

        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="brand-info">
            <h1>SDM Pusat Kaos Kaki</h1>
            <p>Pasar Kemis, Tangerang, Banten, Indonesia</p>
        </div>
        <div class="report-meta">
            <h2>Laporan Penjualan</h2>
            <p>
                Periode: 
                @if($startDate || $endDate)
                    {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} - 
                    {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Akhir' }}
                @else
                    Semua Transaksi
                @endif
            </p>
        </div>
    </div>

    <!-- Stats Summary -->
    <div class="stats-grid">
        <div class="stat-card">
            <p class="label">Total Omset (Lunas)</p>
            <p class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <p class="label">Total Pesanan</p>
            <p class="value">{{ $totalOrdersCount }} Transaksi</p>
        </div>
        <div class="stat-card">
            <p class="label">Pesanan Berhasil Dibayar</p>
            <p class="value">{{ $paidOrdersCount }} Transaksi</p>
        </div>
    </div>

    <!-- Transaction Table -->
    <table>
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Detail Item</th>
                <th>Total Harga</th>
                <th>Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td class="order-id">ORD-{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <strong>{{ $order->customer_name }}</strong><br>
                        <span style="font-size: 11px; color: #64748b;">{{ $order->customer_phone }}</span>
                    </td>
                    <td>
                        @foreach($order->items as $item)
                            <div>{{ $item->product->name ?? 'N/A' }} ({{ $item->quantity }} Lusin)</div>
                        @endforeach
                    </td>
                    <td style="font-weight: 700;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-badge status-{{ $order->payment_status }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </td>
                    <td>
                        <span style="font-weight: 600;">{{ $order->status_label }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #94a3b8;">
                        Tidak ada transaksi ditemukan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <div>Laporan dicetak otomatis oleh sistem manajemen terpadu SDM Pusat Kaos Kaki.</div>
        <div>Tanggal cetak: {{ now()->format('d F Y H:i:s') }}</div>
    </div>

    <script>
        // Trigger browser print dialog instantly
        window.addEventListener('DOMContentLoaded', () => {
            window.print();
        });
    </script>
</body>
</html>
