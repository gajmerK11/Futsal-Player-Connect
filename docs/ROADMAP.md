# Futsal Player Connect: Roadmap

**Problem:** futsal teams find opponents by phoning friends and past opponents. Slow and uncertain.
**Version 1:** a captain posts a challenge, another team requests it, the captain accepts, both teams play. One area only.
**Learning rule:** learn each concept when a feature needs it. Every slice ends with working, tested code.

## How we know version 1 works

- Main number: % of challenges that get an accepted opponent before kick-off.
- Second number: % of teams that post or request again within 30 days.
- Before heavy building: ask 10 captains how they found their last opponent and how long it took.

## Rules (v1)

- One team has one captain account. The captain posts, requests and accepts.
- A challenge has: team, area, kick-off time, format (5v5, 6v6...), rough level, court status, note.
- Court status is "booked at X" or "not booked yet". **Assumption, to confirm with captains:** teams split the cost at the venue; the app handles no money.
- Many teams may request one challenge. Only one can be accepted; the rest are declined automatically.
- Phone numbers are shown only to the two matched captains, never publicly.

```
Challenge: Open -> Matched -> Played
           Open -> Expired      (kick-off passed, no opponent)
           Open | Matched -> Cancelled
Request:   Pending -> Accepted | Declined | Withdrawn
```

## Not in version 1

Single-player and team search, tournaments, payments, court booking, chat, star ratings, mobile app. Each needs a reason from real users first.

## Slices

Core parts are hand-written by me; Claude guides and reviews. API and tests first, then one thin React screen (from slice 2).

| # | Feature | Learned because the feature needs it | Tests prove |
|---|---|---|---|
| 0 | **Running skeleton**: Docker, Laravel, `/api/health`, CI | containers, Composer + PSR-4, request lifecycle, `.env` | health test passes in CI |
| 1 | **Challenge rules** in plain PHP, no database | enums, `readonly`, value objects, exceptions, state machine | every legal and illegal transition |
| 2 | **Captain login + team** | middleware, sessions vs tokens (Sanctum), hashing, policies | a captain can edit only their own team |
| 3 | **Post and browse challenges** by area, date, level | migrations, Eloquent, validation, API resources, indexes, pagination, N+1 | filters correct; past challenges hidden |
| 4 | **Request and accept** | transactions, `lockForUpdate`, race conditions, unique constraints | two accepts at once: exactly one wins |
| 5 | **First deploy + shareable challenge link** | production config, image registry, secrets, logs, HTTPS | smoke test on the live URL |
| 6 | **Notifications**: requested, accepted, cancelled, reminder | events, queues, retries, idempotency, scheduler | no duplicate message on retry |
| 7 | **Result, reliability, skill rating** | pure domain maths (Elo), domain events, disputed results | rating changes only when both captains confirm |
| 8 | **Hardening** | Larastan, architecture tests, k6, query plans | recorded load-test numbers |

Deploy comes at slice 5, not last: real teams should use it as soon as matching works.

## Slice loop

1. Feature brief and test list.
2. I write failing tests.
3. I write the code; short lesson only when the code hits a new concept.
4. Read the Laravel source behind what I just used.
5. Claude reviews: nudge, outline, snippet, full code as last resort.
6. PR with CI green. Log in WORKLOG and LEARNING.

## Stack

Laravel modular monolith (PHP 8.4 in Docker), PostgreSQL, Redis, Mailpit, React SPA (Vite, TypeScript), Pest, Pint, GitHub Actions. Free tools only. Times stored in UTC, shown in Nepal time (UTC+5:45).
Business rules live in `app/Domain/...` with no Laravel imports.

## DevFest architecture: what we use and when

| Layer | Now | At first deploy | Only when needed | Skip |
|---|---|---|---|---|
| Developer control | VS Code, Docker Compose, GitHub | | Terraform | developer portal |
| Integration & delivery | GitHub Actions | GHCR, automated deploy | | Argo CD |
| Observability | Laravel logs | error alerts, uptime check | Grafana, OpenTelemetry | |
| Security | `.env` outside git | secret storage, dependency scan | | Kyverno, Prisma Cloud |
| Resources | local containers | one free host | load balancer | Kubernetes |

## Business (guesses until tested)

- Players free. Possible payer: venues, for filling empty hours. Talk to 3 venues after slice 5.
- Biggest risk is an empty app: launch with teams I know, in one area.
