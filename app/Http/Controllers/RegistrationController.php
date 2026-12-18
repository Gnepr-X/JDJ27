<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Doyenne;
use App\Models\Payment;
use App\Models\Pilgrim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        $doyennes = Doyenne::with(['paroisses' => fn ($q) => $q->orderBy('paroisses.name')])
            ->orderBy('doyennes.name')
            ->get();

        $tree = $doyennes->map(fn ($doyenne) => [
            'id' => $doyenne->id,
            'name' => $doyenne->name,
            'paroisses' => $doyenne->paroisses->map(fn ($paroisse) => [
                'id' => $paroisse->id,
                'name' => $paroisse->name,
            ])->values(),
        ])->values();

        return view('registration.create', [
            'tree' => $tree,
            'fee' => config('jdj.registration_fee'),
            'methods' => config('jdj.payment_methods'),
        ]);
    }

    public function store(StoreRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $pilgrim = DB::transaction(function () use ($request, $data) {
            $photoPath = $request->file('photo')->store('photos', 'public');

            $pilgrim = Pilgrim::create([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'date_naissance' => $data['date_naissance'],
                'telephone' => $data['telephone'],
                'doyenne_id' => $data['doyenne_id'],
                'paroisse_id' => $data['paroisse_id'],
                'maladie_allergie' => $data['maladie_allergie'],
                'photo' => $photoPath,
                'status' => Pilgrim::STATUS_PENDING,
            ]);

            $pilgrim->payments()->create([
                'type' => Payment::TYPE_REGISTRATION,
                'method' => $data['payment_method'],
                'amount' => config('jdj.registration_fee'),
                'status' => Payment::STATUS_PENDING,
            ]);

            return $pilgrim;
        });

        return redirect()->route('registration.payment', $pilgrim);
    }
}