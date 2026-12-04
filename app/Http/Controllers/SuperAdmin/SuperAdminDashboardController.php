<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ContentPublication;
use App\Models\Course;
use App\Models\Entitlement;
use App\Models\Institution;
use App\Models\InstitutionApplication;
use App\Models\InstitutionEnrolment;
use App\Models\InstitutionLicence;
use App\Models\LessonVersion;
use App\Models\Order;
use App\Models\Partnership;
use App\Models\PartnershipEnrolment;
use App\Models\Payment;
use App\Models\PaymentWebhookEvent;
use App\Models\PlatformTutorAssignment;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\Refund;
use App\Models\TutorPayout;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuperAdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'period' => ['nullable', Rule::in(['30', '90', '365', 'all'])],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $period = $validated['period'] ?? '30';
        $periodStart = $this->periodStart($period);
        $activeLicences = $this->activeLicencesQuery();
        $activeInstitutions = Institution::query()->where('status', 'active')->count();
        $pendingApplications = InstitutionApplication::query()->where('status', 'submitted')->count();

        $statistics = [
            'users' => User::query()->count(),
            'students' => $this->countActiveUsersWithRoles(
                ['student', 'platform_learner', 'exam_prep_student'],
                ['institution_student'],
            ),
            'tutors' => $this->countActiveUsersWithRoles(
                ['tutor', 'platform_tutor'],
                ['institution_tutor'],
            ),
            'institutions' => Institution::query()->count(),
            'pending_applications' => $pendingApplications,
            'active_licences' => (clone $activeLicences)->count(),
            'active_products' => Product::query()->where('status', 'active')->count(),
            'published_courses' => Course::query()->where('status', 'published')->count(),
        ];

        $examPrepEntitlements = $this->activeEntitlementsQuery()
            ->whereHas('product', fn (Builder $query) => $query->where('key', 'hnd_exam_prep'));
        $activeInstitutionStudents = InstitutionEnrolment::query()
            ->where('status', 'active')
            ->whereHas('institution', fn (Builder $query) => $query->where('status', 'active'));
        $activePartnershipEnrolments = PartnershipEnrolment::query()
            ->where('status', 'active')
            ->whereHas('partnershipProgramme', fn (Builder $query) => $query
                ->where('status', 'active')
                ->whereHas('partnership', fn (Builder $partnership) => $partnership->where('status', 'active')));

        $productOverview = [
            [
                'title' => 'Independent HND Exam Preparation',
                'description' => 'Self-paced exam preparation and revision packages.',
                'icon' => 'graduation-cap',
                'metrics' => [
                    ['label' => 'Learners with active access', 'value' => (clone $examPrepEntitlements)->distinct()->count('user_id')],
                    ['label' => 'Active entitlements', 'value' => (clone $examPrepEntitlements)->count()],
                    ['label' => 'Available packages', 'value' => ProductPackage::query()
                        ->where('status', 'active')
                        ->whereHas('product', fn (Builder $query) => $query->where('key', 'hnd_exam_prep'))
                        ->count()],
                ],
            ],
            [
                'title' => 'Institutional LMS',
                'description' => 'Learning operations for registered institutions.',
                'icon' => 'building-2',
                'metrics' => [
                    ['label' => 'Active institutions', 'value' => $activeInstitutions],
                    ['label' => 'Current licences', 'value' => (clone $activeLicences)->count()],
                    ['label' => 'Enrolled students', 'value' => (clone $activeInstitutionStudents)->distinct()->count('user_id')],
                ],
            ],
            [
                'title' => 'HND Partnership Programme',
                'description' => 'Partnership programmes, learners, and tutor assignments.',
                'icon' => 'handshake',
                'metrics' => [
                    ['label' => 'Active partnerships', 'value' => Partnership::query()->where('status', 'active')->count()],
                    ['label' => 'Active learners', 'value' => (clone $activePartnershipEnrolments)->distinct()->count('user_id')],
                    ['label' => 'Active tutor assignments', 'value' => $this->activePlatformTutorAssignmentsQuery()->distinct()->count('user_id')],
                ],
            ],
        ];

        $paidPayments = Payment::query()
            ->where('currency', 'XAF')
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->when($periodStart, fn (Builder $query) => $query->where('paid_at', '>=', $periodStart));
        $processedRefunds = Refund::query()
            ->where('currency', 'XAF')
            ->where('status', 'processed')
            ->whereNotNull('processed_at')
            ->when($periodStart, fn (Builder $query) => $query->where('processed_at', '>=', $periodStart));
        $financialSummary = [
            'gross_collections' => (int) (clone $paidPayments)->sum('amount'),
            'verified_payments' => (clone $paidPayments)->count(),
            'pending_payments' => Payment::query()
                ->where('currency', 'XAF')
                ->where('status', 'pending')
                ->when($periodStart, fn (Builder $query) => $query->where('created_at', '>=', $periodStart))
                ->count(),
            'failed_payments' => Payment::query()
                ->where('currency', 'XAF')
                ->where('status', 'failed')
                ->when($periodStart, fn (Builder $query) => $query->where('created_at', '>=', $periodStart))
                ->count(),
            'processed_refunds' => (int) (clone $processedRefunds)->sum('amount'),
            'pending_refunds' => Refund::query()
                ->where('currency', 'XAF')
                ->whereIn('status', ['requested', 'pending'])
                ->when($periodStart, fn (Builder $query) => $query->where('created_at', '>=', $periodStart))
                ->count(),
        ];
        $financialSummary['net_collections'] = $financialSummary['gross_collections'] - $financialSummary['processed_refunds'];

        $pendingActions = [
            [
                'label' => 'Institution applications',
                'description' => 'Submitted applications awaiting review.',
                'count' => $pendingApplications,
                'icon' => 'building',
            ],
            [
                'label' => 'Licence renewals',
                'description' => 'Active institutional licences ending within 30 days.',
                'count' => (clone $activeLicences)
                    ->whereNotNull('ends_on')
                    ->whereDate('ends_on', '>=', today())
                    ->whereDate('ends_on', '<=', today()->addDays(30))
                    ->count(),
                'icon' => 'calendar-clock',
            ],
            [
                'label' => 'Payment verification',
                'description' => 'Payments still awaiting provider verification.',
                'count' => $financialSummary['pending_payments'],
                'icon' => 'credit-card',
            ],
            [
                'label' => 'Refund requests',
                'description' => 'Requested refunds not yet processed.',
                'count' => $financialSummary['pending_refunds'],
                'icon' => 'rotate-ccw',
            ],
            [
                'label' => 'Tutor payouts',
                'description' => 'Payout records awaiting processing.',
                'count' => TutorPayout::query()->where('status', 'pending')->count(),
                'icon' => 'wallet',
            ],
            [
                'label' => 'Content reviews',
                'description' => 'Lesson versions waiting for review.',
                'count' => LessonVersion::query()->where('status', 'in_review')->count(),
                'icon' => 'file-check-2',
            ],
            [
                'label' => 'Verified webhook events',
                'description' => 'Verified payment events not yet processed.',
                'count' => PaymentWebhookEvent::query()
                    ->where('signature_verified', true)
                    ->where('status', 'received')
                    ->count(),
                'icon' => 'webhook',
            ],
        ];
        $attentionCount = collect($pendingActions)->sum('count');

        $recentUsers = User::query()->latest()->limit(5)->get(['id', 'name', 'created_at']);
        $recentApplications = InstitutionApplication::query()
            ->with('applicant:id,name')
            ->latest('submitted_at')
            ->limit(5)
            ->get(['id', 'applicant_user_id', 'institution_name', 'status', 'submitted_at']);
        $recentOrders = Order::query()
            ->with('user:id,name')
            ->latest('created_at')
            ->limit(5)
            ->get(['id', 'user_id', 'reference', 'status', 'currency', 'total_amount', 'created_at']);
        $recentPayments = Payment::query()
            ->with('order.user:id,name')
            ->latest('created_at')
            ->limit(5)
            ->get(['id', 'order_id', 'provider', 'amount', 'currency', 'status', 'created_at']);
        $recentPublications = ContentPublication::query()
            ->with('lessonVersion.lesson:id,title')
            ->where('status', 'published')
            ->latest('published_at')
            ->limit(5)
            ->get(['id', 'lesson_version_id', 'published_at']);
        $recentPartnerships = Partnership::query()
            ->with('institution:id,name')
            ->latest('created_at')
            ->limit(5)
            ->get(['id', 'institution_id', 'name', 'status', 'created_at']);

        $activity = collect()
            ->concat($recentUsers->map(fn (User $user): array => [
                'title' => 'New user registered',
                'detail' => $user->name,
                'status' => null,
                'amount' => null,
                'occurred_at' => $user->created_at,
                'icon' => 'user-round-plus',
            ]))
            ->concat($recentApplications->map(fn (InstitutionApplication $application): array => [
                'title' => 'Institution application',
                'detail' => $application->institution_name.' · '.($application->applicant?->name ?? 'Applicant unavailable'),
                'status' => $application->status,
                'amount' => null,
                'occurred_at' => $application->submitted_at ?? $application->created_at,
                'icon' => 'building',
            ]))
            ->concat($recentOrders->map(fn (Order $order): array => [
                'title' => 'Order placed',
                'detail' => $order->reference.' · '.($order->user?->name ?? 'Customer unavailable'),
                'status' => $order->status,
                'amount' => $order->currency === 'XAF' ? number_format($order->total_amount).' XAF' : null,
                'occurred_at' => $order->created_at,
                'icon' => 'shopping-bag',
            ]))
            ->concat($recentPayments->map(fn (Payment $payment): array => [
                'title' => 'Payment activity',
                'detail' => $payment->provider.' · '.($payment->order?->user?->name ?? 'Customer unavailable'),
                'status' => $payment->status,
                'amount' => $payment->currency === 'XAF' ? number_format($payment->amount).' XAF' : null,
                'occurred_at' => $payment->created_at,
                'icon' => 'credit-card',
            ]))
            ->concat($recentPublications->map(fn (ContentPublication $publication): array => [
                'title' => 'Learning content published',
                'detail' => $publication->lessonVersion?->lesson?->title ?? 'Lesson content',
                'status' => 'published',
                'amount' => null,
                'occurred_at' => $publication->published_at,
                'icon' => 'book-check',
            ]))
            ->concat($recentPartnerships->map(fn (Partnership $partnership): array => [
                'title' => 'Partnership activity',
                'detail' => $partnership->name.($partnership->institution ? ' · '.$partnership->institution->name : ''),
                'status' => $partnership->status,
                'amount' => null,
                'occurred_at' => $partnership->created_at,
                'icon' => 'handshake',
            ]))
            ->sortByDesc('occurred_at')
            ->take(10)
            ->values();

        $searchTerm = trim($validated['q'] ?? '');
        $searchResults = null;

        if ($searchTerm !== '') {
            $searchResults = [
                'users' => User::query()
                    ->where(fn (Builder $query) => $query
                        ->where('name', 'like', '%'.$searchTerm.'%')
                        ->orWhere('email', 'like', '%'.$searchTerm.'%'))
                    ->orderBy('name')
                    ->limit(5)
                    ->get(['id', 'name', 'email', 'account_status']),
                'institutions' => Institution::query()
                    ->where(fn (Builder $query) => $query
                        ->where('name', 'like', '%'.$searchTerm.'%')
                        ->orWhere('contact_email', 'like', '%'.$searchTerm.'%'))
                    ->orderBy('name')
                    ->limit(5)
                    ->get(['id', 'name', 'contact_email', 'status']),
            ];
        }

        return view('pages.super-admin.dashboard', [
            'admin' => $request->user(),
            'statistics' => $statistics,
            'productOverview' => $productOverview,
            'financialSummary' => $financialSummary,
            'period' => $period,
            'periodLabel' => [
                '30' => 'Last 30 days',
                '90' => 'Last 90 days',
                '365' => 'Last 12 months',
                'all' => 'All time',
            ][$period],
            'pendingActions' => collect($pendingActions)->filter(fn (array $action): bool => $action['count'] > 0),
            'attentionCount' => $attentionCount,
            'activity' => $activity,
            'searchTerm' => $searchTerm,
            'searchResults' => $searchResults,
        ]);
    }

    /**
     * @param  array<int, string>  $platformRoleKeys
     * @param  array<int, string>  $institutionRoleKeys
     */
    private function countActiveUsersWithRoles(array $platformRoleKeys, array $institutionRoleKeys): int
    {
        return User::query()
            ->where('account_status', 'active')
            ->whereNull('suspended_at')
            ->where(function (Builder $users) use ($platformRoleKeys, $institutionRoleKeys): void {
                $users->whereHas('platformRoleAssignments', function (Builder $assignments) use ($platformRoleKeys): void {
                    $this->constrainCurrentAssignments($assignments);
                    $assignments->whereHas('role', fn (Builder $role) => $role
                        ->whereIn('key', $platformRoleKeys)
                        ->where('scope', 'platform'));
                })->orWhereHas('institutionRoleAssignments', function (Builder $assignments) use ($institutionRoleKeys): void {
                    $this->constrainCurrentAssignments($assignments);
                    $assignments
                        ->whereHas('role', fn (Builder $role) => $role
                            ->whereIn('key', $institutionRoleKeys)
                            ->where('scope', 'institution'))
                        ->whereHas('institution', fn (Builder $institution) => $institution
                            ->where('status', 'active')
                            ->whereHas('memberships', fn (Builder $memberships) => $memberships
                                ->whereColumn('institution_memberships.user_id', 'institution_role_assignments.user_id')
                                ->where('status', 'active')));
                });
            })
            ->count();
    }

    private function constrainCurrentAssignments(Builder $assignments): void
    {
        $assignments
            ->whereNull('revoked_at')
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    private function activeLicencesQuery(): Builder
    {
        return InstitutionLicence::query()
            ->where('status', 'active')
            ->where(fn (Builder $query) => $query->whereNull('starts_on')->orWhereDate('starts_on', '<=', today()))
            ->where(fn (Builder $query) => $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', today()));
    }

    private function activeEntitlementsQuery(): Builder
    {
        return Entitlement::query()
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }

    private function activePlatformTutorAssignmentsQuery(): Builder
    {
        return PlatformTutorAssignment::query()
            ->whereNull('revoked_at')
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }

    private function periodStart(string $period): ?Carbon
    {
        return match ($period) {
            '30' => today()->subDays(29)->startOfDay(),
            '90' => today()->subDays(89)->startOfDay(),
            '365' => today()->subDays(364)->startOfDay(),
            default => null,
        };
    }
}
