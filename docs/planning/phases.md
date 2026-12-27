# Delivery Phases: Nova Starter

Requirement IDs refer to the [PRD](prd.md). Each phase ends with `composer ci:check` passing.

## Phase 0: Foundation — done

- [x] Laravel 13 with the Svelte starter kit installed
- [x] Fortify authentication, SQLite, Pest, CI workflow
- [x] `composer ci:check` passes locally

## Phase 1: Decisions and Design — done

- [x] Answer the open questions (see PRD section 11)
- [x] Add mockups to `docs/design/landing`, `docs/design/auth`, `docs/design/dashboard`

## Phase 2: Landing Page (L-1 to L-4) — done

- [x] Add the brand colors and font to the Tailwind 4 theme
- [x] Replace the content of `resources/js/pages/Welcome.svelte`
- [x] Keep the guest and signed-in navigation states
- [x] Test: `/` returns 200 for guests and signed-in users

**Exit:** matches the mockup; no horizontal page scroll at 360px.

## Phase 3: Shared Components (C-1 to C-5) — done

- [x] Point the theme's primary and ring colors to the brand color
- [x] Extend the button component and use it on the landing page
- [x] Data table with search, status filter, pagination and empty state
- [x] Modal, stat card, status badge and form section

**Exit:** table and modal checked in a browser, including keyboard use.

## Phase 3a: Language and Dark Mode Toggles (T-1, T-2, I-1, I-2) — done

- [x] Theme toggle on top of the starter kit's appearance setting
- [x] Language toggle, `locale` cookie and server middleware
- [x] Dark colors on the landing page and shared components

Every later screen includes both toggles and takes its text from `resources/js/lib/i18n/messages.ts`.

## Phase 4: Login Page (A-1 to A-8) — done

- [x] Disable registration, two-factor and passkeys in `config/fortify.php`
- [x] Remove or guard the frontend code that depends on the disabled features
- [x] Apply the mockup to `resources/js/pages/auth/Login.svelte` and its layout
- [x] Update the affected tests

**Exit:** all login requirements verified, including the error and rate-limit cases.

## Phase 5: Dashboard and Logout (D-1 to D-8) — done

- [x] Build the sidebar and header from the mockup
- [x] Replace the placeholders in `resources/js/pages/Dashboard.svelte`
- [x] Put the sample data in one module
- [x] Add the profile menu with email and "Log out"
- [x] Tests: guest is redirected, unverified user is blocked, logout ends the session

**Exit:** matches the mockup; the flow landing → login → dashboard → logout works end to end.

## Phase 6: Projects Page (P-1 to P-5) — done

- [x] Add the `/projects` route behind `auth` and `verified`
- [x] Summary cards and table with the shared components and sample data
- [x] Tests: guest is redirected, signed-in user gets the page

**Exit:** matches the mockup; search, filter and pagination work.

## Phase 7: Settings Page (S-1 to S-6) — done

- [x] Apply the mockup layout to the profile and password settings
- [x] Add the activity log and IP blocking
- [x] Settle the open question on account deletion
- [x] Keep the existing settings tests passing

**Exit:** name, email and password changes are saved.

## Phase 7a: Project Management (P-5, P-6, D-9) — done

- [x] Store projects per user, with create, view, edit and delete dialogs
- [x] Ask for the password confirmation in a dialog
- [x] Let the sidebar collapse to icons on large screens
- [x] Add General settings for title, meta tags and logo (S-7)

## Phase 8: Release Readiness

- [ ] Manual check on desktop and mobile widths
- [ ] Keyboard and focus check on all screens
- [ ] Add a `README.md` with setup steps, including how to create a user
- [ ] CI passes on GitHub

**Exit:** a fresh clone runs with `composer setup` and `composer run dev`.

## Order and Dependencies

Phase 2 added the theme. Phase 3 comes before the remaining screens, which use its components. Phase 5 adds the app layout that phases 6 and 7 reuse. Phase 8 comes last.
