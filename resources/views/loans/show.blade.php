<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">&larr; Back to loans</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
        </div>

        <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <article class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Loan Details</h2>
                <dl class="mt-4 grid grid-cols-2 gap-4">
                    <div><dt class="text-sm text-stone-500">Debtor</dt><dd class="mt-1 font-semibold">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</dd></div>
                    <div><dt class="text-sm text-stone-500">Type</dt><dd class="mt-1 font-semibold">{{ ucfirst($loan->type) }}</dd></div>
                    <div><dt class="text-sm text-stone-500">Terms</dt><dd class="mt-1 font-semibold">{{ $loan->terms }}</dd></div>
                    <div><dt class="text-sm text-stone-500">Principal</dt><dd class="mt-1 font-semibold">₱{{ number_format($loan->principal, 2) }}</dd></div>
                    <div><dt class="text-sm text-stone-500">Interest Rate</dt><dd class="mt-1 font-semibold">{{ $loan->interest_rate }}%</dd></div>
                    <div><dt class="text-sm text-stone-500">Status</dt><dd class="mt-1 font-semibold">{{ ucfirst($loan->status) }}</dd></div>
                </dl>
            </article>

            <article class="overflow-x-auto rounded-xl border border-stone-200 bg-white lg:col-span-2 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="p-5 text-xl font-semibold">Recorded Payments</h2>
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="border-y border-stone-200 bg-stone-50 dark:border-stone-800 dark:bg-stone-800">
                        <tr>
                            <th scope="col" class="px-5 py-3">Date</th>
                            <th scope="col" class="px-5 py-3">OR No</th>
                            <th scope="col" class="px-5 py-3">Payee</th>
                            <th scope="col" class="px-5 py-3 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr>
                                <td class="px-5 py-4">{{ $payment->paid_at->format('M d, Y') }}</td>
                                <td class="px-5 py-4 font-semibold">{{ $payment->receipt_no }}</td>
                                <td class="px-5 py-4">{{ $payment->payor }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-stone-500">No payments recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </article>
        </section>
    </div>
</x-layouts.app>
