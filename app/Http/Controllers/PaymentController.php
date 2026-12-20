<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Pilgrim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Paiement des frais d'inscription (lien envoyé juste après le formulaire).
     */
    public function registration(Pilgrim $pilgrim): View
    {
        $payment = $pilgrim->payments()
            ->where('payments.type', Payment::TYPE_REGISTRATION)
            ->latest('payments.id')
            ->firstOrFail();

        return $this->render($pilgrim, $payment);
    }

    /**
     * Page d'un paiement précis du pèlerin (inscription ou T-shirt).
     */
    public function show(Pilgrim $pilgrim, Payment $payment): View
    {
        abort_unless($payment->pilgrim_id === $pilgrim->id, 404);

        return $this->render($pilgrim, $payment);
    }

    public function storeProof(Request $request, Pilgrim $pilgrim, Payment $payment): RedirectResponse
    {
        abort_unless($payment->pilgrim_id === $pilgrim->id, 404);

        if ($payment->isValidated()) {
            return redirect()->route('pilgrim.payments.show', [$pilgrim, $payment]);
        }

        $request->validate([
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'proof.required' => 'Merci de joindre la capture d\'écran de votre paiement.',
            'proof.image' => 'Le fichier doit être une image.',
            'proof.mimes' => 'Formats acceptés : JPG, PNG ou WEBP.',
            'proof.max' => 'L\'image est trop lourde (5 Mo maximum).',
        ]);

        $oldProof = $payment->proof;

        $path = $request->file('proof')->store('payment-proofs', 'local');

        $payment->update([
            'proof' => $path,
            'status' => Payment::STATUS_PENDING,
        ]);

        if ($oldProof) {
            Storage::disk('local')->delete($oldProof);
        }

        return redirect()
            ->route('pilgrim.payments.show', [$pilgrim, $payment])
            ->with('success', 'Votre preuve de paiement a bien été envoyée.');
    }

    private function render(Pilgrim $pilgrim, Payment $payment): View
    {
        $pilgrim->load(['doyenne', 'paroisse']);
        $payment->load('tshirtOrder');

        return view('registration.payment', [
            'pilgrim' => $pilgrim,
            'payment' => $payment,
            'number' => config("jdj.payment_methods.{$payment->method}.number"),
        ]);
    }
}