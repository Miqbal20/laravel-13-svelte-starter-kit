# Delivery Phases: Nova Starter

Requirement IDs refer to the [PRD](prd.md). Each phase ends with `composer ci:check` passing.

## Phase 0: Foundation — done

- [x] Laravel 13 with the Svelte starter kit installed
- [x] Fortify authentication, SQLite, Pest, CI workflow
- [x] `composer ci:check` passes locally

## Phase 1: Decisions and Design — done

- [x] Answer the open questions (see PRD section 11)
- [x] Add mockups to `docs/design/landing`, `docs/design/auth`, `docs/design/dashboard`

## Phase 2: Landing Page (L-1 to L-4)

- [ ] Add the brand colors and font to the Tailwind 4 theme
- [ ] Replace the content of `resources/js/pages/Welcome.svelte`
- [ ] Keep the guest and signed-in navigation states
- [ ] Test: `/` returns 200 for guests and signed-in users

**Exit:** matches the mockup; no horizontal page scroll at 360px.

## Phase 3: Login Page (A-1 to A-8)

- [ ] Disable registration, two-factor and passkeys in `config/fortify.php`
- [ ] Remove or guard the frontend code that depends on the disabled features
- [ ] Apply the mockup to `resources/js/pages/auth/Login.svelte` and its layout
- [ ] Update the affected tests

**Exit:** all login requirements verified, including the error and rate-limit cases.

## Phase 4: Dashboard and Logout (D-1 to D-7)

- [ ] Build the sidebar and header from the mockup
- [ ] Replace the placeholders in `resources/js/pages/Dashboard.svelte`
- [ ] Put the sample data in one module
- [ ] Add the profile menu with email and "Log out"
- [ ] Tests: guest is redirected, unverified user is blocked, logout ends the session

**Exit:** matches the mockup; the flow landing → login → dashboard → logout works end to end.

## Phase 5: Release Readiness

- [ ] Manual check on desktop and mobile widths
- [ ] Keyboard and focus check on the three screens
- [ ] Add a `README.md` with setup steps, including how to create a user
- [ ] CI passes on GitHub

**Exit:** a fresh clone runs with `composer setup` and `composer run dev`.

## Order and Dependencies

Phase 2 comes first among the build phases, because it adds the theme that phases 3 and 4 reuse. Phase 5 comes last.
