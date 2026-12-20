<?php

namespace App\Http\Controllers;

use App\Models\Pilgrim;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CardController extends Controller
{
    public function show(Pilgrim $pilgrim): View|RedirectResponse
    {
        if (! $pilgrim->isConfirmed()) {
            return $this->notConfirmed($pilgrim);
        }

        $pilgrim->load(['doyenne', 'paroisse']);

        $url = route('card.show', $pilgrim);
        $message = "Voici ma carte de pèlerin JDJ 27 (N° {$pilgrim->pilgrim_number}) : {$url}";

        return view('card.show', [
            'pilgrim' => $pilgrim,
            'tshirt' => $this->tshirtInfo($pilgrim),
            'qr' => $this->qrSvg($url, 240),
            'whatsappUrl' => 'https://wa.me/?text=' . rawurlencode($message),
        ]);
    }

    public function pdf(Pilgrim $pilgrim)
    {
        if (! $pilgrim->isConfirmed()) {
            return $this->notConfirmed($pilgrim);
        }

        $pilgrim->load(['doyenne', 'paroisse']);

        $qrSvg = $this->qrSvg(route('card.show', $pilgrim), 300);

        $pdf = Pdf::loadView('card.pdf', [
            'pilgrim' => $pilgrim,
            'tshirt' => $this->tshirtInfo($pilgrim),
            'photo' => $this->photoForPdf($pilgrim),
            'logo' => $this->logoForPdf(),
            'qr' => 'data:image/svg+xml;base64,' . base64_encode($qrSvg),
        ])->setPaper('a6', 'portrait');

        return $pdf->download('carte-pelerin-' . $pilgrim->pilgrim_number . '.pdf');
    }

    private function notConfirmed(Pilgrim $pilgrim): RedirectResponse
    {
        return redirect()
            ->route('registration.payment', $pilgrim)
            ->with('error', 'Votre carte sera disponible après la confirmation de votre inscription.');
    }

    /**
     * Dernière commande de T-shirt du pèlerin (ou null s'il n'en a pas).
     */
    private function tshirtInfo(Pilgrim $pilgrim): ?array
    {
        $order = $pilgrim->tshirtOrders()
            ->with('payment')
            ->latest('tshirt_orders.id')
            ->first();

        if (! $order) {
            return null;
        }

        return [
            'size' => $order->size,
            'quantity' => $order->quantity,
            'paid' => $order->isPaid(),
        ];
    }

    /**
     * QR code en SVG (aucune dépendance à Imagick).
     */
    private function qrSvg(string $url, int $size): string
    {
        return (string) QrCode::format('svg')
            ->size($size)
            ->margin(0)
            ->errorCorrection('M')
            ->backgroundColor(255, 255, 255)
            ->color(29, 43, 37)
            ->generate($url);
    }

    /**
     * Photo recadrée au centre pour remplir un cadre de 30 x 38 mm
     * (les valeurs sont en millimètres, pour le positionnement dans le PDF).
     */
    private function photoForPdf(Pilgrim $pilgrim): ?array
    {
        if (! $pilgrim->photo || ! Storage::disk('public')->exists($pilgrim->photo)) {
            return null;
        }

        $path = Storage::disk('public')->path($pilgrim->photo);
        $size = getimagesize($path);

        if (! $size || ! $size[0] || ! $size[1]) {
            return null;
        }

        [$width, $height] = $size;

        $boxWidth = 30;
        $boxHeight = 38;

        $scale = max($boxWidth / $width, $boxHeight / $height);
        $imageWidth = $width * $scale;
        $imageHeight = $height * $scale;

        return [
            'src' => 'data:' . Storage::disk('public')->mimeType($pilgrim->photo)
                . ';base64,' . base64_encode(file_get_contents($path)),
            'width' => $this->mm($imageWidth),
            'height' => $this->mm($imageHeight),
            'left' => $this->mm(($boxWidth - $imageWidth) / 2),
            'top' => $this->mm(($boxHeight - $imageHeight) / 2),
        ];
    }

    /**
     * Logo facultatif : public/images/logo.png, centré dans un cadre de 16 x 16 mm.
     */
    private function logoForPdf(): ?array
    {
        $path = public_path('images/logo-jdj-2027.jpeg');

        if (! file_exists($path)) {
            return null;
        }

        $size = getimagesize($path);

        if (! $size || ! $size[0] || ! $size[1]) {
            return null;
        }

        [$width, $height] = $size;

        $boxSize = 16;
        $maxSize = 12;

        $scale = min($maxSize / $width, $maxSize / $height);
        $imageWidth = $width * $scale;
        $imageHeight = $height * $scale;

        return [
            'src' => 'data:image/png;base64,' . base64_encode(file_get_contents($path)),
            'width' => $this->mm($imageWidth),
            'height' => $this->mm($imageHeight),
            'left' => $this->mm(($boxSize - $imageWidth) / 2),
            'top' => $this->mm(($boxSize - $imageHeight) / 2),
        ];
    }

    private function mm(float $value): string
    {
        return number_format($value, 2, '.', '');
    }
}