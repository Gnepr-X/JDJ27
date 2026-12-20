<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Carte du pèlerin {{ $pilgrim->pilgrim_number }}</title>
    <style>
        @page { margin: 0; }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #1d2b25;
            background: #fdf6ef;
        }

        table { border-collapse: collapse; }

        .head { background: #0f4c3a; padding: 18px 22px; }
        .diocese { color: #e8c05a; font-size: 9px; letter-spacing: 1px; text-transform: uppercase; }
        .title { color: #e8c05a; font-size: 22px; font-weight: bold; margin-top: 4px; }

        .body { padding: 22px; }

        .photo-box { width: 90px; height: 110px; background: #eee6d0; text-align: center; vertical-align: middle; }
        .photo-empty { font-size: 10px; color: #777; }

        .name { font-size: 15px; font-weight: bold; }
        .line { font-size: 11px; margin-top: 5px; }

        .num-label { font-size: 10px; color: #666; text-align: right; }
        .num { font-size: 19px; font-weight: bold; color: #0f4c3a; text-align: right; }

        .foot { padding: 0 22px; font-size: 8px; color: #666; }
    </style>
</head>
<body>

    <div class="head">
        <div class="diocese">{{ config('jdj.diocese') }}</div>
        <div class="title">JDJ 27 · PÈLERIN</div>
    </div>

    <div class="body">
        <table width="100%">
            <tr>
                <td class="photo-box">
                    @if ($photo)
                        <img src="{{ $photo['src'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" alt="">
                    @else
                        <span class="photo-empty">Photo</span>
                    @endif
                </td>

                <td style="vertical-align: top; padding-left: 16px;">
                    <div class="name">{{ $pilgrim->full_name }}</div>
                    <div class="line">{{ $pilgrim->paroisse->name }}</div>
                    <div class="line">Doyenné {{ $pilgrim->doyenne->name }}</div>

                    @if ($tshirt)
                        <div class="line">
                            T-shirt : {{ $tshirt['size'] }}{{ $tshirt['quantity'] > 1 ? ' × ' . $tshirt['quantity'] : '' }}
                            · {{ $tshirt['paid'] ? 'Payé' : 'Paiement en attente' }}
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <table width="100%" style="margin-top: 26px;">
            <tr>
                <td style="width: 110px; vertical-align: bottom;">
                    <img src="{{ $qr }}" width="105" height="105" alt="QR code">
                </td>

                <td style="vertical-align: bottom;">
                    <div class="num-label">N° pèlerin</div>
                    <div class="num">{{ $pilgrim->pilgrim_number }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="foot">
        Scannez le QR code pour afficher la carte en ligne.
    </div>

</body>
</html>