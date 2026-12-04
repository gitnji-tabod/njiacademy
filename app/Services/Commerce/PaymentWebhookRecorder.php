<?php

namespace App\Services\Commerce;

use App\Models\Payment;
use App\Models\PaymentWebhookEvent;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentWebhookRecorder
{
    public function recordVerified(
        string $provider,
        string $providerEventId,
        array $payload,
        ?Payment $payment = null,
    ): PaymentWebhookEvent {
        if ($payment !== null && $payment->provider !== $provider) {
            throw ValidationException::withMessages([
                'payment' => 'The payment provider does not match the webhook provider.',
            ]);
        }

        $event = PaymentWebhookEvent::query()->firstOrCreate(
            [
                'provider' => $provider,
                'provider_event_id' => $providerEventId,
            ],
            [
                'payment_id' => $payment?->id,
                'signature_verified' => true,
                'payload' => $payload,
                'status' => 'received',
                'received_at' => now(),
            ],
        );

        if ($payment !== null && $event->payment_id !== $payment->id) {
            throw ValidationException::withMessages([
                'payment' => 'This webhook event is already associated with another payment.',
            ]);
        }

        return $event;
    }

    /**
     * Process an event's database changes exactly once.
     *
     * The callback must only perform database work; external side effects belong
     * in an after-commit job so a transaction retry cannot repeat them.
     */
    public function processOnce(PaymentWebhookEvent $event, Closure $processor): bool
    {
        return DB::transaction(function () use ($event, $processor): bool {
            $lockedEvent = PaymentWebhookEvent::query()
                ->lockForUpdate()
                ->findOrFail($event->getKey());

            if ($lockedEvent->status === 'processed') {
                return false;
            }

            if (! $lockedEvent->signature_verified || $lockedEvent->status !== 'received') {
                throw new AuthorizationException('Only verified, unprocessed webhook events may be handled.');
            }

            $processor($lockedEvent);

            $lockedEvent->update([
                'status' => 'processed',
                'processed_at' => now(),
            ]);

            return true;
        });
    }
}
