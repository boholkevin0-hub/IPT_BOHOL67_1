<x-layouts.app title="Daily Collection">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                Payments received on {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('F j, Y') }}
            </p>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <form action="{{ route('daily-collection.index') }}" method="GET" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="flex flex-col gap-2">
                    <label for="date" class="text-sm font-semibold">Collection date</label>
                    <input
                        id="date"
                        name="date"
                        type="date"
                        value="{{ $selectedDate }}"
                        required
                        class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/20 dark:border-stone-700 dark:bg-stone-950 dark:text-stone-100"
                    >
                    @error('date')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="inline-flex justify-center rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 dark:bg-teal-600 dark:hover:bg-teal-500">
                    Search
                </button>
            </form>
        </section>

        <section class="rounded-xl border border-teal-200 bg-teal-50 p-5 dark:border-teal-900 dark:bg-teal-950/40">
            <p class="text-sm font-medium text-teal-900 dark:text-teal-200">Total collected</p>
            <p class="mt-1 text-3xl font-semibold tracking-tight text-teal-950 dark:text-teal-100">₱{{ number_format($totalCollected, 2) }}</p>
        </section>

        <section class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full min-w-[900px] text-left text-sm">
                <caption class="sr-only">Payments collected on {{ $selectedDate }}</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-800 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Time</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Loan ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtor</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        <th scope="col" class="min-w-[24rem] px-5 py-3 font-semibold">Payment Allocation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            @php
                                $loans = $payment->paidPaymentSchedules
                                    ->map(fn ($allocation) => $allocation->paymentSchedule?->loan)
                                    ->filter()
                                    ->unique('id');
                            @endphp
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-medium">{{ $payment->paid_at->format('g:i:s A') }}</span>
                                <span class="mt-1 block text-xs text-stone-500 dark:text-stone-400">OR #{{ $payment->receipt_no }}</span>
                            </td>
                            <td class="px-5 py-4">
                                @forelse ($loans as $loan)
                                    <a href="{{ route('loans.show', $loan) }}" class="block font-semibold text-teal-700 hover:underline dark:text-teal-300">#{{ $loan->id }}</a>
                                @empty
                                    <span class="text-stone-500">—</span>
                                @endforelse
                            </td>
                            <td class="px-5 py-4">
                                @forelse ($loans as $loan)
                                    <span class="block whitespace-nowrap">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</span>
                                @empty
                                    <span class="text-stone-500">{{ $payment->payor }}</span>
                                @endforelse
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-5 py-4">
                                @forelse ($payment->paidPaymentSchedules as $allocation)
                                    @if ($allocation->paymentSchedule)
                                        <div @class([
                                            'whitespace-nowrap text-sm',
                                            'mt-2 border-t border-stone-200 pt-2 dark:border-stone-700' => ! $loop->first,
                                        ])>
                                            <span class="font-semibold">#{{ $allocation->paymentSchedule->id }}</span>
                                            <span class="font-medium">{{ \Illuminate\Support\Carbon::parse($allocation->paymentSchedule->date)->format('M j, Y') }}</span>
                                            <span class="text-stone-600 dark:text-stone-400">
                                                · ₱{{ number_format($allocation->amount, 2) }} allocated
                                                · Balance ₱{{ number_format($allocation->paymentSchedule->balance ?? 0, 2) }}
                                            </span>
                                        </div>
                                    @endif
                                @empty
                                    <span class="text-stone-500 dark:text-stone-400">No payment allocations recorded.</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                No payments recorded for this day.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        {{ $payments->links() }}
    </div>
</x-layouts.app>