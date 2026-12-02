<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->orderBy('id')
            ->with('debtor:id,fname,lname')
            ->withSum('paymentSchedules as total_balance', 'balance')
            ->paginate(25);

        return view('loans.index', ['loans' => $loans]);
    }

    public function show(Loan $loan): View
    {
        return view('loans.show', ['loan' => $loan]);
    }
}