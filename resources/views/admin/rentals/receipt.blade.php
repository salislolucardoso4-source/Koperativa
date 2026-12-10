<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="utf-8">
    <title>Kwitansi Aluguer - {{ $rental->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 13px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            padding: 30px;
        }
        .header {
            border-bottom: 2px solid #047857;
            padding-bottom: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            color: #047857;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f4f6f9;
        }
        .text-right {
            text-align: right;
        }
        .signatures {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .line {
            margin-top: 60px;
            border-top: 1px solid #333;
        }
        @media print {
            .no-print { display: none; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="background: #047857; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; margin-right: 8px;">
            🖨️ Imprime Kwitansi / Fatura
        </button>
        <button type="button" onclick="if (window.opener && !window.opener.closed) { window.close(); } else { window.location.href = '{{ route('admin.rentals.index') }}'; }" style="background: #fff; color: #333; padding: 10px 20px; border: 1px solid #ccc; border-radius: 4px; cursor: pointer; font-size: 14px;">
            Taka
        </button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div style="display: flex; align-items: center; gap: 14px;">
                @if(app_logo_url())
                    <img src="{{ app_logo_url() }}" alt="Logo KSP Timor-Leste" style="height: 60px; width: 60px; object-fit: contain;">
                @endif
                <div>
                    <div class="title">KSP TIMOR-LESTE</div>
                    <div>Sukursál: {{ $rental->branch->name ?? 'Dili' }} ({{ $rental->branch->code ?? 'DLI' }})</div>
                    <div>Avenida Nicolau Lobato, Timor-Leste</div>
                    <div>Telp: {{ $rental->branch->phone ?? '+670 7723 4567' }}</div>
                </div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 18px; font-weight: bold; color: #333;">KWITANSI & FATURA ALUGUER</div>
                <div>No: <strong>{{ $rental->invoice_number }}</strong></div>
                <div>Data: {{ $rental->created_at->format('d/m/Y') }}</div>
                <div>Status: <strong>{{ strtoupper($rental->payment_status) }}</strong></div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
            <div style="width: 48%;">
                <strong>Alugadór:</strong><br>
                {{ $rental->renter_name }} ({{ ucfirst($rental->renter_type) }})<br>
                Telp: {{ $rental->renter_phone }}<br>
                BI / Doc: {{ $rental->renter_identity_number ?? '-' }}
            </div>
            <div style="width: 48%; text-align: right;">
                <strong>Detallu Périodu:</strong><br>
                Husi: {{ $rental->start_date->format('d/m/Y H:i') }}<br>
                To'o: {{ $rental->end_date->format('d/m/Y H:i') }}<br>
                Durasaun: {{ $rental->duration_units }} {{ $rental->rate_type === 'daily' ? 'Loron' : 'Oras' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item & Deskrisaun</th>
                    <th class="text-right">Durasaun</th>
                    <th class="text-right">Tarifa</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $rental->asset->name ?? '-' }}</strong> [{{ $rental->asset->asset_code ?? '' }}]<br>
                        <small>Kategoria: {{ $rental->asset->category ?? '-' }}</small>
                    </td>
                    <td class="text-right">{{ $rental->duration_units }} {{ $rental->rate_type === 'daily' ? 'Loron' : 'Oras' }}</td>
                    <td class="text-right">{{ format_currency($rental->rate_per_unit) }}</td>
                    <td class="text-right">{{ format_currency($rental->rental_fee) }}</td>
                </tr>
                @if((float)$rental->deposit_amount > 0)
                <tr>
                    <td colspan="3" class="text-right">Depózitu Guaranția (Jaminan):</td>
                    <td class="text-right">{{ format_currency($rental->deposit_amount) }}</td>
                </tr>
                @endif
                @if((float)$rental->discount_amount > 0)
                <tr>
                    <td colspan="3" class="text-right">Deskontu:</td>
                    <td class="text-right">- {{ format_currency($rental->discount_amount) }}</td>
                </tr>
                @endif
                <tr>
                    <td colspan="3" class="text-right" style="font-weight: bold; background: #f9f9f9;">TOTAL:</td>
                    <td class="text-right" style="font-weight: bold; background: #f9f9f9;">{{ format_currency($rental->total_amount) }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right" style="font-weight: bold;">SELU ONA:</td>
                    <td class="text-right" style="font-weight: bold; color: #047857;">{{ format_currency($rental->paid_amount) }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right" style="font-weight: bold;">SISA DEVE:</td>
                    <td class="text-right" style="font-weight: bold; color: #dc2626;">{{ format_currency($rental->remaining_due) }}</td>
                </tr>
            </tbody>
        </table>

        @if($rental->notes)
            <div style="margin-top: 15px; font-style: italic; color: #666;">
                Nota: {{ $rental->notes }}
            </div>
        @endif

        <div class="signatures">
            <div class="signature-box">
                <div>Alugadór</div>
                <div class="line"></div>
                <div>{{ $rental->renter_name }}</div>
            </div>
            <div class="signature-box">
                <div>Ofisiál Kooperativa</div>
                <div class="line"></div>
                <div>{{ $rental->creator->name ?? 'Ofisiál' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
