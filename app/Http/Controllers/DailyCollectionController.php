<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyCollectionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $selectedDate = $validated['date'] ?? now()->toDateString();
        $startOfDay = CarbonImmutable::parse($selectedDate)->startOfDay();
        $startOfNextDay = $startOfDay->addDay();

        $paymentsQuery = Payment::query()
            ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
            ->where('paid_at', '>=', $startOfDay)
            ->where('paid_at', '<', $startOfNextDay)
            ->orderByDesc('paid_at');
        $totalCollected = (clone $paymentsQuery)->sum('amount');

        return view('daily-collection.index', [
            'payments' => $paymentsQuery->paginate(25)->withQueryString(),
            'selectedDate' => $selectedDate,
            'totalCollected' => $totalCollected,
        ]);
    }
}
