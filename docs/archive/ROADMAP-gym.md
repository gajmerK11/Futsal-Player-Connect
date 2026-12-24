# L9 Gym Management System: Roadmap (feature-driven)

Goal: deep PHP + Laravel, job-ready portfolio.
**Rule: no "learn first, build later". Every concept is learned because a project feature needs it, at the moment it is needed. Each slice ends with working, tested project code.**
Core 20% = hand-built by me (Claude = tutor/reviewer). Other 80% = Claude builds, I contribute + review.
Time estimates are rough judgment, not measured. Assumes near full-time; double if part-time.

## Decisions

- Laravel modular monolith, PostgreSQL, Redis, Mailpit. React SPA (Sanctum) + Filament admin later.
- Stripe test mode, free tools only. RabbitMQ / Reverb / LLM / FCM = Stage 3.
- Money = integer cents. Times = UTC. AUD, GST 10%, DD/MM/YYYY.
- Business rules live in plain PHP domain classes (`app/Domain/...`), no Laravel imports. Laravel wraps them. This is the architecture lesson, learned through the gym rules, not a separate exercise.

## Slice loop (every slice)

1. **Feature brief**: rule from the requirement doc, plus ERD/rules and a test list.
2. **I write failing tests first.**
3. **I write the code.** Concepts get a 5-minute Feynman lesson only when the code hits them.
4. **Internals peek**: read the Laravel/PHP source behind the thing I just used (30-60 min).
5. **Claude reviews**: hints in levels (nudge, outline, snippet, full code last resort).
6. **Log** in WORKLOG/LEARNING. Commit via PR, CI green.

## Core 20%: slices (hand-built)

| # | Feature (project deliverable) | Concepts learned *because the feature needs them* | Internals peek | Tests prove |
|---|---|---|---|---|
| 0 | **Running skeleton**: Docker (php-fpm, nginx, Postgres, Redis, Mailpit), Laravel installed, `/api/health`, CI green | Composer + PSR-4 (why `App\` finds files), request lifecycle, `.env` config | trace one request: `public/index.php` -> kernel -> router -> response | health test passes in CI |
| 1 | **Pricing engine**: plan fee (one-time) + monthly package + trainer rate + renewal fee in first month + GST 10%; AUD | `strict_types`, int cents, value objects, `readonly`, enums, exceptions, interfaces (`PricingRule`), `match` | none yet (pure PHP) | worked examples from the client doc become test cases |
| 2 | **Membership lifecycle**: Pending/Active/Expired/Cancelled/Frozen, freeze shifts expiry, renew, end plan on change | enum methods, state transitions, domain exceptions, immutability, Carbon + UTC, then migrations, Eloquent models, casts, DB transactions | Eloquent query builder: how `->where()->get()` becomes SQL | every legal/illegal transition; freeze/expiry date maths |
| 3 | **Auth + 6 roles**: register, login, reset, "who may freeze/cancel a membership", member sees only own data | middleware (pipeline), service container, service providers, policies/gates, password hashing, sessions vs tokens (Sanctum) | `Illuminate\Pipeline`, container `make()` | role matrix test: each role x each action |
| 4 | **Payments**: Stripe test checkout, webhook, failed payment never activates, no duplicate payment, invoice with ABN/GST and sequential number | interfaces + DI (`PaymentGateway`, Stripe impl, Fake for tests), container bindings, HTTP client, events/listeners, jobs, idempotency, DB unique constraints, HMAC signature check | how container swaps implementations; how a queued job is serialised and run | duplicate webhook, failed payment, replayed event, bad signature |
| 5 | **Class booking**: capacity, waitlist, auto-offer when a place frees, cancel windows, saga with compensation | `lockForUpdate`, transaction isolation, race conditions, queues/jobs/delays, domain events, saga | queue worker loop, how DB locks behave | N parallel requests never exceed capacity; waitlist offer expires |
| 6 | **PT booking**: trainer availability, no overlapping confirmed sessions, reschedule/cancel | raw SQL in migrations, Postgres exclusion constraint (`tstzrange`), time intervals, timezones + DST | query builder `DB::statement` / raw expressions | overlap rejected at DB level; DST edge case |
| 7 | **QR check-in**: signed expiring token, verify < 2 s, block expired/suspended/reused, attendance record | HMAC, `hash_equals`, JWT-style tokens by hand, caching (Redis), rate limiting | cache + rate limiter implementation | tampered/expired/reused token; timing under 2 s |
| 8 | **Hardening**: Larastan, Pest arch tests, k6 load test (100 users), early deploy to free host | static analysis, layer rules, measurement | n/a | k6 numbers recorded; layering rules enforced |

**MVP checkpoint after slice 8**: money, booking, QR flows tested incl. concurrency; live staging URL; k6 numbers.
Each slice also ships a thin JSON API endpoint (Scramble-documented), so the project visibly moves; a simple React page for it comes when React starts.

## Order of "extra" tools, pulled in when a slice needs them

- Slice 0: Docker, Pint, GitHub Actions, Pest. Slice 3: Sanctum, spatie-permission (after I hand-write a basic version once). Slice 4: Cashier (compare against my hand-written webhook handling). Slice 5: Horizon. Slice 8: Larastan, k6, Sentry, Telescope (dev) for N+1 hunting.

## Stage 3: the other 80% (Claude builds, I contribute)

Filament admin (staff, equipment, plans, discounts, feedback, settings), React screens, reports (CTEs, materialized views), notifications (RabbitMQ, mail), workout plans + goals + charts, audit log, Reverb live feed, LLM workout generator, Socialite Google, Pennant flags.
My weekly contribution: review every PR, write tests for one module per fortnight, build one React page per week, own one report query + its optimisation, write ADRs.

## Evidence for CV

k6 results, query timings before/after, test coverage %, concurrency proof, ERD, ADRs, README, live URL. Never invent numbers.
