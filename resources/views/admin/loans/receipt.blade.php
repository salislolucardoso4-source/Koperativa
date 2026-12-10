<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="utf-8">
    <title>Resibu Pagamentu Kréditu - {{ $installment->loan->loan_number }}</title>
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

        /* Thermal 80mm */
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

        /* A4 Format */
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
            ? route('member.loans')
            : route('admin.loans.index');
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
<div class="a4-receipt">
    <div class="a4-header">
        <div style="display: flex; align-items: center; gap: 14px;">
            @if(app_logo_url())
                <img src="{{ app_logo_url() }}" alt="Logo KSP Timor-Leste" style="height: 60px; width: 60px; object-fit: contain;">
            @endif
            <div>
                <h2 style="color: #047857; margin: 0 0 5px 0;">KSP TIMOR-LESTE</h2>
                <div style="font-size: 12px; color: #666;">Kooperativa Poupança no Kréditu Multi-Sukursál</div>
                <div style="font-size: 12px;">{{ $installment->loan->branch->name ?? 'Sede Prinsipál Dili' }}</div>
                <div style="font-size: 12px;">Enderesu: {{ $installment->loan->branch->address ?? 'Dili, Timor-Leste' }}</div>
            </div>
        </div>
        <div style="text-align: right;">
            <h3 style="margin: 0 0 5px 0; color: #333;">RESIBU PAGAMENTU PRESTASAUN</h3>
            <div style="font-size: 14px; font-weight: bold; color: #047857;">{{ $installment->loan->loan_number }}</div>
            <div style="font-size: 12px; margin-top: 5px;">Data Pagamentu: {{ $installment->paid_date ? $installment->paid_date->format('d/m/Y H:i:s') : date('d/m/Y H:i:s') }}</div>
            <div style="font-size: 12px;">Ofisiál: {{ $installment->receiver->name ?? 'Staff' }}</div>
        </div>
    </div>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <strong>DADUS DEVEDÓR (MEMBRU):</strong><br>
                Naran: <b>{{ $installment->loan->member->full_name }}</b><br>
                CIF: {{ $installment->loan->member->cif_number }}<br>
                Telefone: {{ $installment->loan->member->phone }}
            </td>
            <td style="width: 50%; vertical-align: top;">
                <strong>DETALLU KRÉDITU:</strong><br>
                Produtu: <b>{{ $installment->loan->loanProduct->name }}</b><br>
                Prestasaun Fulan ba: <b>#{{ $installment->installment_number }} / {{ $installment->loan->tenor_months }}</b><br>
                Data Vensimentu: {{ $installment->due_date->format('d/m/Y') }}
            </td>
        </tr>
    </table>

    <table class="a4-table">
        <thead>
            <tr>
                <th>Deskrisaun Komponente</th>
                <th style="text-align: right;">Montante ($ USD)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Selu Prinsipál (Pokok Angsuran)</td>
                <td style="text-align: right;">${{ number_format((float)$installment->principal_due, 2) }}</td>
            </tr>
            <tr>
                <td>Selu Funan Kréditu (Bunga Pinjaman)</td>
                <td style="text-align: right;">${{ number_format((float)$installment->interest_due, 2) }}</td>
            </tr>
            @if((float)$installment->penalty_amount > 0)
                <tr>
                    <td style="color: #dc2626;">Multa Atrasu (Denda Keterlambatan)</td>
                    <td style="text-align: right; color: #dc2626;">${{ number_format((float)$installment->penalty_amount, 2) }}</td>
                </tr>
            @endif
            <tr style="background-color: #f9fafb; font-weight: bold; font-size: 15px;">
                <td>TOTAL SELU</td>
                <td style="text-align: right; color: #047857;">${{ number_format((float)$installment->paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td><b>Saldu Prinsipál Restante</b></td>
                <td style="text-align: right; font-weight: bold; color: #dc2626;">${{ number_format((float)$installment->loan->remaining_principal, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 50px; display: flex; justify-content: space-between;">
        <div style="text-align: center; width: 200px;">
            <div>Membru Devedór</div>
            <div style="height: 60px;"></div>
            <div style="border-top: 1px solid #333; font-weight: bold;">{{ $installment->loan->member->full_name }}</div>
        </div>
        <div style="text-align: center; width: 200px;">
            <div>Kasir / Teller</div>
            <div style="height: 60px;"></div>
            <div style="border-top: 1px solid #333; font-weight: bold;">{{ $installment->receiver->name ?? 'Kasir' }}</div>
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
    <div class="text-center">{{ $installment->loan->branch->name ?? 'Sede Prinsipál' }}</div>
    <div class="text-center" style="font-size: 10px;">{{ $installment->loan->branch->address ?? 'Timor-Leste' }}</div>

    <div class="divider"></div>
    <div class="text-center font-bold">RESIBU PAGAMENTU KRÉDITU</div>
    <div class="divider"></div>

    <div class="row-item">
        <span>Núm. Kréditu:</span>
        <span class="font-bold">{{ $installment->loan->loan_number }}</span>
    </div>
    <div class="row-item">
        <span>Prestasaun:</span>
        <span class="font-bold">#{{ $installment->installment_number }} / {{ $installment->loan->tenor_months }}</span>
    </div>
    <div class="row-item">
        <span>Data Pagamentu:</span>
        <span>{{ $installment->paid_date ? $installment->paid_date->format('d/m/Y H:i') : date('d/m/Y H:i') }}</span>
    </div>
    <div class="row-item">
        <span>Teller:</span>
        <span>{{ $installment->receiver->name ?? 'Staff' }}</span>
    </div>

    <div class="divider"></div>

    <div class="row-item">
        <span>Membru:</span>
        <span class="font-bold">{{ $installment->loan->member->full_name }}</span>
    </div>
    <div class="row-item">
        <span>CIF:</span>
        <span>{{ $installment->loan->member->cif_number }}</span>
    </div>
    <div class="row-item">
        <span>Produtu:</span>
        <span>{{ $installment->loan->loanProduct->code }}</span>
    </div>

    <div class="divider"></div>

    <div class="row-item">
        <span>Prinsipál:</span>
        <span>${{ number_format((float)$installment->principal_due, 2) }}</span>
    </div>
    <div class="row-item">
        <span>Funan:</span>
        <span>${{ number_format((float)$installment->interest_due, 2) }}</span>
    </div>
    @if((float)$installment->penalty_amount > 0)
        <div class="row-item" style="color: red;">
            <span>Multa:</span>
            <span>${{ number_format((float)$installment->penalty_amount, 2) }}</span>
        </div>
    @endif

    <div class="divider"></div>

    <div class="row-item font-bold" style="font-size: 14px;">
        <span>TOTAL SELU:</span>
        <span>${{ number_format((float)$installment->paid_amount, 2) }}</span>
    </div>
    <div class="row-item font-bold">
        <span>Prinsipál Restante:</span>
        <span>${{ number_format((float)$installment->loan->remaining_principal, 2) }}</span>
    </div>

    <div class="divider"></div>
    <div class="text-center" style="font-size: 10px; margin-top: 8px;">
        Obrigado barak ba ita-boot nia pagamentu!<br>
        *** KSP TIMOR-LESTE ***
    </div>
</div>
@endif

</body>
</html>
