<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pilgrim;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PilgrimController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');
        $q = trim((string) $request->query('q', ''));

        $query = Pilgrim::with(['doyenne', 'paroisse'])
            ->orderByDesc('pilgrims.id');

        if (in_array($status, [Pilgrim::STATUS_PENDING, Pilgrim::STATUS_CONFIRMED], true)) {
            $query->where('pilgrims.status', $status);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('pilgrims.nom', 'like', "%{$q}%")
                    ->orWhere('pilgrims.prenom', 'like', "%{$q}%")
                    ->orWhere('pilgrims.telephone', 'like', "%{$q}%")
                    ->orWhere('pilgrims.pilgrim_number', 'like', "%{$q}%");
            });
        }

        return view('admin.pilgrims.index', [
            'pilgrims' => $query->paginate(20)->withQueryString(),
            'status' => $status,
            'q' => $q,
            'total' => Pilgrim::count(),
        ]);
    }

    public function show(Pilgrim $pilgrim): View
    {
        $pilgrim->load(['doyenne', 'paroisse', 'payments', 'tshirtOrders.payment']);

        return view('admin.pilgrims.show', [
            'pilgrim' => $pilgrim,
        ]);
    }
}