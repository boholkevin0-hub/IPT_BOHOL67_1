<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyCollectionControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_daily_collection_shows_only_payments_from_the_selected_day(): void
    {
        $this->withoutVite();
        $this->insertPayment(800123450, '2026-12-04 23:59:59', 'Before selected day', 900);
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $firstScheduleId = $this->insertPaymentSchedule($loanId, '2026-12-05', 100, 25, 75, 60);
        $secondScheduleId = $this->insertPaymentSchedule($loanId, '2027-01-05', 100, 25, 75, 40);
        $paymentId = $this->insertPayment(800123451, '2026-12-05 00:00:00', 'Opening payment', 100);
        $this->insertAllocation($paymentId, $firstScheduleId, 40, 10, 30);
        $this->insertAllocation($paymentId, $secondScheduleId, 60, 15, 45);
        $this->insertPayment(800123452, '2026-12-05 23:59:59', 'Closing payment', 200);
        $this->insertPayment(800123453, '2026-12-06 00:00:00', 'After selected day', 800);

        $response = $this->get(route('daily-collection.index', ['date' => '2026-12-05']));

        $response->assertOk()
            ->assertViewIs('daily-collection.index')
            ->assertSeeText('Closing payment')
            ->assertSeeText('Loan ID')
            ->assertSeeText('#'.$loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Dec 5, 2026')
            ->assertSeeText('#'.$firstScheduleId)
            ->assertSeeText('#'.$secondScheduleId)
            ->assertSeeText('Jan 5, 2027')
            ->assertSeeText('₱40.00 allocated')
            ->assertSeeText('Balance ₱60.00')
            ->assertSeeText('₱60.00 allocated')
            ->assertSeeText('Balance ₱40.00')
            ->assertSeeText('₱300.00')
            ->assertDontSeeText('Before selected day')
            ->assertDontSeeText('After selected day');
    }

    public function test_daily_collection_defaults_to_today(): void
    {
        $this->withoutVite();
        $this->travelTo('2026-12-09 10:00:00');
        $this->insertPayment(800123460, '2026-12-09 09:00:00', 'Today payment', 500);
        $this->insertPayment(800123461, '2026-12-08 09:00:00', 'Yesterday payment', 700);

        $this->get(route('daily-collection.index'))
            ->assertOk()
            ->assertSeeText('Today payment')
            ->assertDontSeeText('Yesterday payment');
    }

    private function insertPayment(int $receiptNumber, string $paidAt, string $payor, int $amount): int
    {
        return DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNumber,
            'paid_at' => $paidAt,
            'method' => 'cash',
            'amount' => $amount,
            'payor' => $payor,
        ]);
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

    private function insertPaymentSchedule(int $loanId, string $date, int $payable, int $principal, int $interest, int $balance): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => $payable,
            'principal' => $principal,
            'interest' => $interest,
            'balance' => $balance,
        ]);
    }

    private function insertAllocation(int $paymentId, int $scheduleId, int $amount, int $principal, int $interest): void
    {
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => $amount,
            'principal' => $principal,
            'interest' => $interest,
        ]);
    }
}
