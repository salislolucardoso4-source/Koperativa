<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="utf-8">
    <title>Kartaun Membru - {{ $member->cif_number }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .no-print-bar {
            margin-bottom: 25px;
        }
        .btn {
            background-color: #047857;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn:hover {
            background-color: #065f46;
        }
        .btn-secondary {
            background-color: #6b7280;
            margin-left: 10px;
        }

        /* ID Card standard dimension: 85.6mm x 53.98mm (scaled) */
        .card-container {
            width: 480px;
            height: 290px;
            background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-sizing: border-box;
            padding: 20px 24px;
        }
        /* Background watermark */
        .card-container::before {
            content: "\f4c0";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: -30px;
            bottom: -30px;
            font-size: 190px;
            color: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid rgba(255, 255, 255, 0.25);
            padding-bottom: 10px;
        }
        .header-left {
            display: flex;
            align-items: center;
        }
        .logo-icon {
            font-size: 28px;
            margin-right: 12px;
            color: #fef08a;
        }
        .title-main {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 11px;
            color: #d1fae5;
            letter-spacing: 0.3px;
        }
        .badge-branch {
            background: rgba(0, 0, 0, 0.25);
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .body-card {
            display: flex;
            margin-top: 15px;
            align-items: center;
        }
        .photo-box {
            width: 82px;
            height: 98px;
            border-radius: 8px;
            background-color: #ffffff;
            border: 2px solid #ffffff;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .member-info {
            flex-grow: 1;
            margin-left: 18px;
        }
        .cif-number {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 1.5px;
            color: #fef08a;
            margin-bottom: 4px;
            font-family: 'Courier New', Courier, monospace;
        }
        .member-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 6px;
            line-height: 1.2;
        }
        .detail-row {
            font-size: 11px;
            color: #ecfdf5;
            margin-bottom: 3px;
        }
        .detail-row span {
            font-weight: bold;
            color: #ffffff;
        }

        .qr-section {
            width: 72px;
            height: 72px;
            background: #ffffff;
            padding: 5px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qr-section img {
            width: 100%;
            height: 100%;
        }

        .footer-card {
            position: absolute;
            bottom: 12px;
            left: 24px;
            right: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9px;
            color: #a7f3d0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding-top: 6px;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .no-print-bar {
                display: none;
            }
            .card-container {
                box-shadow: none;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

<div class="no-print-bar" style="display: flex; align-items: center; flex-wrap: wrap; justify-content: center; gap: 10px;">
    <button class="btn" onclick="window.print()">
        <i class="fas fa-print"></i> Imprime Kartaun
    </button>
    <form action="{{ route('admin.members.update_photo', $member->id) }}" method="POST" enctype="multipart/form-data" id="card-photo-form" style="margin: 0; display: inline-block;">
        @csrf
        <input type="file" name="photo" id="card-photo-input" accept="image/*" style="display: none;" onchange="if (this.files.length) document.getElementById('card-photo-form').submit();">
        <button type="button" class="btn" style="background-color: #0284c7;" onclick="document.getElementById('card-photo-input').click();">
            <i class="fas fa-camera"></i> {{ $member->photo_path ? 'Troka Foto' : 'Aumenta Foto' }}
        </button>
    </form>
    <button type="button" class="btn btn-secondary" style="margin-left: 0;" onclick="closeCardPage('{{ route('admin.members.show', $member->id) }}')">Taka</button>
</div>
@if(session('success'))
    <div class="no-print-bar" style="background: #dcfce7; color: #166534; border: 1px solid #86efac; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: bold; margin-top: -12px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div class="no-print-bar" style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: bold; margin-top: -12px;">
        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
    </div>
@endif
<script>
function closeCardPage(fallbackUrl) {
    if (window.opener && !window.opener.closed) {
        window.close();
    } else {
        window.location.href = fallbackUrl;
    }
}
</script>

<!-- Digital Member Card -->
<div class="card-container">
    <div class="header">
        <div class="header-left">
            @if(app_logo_url())
                <img src="{{ app_logo_url() }}" alt="Logo" style="width: 34px; height: 34px; object-fit: contain; background: #fff; border-radius: 50%; padding: 2px; margin-right: 10px;">
            @else
                <i class="fas fa-hand-holding-usd logo-icon"></i>
            @endif
            <div>
                <div class="title-main">KSP Timor-Leste</div>
                <div class="subtitle">Kooperativa Poupança no Kréditu</div>
            </div>
        </div>
        <div class="badge-branch">
            <i class="fas fa-map-marker-alt"></i> {{ $member->branch->name ?? 'Timor-Leste' }}
        </div>
    </div>

    <div class="body-card">
        <!-- Photo -->
        <div class="photo-box">
            @if($member->photo_path)
                <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->full_name }}">
            @else
                <i class="fas fa-user fa-3x" style="color: #9ca3af;"></i>
            @endif
        </div>

        <!-- Info -->
        <div class="member-info">
            <div class="cif-number">{{ $member->cif_number }}</div>
            <div class="member-name">{{ $member->full_name }}</div>
            <div class="detail-row">{{ $member->id_card_type }}: <span>{{ $member->id_card_number }}</span></div>
            <div class="detail-row">Munisípiu: <span>{{ $member->municipality }}</span></div>
            <div class="detail-row">Data Rejistu: <span>{{ $member->joined_at ? $member->joined_at->format('d/m/Y') : date('d/m/Y') }}</span></div>
        </div>

        <!-- QR Code -->
        @php
            $verifyUrl = route('member.verify', $member->qr_token);
            $qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($verifyUrl);
        @endphp
        <div class="qr-section">
            <img src="{{ $qrApiUrl }}" alt="QR Code Verifikasaun">
        </div>
    </div>

    <div class="footer-card">
        <div>Kartaun Membru Ofisiál | Digital Identity KSP-TL</div>
        <div>Scan QR atu verifika autentisidade</div>
    </div>
</div>

</body>
</html>
