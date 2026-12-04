<?php

namespace Tests\Feature\Services\Commerce;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentWebhookEvent;
use App\Models\User;
use App\Services\Commerce\PaymentWebhookRecorder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentWebhookRecorderTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicate_webhooks_are_recorded_and_processed_only_once(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'reference' => 'order-001',
            'currency' => 'XAF',
            'total_amount' => 12000,
        ]);
        $payment = Payment::create([
            'order_id' => $order->id,
            'provider' => 'test-provider',
            'currency' => 'XAF',
            'amount' => 12000,
            'status' => 'pending',
        ]);
        $recorder = app(PaymentWebhookRecorder::class);

        $event = $recorder->recordVerified(
            'test-provider',
            'event-001',
            ['reference' => 'payment-001'],
            $payment,
        );
        $duplicate = $recorder->recordVerified(
            'test-provider',
            'event-001',
            ['reference' => 'payment-001'],
            $payment,
        );

        $callbackCount = 0;
        $processor = function (PaymentWebhookEvent $webhookEvent) use (&$callbackCount): void {
            $callbackCount++;
            $webhookEvent->payment()->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        };

        self::assertTrue($recorder->processOnce($event, $processor));
        self::assertFalse($recorder->processOnce($duplicate, $processor));

        self::assertSame(1, $callbackCount);
        self::assertSame('paid', $payment->fresh()->status);
        self::assertSame('processed', $event->fresh()->status);
        self::assertDatabaseCount('payment_webhook_events', 1);
    }
}
