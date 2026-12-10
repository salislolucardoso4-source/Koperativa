<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="utf-8">
    <title>Resibu Tranzasaun - {{ $transaction->transaction_code }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .btn-toolbar {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
            border: 1px solid #ccc;
            background: #ffffff;
            text-decoration: none;
            color: #333;
        }
        .btn-primary {
            background-color: #047857;
            color: #ffffff;
            border-color: #047857;
        }

        /* Thermal 80mm format */
        .thermal-receipt {
            width: 80mm;
            background: #ffffff;
            padding: 15px 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-size: 12px;
            line-height: 1.35;
            color: #000;
            box-sizing: border-box;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .row-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        /* A4 Invoice format */
        .a4-receipt {
            width: 210mm;
            min-height: 148mm;
            background: #ffffff;
            padding: 25mm 20mm;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
            box-sizing: border-box;
        }
        .a4-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #047857;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .a4-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .a4-table th, .a4-table td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        .a4-table th {
            background-color: #f0fdf4;
            color: #047857;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .btn-toolbar {
                display: none;
            }
            .thermal-receipt, .a4-receipt {
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="btn-toolbar">
    <button class="btn btn-primary" onclick="window.print()">
        <i class="fas fa-print"></i> Imprime Resibu
    </button>
    <a href="{{ request()->fullUrlWithQuery(['format' => 'thermal']) }}" class="btn {{ $format === 'thermal' ? 'btn-primary' : '' }}">
        Formatu Thermal (80mm)
    </a>
    <a href="{{ request()->fullUrlWithQuery(['format' => 'a4']) }}" class="btn {{ $format === 'a4' ? 'btn-primary' : '' }}">
        Formatu Fatura (A4)
    </a>
    @php
        $closeFallbackUrl = (auth()->check() && method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('member'))
            ? route('member.dashboard')
            : route('admin.savings.index');
    @endphp
    <button type="button" class="btn" onclick="closeReceiptPage('{{ $closeFallbackUrl }}')">Taka</button>
</div>
<script>
function closeReceiptPage(fallbackUrl) {
    if (window.opener && !window.opener.closed) {
        window.close();
    } else {
        window.location.href = fallbackUrl;
    }
}
</script>

@if($format === 'a4')
<!-- A4 Invoice Style -->
<div class="a4-receipt">
    <div class="a4-header">
        <div style="display: flex; align-items: center; gap: 14px;">
            @if(app_logo_url())
                <img src="{{ app_logo_url() }}" alt="Logo KSP Timor-Leste" style="height: 60px; width: 60px; object-fit: contain;">
            @endif
            <div>
                <h2 style="color: #047857; margin: 0 0 5px 0;">KSP TIMOR-LESTE</h2>
                <div style="font-size: 12px; color: #666;">Kooperativa Poupança no Kréditu Multi-Sukursál</div>
                <div style="font-size: 12px;">{{ $transaction->branch->name ?? 'Sede Prinsipál Dili' }}</div>
                <div style="font-size: 12px;">Enderesu: {{ $transaction->branch->address ?? 'Dili, Timor-Leste' }}</div>
                <div style="font-size: 12px;">Telefone: {{ $transaction->branch->phone ?? '+670 77234567' }}</div>
            </div>
        </div>
        <div style="text-align: right;">
            <h3 style="margin: 0 0 5px 0; color: #333;">RESIBU TRANZASAUN</h3>
            <div style="font-size: 14px; font-weight: bold; color: #047857;">{{ $transaction->transaction_code }}</div>
            <div style="font-size: 12px; margin-top: 5px;">Data: {{ $transaction->transaction_date->format('d/m/Y H:i:s') }}</div>
            <div style="font-size: 12px;">Teller: {{ $transaction->creator->name ?? 'Kasir' }}</div>
        </div>
    </div>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <strong>DADUS MEMBRU:</strong><br>
                Naran: <b>{{ $transaction->memberSaving->member->full_name }}</b><br>
                CIF: {{ $transaction->memberSaving->member->cif_number }}<br>
                Telefone: {{ $transaction->memberSaving->member->phone }}<br>
                Munisípiu: {{ $transaction->memberSaving->member->municipality }}
            </td>
            <td style="width: 50%; vertical-align: top;">
                <strong>DETALLU KONTA:</strong><br>
                Núm. Konta: <b>{{ $transaction->memberSaving->account_number }}</b><br>
                Tipu Poupança: {{ $transaction->memberSaving->savingType->name }}<br>
                Tipu Tranzasaun: <span style="text-transform: uppercase; font-weight: bold;">{{ $transaction->type }}</span>
            </td>
        </tr>
    </table>

    <table class="a4-table">
        <thead>
            <tr>
                <th>Deskrisaun</th>
                <th style="text-align: right;">Saldu Antes</th>
                <th style="text-align: right;">Montante Tranzasaun</th>
                <th style="text-align: right;">Saldu Ikus</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <b>{{ strtoupper($transaction->type) }} POUPANÇA</b><br>
                    <small style="color: #666;">{{ $transaction->reference_note ?? '-' }}</small>
                </td>
                <td style="text-align: right;">${{ number_format((float)$transaction->balance_before, 2) }}</td>
                <td style="text-align: right; font-weight: bold; font-size: 15px; color: {{ $transaction->type === 'deposit' ? '#047857' : '#dc2626' }};">
                    {{ $transaction->type === 'deposit' ? '+' : '-' }}${{ number_format((float)$transaction->amount, 2) }}
                </td>
                <td style="text-align: right; font-weight: bold;">${{ number_format((float)$transaction->balance_after, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 50px; display: flex; justify-content: space-between;">
        <div style="text-align: center; width: 200px;">
            <div>Membru Kooperativa</div>
            <div style="height: 60px;"></div>
            <div style="border-top: 1px solid #333; font-weight: bold;">{{ $transaction->memberSaving->member->full_name }}</div>
        </div>
        <div style="text-align: center; width: 200px;">
            <div>Teller / Kasir</div>
            <div style="height: 60px;"></div>
            <div style="border-top: 1px solid #333; font-weight: bold;">{{ $transaction->creator->name ?? 'Kasir' }}</div>
        </div>
    </div>
</div>
@else
<!-- Thermal 80mm Receipt -->
<div class="thermal-receipt">
    @if(app_logo_url())
        <div class="text-center" style="margin-bottom: 6px;">
            <img src="{{ app_logo_url() }}" alt="Logo KSP Timor-Leste" style="height: 50px; max-width: 120px; object-fit: contain;">
        </div>
    @endif
    <div class="text-center font-bold" style="font-size: 14px;">KSP TIMOR-LESTE</div>
    <div class="text-center">{{ $transaction->branch->name ?? 'Sede Prinsipál' }}</div>
    <div class="text-center" style="font-size: 10px;">{{ $transaction->branch->address ?? 'Timor-Leste' }}</div>
    <div class="text-center" style="font-size: 10px;">Tel: {{ $transaction->branch->phone ?? '+670 77234567' }}</div>

    <div class="divider"></div>
    <div class="text-center font-bold" style="letter-spacing: 1px;">
        RESIBU {{ strtoupper($transaction->type) }}
    </div>
    <div class="divider"></div>

    <div class="row-item">
        <span>Kódigu:</span>
        <span class="font-bold">{{ $transaction->transaction_code }}</span>
    </div>
    <div class="row-item">
        <span>Data:</span>
        <span>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</span>
    </div>
    <div class="row-item">
        <span>Teller:</span>
        <span>{{ $transaction->creator->name ?? 'Staff' }}</span>
    </div>

    <div class="divider"></div>

    <div class="row-item">
        <span>Membru:</span>
        <span class="font-bold">{{ $transaction->memberSaving->member->full_name }}</span>
    </div>
    <div class="row-item">
        <span>CIF:</span>
        <span>{{ $transaction->memberSaving->member->cif_number }}</span>
    </div>
    <div class="row-item">
        <span>Konta:</span>
        <span class="font-bold">{{ $transaction->memberSaving->account_number }}</span>
    </div>
    <div class="row-item">
        <span>Tipu:</span>
        <span>{{ $transaction->memberSaving->savingType->code->value }}</span>
    </div>

    <div class="divider"></div>

    <div class="row-item font-bold" style="font-size: 14px;">
        <span>MONTANTE:</span>
        <span>${{ number_format((float)$transaction->amount, 2) }}</span>
    </div>
    <div class="row-item">
        <span>Saldu Antes:</span>
        <span>${{ number_format((float)$transaction->balance_before, 2) }}</span>
    </div>
    <div class="row-item font-bold">
        <span>Saldu Ikus:</span>
        <span>${{ number_format((float)$transaction->balance_after, 2) }}</span>
    </div>

    <div class="divider"></div>
    <div class="text-center" style="font-size: 10px; margin-top: 8px;">
        Obrigado barak ba ita-boot nia fiar!<br>
        Rai resibu ne'e hanesan komprovativu legál.<br>
        *** KSP TIMOR-LESTE ***
    </div>
</div>
@endif

</body>
</html>
