<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_see_empty_state_when_there_are_no_loans(): void
    {
        $this->withoutVite();

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('No loans to display.');
    }

    public function test_guests_can_view_loan_details_and_recorded_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-12-01',
            'payable' => 5000,
            'principal' => 4000,
            'interest' => 1000,
            'balance' => 10000,
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800123456,
            'paid_at' => '2026-12-02 10:30:00',
            'method' => 'cash',
            'amount' => 5000,
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => 5000,
            'principal' => 4000,
            'interest' => 1000,
        ]);

        $response = $this->get(route('loans.show', $loanId));

        $response->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan #'.$loanId)
            ->assertSeeText('800123456')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('₱5,000.00');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 15000,
            'terms' => 3,
            'interest_rate' => 5,
            'start_date' => '2026-12-01',
            'end_date' => '2027-02-28',
            'status' => 'approved',
            'release_date' => '2026-12-01',
        ]);
    }
}
