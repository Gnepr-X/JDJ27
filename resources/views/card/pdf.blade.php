<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Carte du pèlerin {{ $pilgrim->pilgrim_number }}</title>
    <style>
        @page { margin: 0; }

        html, body { margin: 0; padding: 0; }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1d2b25;
        }

        .abs { position: absolute; }

        /* Fond de page */
        .bg { left: 0; top: 0; width: 105mm; height: 148mm; background: #fdf6ef; }

        /* --- Bandeau --- */
        .header { left: 0; top: 0; width: 105mm; height: 32mm; background: #0f4c3a; }
        .stripe { left: 0; top: 32mm; width: 105mm; height: 1.4mm; background: #e8c05a; }

        .diocese { left: 7mm; top: 7.5mm; width: 70mm; font-size: 5.5pt; letter-spacing: 1.2pt; color: #e8c05a; }
        .brand { left: 7mm; top: 11.5mm; font-size: 30pt; font-weight: bold; color: #ffffff; letter-spacing: 0.5pt; line-height: 1; }
        .subtitle { left: 7mm; top: 25mm; font-size: 6pt; font-weight: bold; letter-spacing: 1.6pt; color: #e8c05a; }

        .logo-box { left: 82mm; top: 8mm; width: 16mm; height: 16mm; background: #ffffff; border-radius: 3mm; overflow: hidden; }
        .badge {
            left: 76mm; top: 12mm; width: 22mm;
            border: 0.4mm solid #e8c05a; border-radius: 4mm;
            padding: 1.6mm 0;
            text-align: center;
            font-size: 5.5pt; font-weight: bold; letter-spacing: 1.6pt; color: #e8c05a;
        }

        /* --- Photo --- */
        .photo-frame {
            left: 7mm; top: 43mm; width: 30mm; height: 38mm;
            border: 0.9mm solid #e8c05a;
            background: #eee6d0;
            overflow: hidden;
        }
        .photo-empty { left: 0; top: 16mm; width: 30mm; text-align: center; font-size: 7pt; color: #7a8a82; }

        /* --- Identité --- */
        .identity { left: 45mm; top: 43mm; width: 53mm; }
        .lastname { font-size: 15pt; font-weight: bold; color: #0f4c3a; line-height: 1.15; }
        .firstname { font-size: 10.5pt; margin-top: 1mm; }
        .rule { width: 10mm; height: 0.6mm; background: #e8c05a; margin: 3mm 0; }
        .label { font-size: 5pt; letter-spacing: 0.8pt; color: #7a8a82; }
        .value { font-size: 8pt; font-weight: bold; line-height: 1.25; margin: 0.6mm 0 2.6mm 0; }

        /* --- Bloc QR + numéro --- */
        .card { left: 7mm; top: 92mm; width: 90.4mm; height: 37.4mm; background: #ffffff; border: 0.3mm solid #e3dbc5; border-radius: 3mm; }
        .qr { left: 11mm; top: 96mm; width: 30mm; height: 30mm; }
        .num-block { left: 46mm; top: 102mm; width: 50mm; }
        .num-label { font-size: 5.5pt; letter-spacing: 1.2pt; color: #7a8a82; }
        .number { font-size: 15.5pt; font-weight: bold; color: #0f4c3a; margin-top: 1mm; }
        .status {
            display: inline-block;
            margin-top: 3mm;
            padding: 1.3mm 3mm;
            background: #0f4c3a; color: #e8c05a;
            border-radius: 3mm;
            font-size: 5pt; letter-spacing: 0.8pt;
        }

        /* --- Pied de page --- */
        .footer { left: 0; top: 138.4mm; width: 105mm; height: 8.2mm; background: #0f4c3a; border-top: 0.8mm solid #e8c05a; }
        .footer-left { left: 7mm; top: 141.9mm; width: 62mm; font-size: 5.5pt; color: #e8c05a; }
        .footer-right { left: 60mm; top: 141.9mm; width: 38mm; text-align: right; font-size: 5.5pt; color: #e8c05a; }
    </style>
</head>
<body>

    <div class="abs bg"></div>

    {{-- Bandeau --}}
    <div class="abs header"></div>
    <div class="abs stripe"></div>

    <div class="abs diocese">{{ mb_strtoupper(config('jdj.diocese')) }}</div>
    <div class="abs brand">JDJ 27</div>
    <div class="abs subtitle">CARTE DU PÈLERIN</div>

    @if ($logo)
        <div class="abs logo-box">
            <img class="abs" src="{{ $logo['src'] }}"
                 style="left: {{ $logo['left'] }}mm; top: {{ $logo['top'] }}mm; width: {{ $logo['width'] }}mm; height: {{ $logo['height'] }}mm;" alt="">
        </div>
    @else
        <div class="abs badge">PÈLERIN</div>
    @endif

    {{-- Photo --}}
    <div class="abs photo-frame">
        @if ($photo)
            <img class="abs" src="{{ $photo['src'] }}"
                 style="left: {{ $photo['left'] }}mm; top: {{ $photo['top'] }}mm; width: {{ $photo['width'] }}mm; height: {{ $photo['height'] }}mm;" alt="">
        @else
            <div class="abs photo-empty">Photo</div>
        @endif
    </div>

    {{-- Identité --}}
    <div class="abs identity">
        <div class="lastname">{{ $pilgrim->nom }}</div>
        <div class="firstname">{{ $pilgrim->prenom }}</div>

        <div class="rule"></div>

        <div class="label">PAROISSE OU GROUPE</div>
        <div class="value">{{ $pilgrim->paroisse->name }}</div>

        <div class="label">DOYENNÉ</div>
        <div class="value">{{ $pilgrim->doyenne->name }}</div>

        @if ($tshirt)
            <div class="label">T-SHIRT</div>
            <div class="value">
                {{ $tshirt['size'] }}{{ $tshirt['quantity'] > 1 ? ' × ' . $tshirt['quantity'] : '' }}
                · {{ $tshirt['paid'] ? 'Payé' : 'Paiement en attente' }}
            </div>
        @endif
    </div>

    {{-- QR code + numéro --}}
    <div class="abs card"></div>
    <img class="abs qr" src="{{ $qr }}" alt="QR code">

    <div class="abs num-block">
        <div class="num-label">N° PÈLERIN</div>
        <div class="number">{{ $pilgrim->pilgrim_number }}</div>
        <div class="status">INSCRIPTION CONFIRMÉE</div>
    </div>

    {{-- Pied de page --}}
    <div class="abs footer"></div>
    <div class="abs footer-left">Scannez le QR code pour afficher la carte en ligne.</div>
    <div class="abs footer-right">Émise le {{ now()->format('d/m/Y') }}</div>

</body>
</html>