<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">&larr; Back to debtors</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $debtor->fname }} {{ $debtor->lname }}</h1>
        </div>

        <section class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <article class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Debtor Details</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-stone-500">ID</dt><dd class="mt-1 font-semibold">{{ $debtor->id }}</dd></div>
                    <div><dt class="text-sm text-stone-500">Phone</dt><dd class="mt-1 font-semibold">{{ $debtor->cell_no }}</dd></div>
                    <div><dt class="text-sm text-stone-500">Email</dt><dd class="mt-1 font-semibold">{{ $debtor->email }}</dd></div>
                    <div><dt class="text-sm text-stone-500">Credit Limit</dt><dd class="mt-1 font-semibold">₱{{ number_format($debtor->credit_limit, 2) }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-sm text-stone-500">Address</dt><dd class="mt-1 font-semibold">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd></div>
                </dl>
            </article>

            <article class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <h2 class="p-5 text-xl font-semibold">Loans</h2>
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="border-y border-stone-200 bg-stone-50 dark:border-stone-800 dark:bg-stone-800">
                        <tr>
                            <th scope="col" class="px-5 py-3">ID</th>
                            <th scope="col" class="px-5 py-3">Type</th>
                            <th scope="col" class="px-5 py-3">Terms</th>
                            <th scope="col" class="px-5 py-3 text-right">Principal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($loans as $loan)
                            <tr>
                                <td class="px-5 py-4"><a href="{{ route('loans.show', $loan) }}" class="font-semibold text-teal-700 hover:underline dark:text-teal-300">{{ $loan->id }}</a></td>
                                <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-stone-500">No loans to display.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </article>
        </section>
    </div>
</x-layouts.app>
