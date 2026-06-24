<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Belanja SDM-{{ $order->id }} | SDM Pusat Kaos Kaki</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 40px 16px;
            font-size: 13px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .receipt-container {
            max-width: 600px;
            background: #ffffff;
            margin: 0 auto;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.04);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            position: relative;
            box-sizing: border-box;
        }

        /* Top colored brand ribbon */
        .header-accent {
            display: flex;
            height: 6px;
        }
        .header-accent-navy { flex: 3; background: #1e3a5f; }
        .header-accent-gold { flex: 1; background: #f59e0b; }

        .receipt-body {
            padding: 40px 35px;
        }

        /* PAID Stamp decoration */
        .paid-badge {
            position: absolute;
            top: 40px;
            right: 35px;
            border: 2px solid #10b981;
            color: #10b981;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 8px;
            transform: rotate(8deg);
            letter-spacing: 0.1em;
            background: rgba(16, 185, 129, 0.06);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.08);
            z-index: 10;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .brand-logo {
            font-size: 24px;
            width: 46px;
            height: 46px;
            background: #1e3a5f;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 6px 12px rgba(30, 58, 95, 0.15);
        }

        .brand-name h1 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #1e3a5f;
            letter-spacing: -0.02em;
        }

        .brand-name p {
            margin: 0;
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
        }

        .receipt-title {
            margin-bottom: 25px;
            border-bottom: 2px dashed #e2e8f0;
            padding-bottom: 20px;
        }

        .receipt-title h2 {
            margin: 0 0 4px 0;
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.01em;
        }

        .receipt-title p {
            margin: 0;
            color: #64748b;
            font-weight: 600;
            font-size: 12px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 480px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .paid-badge {
                position: relative;
                top: 0;
                right: 0;
                display: inline-block;
                margin-bottom: 20px;
                transform: none;
            }
            .receipt-body {
                padding: 24px 20px;
            }
        }

        .info-block h4 {
            margin: 0 0 6px 0;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            font-weight: 800;
        }

        .info-block p {
            margin: 0;
            color: #1e293b;
            font-weight: 700;
            font-size: 12.5px;
        }

        .info-block span {
            display: block;
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
            font-weight: 500;
            line-height: 1.4;
        }

        /* Items Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.05em;
            padding: 10px 12px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        .item-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 13px;
        }

        .item-qty {
            color: #64748b;
            font-size: 11px;
            margin-top: 2px;
        }

        /* Pricing Breakdown */
        .pricing-breakdown {
            max-width: 320px;
            margin-left: auto;
            border-top: 2px solid #e2e8f0;
            padding-top: 15px;
            margin-bottom: 15px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .price-row.grand-total {
            font-size: 15px;
            color: #0f172a;
            font-weight: 800;
            border-top: 1px dashed #e2e8f0;
            padding-top: 12px;
            margin-top: 8px;
        }

        .grand-total-val {
            color: #1e3a5f;
            font-size: 16px;
        }

        /* Footer Receipt note */
        .receipt-footer {
            margin-top: 40px;
            text-align: center;
            border-top: 2px dashed #e2e8f0;
            padding-top: 20px;
        }

        .receipt-footer p {
            margin: 0;
            font-weight: 800;
            color: #1e3a5f;
            font-size: 13px;
        }

        .receipt-footer span {
            display: block;
            margin-top: 6px;
            color: #94a3b8;
            font-size: 10.5px;
            font-weight: 500;
            line-height: 1.5;
        }

        /* Direct Print Configurations */
        @media print {
            body {
                background: #ffffff;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .receipt-container {
                border: none;
                box-shadow: none;
                max-width: 100%;
                margin: 0;
                border-radius: 0;
            }
            .receipt-body {
                padding: 10px 0;
            }
            .paid-badge {
                border: 2px solid #10b981 !important;
                color: #10b981 !important;
                background-color: rgba(16, 185, 129, 0.06) !important;
            }
            th {
                background-color: #f8fafc !important;
            }
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <!-- Colored Header Accent -->
        <div class="header-accent">
            <div class="header-accent-navy"></div>
            <div class="header-accent-gold"></div>
        </div>

        <div class="receipt-body">
            <!-- Paid stamp badge -->
            <div class="paid-badge">LUNAS / PAID</div>

            <!-- Brand header -->
            <div class="brand-section">
                <div class="brand-logo">🧦</div>
                <div class="brand-name">
                    <h1>SDM Pusat Kaos Kaki</h1>
                    <p>Grosir & Retail Kaos Kaki Premium</p>
                </div>
            </div>

            <!-- Title -->
            <div class="receipt-title">
                <h2>Struk Belanja Resmi</h2>
                <p>No. Transaksi: SDM-{{ $order->id }}</p>
            </div>

            <!-- Info blocks -->
            <div class="info-grid">
                <div class="info-block">
                    <h4>Informasi Pelanggan</h4>
                    <p>{{ $order->customer_name }}</p>
                    <span>📞 {{ $order->customer_phone ?? $order->user->phone ?? '-' }}</span>
                </div>
                <div class="info-block">
                    <h4>Waktu & Alamat Pengiriman</h4>
                    <p>{{ $order->created_at->format('d M Y, H:i') }}</p>
                    @php
                        $addressParts = explode(' | Catatan: ', $order->notes);
                        $address = $addressParts[0] ?? $order->notes;
                    @endphp
                    <span>📍 {{ $address }}</span>
                </div>
            </div>

            <!-- Table -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 60%;">Deskripsi Produk</th>
                        <th style="width: 15%; text-align: center;">Jumlah</th>
                        <th style="width: 25%; text-align: right;">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="item-name">
                                    {{ $item->product->name ?? 'N/A' }}
                                    @if($item->size)
                                        <span style="font-size: 11px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-left: 6px; color: #475569;">Size: {{ $item->size }}</span>
                                    @endif
                                </div>
                                <div class="item-qty">Harga per Pcs: Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            </td>
                            <td style="text-align: center; font-weight: 700; color: #0f172a;">
                                {{ $item->quantity }} Pcs
                            </td>
                            <td style="text-align: right; font-weight: 700; color: #0f172a;">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Calculations -->
            <div class="pricing-breakdown">
                <div class="price-row">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="price-row">
                    <span>Biaya Pengiriman</span>
                    <span style="color: #10b981; font-weight: 700;">Gratis Ongkir</span>
                </div>
                <div class="price-row">
                    <span>Metode Pembayaran</span>
                    <span>{{ $order->payment_method ?? 'Midtrans' }}</span>
                </div>
                <div class="price-row grand-total">
                    <span>Total Pembayaran</span>
                    <span class="grand-total-val">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Receipt footer messages -->
            <div class="receipt-footer">
                <p>Terima Kasih Atas Kepercayaan Anda! 😊</p>
                <span>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan kecuali terdapat kesalahan produksi dari pihak kami.</span>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            window.print();
        });
    </script>
</body>
</html>
