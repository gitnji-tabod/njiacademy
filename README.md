# NJI Academy

NJI Academy is a Laravel learning platform for HND exam preparation, institutional learning management, and HND partnership programmes. The current landing page is rendered with Blade and styled with Tailwind CSS.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- PostgreSQL for local development and deployment

## Local setup

1. Install PHP and JavaScript dependencies:

   ```powershell
   composer install
   npm install
   ```

2. Create and configure the environment file:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Create a PostgreSQL database, then set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. Use a dedicated, non-superuser database role for application runtime.

4. Apply migrations and seed platform reference data:

   ```powershell
   php artisan migrate --seed
   ```

5. Build frontend assets and start the development processes:

   ```powershell
   npm run build
   composer run dev
   ```

`FoundationSeeder` is repeatable and creates roles, permissions, HND academic catalogue entries, levels, products, and draft packages. It does not create test users, institutions, orders, or payment records. Configure product prices and activate packages before offering them for sale.

`php artisan migrate:fresh --seed` drops all tables. Run it only against a disposable database.

## Database foundation

The central `users` table remains the authentication identity for learners, tutors, institution members, and platform staff. New account-status fields are additive. Account registration marks the account active; login rejects pending or suspended accounts.

| Area | Tables |
| --- | --- |
| Identity and access | `users`, `role_groups`, `roles`, `permissions`, `role_permissions`, `platform_role_assignments`, `user_profiles`, `student_profiles`, `tutor_profiles` |
| Institutions | `institutions`, `institution_applications`, `institution_settings`, `institution_licences`, `institution_memberships`, `institution_role_assignments`, `institution_invitations` |
| Academics | `departments`, `programmes`, `specialties`, `levels`, `academic_years`, `semesters`, `courses`, `programme_courses`, `institution_enrolments`, `institution_course_offerings`, `institution_course_enrolments`, `course_offering_tutors` |
| Partnerships | `partnerships`, `partnership_programmes`, `partnership_cohorts`, `partnership_enrolments`, `partnership_course_enrolments`, `platform_tutor_assignments` |
| Curriculum and content | `course_modules`, `lessons`, `lesson_versions`, `content_assets`, `content_asset_versions`, `resources`, `content_licences`, `content_publications`, `content_reviews` |
| Products and commerce | `products`, `product_packages`, `product_items`, `product_prices`, `orders`, `order_items`, `payments`, `payment_transactions`, `payment_webhook_events`, `refunds`, `entitlements` |
| Learning and assessment | `lesson_quizzes`, `questions`, `question_options`, `quiz_attempts`, `quiz_attempt_answers`, `quiz_retry_items`, `learning_progress`, `bookmarks` |
| Tutor operations | `tutor_contracts`, `tutor_assignments`, `tutor_payouts`, `payout_transactions` |
| Communication and offline access | `announcements`, `notifications`, `audit_logs`, `offline_devices`, `offline_downloads`, `sync_events` |
| Laravel infrastructure | `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

Core relationships:

```mermaid
erDiagram
    USERS ||--o{ PLATFORM_ROLE_ASSIGNMENTS : receives
    ROLES ||--o{ PLATFORM_ROLE_ASSIGNMENTS : grants
    ROLES ||--o{ ROLE_PERMISSIONS : contains
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : authorizes
    USERS ||--o{ INSTITUTION_MEMBERSHIPS : joins
    INSTITUTIONS ||--o{ INSTITUTION_MEMBERSHIPS : includes
    INSTITUTIONS ||--o{ INSTITUTION_ROLE_ASSIGNMENTS : scopes
    USERS ||--o{ INSTITUTION_ROLE_ASSIGNMENTS : receives
    INSTITUTION_APPLICATIONS }o--|| USERS : applicant
    INSTITUTIONS ||--o{ INSTITUTION_LICENCES : licenses
    PROGRAMMES ||--o{ SPECIALTIES : offers
    PROGRAMMES ||--o{ PROGRAMME_COURSES : maps
    SPECIALTIES ||--o{ PROGRAMME_COURSES : specializes
    COURSES ||--o{ PROGRAMME_COURSES : includes
    COURSES ||--o{ COURSE_MODULES : contains
    COURSE_MODULES ||--o{ LESSONS : contains
    LESSONS ||--o{ LESSON_VERSIONS : versions
    LESSONS ||--o{ LESSON_QUIZZES : assesses
    LESSON_QUIZZES ||--o{ QUESTIONS : contains
    QUESTIONS ||--o{ QUESTION_OPTIONS : offers
    USERS ||--o{ QUIZ_ATTEMPTS : takes
    LESSON_QUIZZES ||--o{ QUIZ_ATTEMPTS : records
    QUIZ_ATTEMPTS ||--o{ QUIZ_ATTEMPT_ANSWERS : records
    PRODUCTS ||--o{ PRODUCT_PACKAGES : offers
    PRODUCT_PACKAGES ||--o{ PRODUCT_ITEMS : includes
    PRODUCT_PACKAGES ||--o{ PRODUCT_PRICES : prices
    USERS ||--o{ ORDERS : places
    ORDERS ||--o{ ORDER_ITEMS : contains
    ORDERS ||--o{ PAYMENTS : paid_by
    USERS ||--o{ ENTITLEMENTS : receives
    PRODUCTS ||--o{ ENTITLEMENTS : grants
    COURSES ||--o{ ENTITLEMENTS : unlocks
    PARTNERSHIPS ||--o{ PARTNERSHIP_PROGRAMMES : includes
    PARTNERSHIP_PROGRAMMES ||--o{ PARTNERSHIP_COHORTS : schedules
    PARTNERSHIP_COHORTS ||--o{ PARTNERSHIP_ENROLMENTS : contains
    USERS ||--o{ PARTNERSHIP_ENROLMENTS : joins
```

### Access and data-handling rules

- Role scope is explicit (`platform` or `institution`); institution permissions require both an active membership and an active institution.
- Course access is centralized in `CourseAccessService` and checks active direct/package entitlements, institution enrolment and licence, partnership enrolment, or a current tutor assignment.
- Institution application approval and invitation acceptance are transactional. Invitation tokens are returned once to the caller and only their SHA-256 hashes are persisted.
- `QuizAssessmentService` enforces quiz status and attempt limits, scores by question points, and queues incorrect or unanswered questions for retry.
- `PaymentWebhookRecorder` accepts events only through its verified-event API and guards processing with a database transaction and row lock. Provider-specific signature verification and external side effects must be implemented by the provider adapter; the processing callback is for database changes only.
- Payment and payout amounts are integer XAF values. Content asset tables store private storage keys, not public URLs.
- Status, scope, and type values are strings enforced by application workflows, not PostgreSQL enums.
- Tenant isolation is currently application-enforced through policies and scoped access checks. PostgreSQL row-level security is deferred: a superuser or `BYPASSRLS` runtime role bypasses RLS. Use a dedicated non-bypass application role before introducing or relying on RLS.
- The database foundation provides models, policies, and domain services; provider integrations and administrative HTTP endpoints are separate application work.

## Tests

Feature tests use SQLite `:memory:` as configured in `phpunit.xml`:

```powershell
php artisan test --compact
```

For PostgreSQL verification, point `DB_DATABASE` at a disposable database before running migrations. Do not run `migrate:fresh` against a database containing user data.
