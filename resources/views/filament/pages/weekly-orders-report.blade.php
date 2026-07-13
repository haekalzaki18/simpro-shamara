<x-filament-panels::page>
    <style>
        .weekly-wrapper {
            width: 100%;
        }

        .weekly-header {
            margin-bottom: 1.5rem;
        }

        .weekly-filter {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .weekly-filter label {
            color: #f5ecd2;
            font-weight: 700;
        }

        .weekly-filter select {
            min-width: 320px;
            background: #f8fff8;
            color: #111827;
            border-radius: 0.6rem;
            padding: 0.6rem 0.8rem;
            border: 1px solid rgba(201, 168, 76, 0.45);
        }

        .week-range {
            color: #f5ecd2;
            font-weight: 700;
        }

        .print-button {
            background: #16a34a;
            color: white;
            border: none;
            padding: 0.65rem 1rem;
            border-radius: 0.6rem;
            font-weight: 700;
            cursor: pointer;
        }

        .print-button:hover {
            background: #15803d;
        }

        .print-title {
            display: none;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .summary-card {
            border: 1px solid rgba(201, 168, 76, 0.35);
            border-radius: 1rem;
            padding: 1.2rem;
            background: rgba(6, 25, 12, 0.75);
            min-height: 110px;
        }

        .summary-label {
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #c9a84c;
            margin-bottom: 0.6rem;
            font-weight: 700;
        }

        .summary-value {
            font-size: 2rem;
            font-weight: 800;
            color: #f5ecd2;
        }

        .summary-desc {
            color: #9ee6a8;
            margin-top: 0.4rem;
            font-size: 0.9rem;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 800;
            color: #f5ecd2;
            margin: 1.5rem 0 0.8rem;
        }

        .report-table-wrapper {
            border: 1px solid rgba(201, 168, 76, 0.45);
            border-radius: 1rem;
            overflow: hidden;
            background: rgba(6, 25, 12, 0.75);
            margin-bottom: 1.5rem;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            color: #f5ecd2;
        }

        .report-table thead {
            background: rgba(201, 168, 76, 0.14);
        }

        .report-table th {
            padding: 0.9rem 1rem;
            text-align: left;
            color: #c9a84c;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid rgba(201, 168, 76, 0.45);
        }

        .report-table td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid rgba(201, 168, 76, 0.12);
            vertical-align: top;
        }

        .report-table tr:last-child td {
            border-bottom: none;
        }

        .product-badge {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
            background: rgba(15, 103, 11, 0.45);
            border: 1px solid rgba(74, 138, 85, 0.75);
            color: #d7ffd8;
            margin: 0.1rem 0.15rem 0.1rem 0;
            font-size: 0.78rem;
        }

        .status-pill {
            display: inline-block;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .status-pending {
            background: rgba(201, 168, 76, 0.18);
            color: #f7d96b;
            border: 1px solid rgba(201, 168, 76, 0.6);
        }

        .status-progress {
            background: rgba(74, 138, 85, 0.22);
            color: #9ee6a8;
            border: 1px solid rgba(74, 138, 85, 0.7);
        }

        .status-done {
            background: rgba(45, 90, 53, 0.35);
            color: #a8ffb2;
            border: 1px solid rgba(45, 90, 53, 0.8);
        }

        .status-default {
            background: rgba(107, 114, 128, 0.2);
            color: #e5e7eb;
            border: 1px solid rgba(107, 114, 128, 0.6);
        }

        .empty-state {
            padding: 2rem;
            text-align: center;
            color: #e5d5b0;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .weekly-filter select {
                width: 100%;
                min-width: 0;
            }

            .report-table-wrapper {
                overflow-x: auto;
            }

            .report-table {
                min-width: 850px;
            }
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            .weekly-wrapper,
            .weekly-wrapper * {
                visibility: visible !important;
            }

            .weekly-wrapper {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: white !important;
                color: black !important;
                padding: 20px;
            }

            .print-hide {
                display: none !important;
            }

            .print-title {
                display: block;
                text-align: center;
                margin-bottom: 20px;
                color: black !important;
            }

            .print-title h2 {
                font-size: 22px;
                margin: 0 0 6px 0;
            }

            .print-title p {
                margin: 0;
                font-size: 13px;
            }

            .week-range {
                color: black !important;
                margin-bottom: 15px;
            }

            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .summary-card {
                background: white !important;
                border: 1px solid #000 !important;
                color: black !important;
                box-shadow: none !important;
            }

            .summary-label,
            .summary-value,
            .summary-desc,
            .section-title {
                color: black !important;
            }

            .report-table-wrapper {
                background: white !important;
                border: 1px solid #000 !important;
                border-radius: 0 !important;
                overflow: visible !important;
                page-break-inside: avoid;
            }

            .report-table {
                color: black !important;
                font-size: 12px;
            }

            .report-table thead {
                background: #e5e5e5 !important;
            }

            .report-table th {
                color: black !important;
                border: 1px solid #000 !important;
                padding: 8px;
            }

            .report-table td {
                color: black !important;
                border: 1px solid #000 !important;
                padding: 8px;
            }

            .product-badge,
            .status-pill {
                background: white !important;
                color: black !important;
                border: 1px solid #000 !important;
            }
        }
    </style>

    <div class="weekly-wrapper">
        <div class="print-title">
            <h2>WEEKLY ORDERS REPORT</h2>
            <p>
                Periode:
                {{ $this->startDate->translatedFormat('d M Y') }}
                -
                {{ $this->endDate->translatedFormat('d M Y') }}
            </p>
        </div>

        <div class="weekly-header">
            <div class="weekly-filter">
                <label for="selectedWeek" class="print-hide">Pilih Minggu:</label>

                <select id="selectedWeek" wire:model.live="selectedWeek" class="print-hide">
                    @foreach ($this->getWeekOptions() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>

                <div class="week-range">
                    📅 {{ $this->startDate->translatedFormat('d M Y') }}
                    -
                    {{ $this->endDate->translatedFormat('d M Y') }}
                </div>

                <button type="button" class="print-button print-hide" onclick="window.print()">
                    🖨️ Print Laporan
                </button>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">Total Pesanan</div>
                <div class="summary-value">{{ $this->getTotalOrders() }}</div>
                <div class="summary-desc">Jumlah order pada minggu ini</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Total Porsi / Box</div>
                <div class="summary-value">{{ $this->getTotalPorsi() }}</div>
                <div class="summary-desc">Akumulasi jumlah pesanan</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Jenis Product</div>
                <div class="summary-value">{{ $this->getProductSummary()->count() }}</div>
                <div class="summary-desc">Product/paket yang dipesan</div>
            </div>
        </div>

        <div class="section-title">Ringkasan Product Mingguan</div>

        <div class="report-table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Product / Paket</th>
                        <th>Total Order</th>
                        <th>Total Porsi / Box</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($this->getProductSummary() as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row['product'] }}</td>
                            <td>{{ $row['total_order'] }}</td>
                            <td>{{ $row['total_porsi'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada product/paket yang dipesan pada minggu ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="section-title">Detail Pesanan Mingguan</div>

        <div class="report-table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Input</th>
                        <th>No. Pesanan</th>
                        <th>Nama Pemesan</th>
                        <th>Tanggal Acara</th>
                        <th>Tempat Acara</th>
                        <th>Product</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($this->getOrders() as $index => $order)
                        @php
                            $items = $order->items ?? collect();
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $order->created_at ? $order->created_at->translatedFormat('d M Y H:i') : '-' }}
                            </td>

                            <td>{{ $order->nomor_pesanan ?? '-' }}</td>

                            <td>{{ $order->nama_pemesan ?? '-' }}</td>

                            <td>
                                {{ $order->tanggal_acara ? \Illuminate\Support\Carbon::parse($order->tanggal_acara)->translatedFormat('d M Y') : '-' }}
                            </td>

                            <td>{{ $order->tempat_acara ?? '-' }}</td>

                            <td>
                                @forelse ($items as $item)
                                    <span class="product-badge">
                                        {{ $item->menu ?? '-' }}
                                    </span>
                                @empty
                                    -
                                @endforelse
                            </td>

                            <td>
                                {{ $items->sum(fn ($item) => (int) ($item->jumlah_porsi ?? 0)) }}
                            </td>

                            <td>
                                <span class="status-pill {{ $this->getStatusClass($order->status) }}">
                                    {{ $this->getStatusLabel($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-state">
                                Belum ada pesanan pada minggu yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>