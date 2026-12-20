<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Pilgrim;
use App\Models\TshirtOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function show(Pilgrim $pilgrim): View|RedirectResponse
    {
        if (! $pilgrim->isConfirmed()) {
            return redirect()
                ->route('registration.payment', $pilgrim)
                ->with('error', 'Votre inscription doit d\'abord être confirmée pour accéder à la boutique.');
        }

        $order = $pilgrim->tshirtOrders()
            ->with('payment')
            ->latest('tshirt_orders.id')
            ->first();

        if ($order && $order->payment) {
            return redirect()->route('pilgrim.payments.show', [$pilgrim, $order->payment]);
        }

        return view('shop.show', [
            'pilgrim' => $pilgrim,
            'sizes' => config('jdj.tshirt_sizes'),
            'price' => (int) config('jdj.tshirt_price'),
            'methods' => config('jdj.payment_methods'),
        ]);
    }

    public function store(Request $request, Pilgrim $pilgrim): RedirectResponse
    {
        if (! $pilgrim->isConfirmed()) {
            return redirect()
                ->route('registration.payment', $pilgrim)
                ->with('error', 'Votre inscription doit d\'abord être confirmée pour accéder à la boutique.');
        }

        if ($pilgrim->tshirtOrders()->exists()) {
            return redirect()->route('shop.show', $pilgrim);
        }

        $data = $request->validate([
            'size' => ['required', Rule::in(config('jdj.tshirt_sizes'))],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'payment_method' => ['required', Rule::in(array_keys(config('jdj.payment_methods')))],
        ], [
            'size.required' => 'Veuillez choisir une taille.',
            'size.in' => 'Taille invalide.',
            'quantity.*' => 'La quantité doit être comprise entre 1 et 10.',
            'payment_method.*' => 'Moyen de paiement invalide.',
        ]);

        $total = (int) config('jdj.tshirt_price') * (int) $data['quantity'];

        $payment = DB::transaction(function () use ($pilgrim, $data, $total) {
            $order = $pilgrim->tshirtOrders()->create([
                'size' => $data['size'],
                'quantity' => $data['quantity'],
                'total' => $total,
            ]);

            return $order->payment()->create([
                'pilgrim_id' => $pilgrim->id,
                'type' => Payment::TYPE_TSHIRT,
                'method' => $data['payment_method'],
                'amount' => $total,
                'status' => Payment::STATUS_PENDING,
            ]);
        });

        return redirect()->route('pilgrim.payments.show', [$pilgrim, $payment]);
    }

    /**
     * Annule une commande tant que son paiement n'est pas validé.
     */
    public function cancel(Pilgrim $pilgrim, TshirtOrder $order): RedirectResponse
    {
        abort_unless($order->pilgrim_id === $pilgrim->id, 404);

        $payment = $order->payment;

        if ($payment && $payment->isValidated()) {
            return back()->with('error', 'Cette commande est déjà payée : elle ne peut plus être modifiée.');
        }

        DB::transaction(function () use ($order, $payment) {
            if ($payment && $payment->proof) {
                Storage::disk('local')->delete($payment->proof);
            }

            // Le paiement lié est supprimé en cascade (clé étrangère).
            $order->delete();
        });

        return redirect()
            ->route('shop.show', $pilgrim)
            ->with('success', 'Commande annulée. Vous pouvez en créer une nouvelle.');
    }
}