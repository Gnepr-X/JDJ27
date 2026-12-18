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
    public function show(Pilgrim $pilgrim): View
    {
        $payment = $this->registrationPayment($pilgrim);

        $pilgrim->load(['doyenne', 'paroisse']);

        return view('registration.payment', [
            'pilgrim' => $pilgrim,
            'payment' => $payment,
            'number' => config("jdj.payment_methods.{$payment->method}.number"),
        ]);
    }

    public function storeProof(Request $request, Pilgrim $pilgrim): RedirectResponse
    {
        $payment = $this->registrationPayment($pilgrim);

        if ($payment->isValidated()) {
            return redirect()->route('registration.payment', $pilgrim);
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
            ->route('registration.payment', $pilgrim)
            ->with('success', 'Votre preuve de paiement a bien été envoyée.');
    }

    private function registrationPayment(Pilgrim $pilgrim): Payment
    {
        return $pilgrim->payments()
            ->where('payments.type', Payment::TYPE_REGISTRATION)
            ->latest('payments.id')
            ->firstOrFail();
    }
}