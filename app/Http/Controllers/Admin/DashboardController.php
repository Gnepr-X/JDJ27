<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Pilgrim;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingQuery = fn () => Payment::where('payments.status', Payment::STATUS_PENDING)
            ->whereNotNull('payments.proof');

        return view('admin.dashboard', [
            'totalPilgrims' => Pilgrim::count(),
            'confirmedPilgrims' => Pilgrim::where('pilgrims.status', Pilgrim::STATUS_CONFIRMED)->count(),
            'pendingPayments' => $pendingQuery()->count(),
            'validatedPayments' => Payment::where('payments.status', Payment::STATUS_VALIDATED)->count(),
            'latestPending' => $pendingQuery()
                ->with('pilgrim')
                ->orderByDesc('payments.updated_at')
                ->limit(5)
                ->get(),
        ]);
    }
}