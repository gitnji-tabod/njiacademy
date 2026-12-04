<div>
    <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Account records</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Payment history</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Orders and payment status recorded for your account. This screen does not initiate a payment.</p>
</div>

<div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/70 p-4">
    <div class="flex items-start gap-3">
        <i data-lucide="shield-check" class="mt-0.5 h-5 w-5 shrink-0 text-blue-700"></i>
        <p class="text-xs leading-5 text-blue-900">Payment records shown here are read-only. Checkout, refunds, and receipt downloads are not connected to this student portal yet.</p>
    </div>
</div>

<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
        <h2 class="text-sm font-bold text-slate-900">Your orders</h2>
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">{{ $orders->count() }} {{ str('order')->plural($orders->count()) }}</span>
    </div>
    @if ($orders->isNotEmpty())
        <div class="divide-y divide-slate-100">
            @foreach ($orders as $order)
                <article class="p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-slate-900">Order {{ $order->reference }}</p>
                            <p class="mt-1 text-[10px] text-slate-500">Placed {{ $order->placed_at?->format('M j, Y') ?? $order->created_at?->format('M j, Y') }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold capitalize text-slate-700">{{ str_replace('_', ' ', $order->status) }}</span>
                    </div>
                    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div class="space-y-1.5">
                            @foreach ($order->items as $item)
                                <p class="text-xs text-slate-600">{{ $item->package?->name ?? $item->product?->name ?? 'Preparation package' }} <span class="text-slate-400">× {{ $item->quantity }}</span></p>
                            @endforeach
                            @foreach ($order->payments as $payment)
                                <p class="text-[10px] text-slate-500">Payment: <span class="capitalize">{{ str_replace('_', ' ', $payment->status) }}</span>{{ $payment->paid_at ? ' · ' . $payment->paid_at->format('M j, Y') : '' }}</p>
                            @endforeach
                        </div>
                        <p class="text-sm font-bold text-slate-900">{{ $order->currency }} {{ number_format($order->total_amount) }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="p-5">
            @include('pages.student.partials.empty-state', [
                'icon' => 'receipt-text',
                'title' => 'No orders recorded',
                'description' => 'Completed orders will appear here after they are recorded by the platform. You can explore the public course catalogue without making a payment.',
                'actionLabel' => 'Browse courses',
                'actionUrl' => route('student.screen', ['screen' => 'catalogue']),
            ])
        </div>
    @endif
</section>
