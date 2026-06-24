<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - SDM Pusat Kaos Kaki</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        /* Base Styles */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fff;
            color: #0f172a;
            margin: 0;
            padding: 40px;
            font-size: 12px;
            line-height: 1.6;
        }

        /* Top Brand Accent line */
        .top-accent {
            display: flex;
            height: 6px;
            margin: -40px -40px 30px -40px;
        }

        .top-accent-navy {
            flex: 3;
            background: #1E3A5F;
        }

        .top-accent-gold {
            flex: 1;
            background: #F59E0B;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 24px;
            margin-bottom: 30px;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-logo-circle {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #1E3A5F;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 20px;
            box-shadow: 0 4px 10px rgba(30, 58, 95, 0.2);
        }

        .brand-info h1 {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 4px 0;
            letter-spacing: -0.03em;
            color: #1E3A5F;
        }

        .brand-info p {
            margin: 0;
            color: #64748b;
            font-weight: 500;
            font-size: 11px;
        }

        .report-meta {
            text-align: right;
        }

        .report-meta h2 {
            font-size: 18px;
            font-weight: 800;
            margin: 0 0 6px 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #1E3A5F;
        }

        .report-meta p {
            margin: 0;
            color: #475569;
            font-weight: 600;
            font-size: 11px;
        }

        /* Executive Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #1E3A5F;
            border-radius: 12px;
            padding: 16px 20px;
            transition: all 0.3s ease;
        }

        .stat-card.stat-success {
            border-left-color: #10B981;
        }

        .stat-card.stat-warning {
            border-left-color: #F59E0B;
        }

        .stat-card p.label {
            margin: 0 0 6px 0;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
        }

        .stat-card p.value {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }

        /* Table Design */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #1E3A5F;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.06em;
            padding: 12px 14px;
            text-align: left;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        tr:last-child td {
            border-bottom: 2px solid #1E3A5F;
        }

        .order-id {
            font-weight: 700;
            color: #1E3A5F;
            font-size: 11px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            text-align: center;
        }

        .badge-success {
            background: #E6F4EA;
            color: #137333;
        }

        .badge-warning {
            background: #FEF7E0;
            color: #B06000;
        }

        .badge-danger {
            background: #FCE8E6;
            color: #C5221F;
        }

        .badge-info {
            background: #E8F0FE;
            color: #1A73E8;
        }

        .badge-primary {
            background: #F3E8FF;
            color: #6B21A8;
        }

        /* Document Sign-off section */
        .sign-off-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 50px;
            page-break-inside: avoid;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-box .role {
            font-weight: 700;
            font-size: 11px;
            color: #475569;
            margin-bottom: 65px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .signature-box .line {
            border-bottom: 1px solid #cbd5e1;
            margin-bottom: 6px;
        }

        .signature-box .name {
            font-weight: 800;
            font-size: 11px;
            color: #1E3A5F;
        }

        .footer {
            margin-top: 60px;
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 500;
            page-break-inside: avoid;
        }

        @media print {
            body {
                padding: 0;
            }

            .top-accent {
                margin: 0 0 30px 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- Top Accent Bar -->
    <div class="top-accent">
        <div class="top-accent-navy"></div>
        <div class="top-accent-gold"></div>
    </div>

    <!-- Header -->
    <div class="header">
        <div class="brand-section">
            <div class="brand-logo-circle">🧦</div>
            <div class="brand-info">
                <h1>SDM Pusat Kaos Kaki</h1>
                <p>Pasar Kemis, Tangerang, Banten, Indonesia</p>
            </div>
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
        <div class="stat-card stat-success">
            <p class="label">Total Omset (Lunas)</p>
            <p class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <p class="label">Total Pesanan</p>
            <p class="value">{{ $totalOrdersCount }} Transaksi</p>
        </div>
        <div class="stat-card stat-warning">
            <p class="label">Pesanan Berhasil Dibayar</p>
            <p class="value">{{ $paidOrdersCount }} Transaksi</p>
        </div>
    </div>

    <!-- Transaction Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">ID Pesanan</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 25%;">Nama Pelanggan</th>
                <th style="width: 25%;">Detail Item</th>
                <th style="width: 12%;">Total Harga</th>
                <th style="width: 13%;">Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td class="order-id">ORD-{{ sprintf('%04d', $order->id) }}</td>
                    <td style="font-weight: 500;">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <strong style="color: #0f172a; font-size: 11.5px;">{{ $order->customer_name }}</strong><br>
                        <span style="font-size: 10px; color: #64748b; font-weight: 500;">📞
                            {{ $order->customer_phone }}</span>
                    </td>
                    <td>
                        @foreach($order->items as $item)
                            <div style="font-size: 10.5px; font-weight: 500; margin-bottom: 2px; color: #475569;">
                                • {{ $item->product->name ?? 'N/A' }}
                                @if($item->size)
                                    <span style="font-size: 9.5px; background: #e2e8f0; padding: 1px 4px; border-radius: 3px; font-weight: 700; color: #334155; margin-left: 2px;">{{ $item->size }}</span>
                                @endif
                                <span style="font-weight: 700; color: #1E3A5F;">({{ $item->quantity }} Pcs)</span>
                            </div>
                        @endforeach
                    </td>
                    <td style="font-weight: 700; color: #0f172a; font-size: 11px;">Rp
                        {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td>
                        <span
                            class="status-badge {{ $order->payment_status === 'paid' ? 'badge-success' : ($order->payment_status === 'unpaid' ? 'badge-danger' : 'badge-warning') }}">
                            {{ $order->payment_status === 'paid' ? 'Paid / Lunas' : ($order->payment_status === 'unpaid' ? 'Unpaid / Belum' : $order->payment_status_label) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8; font-weight: 600;">
                        Tidak ada transaksi ditemukan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Block -->
    <div class="sign-off-container">
        <div class="signature-box">
            <p class="role">Owner / Direktur Utama</p>
            <div class="line"></div>
            <p class="name">Shintia dewi mulyanie</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div>Dokumen resmi dicetak otomatis oleh sistem manajemen terpadu SDM Pusat Kaos Kaki.</div>
        <div>Cetak: {{ now()->format('d F Y H:i:s') }}</div>
    </div>

    <script>
        // Trigger browser print dialog instantly
        window.addEventListener('DOMContentLoaded', () => {
            window.print();
        });
    </script>
</body>

</html>