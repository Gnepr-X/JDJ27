<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'en_attente');
        $type = $request->query('type', '');
        $q = trim((string) $request->query('q', ''));

        $query = Payment::with(['pilgrim.paroisse'])
            ->orderByDesc('payments.created_at');

        match ($status) {
            'en_attente' => $query->where('payments.status', Payment::STATUS_PENDING)->whereNotNull('payments.proof'),
            'sans_preuve' => $query->where('payments.status', Payment::STATUS_PENDING)->whereNull('payments.proof'),
            'valide' => $query->where('payments.status', Payment::STATUS_VALIDATED),
            'rejete' => $query->where('payments.status', Payment::STATUS_REJECTED),
            default => null,
        };

        if (in_array($type, [Payment::TYPE_REGISTRATION, Payment::TYPE_TSHIRT], true)) {
            $query->where('payments.type', $type);
        }

        if ($q !== '') {
            $query->whereHas('pilgrim', function ($pilgrim) use ($q) {
                $pilgrim->where(function ($w) use ($q) {
                    $w->where('pilgrims.nom', 'like', "%{$q}%")
                        ->orWhere('pilgrims.prenom', 'like', "%{$q}%")
                        ->orWhere('pilgrims.telephone', 'like', "%{$q}%")
                        ->orWhere('pilgrims.pilgrim_number', 'like', "%{$q}%");
                });
            });
        }

        $counts = [
            'en_attente' => Payment::where('payments.status', Payment::STATUS_PENDING)->whereNotNull('payments.proof')->count(),
            'sans_preuve' => Payment::where('payments.status', Payment::STATUS_PENDING)->whereNull('payments.proof')->count(),
            'valide' => Payment::where('payments.status', Payment::STATUS_VALIDATED)->count(),
            'rejete' => Payment::where('payments.status', Payment::STATUS_REJECTED)->count(),
            'all' => Payment::count(),
        ];

        return view('admin.payments.index', [
            'payments' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'type' => $type,
            'q' => $q,
            'counts' => $counts,
        ]);
    }

    public function show(Payment $payment): View
    {
        $payment->load(['pilgrim.doyenne', 'pilgrim.paroisse', 'tshirtOrder']);

        return view('admin.payments.show', [
            'payment' => $payment,
        ]);
    }

    /**
     * Affiche la preuve de paiement (disque privé, accessible aux admins connectés uniquement).
     */
    public function proof(Payment $payment): StreamedResponse
    {
        abort_unless($payment->proof && Storage::disk('local')->exists($payment->proof), 404);

        return Storage::disk('local')->response($payment->proof);
    }

    public function approve(Payment $payment): RedirectResponse
    {
        if (! $payment->canBeReviewed()) {
            return back()->with('error', 'Ce paiement ne peut pas être validé (statut ou preuve manquante).');
        }

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => Payment::STATUS_VALIDATED,
                'validated_at' => now(),
            ]);

            if ($payment->type === Payment::TYPE_REGISTRATION) {
                $payment->pilgrim->confirm();
            }
        });

        $message = 'Paiement validé.';

        if ($payment->type === Payment::TYPE_REGISTRATION) {
            $message .= ' Numéro de pèlerin attribué : ' . $payment->pilgrim->fresh()->pilgrim_number . '.';
        }

        return redirect()->route('admin.payments.show', $payment)->with('success', $message);
    }

    public function reject(Payment $payment): RedirectResponse
    {
        if (! $payment->canBeReviewed()) {
            return back()->with('error', 'Ce paiement ne peut pas être rejeté (statut ou preuve manquante).');
        }

        $payment->update([
            'status' => Payment::STATUS_REJECTED,
            'validated_at' => null,
        ]);

        return redirect()->route('admin.payments.show', $payment)->with('success', 'Paiement rejeté.');
    }
}